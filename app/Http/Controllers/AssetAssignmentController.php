<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Employee;
use App\Models\AssetAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssetAssignmentController extends Controller
{
    public function index()
    {
        $assignments = AssetAssignment::with([
            'asset', 'employee', 'assignedBy'
        ])->latest()->get();

        return view('admin.assignments.index', compact('assignments'));
    }

    public function create()
    {
        $assets = Asset::where('status', 'available')->get();
        $employees = Employee::where('employment_status', 'active')->get();

        return view('admin.assignments.create', compact('assets', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'employee_id' => 'required|exists:employees,id',
            'assigned_at' => 'required|date',
            'condition_on_assignment' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $asset = Asset::where('id', $validated['asset_id'])
                ->where('status', 'available')
                ->lockForUpdate()
                ->firstOrFail();

            AssetAssignment::create([
                'asset_id' => $asset->id,
                'employee_id' => $validated['employee_id'],
                'assigned_by' => auth()->id(),
                'assigned_at' => $validated['assigned_at'],
                'condition_on_assignment' => $validated['condition_on_assignment'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $asset->update(['status' => 'assigned']);
        });

        return redirect()->route('admin.assignments.index')
            ->with('success', 'Asset assigned successfully.');
    }

    public function returnAsset(Request $request, AssetAssignment $assignment)
    {
        $validated = $request->validate([
            'returned_at' => 'required|date',
            'condition_on_return' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($assignment, $validated) {
            $assignment = AssetAssignment::whereKey($assignment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($assignment->returned_at !== null) {
                abort(422, 'This asset has already been returned.');
            }

            $assignment->update([
                'returned_at' => $validated['returned_at'],
                'condition_on_return' => $validated['condition_on_return'] ?? null,
            ]);

            $assignment->asset->update(['status' => 'available']);
        });

        return redirect()->route('admin.assignments.index')
            ->with('success', 'Asset returned successfully.');
    }
}
