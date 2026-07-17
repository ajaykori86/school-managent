<?php

namespace App\Http\Controllers;

use App\Models\Homework;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class HomeworkController extends Controller
{
    public function index(Request $request)
    {
        $query = Homework::with(['class', 'subject', 'teacher.user']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }
        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('assigned_date', $request->month)
                  ->whereYear('assigned_date', $request->year);
        }

        $homeworks = $query->latest('assigned_date')->paginate(15);
        $classes = Grade::latest()->get();
        $teachers = Teacher::with('user')->latest()->get();

        return view('backend.homeworks.index', compact('homeworks', 'classes', 'teachers'));
    }

    public function create()
    {
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();

        return view('backend.homeworks.create', compact('classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id'       => 'required|numeric',
            'subject_id'     => 'required|numeric',
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'assigned_date'  => 'required|date',
            'due_date'       => 'required|date|after_or_equal:assigned_date',
        ]);

        $teacher = auth()->user()->teacher;

        Homework::create([
            'class_id'      => $request->class_id,
            'subject_id'    => $request->subject_id,
            'teacher_id'    => $teacher->id,
            'title'         => $request->title,
            'description'   => $request->description,
            'assigned_date' => $request->assigned_date,
            'due_date'      => $request->due_date,
        ]);

        return redirect()->route('homework.index');
    }

    public function edit(Homework $homework)
    {
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();

        return view('backend.homeworks.edit', compact('homework', 'classes', 'subjects'));
    }

    public function update(Request $request, Homework $homework)
    {
        $request->validate([
            'class_id'       => 'required|numeric',
            'subject_id'     => 'required|numeric',
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'assigned_date'  => 'required|date',
            'due_date'       => 'required|date|after_or_equal:assigned_date',
        ]);

        $homework->update($request->only('class_id', 'subject_id', 'title', 'description', 'assigned_date', 'due_date'));

        return redirect()->route('homework.index');
    }

    public function destroy(Homework $homework)
    {
        $homework->delete();

        return back();
    }
}
