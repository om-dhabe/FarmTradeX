<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Consignment;
use App\Models\ConsignmentQuantity;

class ConsignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Transport-focused Consignment Load Types for Agricultural Trading
        $consignments = [
            [
                'consignment_name' => 'Heavy Commercial Vehicle (HCV)',
                'consignment_code' => 'HCV',
                'description' => 'Heavy trucks for bulk transportation (16-25 MT capacity)',
                'icon' => 'bi bi-truck',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'consignment_name' => 'Light Commercial Vehicle (LCV)',
                'consignment_code' => 'LCV',
                'description' => 'Light trucks for medium loads (2-8 MT capacity)',
                'icon' => 'bi bi-truck-front',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'consignment_name' => 'Mini Truck',
                'consignment_code' => 'MINI',
                'description' => 'Small trucks for local delivery (0.5-2 MT capacity)',
                'icon' => 'bi bi-truck-flatbed',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'consignment_name' => 'Container (20ft)',
                'consignment_code' => 'CONT20',
                'description' => '20 feet container for export/import (~18-20 MT)',
                'icon' => 'bi bi-box-seam',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'consignment_name' => 'Container (40ft)',
                'consignment_code' => 'CONT40',
                'description' => '40 feet container for export/import (~24-28 MT)',
                'icon' => 'bi bi-boxes',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'consignment_name' => 'Tanker Truck',
                'consignment_code' => 'TANKER',
                'description' => 'Tanker truck for liquid commodities (oils, juices)',
                'icon' => 'bi bi-droplet',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'consignment_name' => 'Tractor Trolley',
                'consignment_code' => 'TRACTOR',
                'description' => 'Tractor with trolley for farm-to-mandi transport',
                'icon' => 'bi bi-truck-front-fill',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'consignment_name' => 'Railway Wagon',
                'consignment_code' => 'RAIL',
                'description' => 'Railway wagon for bulk interstate transport',
                'icon' => 'bi bi-train-front',
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'consignment_name' => 'Bulk Carrier Ship',
                'consignment_code' => 'SHIP',
                'description' => 'Ship cargo for export/import via sea route',
                'icon' => 'bi bi-water',
                'sort_order' => 9,
                'is_active' => true,
            ],
            [
                'consignment_name' => 'Pickup Van',
                'consignment_code' => 'PICKUP',
                'description' => 'Pickup van for small/sample deliveries',
                'icon' => 'bi bi-minecart',
                'sort_order' => 10,
                'is_active' => true,
            ],
        ];

        foreach ($consignments as $consignmentData) {
            // Create or update consignment
            Consignment::updateOrCreate(
                ['consignment_code' => $consignmentData['consignment_code']],
                $consignmentData
            );
        }
    }
}
