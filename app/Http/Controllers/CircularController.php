<?php

namespace App\Http\Controllers;

use App\Models\Circular;
use App\Models\Grade;
use Illuminate\Http\Request;

class CircularController extends Controller
{
    public function index(Request $request)
    {
        $query = Circular::with(['class', 'creator']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('date', $request->month)
                  ->whereYear('date', $request->year);
        }

        $circulars = $query->latest()->paginate(15);

        return view('backend.circulars.index', compact('circulars'));
    }

    public function create()
    {
        $classes = Grade::latest()->get();

        return view('backend.circulars.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'type'        => 'required|in:holiday,trip,general,event',
            'date'        => 'required|date',
            'class_id'    => 'nullable|numeric',
        ]);

        Circular::create([
            'title'       => $request->title,
            'description' => $request->description,
            'type'        => $request->type,
            'date'        => $request->date,
            'class_id'    => $request->class_id,
            'created_by'  => auth()->id(),
        ]);

        return redirect()->route('circular.index');
    }

    public function show(Circular $circular)
    {
        $circular->load(['class', 'creator']);

        return view('backend.circulars.show', compact('circular'));
    }

    public function edit(Circular $circular)
    {
        $classes = Grade::latest()->get();

        return view('backend.circulars.edit', compact('circular', 'classes'));
    }

    public function update(Request $request, Circular $circular)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'type'        => 'required|in:holiday,trip,general,event',
            'date'        => 'required|date',
            'class_id'    => 'nullable|numeric',
        ]);

        $circular->update([
            'title'       => $request->title,
            'description' => $request->description,
            'type'        => $request->type,
            'date'        => $request->date,
            'class_id'    => $request->class_id,
        ]);

        return redirect()->route('circular.index');
    }

    public function destroy(Circular $circular)
    {
        $circular->delete();

        return back();
    }
}
