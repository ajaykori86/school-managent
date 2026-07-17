<?php

namespace App\Http\Controllers;

use App\Models\ExamTimetable;
use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Http\Request;

class ExamTimetableController extends Controller
{
    public function index(Request $request)
    {
        $query = ExamTimetable::with(['class', 'subject']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('exam_name')) {
            $query->where('exam_name', $request->exam_name);
        }

        $examTimetables = $query->orderBy('exam_date')->paginate(20);
        $classes = Grade::latest()->get();

        return view('backend.exam-timetables.index', compact('examTimetables', 'classes'));
    }

    public function create()
    {
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();

        return view('backend.exam-timetables.create', compact('classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'exam_name'  => 'required|string|max:255',
            'class_id'   => 'required|numeric',
            'subject_id' => 'required|numeric',
            'exam_date'  => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
            'room_number'=> 'nullable|string|max:50',
        ]);

        ExamTimetable::create($request->only('exam_name', 'class_id', 'subject_id', 'exam_date', 'start_time', 'end_time', 'room_number'));

        return redirect()->route('exam-timetable.index');
    }

    public function edit(ExamTimetable $examTimetable)
    {
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();

        return view('backend.exam-timetables.edit', compact('examTimetable', 'classes', 'subjects'));
    }

    public function update(Request $request, ExamTimetable $examTimetable)
    {
        $request->validate([
            'exam_name'  => 'required|string|max:255',
            'class_id'   => 'required|numeric',
            'subject_id' => 'required|numeric',
            'exam_date'  => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
            'room_number'=> 'nullable|string|max:50',
        ]);

        $examTimetable->update($request->only('exam_name', 'class_id', 'subject_id', 'exam_date', 'start_time', 'end_time', 'room_number'));

        return redirect()->route('exam-timetable.index');
    }

    public function destroy(ExamTimetable $examTimetable)
    {
        $examTimetable->delete();

        return back();
    }
}
