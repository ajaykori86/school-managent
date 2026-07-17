@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div><h2 class="text-gray-700 uppercase font-bold">Add Marks</h2></div>
        <div>
            <a href="{{ route('mark.index') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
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
        <form action="{{ route('mark.store') }}" method="POST" class="px-6 py-8">
            @csrf
            <div class="flex flex-wrap gap-4 mb-6">
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Class</label>
                    <select name="class_id" id="class_id" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                        <option value="">--Select--</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Student</label>
                    <select name="student_id" id="student_id" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                        <option value="">--Select Class First--</option>
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Subject</label>
                    <select name="subject_id" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                        <option value="">--Select--</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex flex-wrap gap-4 mb-6">
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Exam Name</label>
                    <input type="text" name="exam_name" value="{{ old('exam_name') }}" class="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500" required>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Obtained Marks</label>
                    <input type="number" name="obtained_marks" value="{{ old('obtained_marks') }}" min="0" class="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500" required>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Total Marks</label>
                    <input type="number" name="total_marks" value="{{ old('total_marks') }}" min="1" class="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500" required>
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" class="shadow bg-blue-500 hover:bg-blue-400 focus:shadow-outline focus:outline-none text-white font-bold py-2 px-4 rounded">Save Marks</button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        document.getElementById('class_id').addEventListener('change', function() {
            var classId = this.value;
            var studentSelect = document.getElementById('student_id');
            studentSelect.innerHTML = '<option value="">Loading...</option>';
            if (classId) {
                fetch('/mark-students/' + classId)
                    .then(response => response.json())
                    .then(students => {
                        studentSelect.innerHTML = '<option value="">--Select Student--</option>';
                        students.forEach(function(s) {
                            studentSelect.innerHTML += '<option value="' + s.id + '">' + s.name + '</option>';
                        });
                    });
            } else {
                studentSelect.innerHTML = '<option value="">--Select Class First--</option>';
            }
        });
    </script>
    @endpush
@endsection
