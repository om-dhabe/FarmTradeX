<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Starting database seeding...');

        // Run seeders in proper order
        $this->call([
            // Master Data
            CountrySeeder::class,
            AdminUserSeeder::class,
            LegacyDataMigrationSeeder::class, // Migrate master data from legacy DB

            // Product Related
            UomSeeder::class,
            ConsignmentSeeder::class,
            ConsignmentQuantitySeeder::class,

            // Users & Traders
            TraderSeeder::class,

            // Products & Inventory
            ProductSeeder::class,

            // Orders & Transactions
            OrderSeeder::class,
            PaymentReceiptSeeder::class,
        ]);

        $this->command->info('Database seeding completed successfully!');
    }
}
