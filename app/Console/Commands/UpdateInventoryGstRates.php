<?php

namespace App\Console\Commands;

use App\Models\ProductInventory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateInventoryGstRates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:update-gst-rates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update GST/tax rates for all product inventory records based on their subcategory GST percentage';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting GST rate update for product inventory...');

        try {
            // Get all inventory records with their product and subcategory relationships
            $inventories = ProductInventory::with(['product.subCategory'])->get();

            $this->info("Found {$inventories->count()} inventory records to process.");

            $updated = 0;
            $skipped = 0;
            $errors = 0;

            $progressBar = $this->output->createProgressBar($inventories->count());
            $progressBar->start();

            foreach ($inventories as $inventory) {
                try {
                    // Get the subcategory GST percentage
                    $gstPercentage = $inventory->product->subCategory->gst_percentage ?? null;

                    if ($gstPercentage === null) {
                        $skipped++;
                        $progressBar->advance();
                        continue;
                    }

                    // Update the tax_rate field
                    $oldRate = $inventory->tax_rate;
                    $inventory->tax_rate = $gstPercentage;

                    // Also update gst_percentage field if it exists
                    if ($inventory->gst_percentage != $gstPercentage) {
                        $inventory->gst_percentage = $gstPercentage;
                    }

                    // Recalculate GST amount if we have a base price
                    if ($inventory->sub_total) {
                        $inventory->gst_amount = round(($inventory->sub_total * $gstPercentage) / 100, 2);
                    } elseif ($inventory->price_per_uom) {
                        $inventory->gst_amount = round(($inventory->price_per_uom * $gstPercentage) / 100, 2);
                    }

                    $inventory->save();

                    $updated++;

                    if ($this->option('verbose')) {
                        $this->newLine();
                        $this->line("Updated Inventory ID {$inventory->id}: {$oldRate}% → {$gstPercentage}%");
                    }
                } catch (\Exception $e) {
                    $errors++;
                    if ($this->option('verbose')) {
                        $this->newLine();
                        $this->error("Error updating Inventory ID {$inventory->id}: " . $e->getMessage());
                    }
                }

                $progressBar->advance();
            }

            $progressBar->finish();
            $this->newLine(2);

            // Summary
            $this->info('GST Rate Update Complete!');
            $this->table(
                ['Status', 'Count'],
                [
                    ['Updated', $updated],
                    ['Skipped (no GST)', $skipped],
                    ['Errors', $errors],
                    ['Total', $inventories->count()],
                ]
            );

            if ($updated > 0) {
                $this->info('✓ Successfully updated GST rates for ' . $updated . ' inventory records.');
            }

            if ($skipped > 0) {
                $this->warn('⚠ Skipped ' . $skipped . ' records (subcategory has no GST percentage set).');
            }

            if ($errors > 0) {
                $this->error('✗ Failed to update ' . $errors . ' records. Check logs for details.');
            }

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Fatal error: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
