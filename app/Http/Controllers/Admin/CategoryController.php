<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories
     */
    public function index(Request $request)
    {
        $query = Category::with(['subCategories', 'createdBy'])
                         ->withCount('subCategories');

        // Filter by category name
        if ($request->filled('search')) {
            $query->where('category_name', 'like', '%' . $request->search . '%');
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('active', false);
            }
        }

        $categories = $query->ordered()
                           ->paginate(15)
                           ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created category
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        $data = $request->only(['category_name', 'description', 'active', 'order']);
        $data['created_by'] = Auth::guard('admin')->id();
        $data['active'] = $request->boolean('active', true);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = Str::slug($request->category_name) . '-' . time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('categories', $imageName, 'public');
            $data['image'] = $imagePath;
        }

        $category = Category::create($data);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified category
     */
    public function show(Category $category)
    {
        $category->load(['subCategories.parameters', 'createdBy', 'updatedBy']);

        return view('admin.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified category
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified category
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'category_name' => 'required|string|max:255|unique:categories,category_name,' . $category->id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        $data = $request->only(['category_name', 'description', 'active', 'order']);
        $data['updated_by'] = Auth::guard('admin')->id();
        $data['active'] = $request->boolean('active', $category->active);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }

            $image = $request->file('image');
            $imageName = Str::slug($request->category_name) . '-' . time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('categories', $imageName, 'public');
            $data['image'] = $imagePath;
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified category
     */
    public function destroy(Category $category)
    {
        // Check if category has subcategories
        if ($category->subCategories()->count() > 0) {
            return redirect()->route('admin.categories.index')
                             ->with('error', 'Cannot delete category with subcategories. Please delete subcategories first.');
        }

        // Delete image if exists
        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Category deleted successfully.');
    }

    /**
     * Toggle category active status
     */
    public function toggleStatus(Category $category)
    {
        $category->update([
            'active' => !$category->active,
            'updated_by' => Auth::guard('admin')->id(),
        ]);

        $status = $category->active ? 'activated' : 'deactivated';

        return redirect()->route('admin.categories.index')
                         ->with('success', "Category {$status} successfully.");
    }

    /**
     * Get subcategories for a category (AJAX)
     */
    public function getSubCategories(Category $category)
    {
        $subCategories = $category->activeSubCategories()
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
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
        ]);

        $categories = Category::whereIn('id', $request->categories);
        $count = $categories->count();

        switch ($request->action) {
            case 'activate':
                $categories->update([
                    'active' => true,
                    'updated_by' => Auth::guard('admin')->id(),
                ]);
                $message = "{$count} categories activated successfully.";
                break;

            case 'deactivate':
                $categories->update([
                    'active' => false,
                    'updated_by' => Auth::guard('admin')->id(),
                ]);
                $message = "{$count} categories deactivated successfully.";
                break;

            case 'delete':
                // Check if any category has subcategories
                $categoriesWithSubs = $categories->has('subCategories')->count();
                if ($categoriesWithSubs > 0) {
                    return redirect()->route('admin.categories.index')
                                     ->with('error', 'Cannot delete categories that have subcategories.');
                }

                // Delete images
                $categoryList = $categories->get();
                foreach ($categoryList as $category) {
                    if ($category->image && Storage::disk('public')->exists($category->image)) {
                        Storage::disk('public')->delete($category->image);
                    }
                }

                $categories->delete();
                $message = "{$count} categories deleted successfully.";
                break;
        }

        return redirect()->route('admin.categories.index')
                         ->with('success', $message);
    }
}
