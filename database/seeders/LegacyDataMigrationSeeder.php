<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class LegacyDataMigrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Migrates master data from legacy farmtradex_v1 database:
     * - Categories
     * - Sub Categories
     * - Parameters
     * - Unit of Measures (UOM)
     * - Consignments (if exists)
     */
    public function run(): void
    {
        $this->command->info('Starting legacy data migration from farmtradex_v1...');

        // Migrate Categories and Sub Categories in a single transaction
        DB::transaction(function () {
            $this->migrateCategories();
            $this->migrateSubCategories();
        });

        // Migrate Parameters
        $this->migrateParameters();

        // Migrate Unit of Measures
        $this->migrateUnitOfMeasures();

        // Migrate Consignments and their quantities in a single transaction
        DB::transaction(function () {
            $this->migrateConsignments();
            $this->migrateConsignmentQuantities();
        });

        $this->command->info('Legacy data migration completed successfully!');
    }

    /**
     * Migrate categories from legacy database
     */
    protected function migrateCategories(): void
    {
        $this->command->info('Migrating categories...');

        try {
            $legacyCategories = DB::connection('legacy')
                ->table('categories')
                ->whereNull('deleted_at')
                ->orderBy('order')
                ->get();

            if ($legacyCategories->isEmpty()) {
                $this->command->warn('No categories found in legacy database.');
                return;
            }

            $migrated = 0;
            foreach ($legacyCategories as $category) {
                // Check if category already exists
                $exists = DB::table('categories')
                    ->where('category_slug', $category->category_slug)
                    ->exists();

                if ($exists) {
                    $this->command->line("  - Category '{$category->category_name}' already exists, skipping...");
                    continue;
                }

                // Handle foreign key constraints - check if admin users exist
                $createdBy = 1; // Default to admin ID 1
                if ($category->created_by && DB::table('admin_users')->where('id', $category->created_by)->exists()) {
                    $createdBy = $category->created_by;
                }

                $updatedBy = null;
                if ($category->updated_by && $category->updated_by > 0 && DB::table('admin_users')->where('id', $category->updated_by)->exists()) {
                    $updatedBy = $category->updated_by;
                }

                DB::table('categories')->insert([
                    'category_name' => $category->category_name,
                    'category_slug' => $category->category_slug,
                    'description' => $category->description ?? '',
                    'image' => $category->image ?? '',
                    'active' => true, // Legacy doesn't have active field, default to true
                    'order' => $category->order,
                    'created_by' => $createdBy,
                    'updated_by' => $updatedBy,
                    'created_at' => $category->created_at ?? now(),
                    'updated_at' => $category->updated_at ?? now(),
                ]);

                $migrated++;
                $this->command->line("  ✓ Migrated: {$category->category_name}");
            }

            $this->command->info("Categories migrated: {$migrated}/{$legacyCategories->count()}");

        } catch (\Exception $e) {
            $this->command->error("Error migrating categories: " . $e->getMessage());
        }
    }

    /**
     * Migrate sub categories from legacy database
     */
    protected function migrateSubCategories(): void
    {
        $this->command->info('Migrating sub categories...');

        try {
            // Check if table exists in legacy
            $tableExists = DB::connection('legacy')
                ->select("SHOW TABLES LIKE 'sub_categories'");

            if (empty($tableExists)) {
                $this->command->warn('sub_categories table not found in legacy database.');
                return;
            }

            // Check column structure
            $columns = DB::connection('legacy')->getSchemaBuilder()->getColumnListing('sub_categories');
            $hasDeletedAt = in_array('deleted_at', $columns);
            $hasOrder = in_array('order', $columns) || in_array('sort_order', $columns);

            $query = DB::connection('legacy')
                ->table('sub_categories')
                ->orderBy('category_id');

            // Only add order by if column exists
            if ($hasOrder) {
                $orderColumn = in_array('sort_order', $columns) ? 'sort_order' : 'order';
                $query->orderBy($orderColumn);
            }

            if ($hasDeletedAt) {
                $query->whereNull('deleted_at');
            }

            $legacySubCategories = $query->get();

            if ($legacySubCategories->isEmpty()) {
                $this->command->warn('No sub categories found in legacy database.');
                return;
            }

            $migrated = 0;
            foreach ($legacySubCategories as $subCategory) {
                // Get the legacy category first to find its slug
                $legacyCategory = DB::connection('legacy')
                    ->table('categories')
                    ->where('id', $subCategory->category_id)
                    ->first();

                if (!$legacyCategory) {
                    $this->command->warn("  - Legacy category ID {$subCategory->category_id} not found for sub category '{$subCategory->sub_category_name}', skipping...");
                    continue;
                }

                // Map legacy category to new category by category_slug
                $categoryId = DB::table('categories')
                    ->where('category_slug', $legacyCategory->category_slug)
                    ->value('id');

                if (!$categoryId) {
                    $this->command->warn("  - New category with slug '{$legacyCategory->category_slug}' not found for sub category '{$subCategory->sub_category_name}', skipping...");
                    continue;
                }

                // Check if sub category already exists
                $exists = DB::table('sub_categories')
                    ->where('sub_category_slug', $subCategory->sub_category_slug)
                    ->exists();

                if ($exists) {
                    $this->command->line("  - Sub category '{$subCategory->sub_category_name}' already exists, skipping...");
                    continue;
                }

                // Get the order value from the appropriate column
                $orderValue = isset($subCategory->sort_order) ? $subCategory->sort_order : (isset($subCategory->order) ? $subCategory->order : 0);

                // Handle foreign key constraints
                $createdBy = 1;
                if ($subCategory->created_by && DB::table('admin_users')->where('id', $subCategory->created_by)->exists()) {
                    $createdBy = $subCategory->created_by;
                }

                $updatedBy = null;
                if ($subCategory->updated_by && $subCategory->updated_by > 0 && DB::table('admin_users')->where('id', $subCategory->updated_by)->exists()) {
                    $updatedBy = $subCategory->updated_by;
                }

                DB::table('sub_categories')->insert([
                    'category_id' => $categoryId,
                    'sub_category_name' => $subCategory->sub_category_name,
                    'sub_category_slug' => $subCategory->sub_category_slug,
                    'description' => $subCategory->description ?? '',
                    'image' => $subCategory->image ?? '',
                    'active' => true,
                    'order' => $orderValue,
                    // Note: our_margin moved to products table in new schema
                    'created_by' => $createdBy,
                    'updated_by' => $updatedBy,
                    'created_at' => $subCategory->created_at ?? now(),
                    'updated_at' => $subCategory->updated_at ?? now(),
                ]);

                $migrated++;
                $this->command->line("  ✓ Migrated: {$subCategory->sub_category_name}");
            }

            $this->command->info("Sub categories migrated: {$migrated}/{$legacySubCategories->count()}");

        } catch (\Exception $e) {
            $this->command->error("Error migrating sub categories: " . $e->getMessage());
        }
    }

    /**
     * Migrate parameters from legacy database
     */
    protected function migrateParameters(): void
    {
        $this->command->info('Migrating parameters...');

        try {
            // Check if table exists in legacy
            $tableExists = DB::connection('legacy')
                ->select("SHOW TABLES LIKE 'parameters'");

            if (empty($tableExists)) {
                $this->command->warn('parameters table not found in legacy database.');
                return;
            }

            // Check column structure
            $columns = DB::connection('legacy')->getSchemaBuilder()->getColumnListing('parameters');
            $hasDeletedAt = in_array('deleted_at', $columns);
            $hasOrder = in_array('order', $columns) || in_array('sort_order', $columns);

            $query = DB::connection('legacy')->table('parameters');

            // Only add order by if column exists
            if ($hasOrder) {
                $orderColumn = in_array('sort_order', $columns) ? 'sort_order' : 'order';
                $query->orderBy($orderColumn);
            }

            if ($hasDeletedAt) {
                $query->whereNull('deleted_at');
            }

            $legacyParameters = $query->get();

            if ($legacyParameters->isEmpty()) {
                $this->command->warn('No parameters found in legacy database.');
                return;
            }

            $migrated = 0;
            foreach ($legacyParameters as $parameter) {
                // Check if parameter already exists
                $exists = DB::table('parameters')
                    ->where('parameter_name', $parameter->parameter_name)
                    ->exists();

                if ($exists) {
                    $this->command->line("  - Parameter '{$parameter->parameter_name}' already exists, skipping...");
                    continue;
                }

                // Get the order value
                $orderValue = isset($parameter->sort_order) ? $parameter->sort_order : (isset($parameter->order) ? $parameter->order : 0);

                // Handle foreign keys
                $createdBy = 1;
                if ($parameter->created_by && $parameter->created_by > 0 && DB::table('admin_users')->where('id', $parameter->created_by)->exists()) {
                    $createdBy = $parameter->created_by;
                }

                $updatedBy = null;
                if ($parameter->updated_by && $parameter->updated_by > 0 && DB::table('admin_users')->where('id', $parameter->updated_by)->exists()) {
                    $updatedBy = $parameter->updated_by;
                }

                DB::table('parameters')->insert([
                    'parameter_name' => $parameter->parameter_name,
                    'parameter_slug' => $parameter->parameter_code ?? Str::slug($parameter->parameter_name),
                    'description' => $parameter->description ?? '',
                    'data_type' => 'text', // Default data type
                    'is_required' => false,
                    'active' => true,
                    'order' => $orderValue,
                    'created_by' => $createdBy,
                    'updated_by' => $updatedBy,
                    'created_at' => $parameter->created_at ?? now(),
                    'updated_at' => $parameter->updated_at ?? now(),
                ]);

                $migrated++;
                $this->command->line("  ✓ Migrated: {$parameter->parameter_name}");
            }

            $this->command->info("Parameters migrated: {$migrated}/{$legacyParameters->count()}");

        } catch (\Exception $e) {
            $this->command->error("Error migrating parameters: " . $e->getMessage());
        }
    }

    /**
     * Migrate unit of measures from legacy database
     */
    protected function migrateUnitOfMeasures(): void
    {
        $this->command->info('Migrating unit of measures...');

        try {
            // Check if table exists in legacy
            $tableExists = DB::connection('legacy')
                ->select("SHOW TABLES LIKE 'unit_of_measures'");

            if (empty($tableExists)) {
                $this->command->warn('unit_of_measures table not found in legacy database.');
                return;
            }

            // Check if 'order' or 'sort_order' column exists
            $columns = DB::connection('legacy')->getSchemaBuilder()->getColumnListing('unit_of_measures');
            $orderColumn = in_array('sort_order', $columns) ? 'sort_order' : 'order';
            $hasDeletedAt = in_array('deleted_at', $columns);

            $query = DB::connection('legacy')
                ->table('unit_of_measures')
                ->orderBy($orderColumn);

            if ($hasDeletedAt) {
                $query->whereNull('deleted_at');
            }

            $legacyUoms = $query->get();

            if ($legacyUoms->isEmpty()) {
                $this->command->warn('No unit of measures found in legacy database.');
                return;
            }

            $migrated = 0;
            foreach ($legacyUoms as $uom) {
                // Check if UOM already exists
                $exists = DB::table('unit_of_measures')
                    ->where('unit_name', $uom->unit_name)
                    ->exists();

                if ($exists) {
                    $this->command->line("  - UOM '{$uom->unit_name}' already exists, skipping...");
                    continue;
                }

                DB::table('unit_of_measures')->insert([
                    'unit_name' => $uom->unit_name,
                    'unit_code' => $uom->unit_code ?? Str::slug($uom->unit_name),
                    'description' => $uom->description ?? '',
                    'active' => true,
                    'order' => $uom->order ?? 0,
                    'created_by' => $uom->created_by ?? 1,
                    'updated_by' => $uom->updated_by ?? null,
                    'created_at' => $uom->created_at ?? now(),
                    'updated_at' => $uom->updated_at ?? now(),
                ]);

                $migrated++;
                $this->command->line("  ✓ Migrated: {$uom->unit_name}");
            }

            $this->command->info("Unit of measures migrated: {$migrated}/{$legacyUoms->count()}");

        } catch (\Exception $e) {
            $this->command->error("Error migrating unit of measures: " . $e->getMessage());
        }
    }

    /**
     * Migrate consignments from legacy database (if exists)
     */
    protected function migrateConsignments(): void
    {
        $this->command->info('Checking for consignments data...');

        try {
            // Check if table exists in legacy
            $tableExists = DB::connection('legacy')
                ->select("SHOW TABLES LIKE 'consignments'");

            if (empty($tableExists)) {
                $this->command->warn('consignments table not found in legacy database. Skipping...');
                return;
            }

            // Check column structure
            $columns = DB::connection('legacy')->getSchemaBuilder()->getColumnListing('consignments');
            $hasDeletedAt = in_array('deleted_at', $columns);
            $hasOrder = in_array('order', $columns) || in_array('sort_order', $columns);

            $query = DB::connection('legacy')->table('consignments');

            // Only add order by if column exists
            if ($hasOrder) {
                $orderColumn = in_array('sort_order', $columns) ? 'sort_order' : 'order';
                $query->orderBy($orderColumn);
            }

            if ($hasDeletedAt) {
                $query->whereNull('deleted_at');
            }

            $legacyConsignments = $query->get();

            if ($legacyConsignments->isEmpty()) {
                $this->command->warn('No consignments found in legacy database.');
                return;
            }

            $migrated = 0;
            foreach ($legacyConsignments as $consignment) {
                // Legacy table has 'name' column, not 'consignment_name'
                $consignmentName = $consignment->name ?? $consignment->consignment_name ?? 'Unknown';
                $consignmentCode = Str::slug($consignmentName);

                // Check if consignment already exists
                $exists = DB::table('consignments')
                    ->where('consignment_code', $consignmentCode)
                    ->exists();

                if ($exists) {
                    $this->command->line("  - Consignment '{$consignmentName}' already exists, skipping...");
                    continue;
                }

                // Get order value if exists
                $sortOrder = isset($consignment->sort_order) ? $consignment->sort_order : (isset($consignment->order) ? $consignment->order : 0);

                DB::table('consignments')->insert([
                    'consignment_name' => $consignmentName,
                    'consignment_code' => $consignmentCode,
                    'description' => $consignment->description ?? '',
                    'icon' => $consignment->icon ?? null,
                    'sort_order' => $sortOrder,
                    'is_active' => true,
                    'created_at' => $consignment->created_at ?? now(),
                    'updated_at' => $consignment->updated_at ?? now(),
                ]);

                $migrated++;
                $this->command->line("  ✓ Migrated: {$consignmentName}");
            }

            $this->command->info("Consignments migrated: {$migrated}/{$legacyConsignments->count()}");

        } catch (\Exception $e) {
            $this->command->error("Error migrating consignments: " . $e->getMessage());
        }
    }

    /**
     * Migrate consignment quantities from legacy database (if exists)
     */
    protected function migrateConsignmentQuantities(): void
    {
        $this->command->info('Checking for consignment quantities data...');

        try {
            // Check if table exists in legacy
            $tableExists = DB::connection('legacy')
                ->select("SHOW TABLES LIKE 'consignment_quantities'");

            if (empty($tableExists)) {
                $this->command->warn('consignment_quantities table not found in legacy database. Skipping...');
                return;
            }

            // Check column structure
            $columns = DB::connection('legacy')->getSchemaBuilder()->getColumnListing('consignment_quantities');
            $hasDeletedAt = in_array('deleted_at', $columns);
            $hasOrder = in_array('order', $columns) || in_array('sort_order', $columns);

            $query = DB::connection('legacy')->table('consignment_quantities');

            // Only add order by if column exists
            if ($hasOrder) {
                $orderColumn = in_array('sort_order', $columns) ? 'sort_order' : 'order';
                $query->orderBy('consignment_id')->orderBy($orderColumn);
            } else {
                $query->orderBy('consignment_id');
            }

            if ($hasDeletedAt) {
                $query->whereNull('deleted_at');
            }

            $legacyQuantities = $query->get();

            if ($legacyQuantities->isEmpty()) {
                $this->command->warn('No consignment quantities found in legacy database.');
                return;
            }

            $migrated = 0;
            $skipped = 0;

            foreach ($legacyQuantities as $quantity) {
                // Map legacy consignment_id to new consignment_id
                $legacyConsignment = DB::connection('legacy')
                    ->table('consignments')
                    ->where('id', $quantity->consignment_id)
                    ->first();

                if (!$legacyConsignment) {
                    $this->command->warn("  - Legacy consignment ID {$quantity->consignment_id} not found, skipping quantity...");
                    $skipped++;
                    continue;
                }

                // Find the corresponding new consignment by name/code
                $consignmentName = $legacyConsignment->name ?? $legacyConsignment->consignment_name ?? null;
                if (!$consignmentName) {
                    $this->command->warn("  - Legacy consignment ID {$quantity->consignment_id} has no name, skipping quantity...");
                    $skipped++;
                    continue;
                }

                $newConsignment = DB::table('consignments')
                    ->where('consignment_code', Str::slug($consignmentName))
                    ->first();

                if (!$newConsignment) {
                    $this->command->warn("  - New consignment not found for '{$consignmentName}', skipping quantity...");
                    $skipped++;
                    continue;
                }

                // Check if this quantity already exists for this consignment
                $exists = DB::table('consignment_quantities')
                    ->where('consignment_id', $newConsignment->id)
                    ->where('quantity', $quantity->quantity)
                    ->where('uom', $quantity->uom ?? 'kg')
                    ->exists();

                if ($exists) {
                    $existingUom = $quantity->uom ?? 'kg';
                    $this->command->line("  - Quantity {$quantity->quantity} {$existingUom} for '{$consignmentName}' already exists, skipping...");
                    $skipped++;
                    continue;
                }

                // Get order value if exists
                $sortOrder = isset($quantity->sort_order) ? $quantity->sort_order : (isset($quantity->order) ? $quantity->order : 0);

                // Determine UOM (unit of measure)
                $uom = $quantity->uom ?? 'kg';

                // Calculate net weight if not present
                $netWeight = $quantity->net_weight ?? $quantity->quantity;

                // Create quantity label
                $quantityLabel = $quantity->quantity_label ?? ($quantity->quantity . ' ' . ucfirst($uom));

                DB::table('consignment_quantities')->insert([
                    'consignment_id' => $newConsignment->id,
                    'quantity' => $quantity->quantity,
                    'uom' => $uom,
                    'quantity_label' => $quantityLabel,
                    'net_weight' => $netWeight,
                    'sort_order' => $sortOrder,
                    'is_active' => $quantity->is_active ?? true,
                    'created_at' => $quantity->created_at ?? now(),
                    'updated_at' => $quantity->updated_at ?? now(),
                ]);

                $migrated++;
                $this->command->line("  ✓ Migrated: {$consignmentName} - {$quantityLabel}");
            }

            $this->command->info("Consignment quantities migrated: {$migrated}, skipped: {$skipped}, total: {$legacyQuantities->count()}");

        } catch (\Exception $e) {
            $this->command->error("Error migrating consignment quantities: " . $e->getMessage());
            $this->command->error("Stack trace: " . $e->getTraceAsString());
        }
    }
}
