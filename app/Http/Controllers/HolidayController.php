<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function index(Request $request)
    {
        $query = Holiday::query();

        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('from_date', $request->month)
                  ->whereYear('from_date', $request->year);
        }

        $holidays = $query->orderBy('from_date', 'desc')->paginate(15);

        return view('backend.holidays.index', compact('holidays'));
    }

    public function create()
    {
        return view('backend.holidays.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'from_date'   => 'required|date',
            'to_date'     => 'required|date|after_or_equal:from_date',
        ]);

        Holiday::create($request->only('title', 'description', 'from_date', 'to_date'));

        return redirect()->route('holiday.index');
    }

    public function edit(Holiday $holiday)
    {
        return view('backend.holidays.edit', compact('holiday'));
    }

    public function update(Request $request, Holiday $holiday)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'from_date'   => 'required|date',
            'to_date'     => 'required|date|after_or_equal:from_date',
        ]);

        $holiday->update($request->only('title', 'description', 'from_date', 'to_date'));

        return redirect()->route('holiday.index');
    }

    public function destroy(Holiday $holiday)
    {
        $holiday->delete();

        return back();
    }
}
