<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PackageType;
use Illuminate\Support\Str;

class PackageTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packageTypes = [
            // Drums & Barrels
            ['package_name' => '205 LTR HDPE Open Top Drum (45 Gallons)', 'order' => 1],
            ['package_name' => '205 LTR Metal Barrel (45 Gallons)', 'order' => 2],
            ['package_name' => '205 LTR Steel Open Top Drum (45 Gallons)', 'order' => 3],
            ['package_name' => 'Aluminium Barrel', 'order' => 4],
            ['package_name' => 'HDPE Barrel', 'order' => 5],
            ['package_name' => 'Metal Barrel', 'order' => 6],
            ['package_name' => 'Wooden Barrel', 'order' => 7],
            ['package_name' => 'Plastic Drum', 'order' => 8],

            // Bags
            ['package_name' => 'BOPP Woven Bag', 'order' => 10],
            ['package_name' => 'HDPE Transparent Bag', 'order' => 11],
            ['package_name' => 'HDPE Woven Bag', 'order' => 12],
            ['package_name' => 'Jute Woven Bag (Bardan)', 'order' => 13],
            ['package_name' => 'Leno Bag (Onion/Potato/Garlic)', 'order' => 14],
            ['package_name' => 'Mesh Bag', 'order' => 15],
            ['package_name' => 'Paper Bag', 'order' => 16],
            ['package_name' => 'Hassin Sack', 'order' => 17],

            // Bottles & Jars
            ['package_name' => 'Clear PET Bottle', 'order' => 20],
            ['package_name' => 'Glass Bottle', 'order' => 21],
            ['package_name' => 'HDPE Bottle', 'order' => 22],
            ['package_name' => 'Plastic Jar', 'order' => 23],

            // Buckets & Cans
            ['package_name' => 'HDPE Bucket', 'order' => 30],
            ['package_name' => 'HDPE Can', 'order' => 31],
            ['package_name' => 'Metal Bucket', 'order' => 32],
            ['package_name' => 'Plastic Bucket', 'order' => 33],
            ['package_name' => 'Plastic Cans', 'order' => 34],
            ['package_name' => 'Plastic Gallon', 'order' => 35],

            // Capsules & Tins
            ['package_name' => 'HDPE Capsule', 'order' => 40],
            ['package_name' => 'Metal Capsule', 'order' => 41],
            ['package_name' => 'Tin', 'order' => 42],
            ['package_name' => 'Second Use Tin', 'order' => 43],
            ['package_name' => 'Metal Tin Box', 'order' => 44],

            // Boxes & Cartons
            ['package_name' => 'Aluminium Foil Box', 'order' => 50],
            ['package_name' => 'Paper Corrugated Carton', 'order' => 51],
            ['package_name' => 'Wooden Box', 'order' => 52],

            // Crates & Baskets
            ['package_name' => 'Plastic Crate', 'order' => 60],
            ['package_name' => 'Bamboo Basket (Butty)', 'order' => 61],

            // Cloth & Bales
            ['package_name' => 'HDPE Woven Cloth Bale', 'order' => 70],
            ['package_name' => 'Hessin Cloth Bale', 'order' => 71],

            // Foils & Films
            ['package_name' => 'Aluminium Laminated Foil', 'order' => 80],
            ['package_name' => 'HDPE Laminated Paper', 'order' => 81],
            ['package_name' => 'PVC Sachet', 'order' => 82],

            // Bio-degradable
            ['package_name' => 'Bio Degradable Packing', 'order' => 90],

            // Tankers
            ['package_name' => 'Lorry Mounted Tanker', 'order' => 100],

            // Loose
            ['package_name' => 'Loose (No Packaging)', 'order' => 999],
        ];

        foreach ($packageTypes as $packageType) {
            $slug = Str::slug($packageType['package_name']);
            
            PackageType::updateOrCreate(
                ['package_slug' => $slug],
                [
                    'package_name' => $packageType['package_name'],
                    'package_slug' => $slug,
                    'description' => null,
                    'order' => $packageType['order'],
                    'active' => true,
                ]
            );
        }
    }
}
