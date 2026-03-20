<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Parameter;
use App\Models\SubCategory;

class AssignParametersToSubcategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subcategories:assign-parameters';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign relevant parameters to subcategories for commodity specifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Assigning parameters to subcategories...');

        // Define parameter mappings for different subcategory types
        $parameterMappings = [
            // Grains & Cereals
            'grains' => ['grade', 'color', 'moisture-content', 'purity', 'foreign-matter', 'broken-percentage', 'protein-content', 'test-weight', 'quality-standard', 'shelf-life', 'packaging-type'],
            
            // Oilseeds
            'oilseeds' => ['grade', 'color', 'oil-content', 'moisture-content', 'purity', 'foreign-matter', 'size-grade', 'processing-type', 'quality-standard', 'shelf-life', 'packaging-type'],
            
            // Pulses
            'pulses' => ['grade', 'color', 'moisture-content', 'purity', 'foreign-matter', 'broken-percentage', 'protein-content', 'size-grade', 'quality-standard', 'shelf-life', 'packaging-type'],
            
            // Spices
            'spices' => ['grade', 'color', 'moisture-content', 'purity', 'foreign-matter', 'aroma', 'taste', 'processing-type', 'quality-standard', 'shelf-life', 'packaging-type'],
            
            // Fruits & Vegetables
            'fruits_vegetables' => ['grade', 'color', 'size-grade', 'appearance', 'texture', 'harvest-date', 'quality-standard', 'shelf-life', 'packaging-type', 'storage-condition'],
        ];

        // Get all subcategories
        $subcategories = SubCategory::all();
        $totalAssigned = 0;

        foreach ($subcategories as $subcategory) {
            $categoryType = $this->determineCategoryType($subcategory->sub_category_name);
            
            if (!$categoryType || !isset($parameterMappings[$categoryType])) {
                $this->warn("Skipping {$subcategory->sub_category_name} - no parameter mapping found");
                continue;
            }

            $relevantParams = $parameterMappings[$categoryType];
            $assignedCount = 0;

            foreach ($relevantParams as $paramSlug) {
                $parameter = Parameter::where('parameter_slug', $paramSlug)->first();
                
                if ($parameter && !$subcategory->parameters()->where('parameter_id', $parameter->id)->exists()) {
                    $subcategory->parameters()->attach($parameter->id);
                    $assignedCount++;
                }
            }

            if ($assignedCount > 0) {
                $this->info("Assigned {$assignedCount} parameters to {$subcategory->sub_category_name}");
                $totalAssigned += $assignedCount;
            }
        }

        $this->info("Total parameters assigned: {$totalAssigned}");
        return Command::SUCCESS;
    }

    private function determineCategoryType($subcategoryName)
    {
        $name = strtolower($subcategoryName);
        
        // Grains & Cereals
        if (preg_match('/wheat|rice|barley|oats|corn|maize|millet|sorghum|ragi/', $name)) {
            return 'grains';
        }
        
        // Oilseeds
        if (preg_match('/sunflower|groundnut|peanut|sesame|mustard|safflower|soybean|coconut|palm/', $name)) {
            return 'oilseeds';
        }
        
        // Pulses
        if (preg_match('/lentil|chickpea|pea|bean|gram|dal|moong|masoor|chana|arhar|tur/', $name)) {
            return 'pulses';
        }
        
        // Spices
        if (preg_match('/turmeric|chili|pepper|cumin|coriander|cardamom|cinnamon|clove|ginger|garlic/', $name)) {
            return 'spices';
        }
        
        // Fruits & Vegetables
        if (preg_match('/apple|banana|mango|orange|tomato|potato|onion|carrot|cabbage|spinach/', $name)) {
            return 'fruits_vegetables';
        }
        
        return null;
    }
}
