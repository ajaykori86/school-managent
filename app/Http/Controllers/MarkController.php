<?php

namespace App\Http\Controllers;

use App\Models\Mark;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Http\Request;

class MarkController extends Controller
{
    public function index(Request $request)
    {
        $query = Mark::with(['student', 'subject', 'class']);

        if (auth()->user()->hasRole('Parent')) {
            $childIds = auth()->user()->parent->children->pluck('id')->toArray();
            $query->whereIn('student_id', $childIds);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        if ($request->filled('exam_name')) {
            $query->where('exam_name', $request->exam_name);
        }

        $marks = $query->latest()->paginate(20);
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();

        return view('backend.marks.index', compact('marks', 'classes', 'subjects'));
    }

    public function create()
    {
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();

        return view('backend.marks.create', compact('classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'     => 'required|numeric',
            'subject_id'     => 'required|numeric',
            'class_id'       => 'required|numeric',
            'exam_name'      => 'required|string|max:255',
            'obtained_marks' => 'required|numeric|min:0',
            'total_marks'    => 'required|numeric|min:1|gte:obtained_marks',
        ]);

        Mark::create($request->only('student_id', 'subject_id', 'class_id', 'exam_name', 'obtained_marks', 'total_marks'));

        return redirect()->route('mark.index');
    }

    public function edit(Mark $mark)
    {
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();

        return view('backend.marks.edit', compact('mark', 'classes', 'subjects'));
    }

    public function update(Request $request, Mark $mark)
    {
        $request->validate([
            'student_id'     => 'required|numeric',
            'subject_id'     => 'required|numeric',
            'class_id'       => 'required|numeric',
            'exam_name'      => 'required|string|max:255',
            'obtained_marks' => 'required|numeric|min:0',
            'total_marks'    => 'required|numeric|min:1|gte:obtained_marks',
        ]);

        $mark->update($request->only('student_id', 'subject_id', 'class_id', 'exam_name', 'obtained_marks', 'total_marks'));

        return redirect()->route('mark.index');
    }

    public function destroy(Mark $mark)
    {
        $mark->delete();

        return back();
    }

    public function getStudents($classId)
    {
        $students = Student::where('class_id', $classId)
            ->get()
            ->map(function ($student) {
                return [
                    'id'   => $student->id,
                    'name' => $student->name,
                ];
            });

        return response()->json($students);
    }
}
