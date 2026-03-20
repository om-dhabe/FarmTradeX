<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            [
                'country_name' => 'India',
                'country_code' => 'IN',
                'phone_code' => '+91',
                'currency_name' => 'Indian Rupee',
                'currency_symbol' => '₹',
                'currency_code' => 'INR',
                'active' => true,
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_name' => 'United States',
                'country_code' => 'US',
                'phone_code' => '+1',
                'currency_name' => 'US Dollar',
                'currency_symbol' => '$',
                'currency_code' => 'USD',
                'active' => true,
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_name' => 'United Kingdom',
                'country_code' => 'GB',
                'phone_code' => '+44',
                'currency_name' => 'British Pound',
                'currency_symbol' => '£',
                'currency_code' => 'GBP',
                'active' => true,
                'order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_name' => 'Australia',
                'country_code' => 'AU',
                'phone_code' => '+61',
                'currency_name' => 'Australian Dollar',
                'currency_symbol' => 'A$',
                'currency_code' => 'AUD',
                'active' => true,
                'order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'country_name' => 'Canada',
                'country_code' => 'CA',
                'phone_code' => '+1',
                'currency_name' => 'Canadian Dollar',
                'currency_symbol' => 'C$',
                'currency_code' => 'CAD',
                'active' => true,
                'order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('countries')->insert($countries);

        // Insert major Indian states
        $states = [
            ['country_id' => 1, 'state_name' => 'Maharashtra', 'state_code' => 'MH', 'active' => true, 'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['country_id' => 1, 'state_name' => 'Gujarat', 'state_code' => 'GJ', 'active' => true, 'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['country_id' => 1, 'state_name' => 'Karnataka', 'state_code' => 'KA', 'active' => true, 'order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['country_id' => 1, 'state_name' => 'Tamil Nadu', 'state_code' => 'TN', 'active' => true, 'order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['country_id' => 1, 'state_name' => 'Uttar Pradesh', 'state_code' => 'UP', 'active' => true, 'order' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['country_id' => 1, 'state_name' => 'Rajasthan', 'state_code' => 'RJ', 'active' => true, 'order' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['country_id' => 1, 'state_name' => 'Punjab', 'state_code' => 'PB', 'active' => true, 'order' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['country_id' => 1, 'state_name' => 'Haryana', 'state_code' => 'HR', 'active' => true, 'order' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['country_id' => 1, 'state_name' => 'Madhya Pradesh', 'state_code' => 'MP', 'active' => true, 'order' => 9, 'created_at' => now(), 'updated_at' => now()],
            ['country_id' => 1, 'state_name' => 'West Bengal', 'state_code' => 'WB', 'active' => true, 'order' => 10, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('states')->insert($states);

        // Insert major cities
        $cities = [
            // Maharashtra cities
            ['state_id' => 1, 'city_name' => 'Mumbai', 'pincode' => '400001', 'active' => true, 'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['state_id' => 1, 'city_name' => 'Pune', 'pincode' => '411001', 'active' => true, 'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['state_id' => 1, 'city_name' => 'Nagpur', 'pincode' => '440001', 'active' => true, 'order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['state_id' => 1, 'city_name' => 'Nashik', 'pincode' => '422001', 'active' => true, 'order' => 4, 'created_at' => now(), 'updated_at' => now()],

            // Gujarat cities
            ['state_id' => 2, 'city_name' => 'Ahmedabad', 'pincode' => '380001', 'active' => true, 'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['state_id' => 2, 'city_name' => 'Surat', 'pincode' => '395001', 'active' => true, 'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['state_id' => 2, 'city_name' => 'Vadodara', 'pincode' => '390001', 'active' => true, 'order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['state_id' => 2, 'city_name' => 'Rajkot', 'pincode' => '360001', 'active' => true, 'order' => 4, 'created_at' => now(), 'updated_at' => now()],

            // Karnataka cities
            ['state_id' => 3, 'city_name' => 'Bengaluru', 'pincode' => '560001', 'active' => true, 'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['state_id' => 3, 'city_name' => 'Mysuru', 'pincode' => '570001', 'active' => true, 'order' => 2, 'created_at' => now(), 'updated_at' => now()],

            // Tamil Nadu cities
            ['state_id' => 4, 'city_name' => 'Chennai', 'pincode' => '600001', 'active' => true, 'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['state_id' => 4, 'city_name' => 'Coimbatore', 'pincode' => '641001', 'active' => true, 'order' => 2, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('cities')->insert($cities);
    }
}
