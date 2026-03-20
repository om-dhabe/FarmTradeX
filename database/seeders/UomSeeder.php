<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UnitOfMeasure;
use App\Models\AdminUser;

class UomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = AdminUser::first();
        $adminId = $adminUser ? $adminUser->id : null;

        $units = [
            // Weight Units - Base: Kilogram
            [
                'unit_name' => 'Kilogram',
                'unit_symbol' => 'kg',
                'unit_type' => UnitOfMeasure::TYPE_WEIGHT,
                'conversion_factor' => 1.0,
                'base_unit_id' => null,
                'active' => true,
                'order' => 1,
            ],
            [
                'unit_name' => 'Gram',
                'unit_symbol' => 'g',
                'unit_type' => UnitOfMeasure::TYPE_WEIGHT,
                'conversion_factor' => 0.001,
                'base_unit_id' => null, // Will be set after creating Kilogram
                'active' => true,
                'order' => 2,
            ],
            [
                'unit_name' => 'Metric Ton',
                'unit_symbol' => 'MT',
                'unit_type' => UnitOfMeasure::TYPE_WEIGHT,
                'conversion_factor' => 1000.0,
                'base_unit_id' => null, // Will be set after creating Kilogram
                'active' => true,
                'order' => 3,
            ],
            [
                'unit_name' => 'Quintal',
                'unit_symbol' => 'Qtl',
                'unit_type' => UnitOfMeasure::TYPE_WEIGHT,
                'conversion_factor' => 100.0,
                'base_unit_id' => null, // Will be set after creating Kilogram
                'active' => true,
                'order' => 4,
            ],
            [
                'unit_name' => 'Ton',
                'unit_symbol' => 'T',
                'unit_type' => UnitOfMeasure::TYPE_WEIGHT,
                'conversion_factor' => 1000.0,
                'base_unit_id' => null, // Will be set after creating Kilogram
                'active' => true,
                'order' => 5,
            ],
            [
                'unit_name' => 'Milligram',
                'unit_symbol' => 'mg',
                'unit_type' => UnitOfMeasure::TYPE_WEIGHT,
                'conversion_factor' => 0.000001,
                'base_unit_id' => null, // Will be set after creating Kilogram
                'active' => true,
                'order' => 6,
            ],

            // Volume Units - Base: Liter
            [
                'unit_name' => 'Liter',
                'unit_symbol' => 'L',
                'unit_type' => UnitOfMeasure::TYPE_VOLUME,
                'conversion_factor' => 1.0,
                'base_unit_id' => null,
                'active' => true,
                'order' => 10,
            ],
            [
                'unit_name' => 'Milliliter',
                'unit_symbol' => 'mL',
                'unit_type' => UnitOfMeasure::TYPE_VOLUME,
                'conversion_factor' => 0.001,
                'base_unit_id' => null, // Will be set after creating Liter
                'active' => true,
                'order' => 11,
            ],
            [
                'unit_name' => 'Kiloliter',
                'unit_symbol' => 'kL',
                'unit_type' => UnitOfMeasure::TYPE_VOLUME,
                'conversion_factor' => 1000.0,
                'base_unit_id' => null, // Will be set after creating Liter
                'active' => true,
                'order' => 12,
            ],

            // Count/Piece Units
            [
                'unit_name' => 'Piece',
                'unit_symbol' => 'Pcs',
                'unit_type' => UnitOfMeasure::TYPE_COUNT,
                'conversion_factor' => 1.0,
                'base_unit_id' => null,
                'active' => true,
                'order' => 20,
            ],
            [
                'unit_name' => 'Dozen',
                'unit_symbol' => 'Dzn',
                'unit_type' => UnitOfMeasure::TYPE_COUNT,
                'conversion_factor' => 12.0,
                'base_unit_id' => null, // Will be set after creating Piece
                'active' => true,
                'order' => 21,
            ],
            [
                'unit_name' => 'Box',
                'unit_symbol' => 'Box',
                'unit_type' => UnitOfMeasure::TYPE_COUNT,
                'conversion_factor' => 1.0,
                'base_unit_id' => null,
                'active' => true,
                'order' => 22,
            ],
            [
                'unit_name' => 'Bag',
                'unit_symbol' => 'Bag',
                'unit_type' => UnitOfMeasure::TYPE_COUNT,
                'conversion_factor' => 1.0,
                'base_unit_id' => null,
                'active' => true,
                'order' => 23,
            ],
            [
                'unit_name' => 'Carton',
                'unit_symbol' => 'Ctn',
                'unit_type' => UnitOfMeasure::TYPE_COUNT,
                'conversion_factor' => 1.0,
                'base_unit_id' => null,
                'active' => true,
                'order' => 24,
            ],
            [
                'unit_name' => 'Bundle',
                'unit_symbol' => 'Bdl',
                'unit_type' => UnitOfMeasure::TYPE_COUNT,
                'conversion_factor' => 1.0,
                'base_unit_id' => null,
                'active' => true,
                'order' => 25,
            ],

            // Length Units - Base: Meter
            [
                'unit_name' => 'Meter',
                'unit_symbol' => 'm',
                'unit_type' => UnitOfMeasure::TYPE_LENGTH,
                'conversion_factor' => 1.0,
                'base_unit_id' => null,
                'active' => true,
                'order' => 30,
            ],
            [
                'unit_name' => 'Centimeter',
                'unit_symbol' => 'cm',
                'unit_type' => UnitOfMeasure::TYPE_LENGTH,
                'conversion_factor' => 0.01,
                'base_unit_id' => null, // Will be set after creating Meter
                'active' => true,
                'order' => 31,
            ],
            [
                'unit_name' => 'Kilometer',
                'unit_symbol' => 'km',
                'unit_type' => UnitOfMeasure::TYPE_LENGTH,
                'conversion_factor' => 1000.0,
                'base_unit_id' => null, // Will be set after creating Meter
                'active' => true,
                'order' => 32,
            ],

            // Area Units - Base: Square Meter
            [
                'unit_name' => 'Square Meter',
                'unit_symbol' => 'm²',
                'unit_type' => UnitOfMeasure::TYPE_AREA,
                'conversion_factor' => 1.0,
                'base_unit_id' => null,
                'active' => true,
                'order' => 40,
            ],
            [
                'unit_name' => 'Hectare',
                'unit_symbol' => 'ha',
                'unit_type' => UnitOfMeasure::TYPE_AREA,
                'conversion_factor' => 10000.0,
                'base_unit_id' => null, // Will be set after creating Square Meter
                'active' => true,
                'order' => 41,
            ],
            [
                'unit_name' => 'Acre',
                'unit_symbol' => 'ac',
                'unit_type' => UnitOfMeasure::TYPE_AREA,
                'conversion_factor' => 4046.86,
                'base_unit_id' => null, // Will be set after creating Square Meter
                'active' => true,
                'order' => 42,
            ],
        ];

        // Create units and set up base unit relationships
        $createdUnits = [];

        foreach ($units as $unitData) {
            $unit = UnitOfMeasure::create(array_merge($unitData, [
                'created_by' => $adminId,
                'updated_by' => $adminId,
            ]));

            $createdUnits[$unit->unit_symbol] = $unit;
        }

        // Update base_unit_id for derived units
        $derivedUnits = [
            // Weight
            'g' => 'kg',
            'MT' => 'kg',
            'Qtl' => 'kg',
            'T' => 'kg',
            'mg' => 'kg',
            // Volume
            'mL' => 'L',
            'kL' => 'L',
            // Count
            'Dzn' => 'Pcs',
            // Length
            'cm' => 'm',
            'km' => 'm',
            // Area
            'ha' => 'm²',
            'ac' => 'm²',
        ];

        foreach ($derivedUnits as $derivedSymbol => $baseSymbol) {
            if (isset($createdUnits[$derivedSymbol]) && isset($createdUnits[$baseSymbol])) {
                $createdUnits[$derivedSymbol]->update([
                    'base_unit_id' => $createdUnits[$baseSymbol]->id,
                ]);
            }
        }

        $this->command->info('Units of Measure seeded successfully! Total: ' . count($units));
    }
}
