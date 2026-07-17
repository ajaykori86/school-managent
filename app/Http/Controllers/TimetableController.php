<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index(Request $request)
    {
        $query = Timetable::with(['class', 'subject', 'teacher']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $timetables = $query->orderBy('day')->orderBy('start_time')->paginate(20);
        $classes = Grade::latest()->get();

        return view('backend.timetables.index', compact('timetables', 'classes'));
    }

    public function create()
    {
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();
        $teachers = Teacher::latest()->get();

        return view('backend.timetables.create', compact('classes', 'subjects', 'teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id'    => 'required|numeric',
            'subject_id'  => 'required|numeric',
            'teacher_id'  => 'required|numeric',
            'day'         => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
        ]);

        $overlap = Timetable::where('teacher_id', $request->teacher_id)
            ->where('day', $request->day)
            ->where('start_time', '<', $request->end_time)
            ->where('end_time', '>', $request->start_time)
            ->exists();

        if ($overlap) {
            return back()->withErrors(['teacher_id' => 'This teacher is already assigned to another class during this time slot.'])->withInput();
        }

        Timetable::create($request->only('class_id', 'subject_id', 'teacher_id', 'day', 'start_time', 'end_time'));

        return redirect()->route('timetable.index');
    }

    public function edit(Timetable $timetable)
    {
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();
        $teachers = Teacher::latest()->get();

        return view('backend.timetables.edit', compact('timetable', 'classes', 'subjects', 'teachers'));
    }

    public function update(Request $request, Timetable $timetable)
    {
        $request->validate([
            'class_id'    => 'required|numeric',
            'subject_id'  => 'required|numeric',
            'teacher_id'  => 'required|numeric',
            'day'         => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
        ]);

        $overlap = Timetable::where('teacher_id', $request->teacher_id)
            ->where('day', $request->day)
            ->where('id', '!=', $timetable->id)
            ->where('start_time', '<', $request->end_time)
            ->where('end_time', '>', $request->start_time)
            ->exists();

        if ($overlap) {
            return back()->withErrors(['teacher_id' => 'This teacher is already assigned to another class during this time slot.'])->withInput();
        }

        $timetable->update($request->only('class_id', 'subject_id', 'teacher_id', 'day', 'start_time', 'end_time'));

        return redirect()->route('timetable.index');
    }

    public function destroy(Timetable $timetable)
    {
        $timetable->delete();

        return back();
    }

    public function checkTeacherAvailability(Request $request)
    {
        $teacherId = $request->teacher_id;
        $day = $request->day;
        $startTime = $request->start_time;
        $endTime = $request->end_time;
        $excludeId = $request->exclude_id;

        if (!$teacherId || !$day || !$startTime || !$endTime) {
            return response()->json(['available' => true]);
        }

        $query = Timetable::where('teacher_id', $teacherId)
            ->where('day', $day)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $conflict = $query->with(['class', 'subject'])->first();

        if ($conflict) {
            return response()->json([
                'available' => false,
                'message' => 'This teacher is already assigned to ' . $conflict->subject->name . ' for ' . $conflict->class->class_name . ' (' . ucfirst($conflict->day) . ' ' . $conflict->start_time . ' - ' . $conflict->end_time . ')',
            ]);
        }

        return response()->json(['available' => true]);
    }
}
