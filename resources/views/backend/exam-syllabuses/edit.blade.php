@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div><h2 class="text-gray-700 uppercase font-bold">Edit Exam Syllabus</h2></div>
        <div>
            <a href="{{ route('exam-syllabus.index') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M134.059 296H436c6.627 0 12-5.373 12-12v-56c0-6.627-5.373-12-12-12H134.059v-46.059c0-21.382-25.851-32.09-40.971-16.971L7.029 239.029c-9.373 9.373-9.373 24.569 0 33.941l86.059 86.059c15.119 15.119 40.971 4.411 40.971-16.971V296z"/></svg>
                <span class="ml-2 text-xs font-semibold">Back</span>
            </a>
        </div>
    </div>
    <div class="w-full mt-8 bg-white rounded">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 mx-6 mt-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('exam-syllabus.update', $examSyllabus->id) }}" method="POST" enctype="multipart/form-data" class="px-6 py-8">
            @csrf @method('PUT')
            <div class="mb-6">
                <label class="block text-gray-500 font-bold mb-2">Title</label>
                <input type="text" name="title" value="{{ old('title', $examSyllabus->title) }}" class="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500" required>
            </div>
            <div class="flex flex-wrap gap-4 mb-6">
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Class</label>
                    <select name="class_id" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" {{ $examSyllabus->class_id == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Subject</label>
                    <select name="subject_id" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ $examSyllabus->subject_id == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Exam Date</label>
                    <input type="date" name="exam_date" value="{{ old('exam_date', $examSyllabus->exam_date) }}" class="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500">
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-gray-500 font-bold mb-2">Syllabus Description</label>
                <textarea name="description" rows="5" class="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500" required>{{ old('description', $examSyllabus->description) }}</textarea>
            </div>
            <div class="mb-6">
                <label class="block text-gray-500 font-bold mb-2">Study Material</label>
                @if($examSyllabus->study_material_file)
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-sm text-green-600 font-semibold">Current: {{ basename($examSyllabus->study_material_file) }}</span>
                        <a href="{{ route('exam-syllabus.download', $examSyllabus->id) }}" class="text-xs text-blue-500 underline">Download</a>
                    </div>
                @endif
                <input type="file" name="study_material_file" accept=".pdf,.ppt,.pptx,.doc,.docx,.txt" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-xs text-gray-400 mt-1">PDF, PPT, DOC, TXT. Max 10MB. Leave empty to keep current file.</p>
            </div>
            <div class="mt-6">
                <button type="submit" class="shadow bg-blue-500 hover:bg-blue-400 focus:shadow-outline focus:outline-none text-white font-bold py-2 px-4 rounded">Update Syllabus</button>
            </div>
        </form>
    </div>
@endsection
