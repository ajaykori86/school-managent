@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-gray-700 uppercase font-bold">Edit Timetable Entry</h2>
        </div>
        <div>
            <a href="{{ route('timetable.index') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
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

        <form action="{{ route('timetable.update', $timetable->id) }}" method="POST" class="px-6 py-8">
            @csrf
            @method('PUT')
            <div class="flex flex-wrap gap-4 mb-6">
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Class</label>
                    <select name="class_id" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" {{ $timetable->class_id == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Subject</label>
                    <select name="subject_id" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ $timetable->subject_id == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Teacher</label>
                    <select name="teacher_id" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ $timetable->teacher_id == $teacher->id ? 'selected' : '' }}>{{ $teacher->user->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex flex-wrap gap-4 mb-6">
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Day</label>
                    <select name="day" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                        @foreach(['monday','tuesday','wednesday','thursday','friday','saturday'] as $day)
                            <option value="{{ $day }}" {{ $timetable->day == $day ? 'selected' : '' }}>{{ ucfirst($day) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">Start Time</label>
                    <input type="time" name="start_time" value="{{ \Carbon\Carbon::parse($timetable->start_time)->format('H:i') }}" class="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500" required>
                </div>
                <div class="flex-1">
                    <label class="block text-gray-500 font-bold mb-2">End Time</label>
                    <input type="time" name="end_time" value="{{ \Carbon\Carbon::parse($timetable->end_time)->format('H:i') }}" class="bg-gray-200 appearance-none border-2 border-gray-200 rounded w-full py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:border-blue-500" required>
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" class="shadow bg-blue-500 hover:bg-blue-400 focus:shadow-outline focus:outline-none text-white font-bold py-2 px-4 rounded">Update Timetable</button>
            </div>
        </form>
    </div>

    <div id="availability-warning" class="hidden mt-4 mx-6 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
        <span id="availability-message"></span>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const teacherSelect = document.querySelector('select[name="teacher_id"]');
        const daySelect = document.querySelector('select[name="day"]');
        const startTimeInput = document.querySelector('input[name="start_time"]');
        const endTimeInput = document.querySelector('input[name="end_time"]');
        const warningBox = document.getElementById('availability-warning');
        const warningMessage = document.getElementById('availability-message');
        let debounceTimer;

        function checkAvailability() {
            const teacherId = teacherSelect.value;
            const day = daySelect.value;
            const startTime = startTimeInput.value;
            const endTime = endTimeInput.value;

            if (!teacherId || !day || !startTime || !endTime) {
                warningBox.classList.add('hidden');
                return;
            }

            fetch('{{ route("timetable.check-availability") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    teacher_id: teacherId,
                    day: day,
                    start_time: startTime,
                    end_time: endTime,
                    exclude_id: {{ $timetable->id }}
                })
            })
            .then(response => response.json())
            .then(data => {
                if (!data.available) {
                    warningMessage.textContent = data.message;
                    warningBox.classList.remove('hidden');
                } else {
                    warningBox.classList.add('hidden');
                }
            });
        }

        [teacherSelect, daySelect, startTimeInput, endTimeInput].forEach(el => {
            el.addEventListener('change', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(checkAvailability, 300);
            });
        });
    });
</script>
@endpush
