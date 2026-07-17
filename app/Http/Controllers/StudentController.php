<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Grade;
use App\Models\Parents;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class StudentController extends Controller
{
    public function index()
    {
        $query = Student::with('class')->latest();

        if (request()->has('search') && request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (request()->has('class_id') && request('class_id')) {
            $query->where('class_id', request('class_id'));
        }

        $students = $query->paginate(10)->appends(request()->query());
        $classes = Grade::latest()->get();

        return view('backend.students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = Grade::latest()->get();
        $parents = Parents::latest()->get();
        $nextRollNumber = 1;

        return view('backend.students.create', compact('classes', 'parents', 'nextRollNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|string|email|max:255|unique:users',
            'password'          => 'required|string|min:8',
            'parent_id'         => 'required|numeric',
            'class_id'          => 'required|numeric',
            'gender'            => 'required|string',
            'dateofbirth'       => 'required|date',
        ]);

        $nextRollNumber = Student::where('class_id', $request->class_id)->max('roll_number') + 1;

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($request->hasFile('profile_picture')) {
            $profile = Str::slug($user->name).'-'.$user->id.'.'.$request->profile_picture->getClientOriginalExtension();
            $request->profile_picture->move(public_path('images/profile'), $profile);
        } else {
            $profile = 'avatar.png';
        }
        $user->update([
            'profile_picture' => $profile,
        ]);

        $user->student()->create([
            'name'              => $request->name,
            'email'             => $request->email,
            'profile_picture'   => $profile,
            'parent_id'         => $request->parent_id,
            'class_id'          => $request->class_id,
            'roll_number'       => $nextRollNumber,
            'gender'            => $request->gender,
            'phone'             => '',
            'dateofbirth'       => Carbon::parse($request->dateofbirth)->format('Y-m-d'),
            'current_address'   => '',
            'permanent_address' => '',
        ]);

        $user->assignRole('Student');

        return redirect()->route('student.index');
    }

    public function show(Student $student)
    {
        $class = Grade::with('subjects')->where('id', $student->class_id)->first();

        return view('backend.students.show', compact('class', 'student'));
    }

    public function edit(Student $student)
    {
        $classes = Grade::latest()->get();
        $parents = Parents::latest()->get();

        return view('backend.students.edit', compact('classes', 'parents', 'student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|string|email|max:255|unique:users,email,'.$student->user_id,
            'parent_id'         => 'required|numeric',
            'class_id'          => 'required|numeric',
            'roll_number'       => [
                'required',
                'numeric',
                Rule::unique('students')->ignore($student->id)->where(function ($query) use ($request) {
                    return $query->where('class_id', $request->class_id);
                }),
            ],
            'gender'            => 'required|string',
            'dateofbirth'       => 'required|date',
        ]);

        if ($request->hasFile('profile_picture')) {
            $profile = Str::slug($student->name).'-'.$student->user->id.'.'.$request->profile_picture->getClientOriginalExtension();
            $request->profile_picture->move(public_path('images/profile'), $profile);
        } else {
            $profile = $student->profile_picture ?? $student->user->profile_picture ?? 'avatar.png';
        }

        $student->user()->update([
            'name'            => $request->name,
            'email'           => $request->email,
            'profile_picture' => $profile,
        ]);

        $student->update([
            'name'              => $request->name,
            'email'             => $request->email,
            'profile_picture'   => $profile,
            'parent_id'         => $request->parent_id,
            'class_id'          => $request->class_id,
            'roll_number'       => $request->roll_number,
            'gender'            => $request->gender,
            'dateofbirth'       => Carbon::parse($request->dateofbirth)->format('Y-m-d'),
        ]);

        return redirect()->route('student.index');
    }

    public function destroy(Student $student)
    {
        $user = User::findOrFail($student->user_id);
        $user->student()->delete();
        $user->removeRole('Student');

        if ($user->delete()) {
            if ($student->profile_picture && $student->profile_picture != 'avatar.png') {
                $image_path = public_path().'/images/profile/'.$student->profile_picture;
                if (is_file($image_path) && file_exists($image_path)) {
                    unlink($image_path);
                }
            }
        }

        return back();
    }

    public function getNextRollNumber($classId)
    {
        $next = Student::where('class_id', $classId)->max('roll_number') + 1;
        return response()->json(['roll_number' => $next]);
    }
}
