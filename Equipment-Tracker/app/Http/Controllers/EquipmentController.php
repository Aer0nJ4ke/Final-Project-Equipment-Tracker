<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    // Display equipment inventory
    public function index()
    {
        $equipments = Equipment::orderBy('name', 'asc')->get();

        return view('equipments.index', compact('equipments'));
    }

    // Display equipment registration form
    public function create()
    {
        return view('equipments.create');
    }

    // Register equipment
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'authority_level' => 'required|integer|min:1',
            'quantity' => 'required|integer|min:1',
        ]);

        // Check if the same equipment already exists
        $equipment = Equipment::where('name', $request->name)
            ->where('category', $request->category)
            ->where('authority_level', $request->authority_level)
            ->first();

        if ($equipment) {

            // Add the new quantity to existing stock
            $equipment->increment('total_quantity', $request->quantity);
            $equipment->increment('available_quantity', $request->quantity);

        } else {

            // Generate equipment code
            $nextId = (Equipment::max('id') ?? 0) + 1;

            Equipment::create([
                'equipment_code' => 'EQ-' . str_pad($nextId, 4, '0', STR_PAD_LEFT),
                'name' => $request->name,
                'category' => $request->category,
                'authority_level' => $request->authority_level,
                'total_quantity' => $request->quantity,
                'available_quantity' => $request->quantity,
            ]);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Equipment registered successfully!');
    }

        // Show Edit Equipment Form
        public function edit($id)
        {
            $equipment = Equipment::findOrFail($id);

            return view('equipments.edit', compact('equipment'));
        }

        // Update Equipment Information
        public function update(Request $request, $id)
        {
            $equipment = Equipment::findOrFail($id);

            $request->validate([
                'name' => 'required|string|max:255',
                'category' => 'required|string|max:255',
                'authority_level' => 'required|integer|min:1',
            ]);

            $equipment->update([
                'name' => $request->name,
                'category' => $request->category,
                'authority_level' => $request->authority_level,
            ]);

            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Equipment information updated successfully!');
        }

        // Delete Equipment
        public function destroy($id)
        {
            $equipment = Equipment::findOrFail($id);

            $equipment->delete();

            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Equipment deleted successfully!');
        }
}