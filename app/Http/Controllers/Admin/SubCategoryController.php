<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Parameter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of subcategories
     */
    public function index(Request $request)
    {
        $query = SubCategory::with(['category', 'parameters', 'createdBy'])
                            ->withCount('parameters');

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by subcategory name
        if ($request->filled('search')) {
            $query->where('sub_category_name', 'like', '%' . $request->search . '%');
        }

        $subCategories = $query->orderBy('sub_category_name', 'ASC')
                              ->paginate(15)
                              ->withQueryString();

        // Get all categories for filter dropdown
        $categories = Category::active()->ordered()->pluck('category_name', 'id');

        return view('admin.subcategories.index', compact('subCategories', 'categories'));
    }

    /**
     * Show the form for creating a new subcategory
     */
    public function create()
    {
        $categories = Category::active()->ordered()->pluck('category_name', 'id');
        $parameters = Parameter::active()->ordered()->get();

        return view('admin.subcategories.create', compact('categories', 'parameters'));
    }

    /**
     * Store a newly created subcategory with parameter mappings
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sub_category_name' => 'required|string|max:255|unique:sub_categories',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gst_percentage' => 'nullable|numeric|min:0|max:100',
            'our_margin' => 'nullable|numeric|min:0|max:100',
            'inventory_validity_days' => 'required|integer|min:1',
            'active' => 'boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only(['category_id', 'sub_category_name', 'description', 'gst_percentage', 'our_margin', 'inventory_validity_days', 'active', 'order']);
            $data['created_by'] = Auth::guard('admin')->id();
            $data['active'] = $request->boolean('active', true);

            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = Str::slug($request->sub_category_name) . '-' . time() . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('subcategories', $imageName, 'public');
                $data['image'] = $imagePath;
            }

            $subCategory = SubCategory::create($data);

            // Attach parameters with mandatory flags
            $parameterMappings = [];
            foreach ($request->input('parameters', []) as $parameterId) {
                $parameterMappings[$parameterId] = [
                    'mandatory_flag' => in_array($parameterId, $request->input('mandatory_parameters', [])),
                    'order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($parameterMappings)) {
                $subCategory->parameters()->attach($parameterMappings);
            }

            DB::commit();

            return redirect()->route('admin.subcategories.index')
                             ->with('success', 'Subcategory created successfully with ' . count($parameterMappings) . ' parameters.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Failed to create subcategory: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified subcategory
     */
    public function show(SubCategory $subcategory)
    {
        $subcategory->load(['category', 'parameters', 'createdBy', 'updatedBy']);
        
        $parameters = Parameter::active()->ordered()->get();
        $attachedParameters = $subcategory->parameters;
        $selectedParameters = $attachedParameters->pluck('id')->toArray();
        $mandatoryParameters = $attachedParameters->filter(function($p) { 
            return $p->pivot->mandatory_flag; 
        })->pluck('id')->toArray();

        return view('admin.subcategories.show', compact('subcategory', 'parameters', 'selectedParameters', 'mandatoryParameters'));
    }

    /**
     * Show the form for editing the specified subcategory
     */
    public function edit(SubCategory $subcategory)
    {
        $categories = Category::active()->ordered()->pluck('category_name', 'id');
        $parameters = Parameter::active()->ordered()->get();

        // Get attached parameters with pivot data
        $attachedParameters = $subcategory->parameters()->withPivot('mandatory_flag')->get();

// Build arrays for selected and mandatory parameters
$selectedParameters = $attachedParameters->pluck('id')->toArray();
$mandatoryParameters = $attachedParameters->filter(function ($param) {
    return $param->pivot->mandatory_flag;
})->pluck('id')->toArray();

// Use camelCase variable name to match the view
$subCategory = $subcategory;



return view('admin.subcategories.edit', compact('subCategory', 'categories', 'parameters', 'selectedParameters', 'mandatoryParameters'));

    }

    /**
     * Update the specified subcategory
     */
    public function update(Request $request, SubCategory $subcategory)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sub_category_name' => 'required|string|max:255|unique:sub_categories,sub_category_name,' . $subcategory->id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gst_percentage' => 'nullable|numeric|min:0|max:100',
            'our_margin' => 'nullable|numeric|min:0|max:100',
            'inventory_validity_days' => 'required|integer|min:1',
            'active' => 'boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only(['category_id', 'sub_category_name', 'description', 'gst_percentage', 'our_margin', 'inventory_validity_days', 'active', 'order']);
            $data['updated_by'] = Auth::guard('admin')->id();
            $data['active'] = $request->boolean('active', $subcategory->active);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image
                if ($subcategory->image && Storage::disk('public')->exists($subcategory->image)) {
                    Storage::disk('public')->delete($subcategory->image);
                }

                $image = $request->file('image');
                $imageName = Str::slug($request->sub_category_name) . '-' . time() . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('subcategories', $imageName, 'public');
                $data['image'] = $imagePath;
            }

            $subcategory->update($data);

            // Sync parameters with mandatory flags
            $parameterMappings = [];
            foreach ($request->input('parameters', []) as $parameterId) {
                $parameterMappings[$parameterId] = [
                    'mandatory_flag' => in_array($parameterId, $request->input('mandatory_parameters', [])),
                    'order' => 0,
                    'updated_at' => now(),
                ];
            }

            $subcategory->parameters()->sync($parameterMappings);

            DB::commit();

            return redirect()->route('admin.subcategories.index')
                             ->with('success', 'Subcategory updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Failed to update subcategory: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified subcategory
     */
    public function destroy(SubCategory $subcategory)
    {
        // Delete image if exists
        if ($subcategory->image && Storage::disk('public')->exists($subcategory->image)) {
            Storage::disk('public')->delete($subcategory->image);
        }

        // Detach all parameters
        $subcategory->parameters()->detach();

        $subcategory->delete();

        return redirect()->route('admin.subcategories.index')
                         ->with('success', 'Subcategory deleted successfully.');
    }

    /**
     * Toggle subcategory active status
     */
    public function toggleStatus(SubCategory $subcategory)
    {
        $subcategory->update([
            'active' => !$subcategory->active,
            'updated_by' => Auth::guard('admin')->id(),
        ]);

        $status = $subcategory->active ? 'activated' : 'deactivated';

        return redirect()->route('admin.subcategories.index')
                         ->with('success', "Subcategory {$status} successfully.");
    }

    /**
     * Get subcategories by category (AJAX)
     */
    public function getByCategory(Request $request, $categoryId)
    {
        $subCategories = SubCategory::where('category_id', $categoryId)
                                    ->active()
                                    ->ordered()
                                    ->select('id', 'sub_category_name')
                                    ->get();

        return response()->json($subCategories);
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'subcategories' => 'required|array',
            'subcategories.*' => 'exists:sub_categories,id',
        ]);

        $subCategories = SubCategory::whereIn('id', $request->subcategories);
        $count = $subCategories->count();

        switch ($request->action) {
            case 'activate':
                $subCategories->update([
                    'active' => true,
                    'updated_by' => Auth::guard('admin')->id(),
                ]);
                $message = "{$count} subcategories activated successfully.";
                break;

            case 'deactivate':
                $subCategories->update([
                    'active' => false,
                    'updated_by' => Auth::guard('admin')->id(),
                ]);
                $message = "{$count} subcategories deactivated successfully.";
                break;

            case 'delete':
                // Delete images
                $subCategoryList = $subCategories->get();
                foreach ($subCategoryList as $subcategory) {
                    if ($subcategory->image && Storage::disk('public')->exists($subcategory->image)) {
                        Storage::disk('public')->delete($subcategory->image);
                    }
                    // Detach parameters
                    $subcategory->parameters()->detach();
                }

                $subCategories->delete();
                $message = "{$count} subcategories deleted successfully.";
                break;
        }

        return redirect()->route('admin.subcategories.index')
                         ->with('success', $message);
    }
}
