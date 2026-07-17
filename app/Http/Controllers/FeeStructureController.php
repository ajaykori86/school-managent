<?php

namespace App\Http\Controllers;

use App\Models\FeeStructure;
use App\Models\Grade;
use Illuminate\Http\Request;

class FeeStructureController extends Controller
{
    public function index(Request $request)
    {
        $query = FeeStructure::with('class');

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        $feeStructures = $query->latest()->paginate(15);
        $classes = Grade::latest()->get();

        return view('backend.fees.structure-index', compact('feeStructures', 'classes'));
    }

    public function create()
    {
        $classes = Grade::latest()->get();

        return view('backend.fees.structure-create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id'      => 'required|numeric',
            'fee_type'      => 'required|string|max:255',
            'amount'        => 'required|numeric|min:0',
            'academic_year' => 'required|string|max:255',
            'due_date'      => 'nullable|date',
        ]);

        FeeStructure::create($request->only('class_id', 'fee_type', 'amount', 'academic_year', 'due_date'));

        return redirect()->route('admin.fee-structure.index')->with('success', 'Fee structure created successfully.');
    }

    public function edit(FeeStructure $feeStructure)
    {
        $classes = Grade::latest()->get();

        return view('backend.fees.structure-edit', compact('feeStructure', 'classes'));
    }

    public function update(Request $request, FeeStructure $feeStructure)
    {
        $request->validate([
            'class_id'      => 'required|numeric',
            'fee_type'      => 'required|string|max:255',
            'amount'        => 'required|numeric|min:0',
            'academic_year' => 'required|string|max:255',
            'due_date'      => 'nullable|date',
        ]);

        $feeStructure->update($request->only('class_id', 'fee_type', 'amount', 'academic_year', 'due_date'));

        return redirect()->route('admin.fee-structure.index')->with('success', 'Fee structure updated successfully.');
    }

    public function destroy(FeeStructure $feeStructure)
    {
        $feeStructure->delete();

        return back()->with('success', 'Fee structure deleted successfully.');
    }
}
