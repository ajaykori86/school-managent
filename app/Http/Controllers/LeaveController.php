<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $query = Leave::with(['user', 'approver']);

        if (auth()->user()->hasRole('Student')) {
            $query->where('user_id', auth()->id());
        } elseif (auth()->user()->hasRole('Teacher')) {
            $query->where('user_id', auth()->id());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leaves = $query->latest()->paginate(15);

        return view('backend.leaves.index', compact('leaves'));
    }

    public function create()
    {
        return view('backend.leaves.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'reason'      => 'required|string|max:255',
            'description' => 'nullable|string',
            'from_date'   => 'required|date',
            'to_date'     => 'required|date|after_or_equal:from_date',
        ]);

        Leave::create([
            'user_id'     => auth()->id(),
            'reason'      => $request->reason,
            'description' => $request->description,
            'from_date'   => $request->from_date,
            'to_date'     => $request->to_date,
            'status'      => 'pending',
        ]);

        return redirect()->route('leave.index');
    }

    public function show(Leave $leave)
    {
        $leave->load(['user', 'approver']);

        return view('backend.leaves.show', compact('leave'));
    }

    public function approve(Leave $leave)
    {
        $leave->update([
            'status'     => 'approved',
            'approved_by' => auth()->id(),
        ]);

        return back()->with('status', 'Leave approved successfully!');
    }

    public function reject(Leave $leave)
    {
        $leave->update([
            'status'     => 'rejected',
            'approved_by' => auth()->id(),
        ]);

        return back()->with('status', 'Leave rejected successfully!');
    }

    public function destroy(Leave $leave)
    {
        $leave->delete();

        return back();
    }
}
