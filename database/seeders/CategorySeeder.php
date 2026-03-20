<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Uses updateOrCreate to safely add or update categories and subcategories.
     * This allows the seeder to be run multiple times without duplicate entry errors.
     */
    public function run(): void
    {
        DB::beginTransaction();

        try {
            $categoriesCreated = 0;
            $categoriesUpdated = 0;
            $subCategoriesCreated = 0;
            $subCategoriesUpdated = 0;

            $categories = [
                [
                    'category_name' => 'Grains & Cereals',
                    'category_slug' => 'grains-cereals',
                    'description' => 'Rice, Wheat, Maize, Millets and other grain products',
                    'active' => true,
                    'order' => 1,
                ],
                [
                    'category_name' => 'Pulses & Legumes',
                    'category_slug' => 'pulses-legumes',
                    'description' => 'Dal, Lentils, Chickpeas, Kidney beans and other pulse varieties',
                    'active' => true,
                    'order' => 2,
                ],
                [
                    'category_name' => 'Oilseeds',
                    'category_slug' => 'oilseeds',
                    'description' => 'Soybean, Sunflower, Groundnut, Mustard and other oil-bearing seeds',
                    'active' => true,
                    'order' => 3,
                ],
                [
                    'category_name' => 'Spices & Condiments',
                    'category_slug' => 'spices-condiments',
                    'description' => 'Turmeric, Coriander, Chili, Pepper and other spice varieties',
                    'active' => true,
                    'order' => 4,
                ],
                [
                    'category_name' => 'Cash Crops',
                    'category_slug' => 'cash-crops',
                    'description' => 'Cotton, Sugarcane, Tobacco and other commercial crops',
                    'active' => true,
                    'order' => 5,
                ],
                [
                    'category_name' => 'Fruits & Vegetables',
                    'category_slug' => 'fruits-vegetables',
                    'description' => 'Fresh and processed fruits and vegetables',
                    'active' => true,
                    'order' => 6,
                ],
            ];

            // Create/Update categories and store their IDs for subcategory mapping
            $categoryIds = [];
            foreach ($categories as $categoryData) {
                $category = Category::updateOrCreate(
                    ['category_slug' => $categoryData['category_slug']], // Match by slug
                    array_merge($categoryData, [
                        'created_by' => $categoryData['created_by'] ?? 1,
                        'updated_by' => 1,
                    ])
                );
                
                $categoryIds[$categoryData['category_slug']] = $category->id;
                
                if ($category->wasRecentlyCreated) {
                    $categoriesCreated++;
                } else {
                    $categoriesUpdated++;
                }
            }

            // Define subcategories with category slug reference (not hardcoded IDs)
            $subCategories = [
                // Grains & Cereals subcategories
                ['category_slug' => 'grains-cereals', 'sub_category_name' => 'Rice', 'sub_category_slug' => 'rice', 'description' => 'Basmati, Non-Basmati, Brown Rice varieties', 'active' => true, 'order' => 1],
                ['category_slug' => 'grains-cereals', 'sub_category_name' => 'Wheat', 'sub_category_slug' => 'wheat', 'description' => 'Durum wheat, Hard wheat, Soft wheat varieties', 'active' => true, 'order' => 2],
                ['category_slug' => 'grains-cereals', 'sub_category_name' => 'Maize', 'sub_category_slug' => 'maize', 'description' => 'Yellow corn, White corn, Sweet corn varieties', 'active' => true, 'order' => 3],
                ['category_slug' => 'grains-cereals', 'sub_category_name' => 'Millets', 'sub_category_slug' => 'millets', 'description' => 'Bajra, Jowar, Ragi and other millet varieties', 'active' => true, 'order' => 4],

                // Pulses & Legumes subcategories
                ['category_slug' => 'pulses-legumes', 'sub_category_name' => 'Tur Dal', 'sub_category_slug' => 'tur-dal', 'description' => 'Arhar dal, Pigeon pea varieties', 'active' => true, 'order' => 1],
                ['category_slug' => 'pulses-legumes', 'sub_category_name' => 'Chana Dal', 'sub_category_slug' => 'chana-dal', 'description' => 'Bengal gram, Chickpea varieties', 'active' => true, 'order' => 2],
                ['category_slug' => 'pulses-legumes', 'sub_category_name' => 'Moong Dal', 'sub_category_slug' => 'moong-dal', 'description' => 'Green gram, Mung bean varieties', 'active' => true, 'order' => 3],
                ['category_slug' => 'pulses-legumes', 'sub_category_name' => 'Urad Dal', 'sub_category_slug' => 'urad-dal', 'description' => 'Black gram, Black lentil varieties', 'active' => true, 'order' => 4],

                // Oilseeds subcategories
                ['category_slug' => 'oilseeds', 'sub_category_name' => 'Soybean', 'sub_category_slug' => 'soybean', 'description' => 'Yellow soybean, Black soybean varieties', 'active' => true, 'order' => 1],
                ['category_slug' => 'oilseeds', 'sub_category_name' => 'Groundnut', 'sub_category_slug' => 'groundnut', 'description' => 'Bold peanuts, Java peanuts varieties', 'active' => true, 'order' => 2],
                ['category_slug' => 'oilseeds', 'sub_category_name' => 'Sunflower', 'sub_category_slug' => 'sunflower', 'description' => 'Sunflower seeds for oil extraction', 'active' => true, 'order' => 3],
                ['category_slug' => 'oilseeds', 'sub_category_name' => 'Mustard', 'sub_category_slug' => 'mustard', 'description' => 'Mustard seeds, Rape seeds varieties', 'active' => true, 'order' => 4],

                // Spices & Condiments subcategories
                ['category_slug' => 'spices-condiments', 'sub_category_name' => 'Turmeric', 'sub_category_slug' => 'turmeric', 'description' => 'Dry turmeric, Turmeric powder varieties', 'active' => true, 'order' => 1],
                ['category_slug' => 'spices-condiments', 'sub_category_name' => 'Coriander', 'sub_category_slug' => 'coriander', 'description' => 'Coriander seeds, Coriander powder varieties', 'active' => true, 'order' => 2],
                ['category_slug' => 'spices-condiments', 'sub_category_name' => 'Red Chili', 'sub_category_slug' => 'red-chili', 'description' => 'Dry red chili, Chili powder varieties', 'active' => true, 'order' => 3],
                ['category_slug' => 'spices-condiments', 'sub_category_name' => 'Black Pepper', 'sub_category_slug' => 'black-pepper', 'description' => 'Whole black pepper, Ground pepper varieties', 'active' => true, 'order' => 4],

                // Cash Crops subcategories
                ['category_slug' => 'cash-crops', 'sub_category_name' => 'Cotton', 'sub_category_slug' => 'cotton', 'description' => 'Raw cotton, Cotton fiber varieties', 'active' => true, 'order' => 1],
                ['category_slug' => 'cash-crops', 'sub_category_name' => 'Sugarcane', 'sub_category_slug' => 'sugarcane', 'description' => 'Fresh sugarcane, Sugar processing varieties', 'active' => true, 'order' => 2],

                // Fruits & Vegetables subcategories
                ['category_slug' => 'fruits-vegetables', 'sub_category_name' => 'Fresh Fruits', 'sub_category_slug' => 'fresh-fruits', 'description' => 'Seasonal fresh fruits varieties', 'active' => true, 'order' => 1],
                ['category_slug' => 'fruits-vegetables', 'sub_category_name' => 'Fresh Vegetables', 'sub_category_slug' => 'fresh-vegetables', 'description' => 'Seasonal fresh vegetables varieties', 'active' => true, 'order' => 2],
            ];

            // Create/Update subcategories
            foreach ($subCategories as $subCategoryData) {
                $categorySlug = $subCategoryData['category_slug'];
                unset($subCategoryData['category_slug']); // Remove slug before insert
                
                $categoryId = $categoryIds[$categorySlug] ?? null;
                
                if (!$categoryId) {
                    $this->command->warn("  ⚠ Category with slug '{$categorySlug}' not found, skipping subcategory '{$subCategoryData['sub_category_name']}'");
                    continue;
                }
                
                $subCategory = SubCategory::updateOrCreate(
                    ['sub_category_slug' => $subCategoryData['sub_category_slug']], // Match by slug
                    array_merge($subCategoryData, [
                        'category_id' => $categoryId,
                        'created_by' => 1,
                        'updated_by' => 1,
                    ])
                );
                
                if ($subCategory->wasRecentlyCreated) {
                    $subCategoriesCreated++;
                } else {
                    $subCategoriesUpdated++;
                }
            }

            DB::commit();

            $this->command->info('✓ Categories and subcategories seeded successfully!');
            $this->command->info("  - Categories: {$categoriesCreated} created, {$categoriesUpdated} updated");
            $this->command->info("  - Subcategories: {$subCategoriesCreated} created, {$subCategoriesUpdated} updated");

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Failed to seed categories and subcategories: ' . $e->getMessage());
            throw $e;
        }
    }
}
