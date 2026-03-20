<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    /**
     * Display all settings grouped by category.
     */
    public function index()
    {
        $settings = Setting::getAllGrouped();

        // Group labels for display
        $groupLabels = [
            'products_expiry' => 'Product Expiry Settings',
            'products_approval' => 'Product Approval Settings',
            'inventory' => 'Inventory Management',
            'products_media' => 'Product Media Settings',
            'products_pricing' => 'Pricing Settings',
            'quotation' => 'Quotation Settings',
            'transport' => 'Transport Settings',
            'insurance' => 'Insurance Settings',
            'products_display' => 'Product Display Settings',
        ];

        return view('admin.settings.index', compact('settings', 'groupLabels'));
    }

    /**
     * Update multiple settings at once.
     */
    public function update(Request $request)
    {
        $settings = $request->input('settings', []);
        $errors = [];
        $updated = 0;

        foreach ($settings as $key => $value) {
            $setting = Setting::where('key', $key)->first();

            if (!$setting || !$setting->is_editable) {
                continue;
            }

            // Validate if validation rules exist
            if ($setting->validation_rules) {
                $validator = Validator::make(
                    [$key => $value],
                    [$key => $setting->validation_rules]
                );

                if ($validator->fails()) {
                    $errors[$key] = $validator->errors()->first($key);
                    continue;
                }
            }

            // Update the setting
            try {
                $setting->setTypedValue($value);
                $setting->updated_by = auth()->id();
                $setting->save();
                $updated++;

                // Clear cache if required
                if ($setting->requires_cache_clear) {
                    Cache::flush();
                }
            } catch (\Exception $e) {
                $errors[$key] = 'Failed to update: ' . $e->getMessage();
            }
        }

        if (!empty($errors)) {
            return back()->with([
                'status' => 'warning',
                'message' => "$updated settings updated successfully, but some failed.",
                'errors' => $errors
            ]);
        }

        return back()->with([
            'status' => 'success',
            'message' => "$updated settings updated successfully!"
        ]);
    }

    /**
     * Reset a setting to its default value.
     */
    public function reset(Request $request)
    {
        $key = $request->input('key');

        $setting = Setting::where('key', $key)->first();

        if (!$setting || !$setting->is_editable) {
            return back()->with([
                'status' => 'error',
                'message' => 'Setting not found or not editable.'
            ]);
        }

        // You would need to store default values somewhere or in migration
        // For now, just clear the value
        $setting->value = null;
        $setting->updated_by = auth()->id();
        $setting->save();

        if ($setting->requires_cache_clear) {
            Cache::flush();
        }

        return back()->with([
            'status' => 'success',
            'message' => 'Setting reset successfully!'
        ]);
    }

    /**
     * Clear all settings cache.
     */
    public function clearCache()
    {
        Cache::flush();

        return back()->with([
            'status' => 'success',
            'message' => 'Settings cache cleared successfully!'
        ]);
    }
}
