<?php

namespace App\Http\Controllers;

use App\Models\Classwork;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ClassworkController extends Controller
{
    public function index(Request $request)
    {
        $query = Classwork::with(['class', 'subject', 'teacher.user']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }
        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('date', $request->month)
                  ->whereYear('date', $request->year);
        }

        $classworks = $query->latest('date')->paginate(15);
        $classes = Grade::latest()->get();
        $teachers = Teacher::with('user')->latest()->get();

        return view('backend.classworks.index', compact('classworks', 'classes', 'teachers'));
    }

    public function create()
    {
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();

        return view('backend.classworks.create', compact('classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id'    => 'required|numeric',
            'subject_id'  => 'required|numeric',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'date'        => 'required|date',
        ]);

        $teacher = auth()->user()->teacher;

        Classwork::create([
            'class_id'    => $request->class_id,
            'subject_id'  => $request->subject_id,
            'teacher_id'  => $teacher->id,
            'title'       => $request->title,
            'description' => $request->description,
            'date'        => $request->date,
        ]);

        return redirect()->route('classwork.index');
    }

    public function edit(Classwork $classwork)
    {
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();

        return view('backend.classworks.edit', compact('classwork', 'classes', 'subjects'));
    }

    public function update(Request $request, Classwork $classwork)
    {
        $request->validate([
            'class_id'    => 'required|numeric',
            'subject_id'  => 'required|numeric',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'date'        => 'required|date',
        ]);

        $classwork->update($request->only('class_id', 'subject_id', 'title', 'description', 'date'));

        return redirect()->route('classwork.index');
    }

    public function destroy(Classwork $classwork)
    {
        $classwork->delete();

        return back();
    }
}
