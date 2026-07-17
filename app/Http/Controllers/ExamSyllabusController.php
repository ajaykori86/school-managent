<?php

namespace App\Http\Controllers;

use App\Models\ExamSyllabus;
use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExamSyllabusController extends Controller
{
    public function index(Request $request)
    {
        $query = ExamSyllabus::with(['class', 'subject']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $examSyllabuses = $query->latest()->paginate(15);
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();

        return view('backend.exam-syllabuses.index', compact('examSyllabuses', 'classes', 'subjects'));
    }

    public function create()
    {
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();

        return view('backend.exam-syllabuses.create', compact('classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'                => 'required|string|max:255',
            'class_id'             => 'required|numeric',
            'subject_id'           => 'required|numeric',
            'description'          => 'required|string',
            'exam_date'            => 'nullable|date',
            'study_material_file'  => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx,txt|max:10240',
        ]);

        $data = $request->only('title', 'class_id', 'subject_id', 'description', 'exam_date');

        if ($request->hasFile('study_material_file')) {
            $data['study_material_file'] = $request->file('study_material_file')->store('exam-syllabus', 'public');
        }

        ExamSyllabus::create($data);

        return redirect()->route('exam-syllabus.index');
    }

    public function edit(ExamSyllabus $examSyllabus)
    {
        $classes = Grade::latest()->get();
        $subjects = Subject::latest()->get();

        return view('backend.exam-syllabuses.edit', compact('examSyllabus', 'classes', 'subjects'));
    }

    public function update(Request $request, ExamSyllabus $examSyllabus)
    {
        $request->validate([
            'title'                => 'required|string|max:255',
            'class_id'             => 'required|numeric',
            'subject_id'           => 'required|numeric',
            'description'          => 'required|string',
            'exam_date'            => 'nullable|date',
            'study_material_file'  => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx,txt|max:10240',
        ]);

        $data = $request->only('title', 'class_id', 'subject_id', 'description', 'exam_date');

        if ($request->hasFile('study_material_file')) {
            if ($examSyllabus->study_material_file && Storage::disk('public')->exists($examSyllabus->study_material_file)) {
                Storage::disk('public')->delete($examSyllabus->study_material_file);
            }
            $data['study_material_file'] = $request->file('study_material_file')->store('exam-syllabus', 'public');
        }

        $examSyllabus->update($data);

        return redirect()->route('exam-syllabus.index');
    }

    public function destroy(ExamSyllabus $examSyllabus)
    {
        $examSyllabus->deleteFile();
        $examSyllabus->delete();

        return back();
    }

    public function download(ExamSyllabus $examSyllabus)
    {
        if (!$examSyllabus->study_material_file) {
            abort(404);
        }

        $path = $examSyllabus->study_material_file;

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->download($path, basename($path));
    }
}
