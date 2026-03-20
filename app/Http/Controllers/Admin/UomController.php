<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitOfMeasure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UomController extends Controller
{
    /**
     * Display a listing of units of measure
     */
    public function index()
    {
        $units = UnitOfMeasure::with(['baseUnit', 'createdBy', 'derivedUnits'])
            ->withTrashed()
            ->withCount('derivedUnits')
            ->orderBy('order')
            ->orderBy('unit_name')
            ->get();

        $unitTypes = UnitOfMeasure::getUnitTypes();
        $baseUnits = UnitOfMeasure::getBaseUnits();

        return view('admin.uom.index', compact('units', 'unitTypes', 'baseUnits'));
    }

    /**
     * Store a newly created unit of measure
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_name' => 'required|string|max:255|unique:units_of_measure,unit_name',
            'unit_symbol' => 'required|string|max:10|unique:units_of_measure,unit_symbol',
            'unit_type' => 'required|in:weight,volume,count,length,area',
            'conversion_factor' => 'nullable|numeric|min:0',
            'base_unit_id' => 'nullable|exists:units_of_measure,id',
            'active' => 'boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Set defaults
            $validated['active'] = $request->has('active') ? true : false;
            $validated['conversion_factor'] = $validated['conversion_factor'] ?? 1.0;
            $validated['created_by'] = auth('admin')->id();
            $validated['updated_by'] = auth('admin')->id();

            $unit = UnitOfMeasure::create($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Unit of measure created successfully.',
                'unit' => $unit,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create unit: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified unit of measure
     */
    public function update(Request $request, UnitOfMeasure $uom)
    {
        $validated = $request->validate([
            'unit_name' => 'required|string|max:255|unique:units_of_measure,unit_name,' . $uom->id,
            'unit_symbol' => 'required|string|max:10|unique:units_of_measure,unit_symbol,' . $uom->id,
            'unit_type' => 'required|in:weight,volume,count,length,area',
            'conversion_factor' => 'nullable|numeric|min:0',
            'base_unit_id' => 'nullable|exists:units_of_measure,id',
            'active' => 'boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Check if significant changes require deactivation and recreation
            $significantFields = ['unit_name', 'unit_symbol', 'unit_type'];
            $hasSignificantChanges = false;

            foreach ($significantFields as $field) {
                if (isset($validated[$field]) && $uom->$field !== $validated[$field]) {
                    $hasSignificantChanges = true;
                    break;
                }
            }

            if ($hasSignificantChanges && $uom->derivedUnits()->count() > 0) {
                // Deactivate old unit and create new one (legacy behavior)
                $uom->delete();

                $validated['active'] = $request->has('active') ? true : false;
                $validated['conversion_factor'] = $validated['conversion_factor'] ?? 1.0;
                $validated['created_by'] = auth('admin')->id();
                $validated['updated_by'] = auth('admin')->id();

                $newUnit = UnitOfMeasure::create($validated);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Unit updated successfully (old unit deactivated, new unit created).',
                    'unit' => $newUnit,
                    'recreated' => true,
                ]);
            } else {
                // Normal update
                $validated['active'] = $request->has('active') ? true : false;
                $validated['conversion_factor'] = $validated['conversion_factor'] ?? $uom->conversion_factor;
                $validated['updated_by'] = auth('admin')->id();

                $uom->update($validated);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Unit of measure updated successfully.',
                    'unit' => $uom->fresh(),
                    'recreated' => false,
                ]);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update unit: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Toggle unit status (activate/deactivate)
     */
    public function toggleStatus($id)
    {
        try {
            // Check if unit is active
            $unit = UnitOfMeasure::withTrashed()->find($id);

            if (!$unit) {
                return redirect()
                    ->back()
                    ->with('error', 'Unit of measure not found.');
            }

            if ($unit->trashed()) {
                // Restore (activate)
                $unit->restore();
                $message = 'Unit of measure activated successfully.';
                $type = 'success';
            } else {
                // Check if unit has derived units
                if ($unit->derivedUnits()->count() > 0) {
                    return redirect()
                        ->back()
                        ->with('error', 'Cannot deactivate unit. It has ' . $unit->derivedUnits()->count() . ' derived unit(s).');
                }

                // Soft delete (deactivate)
                $unit->delete();
                $message = 'Unit of measure deactivated successfully.';
                $type = 'danger';
            }

            return redirect()
                ->back()
                ->with('message', $message)
                ->with('er_type', $type);

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to toggle unit status: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified unit permanently
     */
    public function destroy(UnitOfMeasure $uom)
    {
        try {
            // Check if unit has derived units
            if ($uom->derivedUnits()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete unit. It has ' . $uom->derivedUnits()->count() . ' derived unit(s).',
                ], 400);
            }

            $uom->forceDelete();

            return response()->json([
                'success' => true,
                'message' => 'Unit of measure deleted permanently.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete unit: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get units by type (AJAX)
     */
    public function getByType(Request $request)
    {
        $type = $request->input('type');

        $units = UnitOfMeasure::active()
            ->byType($type)
            ->ordered()
            ->get(['id', 'unit_name', 'unit_symbol', 'conversion_factor', 'base_unit_id']);

        return response()->json([
            'success' => true,
            'units' => $units,
        ]);
    }
}
