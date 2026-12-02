<?php
namespace App\Http\Controllers;
use App\Models\MuralInspection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InspectionController extends Controller {
    // Business logic for calculating priority
    private function calculatePriority($condition, $area) {
        if ($condition === 'Damaged' || $area >= 50) return 'Urgent';
        if ($condition === 'Peeling' || $area >= 20) return 'Scheduled';
        return 'Routine';
    }

    public function index() {
        $inspections = auth()->user()->muralInspections()->orderBy('inspection_date', 'desc')->get();
        return view('inspections.index', compact('inspections'));
    }
    public function create() { return view('inspections.create'); }
    
    public function store(Request $request) {
        $validated = $request->validate([
            'mural_code' => ['required', 'string', Rule::unique('mural_inspections')->where(fn($q) => $q->where('inspection_date', $request->inspection_date))],
            'mural_name' => 'required|string|max:255',
            'site_type' => 'required|in:Park,School,Public Market,Community Center',
            'inspection_date' => 'required|date|before_or_equal:today',
            'condition' => 'required|in:Good,Faded,Peeling,Damaged',
            'affected_area_percent' => 'required|integer|min:0|max:100',
            'inspection_notes' => 'required|string',
        ], [
            'mural_code.unique' => 'An inspection for this mural code on this date already exists.'
        ]);

        // Auto-calculate priority
        $validated['follow_up_priority'] = $this->calculatePriority($request->condition, $request->affected_area_percent);
        
        auth()->user()->muralInspections()->create($validated);
        return redirect()->route('inspections.index')->with('success', 'Inspection recorded successfully.');
    }
    
    public function show(MuralInspection $inspection) { return view('inspections.show', compact('inspection')); }
    public function edit(MuralInspection $inspection) { return view('inspections.edit', compact('inspection')); }
    
    public function update(Request $request, MuralInspection $inspection) {
        $validated = $request->validate([
            'mural_code' => ['required', 'string', Rule::unique('mural_inspections')->where(fn($q) => $q->where('inspection_date', $request->inspection_date))->ignore($inspection->id)],
            'mural_name' => 'required|string|max:255',
            'site_type' => 'required|in:Park,School,Public Market,Community Center',
            'inspection_date' => 'required|date|before_or_equal:today',
            'condition' => 'required|in:Good,Faded,Peeling,Damaged',
            'affected_area_percent' => 'required|integer|min:0|max:100',
            'inspection_notes' => 'required|string',
        ]);

        $validated['follow_up_priority'] = $this->calculatePriority($request->condition, $request->affected_area_percent);
        
        $inspection->update($validated);
        return redirect()->route('inspections.index')->with('success', 'Inspection updated successfully.');
    }
    
    public function destroy(MuralInspection $inspection) {
        $inspection->delete();
        return redirect()->route('inspections.index')->with('success', 'Inspection deleted successfully.');
    }
}
