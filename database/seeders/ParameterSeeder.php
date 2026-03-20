<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Parameter;
use App\Models\AdminUser;
use Illuminate\Support\Str;

class ParameterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUser = AdminUser::first();
        $adminId = $adminUser ? $adminUser->id : null;

        $parameters = [
            // Quality Parameters - Text
            [
                'parameter_name' => 'Color',
                'parameter_slug' => 'color',
                'description' => 'Visual color appearance of the product',
                'data_type' => Parameter::TYPE_TEXT,
                'options' => null,
                'is_required' => true,
                'active' => true,
                'order' => 1,
            ],
            [
                'parameter_name' => 'Grade',
                'parameter_slug' => 'grade',
                'description' => 'Quality grade classification',
                'data_type' => Parameter::TYPE_TEXT,
                'options' => null,
                'is_required' => true,
                'active' => true,
                'order' => 2,
            ],
            [
                'parameter_name' => 'Variety',
                'parameter_slug' => 'variety',
                'description' => 'Product variety or type classification',
                'data_type' => Parameter::TYPE_TEXT,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 3,
            ],
            [
                'parameter_name' => 'Count',
                'parameter_slug' => 'count',
                'description' => 'Count or quantity per unit',
                'data_type' => Parameter::TYPE_TEXT,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 4,
            ],
            [
                'parameter_name' => 'Sizes',
                'parameter_slug' => 'sizes',
                'description' => 'Available sizes of the product',
                'data_type' => Parameter::TYPE_TEXT,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 5,
            ],
            [
                'parameter_name' => 'Shelf Life',
                'parameter_slug' => 'shelf_life',
                'description' => 'Shelf life duration of the product',
                'data_type' => Parameter::TYPE_TEXT,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 6,
            ],
            [
                'parameter_name' => 'Origin',
                'parameter_slug' => 'origin',
                'description' => 'Place of origin or cultivation',
                'data_type' => Parameter::TYPE_TEXT,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 7,
            ],

            // Numeric Parameters
            [
                'parameter_name' => 'Moisture Content',
                'parameter_slug' => 'moisture-content',
                'description' => 'Moisture percentage in the product',
                'data_type' => Parameter::TYPE_NUMBER,
                'options' => null,
                'is_required' => true,
                'active' => true,
                'order' => 4,
            ],
            [
                'parameter_name' => 'Purity',
                'parameter_slug' => 'purity',
                'description' => 'Purity percentage',
                'data_type' => Parameter::TYPE_NUMBER,
                'options' => null,
                'is_required' => true,
                'active' => true,
                'order' => 5,
            ],
            [
                'parameter_name' => 'Foreign Matter',
                'parameter_slug' => 'foreign-matter',
                'description' => 'Percentage of foreign material',
                'data_type' => Parameter::TYPE_NUMBER,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 6,
            ],
            [
                'parameter_name' => 'Broken Percentage',
                'parameter_slug' => 'broken-percentage',
                'description' => 'Percentage of broken grains or seeds',
                'data_type' => Parameter::TYPE_NUMBER,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 7,
            ],
            [
                'parameter_name' => 'Oil Content',
                'parameter_slug' => 'oil-content',
                'description' => 'Oil content percentage',
                'data_type' => Parameter::TYPE_NUMBER,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 8,
            ],
            [
                'parameter_name' => 'Protein Content',
                'parameter_slug' => 'protein-content',
                'description' => 'Protein content percentage',
                'data_type' => Parameter::TYPE_NUMBER,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 9,
            ],

            // Dropdown Parameters
            [
                'parameter_name' => 'Packaging Type',
                'parameter_slug' => 'packaging-type',
                'description' => 'Type of packaging material',
                'data_type' => Parameter::TYPE_DROPDOWN,
                'options' => ['Jute Bags', 'PP Bags', 'Plastic Bags', 'Gunny Bags', 'Bulk', 'Carton Box'],
                'is_required' => true,
                'active' => true,
                'order' => 10,
            ],
            [
                'parameter_name' => 'Size Grade',
                'parameter_slug' => 'size-grade',
                'description' => 'Size classification of the product',
                'data_type' => Parameter::TYPE_DROPDOWN,
                'options' => ['Extra Large', 'Large', 'Medium', 'Small', 'Mixed'],
                'is_required' => false,
                'active' => true,
                'order' => 11,
            ],
            [
                'parameter_name' => 'Processing Type',
                'parameter_slug' => 'processing-type',
                'description' => 'Type of processing applied',
                'data_type' => Parameter::TYPE_DROPDOWN,
                'options' => ['Raw', 'Semi-Processed', 'Fully Processed', 'Organic', 'Conventional'],
                'is_required' => false,
                'active' => true,
                'order' => 12,
            ],

            // Quality Standards - Dropdown
            [
                'parameter_name' => 'Quality Standard',
                'parameter_slug' => 'quality-standard',
                'description' => 'Applicable quality standard or certification',
                'data_type' => Parameter::TYPE_DROPDOWN,
                'options' => ['AGMARK', 'BIS', 'ISO', 'FSSAI', 'Organic Certified', 'None'],
                'is_required' => false,
                'active' => true,
                'order' => 13,
            ],

            // Texture & Appearance
            [
                'parameter_name' => 'Texture',
                'parameter_slug' => 'texture',
                'description' => 'Texture or feel of the product',
                'data_type' => Parameter::TYPE_TEXT,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 14,
            ],
            [
                'parameter_name' => 'Appearance',
                'parameter_slug' => 'appearance',
                'description' => 'Overall visual appearance',
                'data_type' => Parameter::TYPE_TEXT,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 15,
            ],

            // Crop Specific - Textarea
            [
                'parameter_name' => 'Special Characteristics',
                'parameter_slug' => 'special-characteristics',
                'description' => 'Any special characteristics or notes',
                'data_type' => Parameter::TYPE_TEXTAREA,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 16,
            ],

            // Date Parameters
            [
                'parameter_name' => 'Harvest Date',
                'parameter_slug' => 'harvest-date',
                'description' => 'Date of harvest or production',
                'data_type' => Parameter::TYPE_DATE,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 17,
            ],

            // Additional Parameters
            [
                'parameter_name' => 'Admixture',
                'parameter_slug' => 'admixture',
                'description' => 'Percentage of admixture present',
                'data_type' => Parameter::TYPE_NUMBER,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 18,
            ],
            [
                'parameter_name' => 'Damaged Grains',
                'parameter_slug' => 'damaged-grains',
                'description' => 'Percentage of damaged or diseased grains',
                'data_type' => Parameter::TYPE_NUMBER,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 19,
            ],
            [
                'parameter_name' => 'Test Weight',
                'parameter_slug' => 'test-weight',
                'description' => 'Test weight in kg/hl',
                'data_type' => Parameter::TYPE_NUMBER,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 20,
            ],
            [
                'parameter_name' => 'Aroma',
                'parameter_slug' => 'aroma',
                'description' => 'Natural aroma or smell',
                'data_type' => Parameter::TYPE_TEXT,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 21,
            ],
            [
                'parameter_name' => 'Taste',
                'parameter_slug' => 'taste',
                'description' => 'Taste characteristics',
                'data_type' => Parameter::TYPE_TEXT,
                'options' => null,
                'is_required' => false,
                'active' => true,
                'order' => 22,
            ],

            // Storage & Shelf Life
            [
                'parameter_name' => 'Storage Condition',
                'parameter_slug' => 'storage-condition',
                'description' => 'Recommended storage conditions',
                'data_type' => Parameter::TYPE_DROPDOWN,
                'options' => ['Cool & Dry Place', 'Room Temperature', 'Refrigerated', 'Frozen', 'Climate Controlled'],
                'is_required' => false,
                'active' => true,
                'order' => 24,
            ],

            // Certification - Checkbox
            [
                'parameter_name' => 'Certifications',
                'parameter_slug' => 'certifications',
                'description' => 'Applicable certifications (multiple selection)',
                'data_type' => Parameter::TYPE_CHECKBOX,
                'options' => ['Organic', 'Fair Trade', 'Non-GMO', 'Gluten-Free', 'Vegan', 'Kosher', 'Halal'],
                'is_required' => false,
                'active' => true,
                'order' => 25,
            ],
        ];

        foreach ($parameters as $parameterData) {
            Parameter::firstOrCreate(
                [
                    'parameter_slug' => $parameterData['parameter_slug'],
                ],
                array_merge($parameterData, [
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                ])
            );
        }

        $this->command->info('Parameters seeded successfully! Total: ' . count($parameters));
    }
}
