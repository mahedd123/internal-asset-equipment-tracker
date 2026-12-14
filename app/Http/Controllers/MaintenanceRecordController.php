<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\MaintenanceRecord;
use Illuminate\Http\Request;

class MaintenanceRecordController extends Controller
{
    public function index()
    {
        $records = MaintenanceRecord::with('asset')->latest()->get();

        return view('admin.maintenance.index', compact('records'));
    }

    public function create()
    {
        $assets = Asset::all();

        return view('admin.maintenance.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'reported_at' => 'required|date',
        ]);

        MaintenanceRecord::create([
            'asset_id' => $validated['asset_id'],
            'reported_by' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => 'reported',
            'reported_at' => $validated['reported_at'],
        ]);

        Asset::whereKey($validated['asset_id'])
            ->update(['status' => 'maintenance']);

        return redirect()->route('admin.maintenance.index')
            ->with('success', 'Maintenance record created successfully.');
    }

    public function updateStatus(Request $request, MaintenanceRecord $maintenance)
    {
        $validated = $request->validate([
            'status' => 'required|in:reported,in_progress,completed',
        ]);

        $maintenance->update([
            'status' => $validated['status'],
            'completed_at' => $validated['status'] === 'completed' ? now() : null,
        ]);

        if ($validated['status'] === 'completed') {
            $maintenance->asset->update(['status' => 'available']);
        }

        return back()->with('success', 'Maintenance status updated.');
    }
}
