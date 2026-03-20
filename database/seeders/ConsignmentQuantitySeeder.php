<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ConsignmentQuantitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Seeds predefined quantities for common packaging/consignment types.
     * For vehicle types (LCV, MCV, HCV, Container, Tanker, Whole Lot),
     * users will input custom quantities as they vary by product.
     */
    public function run(): void
    {
        $this->command->info('Seeding consignment quantities...');

        // Get consignment IDs
        $consignments = DB::table('consignments')->get()->keyBy('consignment_code');

        // Small Parcel Service (SPS) - Standard courier weights
        if (isset($consignments['small-parcle-service'])) {
            $this->seedSPSQuantities($consignments['small-parcle-service']->id);
        }

        // Medium Parcel Service (MPS) - Medium courier weights
        if (isset($consignments['medium-parcle-service'])) {
            $this->seedMPSQuantities($consignments['medium-parcle-service']->id);
        }

        // Box - Standard box sizes
        if (isset($consignments['box'])) {
            $this->seedBoxQuantities($consignments['box']->id);
        }

        // Bag - Standard bag weights
        if (isset($consignments['bag'])) {
            $this->seedBagQuantities($consignments['bag']->id);
        }

        // Crate - Standard crate capacities
        if (isset($consignments['crate'])) {
            $this->seedCrateQuantities($consignments['crate']->id);
        }

        // Carton - Standard carton sizes
        if (isset($consignments['carton'])) {
            $this->seedCartonQuantities($consignments['carton']->id);
        }

        // Sack - Standard sack weights
        if (isset($consignments['sack'])) {
            $this->seedSackQuantities($consignments['sack']->id);
        }

        // Piece - Unit quantities
        if (isset($consignments['piece'])) {
            $this->seedPieceQuantities($consignments['piece']->id);
        }

        $this->command->info('Consignment quantities seeded successfully!');
        $this->command->warn('Note: Vehicle types (LCV, MCV, HCV, Container, Tanker, Whole Lot) support custom quantity input.');
    }

    /**
     * Seed SPS (Small Parcel Service) quantities
     */
    protected function seedSPSQuantities($consignmentId): void
    {
        $quantities = [
            ['quantity' => 1, 'uom' => 'Kg', 'label' => '1 Kg', 'weight' => 1, 'order' => 1],
            ['quantity' => 2, 'uom' => 'Kg', 'label' => '2 Kg', 'weight' => 2, 'order' => 2],
            ['quantity' => 5, 'uom' => 'Kg', 'label' => '5 Kg', 'weight' => 5, 'order' => 3],
            ['quantity' => 10, 'uom' => 'Kg', 'label' => '10 Kg', 'weight' => 10, 'order' => 4],
            ['quantity' => 25, 'uom' => 'Kg', 'label' => '25 Kg', 'weight' => 25, 'order' => 5],
            ['quantity' => 50, 'uom' => 'Kg', 'label' => '50 Kg', 'weight' => 50, 'order' => 6],
            ['quantity' => 75, 'uom' => 'Kg', 'label' => '75 Kg', 'weight' => 75, 'order' => 7],
            ['quantity' => 100, 'uom' => 'Kg', 'label' => '100 Kg', 'weight' => 100, 'order' => 8],
        ];

        $this->insertQuantities($consignmentId, $quantities, 'SPS - Small Parcel Service');
    }

    /**
     * Seed MPS (Medium Parcel Service) quantities
     */
    protected function seedMPSQuantities($consignmentId): void
    {
        $quantities = [
            ['quantity' => 100, 'uom' => 'Kg', 'label' => '100 Kg', 'weight' => 100, 'order' => 1],
            ['quantity' => 250, 'uom' => 'Kg', 'label' => '250 Kg', 'weight' => 250, 'order' => 2],
            ['quantity' => 500, 'uom' => 'Kg', 'label' => '500 Kg', 'weight' => 500, 'order' => 3],
            ['quantity' => 1, 'uom' => 'Quintal', 'label' => '1 Quintal (100 Kg)', 'weight' => 100, 'order' => 4],
            ['quantity' => 2.5, 'uom' => 'Quintal', 'label' => '2.5 Quintal (250 Kg)', 'weight' => 250, 'order' => 5],
            ['quantity' => 5, 'uom' => 'Quintal', 'label' => '5 Quintal (500 Kg)', 'weight' => 500, 'order' => 6],
            ['quantity' => 1, 'uom' => 'Metric Ton', 'label' => '1 Metric Ton (1000 Kg)', 'weight' => 1000, 'order' => 7],
            ['quantity' => 2, 'uom' => 'Metric Ton', 'label' => '2 Metric Ton (2000 Kg)', 'weight' => 2000, 'order' => 8],
            ['quantity' => 5, 'uom' => 'Metric Ton', 'label' => '5 Metric Ton (5000 Kg)', 'weight' => 5000, 'order' => 9],
        ];

        $this->insertQuantities($consignmentId, $quantities, 'MPS - Medium Parcel Service');
    }

    /**
     * Seed Box quantities
     */
    protected function seedBoxQuantities($consignmentId): void
    {
        $quantities = [
            ['quantity' => 1, 'uom' => 'Kg', 'label' => '1 Kg Box', 'weight' => 1, 'order' => 1],
            ['quantity' => 2, 'uom' => 'Kg', 'label' => '2 Kg Box', 'weight' => 2, 'order' => 2],
            ['quantity' => 5, 'uom' => 'Kg', 'label' => '5 Kg Box', 'weight' => 5, 'order' => 3],
            ['quantity' => 10, 'uom' => 'Kg', 'label' => '10 Kg Box', 'weight' => 10, 'order' => 4],
            ['quantity' => 20, 'uom' => 'Kg', 'label' => '20 Kg Box', 'weight' => 20, 'order' => 5],
            ['quantity' => 25, 'uom' => 'Kg', 'label' => '25 Kg Box', 'weight' => 25, 'order' => 6],
            ['quantity' => 1, 'uom' => 'Units', 'label' => '1 Box', 'weight' => 0, 'order' => 7],
            ['quantity' => 10, 'uom' => 'Units', 'label' => '10 Boxes', 'weight' => 0, 'order' => 8],
        ];

        $this->insertQuantities($consignmentId, $quantities, 'Box');
    }

    /**
     * Seed Bag quantities
     */
    protected function seedBagQuantities($consignmentId): void
    {
        $quantities = [
            ['quantity' => 5, 'uom' => 'Kg', 'label' => '5 Kg Bag', 'weight' => 5, 'order' => 1],
            ['quantity' => 10, 'uom' => 'Kg', 'label' => '10 Kg Bag', 'weight' => 10, 'order' => 2],
            ['quantity' => 25, 'uom' => 'Kg', 'label' => '25 Kg Bag', 'weight' => 25, 'order' => 3],
            ['quantity' => 50, 'uom' => 'Kg', 'label' => '50 Kg Bag', 'weight' => 50, 'order' => 4],
            ['quantity' => 100, 'uom' => 'Kg', 'label' => '100 Kg Bag', 'weight' => 100, 'order' => 5],
            ['quantity' => 1, 'uom' => 'Quintal', 'label' => '1 Quintal Bag (100 Kg)', 'weight' => 100, 'order' => 6],
            ['quantity' => 1, 'uom' => 'Units', 'label' => '1 Bag', 'weight' => 0, 'order' => 7],
            ['quantity' => 10, 'uom' => 'Units', 'label' => '10 Bags', 'weight' => 0, 'order' => 8],
        ];

        $this->insertQuantities($consignmentId, $quantities, 'Bag');
    }

    /**
     * Seed Crate quantities
     */
    protected function seedCrateQuantities($consignmentId): void
    {
        $quantities = [
            ['quantity' => 10, 'uom' => 'Kg', 'label' => '10 Kg Crate', 'weight' => 10, 'order' => 1],
            ['quantity' => 20, 'uom' => 'Kg', 'label' => '20 Kg Crate', 'weight' => 20, 'order' => 2],
            ['quantity' => 30, 'uom' => 'Kg', 'label' => '30 Kg Crate', 'weight' => 30, 'order' => 3],
            ['quantity' => 50, 'uom' => 'Kg', 'label' => '50 Kg Crate', 'weight' => 50, 'order' => 4],
            ['quantity' => 1, 'uom' => 'Units', 'label' => '1 Crate', 'weight' => 0, 'order' => 5],
            ['quantity' => 10, 'uom' => 'Units', 'label' => '10 Crates', 'weight' => 0, 'order' => 6],
        ];

        $this->insertQuantities($consignmentId, $quantities, 'Crate');
    }

    /**
     * Seed Carton quantities
     */
    protected function seedCartonQuantities($consignmentId): void
    {
        $quantities = [
            ['quantity' => 5, 'uom' => 'Kg', 'label' => '5 Kg Carton', 'weight' => 5, 'order' => 1],
            ['quantity' => 10, 'uom' => 'Kg', 'label' => '10 Kg Carton', 'weight' => 10, 'order' => 2],
            ['quantity' => 15, 'uom' => 'Kg', 'label' => '15 Kg Carton', 'weight' => 15, 'order' => 3],
            ['quantity' => 20, 'uom' => 'Kg', 'label' => '20 Kg Carton', 'weight' => 20, 'order' => 4],
            ['quantity' => 1, 'uom' => 'Units', 'label' => '1 Carton', 'weight' => 0, 'order' => 5],
            ['quantity' => 10, 'uom' => 'Units', 'label' => '10 Cartons', 'weight' => 0, 'order' => 6],
        ];

        $this->insertQuantities($consignmentId, $quantities, 'Carton');
    }

    /**
     * Seed Sack quantities
     */
    protected function seedSackQuantities($consignmentId): void
    {
        $quantities = [
            ['quantity' => 25, 'uom' => 'Kg', 'label' => '25 Kg Sack', 'weight' => 25, 'order' => 1],
            ['quantity' => 50, 'uom' => 'Kg', 'label' => '50 Kg Sack', 'weight' => 50, 'order' => 2],
            ['quantity' => 75, 'uom' => 'Kg', 'label' => '75 Kg Sack', 'weight' => 75, 'order' => 3],
            ['quantity' => 100, 'uom' => 'Kg', 'label' => '100 Kg Sack', 'weight' => 100, 'order' => 4],
            ['quantity' => 1, 'uom' => 'Quintal', 'label' => '1 Quintal Sack (100 Kg)', 'weight' => 100, 'order' => 5],
            ['quantity' => 1, 'uom' => 'Units', 'label' => '1 Sack', 'weight' => 0, 'order' => 6],
        ];

        $this->insertQuantities($consignmentId, $quantities, 'Sack');
    }

    /**
     * Seed Piece quantities
     */
    protected function seedPieceQuantities($consignmentId): void
    {
        $quantities = [
            ['quantity' => 1, 'uom' => 'Units', 'label' => '1 Piece', 'weight' => 0, 'order' => 1],
            ['quantity' => 5, 'uom' => 'Units', 'label' => '5 Pieces', 'weight' => 0, 'order' => 2],
            ['quantity' => 10, 'uom' => 'Units', 'label' => '10 Pieces', 'weight' => 0, 'order' => 3],
            ['quantity' => 25, 'uom' => 'Units', 'label' => '25 Pieces', 'weight' => 0, 'order' => 4],
            ['quantity' => 50, 'uom' => 'Units', 'label' => '50 Pieces', 'weight' => 0, 'order' => 5],
            ['quantity' => 100, 'uom' => 'Units', 'label' => '100 Pieces', 'weight' => 0, 'order' => 6],
        ];

        $this->insertQuantities($consignmentId, $quantities, 'Piece');
    }

    /**
     * Insert quantities for a consignment type
     */
    protected function insertQuantities($consignmentId, $quantities, $typeName): void
    {
        $inserted = 0;

        foreach ($quantities as $qty) {
            // Check if already exists
            $exists = DB::table('consignment_quantities')
                ->where('consignment_id', $consignmentId)
                ->where('quantity', $qty['quantity'])
                ->where('uom', $qty['uom'])
                ->exists();

            if (!$exists) {
                DB::table('consignment_quantities')->insert([
                    'consignment_id' => $consignmentId,
                    'quantity' => $qty['quantity'],
                    'uom' => $qty['uom'],
                    'quantity_label' => $qty['label'],
                    'net_weight' => $qty['weight'],
                    'description' => "Standard {$typeName} quantity",
                    'sort_order' => $qty['order'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $inserted++;
            }
        }

        $this->command->info("  ✓ {$typeName}: {$inserted} quantities added");
    }
}
