<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $months = Attendance::select('attendence_date')
            ->orderBy('attendence_date')
            ->get()
            ->groupBy(function ($val) {
                return Carbon::parse($val->attendence_date)->format('Y-m');
            });

        $monthNames = $months->mapWithKeys(function ($items, $key) {
            return [$key => Carbon::createFromDate($key . '-01')->format('F Y')];
        });

        $attendances = collect();
        $selectedMonth = null;
        $selectedClass = null;
        $classes = Grade::with('students')->get();

        if (request()->has('month') && request('month')) {
            $selectedMonth = request('month');

            $query = Attendance::with(['student', 'class'])
                ->whereMonth('attendence_date', Carbon::parse($selectedMonth)->month)
                ->whereYear('attendence_date', Carbon::parse($selectedMonth)->year);

            if (request()->has('class_id') && request('class_id')) {
                $selectedClass = request('class_id');
                $query->where('class_id', $selectedClass);
            }

            $attendances = $query->orderBy('class_id')
                ->orderBy('attendence_date')
                ->get()
                ->groupBy('class_id');
        }

        return view('backend.attendance.index', compact('attendances', 'monthNames', 'selectedMonth', 'classes', 'selectedClass'));
    }

    public function selectClass()
    {
        $classes = Grade::with('teacher.user')->withCount('students')->get();
        return view('backend.attendance.select-class', compact('classes'));
    }

    public function createByTeacher($classid)
    {
        $class = Grade::with(['students', 'subjects', 'teacher'])->findOrFail($classid);

        if (!Auth()->user()->hasRole('Admin')) {
            $teacher = Teacher::findOrFail(auth()->user()->teacher->id);
            if ($teacher->id !== $class->teacher_id) {
                return redirect()->route('home')
                    ->with('status', 'You are not assigned to this class!');
            }
        }

        $today = date('Y-m-d');
        $existingAttendance = Attendance::where('class_id', $classid)
            ->whereDate('attendence_date', $today)
            ->pluck('attendence_status', 'student_id')
            ->map(function ($status) {
                return $status ? 'present' : 'absent';
            })
            ->toArray();

        return view('backend.attendance.create', compact('class', 'existingAttendance'));
    }

    public function store(Request $request)
    {
        $classid = $request->class_id;
        $attenddate = date('Y-m-d');

        $class = Grade::find($classid);

        if (!Auth()->user()->hasRole('Admin')) {
            $teacher = Teacher::findOrFail(auth()->user()->teacher->id);
            if ($teacher->id !== $class->teacher_id) {
                return redirect()->route('teacher.attendance.create', $classid)
                    ->with('status', 'You are not assign for this class attendence!');
            }
        }

        $request->validate([
            'class_id'    => 'required|numeric',
            'attendences' => 'required',
        ]);

        $teacherId = Auth()->user()->hasRole('Admin') ? $class->teacher_id : auth()->user()->teacher->id;

        $dataexist = Attendance::whereDate('attendence_date', $attenddate)
            ->where('class_id', $classid)
            ->get();

        if (count($dataexist) !== 0) {
            foreach ($request->attendences as $studentid => $attendence) {
                $attendence_status = ($attendence == 'present') ? true : false;
                Attendance::where('class_id', $classid)
                    ->where('student_id', $studentid)
                    ->whereDate('attendence_date', $attenddate)
                    ->update(['attendence_status' => $attendence_status]);
            }
            $route = Auth()->user()->hasRole('Admin') ? 'admin.attendance.create' : 'teacher.attendance.create';
            return redirect()->route($route, $classid)->with('status', 'Attendance updated successfully!');
        }

        foreach ($request->attendences as $studentid => $attendence) {
            $attendence_status = ($attendence == 'present') ? true : false;
            Attendance::create([
                'class_id'          => $request->class_id,
                'teacher_id'        => $teacherId,
                'student_id'        => $studentid,
                'attendence_date'   => $attenddate,
                'attendence_status' => $attendence_status,
            ]);
        }

        $route = Auth()->user()->hasRole('Admin') ? 'attendance.index' : 'teacher.attendance.create';
        $routeParams = Auth()->user()->hasRole('Admin') ? [] : $classid;
        return redirect()->route($route, $routeParams)->with('status', 'Attendance taken successfully!');
    }

    public function show($studentId)
    {
        $student = Student::findOrFail($studentId);
        $attendances = Attendance::with('class', 'teacher')
            ->where('student_id', $studentId)
            ->orderBy('attendence_date', 'desc')
            ->get();

        return view('backend.attendance.show', compact('attendances', 'student'));
    }

    public function edit(Attendance $attendance)
    {
        //
    }

    public function update(Request $request, Attendance $attendance)
    {
        //
    }

    public function destroy(Attendance $attendance)
    {
        //
    }
}
