@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-gray-700 uppercase font-bold">Exam Syllabus</h2>
        </div>
        <div class="flex items-center gap-2">
            @role('Admin')
            <a href="{{ route('exam-syllabus.create') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"/></svg>
                <span class="ml-2 text-xs font-semibold">Add Syllabus</span>
            </a>
            @endrole
        </div>
    </div>

    <div class="w-full bg-white rounded mb-6">
        <form action="{{ route('exam-syllabus.index') }}" method="GET" class="flex flex-wrap items-center px-6 py-4 gap-4">
            <div>
                <label class="block text-gray-500 font-bold text-sm mb-1">Class</label>
                <select name="class_id" class="block appearance-none bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
                    <option value="">--All--</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-gray-500 font-bold text-sm mb-1">Subject</label>
                <select name="subject_id" class="block appearance-none bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
                    <option value="">--All--</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="pt-5">
                <button class="shadow bg-blue-500 hover:bg-blue-400 text-white font-bold py-2 px-4 rounded text-sm" type="submit">Filter</button>
                <a href="{{ route('exam-syllabus.index') }}" class="shadow bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded text-sm ml-2">Reset</a>
            </div>
        </form>
    </div>

    @forelse ($examSyllabuses as $syllabus)
        <div class="bg-white rounded p-4 mb-4 border border-gray-200">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <h3 class="font-bold text-gray-700 text-lg">{{ $syllabus->title }}</h3>
                    <div class="flex items-center gap-3 text-sm text-gray-500 mt-1">
                        <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded text-xs font-semibold">{{ $syllabus->class->class_name }}</span>
                        <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs font-semibold">{{ $syllabus->subject->name }}</span>
                        @if($syllabus->exam_date)
                            <span class="text-xs">Exam: {{ \Carbon\Carbon::parse($syllabus->exam_date)->format('d M Y') }}</span>
                        @endif
                    </div>
                </div>
                @role('Admin')
                <div class="flex items-center gap-2">
                    <a href="{{ route('exam-syllabus.edit', $syllabus->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white text-xs py-1 px-2 rounded">Edit</a>
                    <form action="{{ route('exam-syllabus.destroy', $syllabus->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this syllabus?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs py-1 px-2 rounded">Delete</button>
                    </form>
                </div>
                @endrole
            </div>
            <p class="text-sm text-gray-600 mb-3">{{ $syllabus->description }}</p>

            @if($syllabus->study_material_file)
                <a href="{{ route('exam-syllabus.download', $syllabus->id) }}" class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold px-3 py-1.5 rounded">
                    <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><path fill="currentColor" " d="M288 32c-8.1 0-16.1 1.4-23.7 4.1L15.8 137.4C6.3 140.9 0 149.9 0 160s6.3 19.1 15.8 22.6l136.3 49.8c4.6-10.7 11.6-20.6 20.7-28.6V288H96c-17.7 0-32 14.3-32 32V448c0 17.7 14.3 32 32 32H256V384h64v96H480c17.7 0 32-14.3 32-32V320c0-17.7-14.3-32-32-32H352V193.6c9.1 8 16.1 17.9 20.7 28.6l136.3-49.8c9.5-3.5 15.8-12.5 15.8-22.1s-6.3-18.7-15.8-22.2L311.7 36.1C304.1 33.4 296.1 32 288 32z"/></svg>
                    Download Study Material
                </a>
            @endif
        </div>
    @empty
        <div class="bg-white rounded p-6 text-center text-gray-500">No exam syllabus found.</div>
    @endforelse

    <div class="mt-4">{{ $examSyllabuses->links() }}</div>
@endsection
