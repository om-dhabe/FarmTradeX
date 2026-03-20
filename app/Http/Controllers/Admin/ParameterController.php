<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parameter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ParameterController extends Controller
{
    /**
     * Display a listing of parameters
     */
    public function index()
    {
        $parameters = Parameter::with(['createdBy', 'subCategories'])
            ->withCount('subCategories')
            ->orderBy('order')
            ->orderBy('parameter_name')
            ->paginate(20);

        return view('admin.parameters.index', compact('parameters'));
    }

    /**
     * Show the form for creating a new parameter
     */
    public function create()
    {
        $parameterTypes = Parameter::getParameterTypes();
        return view('admin.parameters.create', compact('parameterTypes'));
    }

    /**
     * Store a newly created parameter
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'parameter_name' => 'required|string|max:255|unique:parameters,parameter_name',
            'description' => 'nullable|string|max:1000',
            'data_type' => 'required|in:text,number,alphanumeric,dropdown,checkbox,radio,textarea,date',
            'options' => 'nullable|string',
            'is_required' => 'boolean',
            'active' => 'boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Generate slug
            $validated['parameter_slug'] = Str::slug($validated['parameter_name']);

            // Parse options for dropdown/checkbox/radio types
            if (in_array($validated['data_type'], ['dropdown', 'checkbox', 'radio']) && !empty($validated['options'])) {
                // Split by newlines and clean up
                $optionsArray = array_filter(array_map('trim', explode("\n", $validated['options'])));
                $validated['options'] = $optionsArray;
            } else {
                $validated['options'] = null;
            }

            // Set defaults
            $validated['is_required'] = $request->has('is_required');
            $validated['active'] = $request->has('active') ? true : false;
            $validated['created_by'] = auth('admin')->id();
            $validated['updated_by'] = auth('admin')->id();

            Parameter::create($validated);

            DB::commit();

            return redirect()
                ->route('admin.parameters.index')
                ->with('success', 'Parameter created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create parameter: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified parameter
     */
    public function show(Parameter $parameter)
    {
        $parameter->load(['createdBy', 'updatedBy', 'subCategories']);
        return view('admin.parameters.show', compact('parameter'));
    }

    /**
     * Show the form for editing the specified parameter
     */
    public function edit(Parameter $parameter)
    {
        $parameterTypes = Parameter::getParameterTypes();

        // Convert options array to string for textarea
        $optionsString = '';
        if (is_array($parameter->options)) {
            $optionsString = implode("\n", $parameter->options);
        }

        return view('admin.parameters.edit', compact('parameter', 'parameterTypes', 'optionsString'));
    }

    /**
     * Update the specified parameter
     */
    public function update(Request $request, Parameter $parameter)
    {
        $validated = $request->validate([
            'parameter_name' => 'required|string|max:255|unique:parameters,parameter_name,' . $parameter->id,
            'description' => 'nullable|string|max:1000',
            'data_type' => 'required|in:text,number,alphanumeric,dropdown,checkbox,radio,textarea,date',
            'options' => 'nullable|string',
            'is_required' => 'boolean',
            'active' => 'boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Generate slug if name changed
            if ($parameter->parameter_name !== $validated['parameter_name']) {
                $validated['parameter_slug'] = Str::slug($validated['parameter_name']);
            }

            // Parse options for dropdown/checkbox/radio types
            if (in_array($validated['data_type'], ['dropdown', 'checkbox', 'radio']) && !empty($validated['options'])) {
                // Split by newlines and clean up
                $optionsArray = array_filter(array_map('trim', explode("\n", $validated['options'])));
                $validated['options'] = $optionsArray;
            } else {
                $validated['options'] = null;
            }

            // Set boolean values
            $validated['is_required'] = $request->has('is_required');
            $validated['active'] = $request->has('active') ? true : false;
            $validated['updated_by'] = auth('admin')->id();

            $parameter->update($validated);

            DB::commit();

            return redirect()
                ->route('admin.parameters.index')
                ->with('success', 'Parameter updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update parameter: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified parameter
     */
    public function destroy(Parameter $parameter)
    {
        try {
            // Check if parameter is attached to any subcategories
            if ($parameter->subCategories()->count() > 0) {
                return redirect()
                    ->back()
                    ->with('error', 'Cannot delete parameter. It is currently mapped to ' . $parameter->subCategories()->count() . ' subcategory(ies).');
            }

            $parameter->delete();

            return redirect()
                ->route('admin.parameters.index')
                ->with('success', 'Parameter deleted successfully.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to delete parameter: ' . $e->getMessage());
        }
    }

    /**
     * Toggle parameter status
     */
    public function toggleStatus(Parameter $parameter)
    {
        try {
            $parameter->active = !$parameter->active;
            $parameter->updated_by = auth('admin')->id();
            $parameter->save();

            $status = $parameter->active ? 'activated' : 'deactivated';

            return redirect()
                ->back()
                ->with('success', "Parameter {$status} successfully.");

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to update parameter status: ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:delete,activate,deactivate',
            'parameters' => 'required|string',
        ]);

        try {
            $parameterIds = json_decode($validated['parameters'], true);

            if (empty($parameterIds)) {
                return redirect()
                    ->back()
                    ->with('error', 'No parameters selected.');
            }

            DB::beginTransaction();

            switch ($validated['action']) {
                case 'delete':
                    // Check if any parameters are attached to subcategories
                    $attachedCount = Parameter::whereIn('id', $parameterIds)
                        ->has('subCategories')
                        ->count();

                    if ($attachedCount > 0) {
                        DB::rollBack();
                        return redirect()
                            ->back()
                            ->with('error', "Cannot delete {$attachedCount} parameter(s) as they are mapped to subcategories.");
                    }

                    Parameter::whereIn('id', $parameterIds)->delete();
                    $message = count($parameterIds) . ' parameter(s) deleted successfully.';
                    break;

                case 'activate':
                    Parameter::whereIn('id', $parameterIds)->update([
                        'active' => true,
                        'updated_by' => auth('admin')->id(),
                    ]);
                    $message = count($parameterIds) . ' parameter(s) activated successfully.';
                    break;

                case 'deactivate':
                    Parameter::whereIn('id', $parameterIds)->update([
                        'active' => false,
                        'updated_by' => auth('admin')->id(),
                    ]);
                    $message = count($parameterIds) . ' parameter(s) deactivated successfully.';
                    break;

                default:
                    DB::rollBack();
                    return redirect()
                        ->back()
                        ->with('error', 'Invalid action.');
            }

            DB::commit();

            return redirect()
                ->back()
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Bulk action failed: ' . $e->getMessage());
        }
    }
}
