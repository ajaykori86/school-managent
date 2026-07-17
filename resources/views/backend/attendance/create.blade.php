@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-gray-700 uppercase font-bold">Attendance for {{ $class->class_name }}</h2>
            <p class="text-sm text-gray-500 mt-1">Class Teacher: <span class="font-semibold">{{ $class->teacher->user->name ?? 'Not Assigned' }}</span> | Students: <span class="font-semibold">{{ $class->students->count() }}</span></p>
        </div>
        <div class="flex flex-wrap items-center">
            <a href="{{ route('home') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="long-arrow-alt-left" class="svg-inline--fa fa-long-arrow-alt-left fa-w-14" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M134.059 296H436c6.627 0 12-5.373 12-12v-56c0-6.627-5.373-12-12-12H134.059v-46.059c0-21.382-25.851-32.09-40.971-16.971L7.029 239.029c-9.373 9.373-9.373 24.569 0 33.941l86.059 86.059c15.119 15.119 40.971 4.411 40.971-16.971V296z"></path></svg>
                <span class="ml-2 text-xs font-semibold">Back</span>
            </a>
        </div>
    </div>

    <div class="w-full mt-8 bg-white rounded">
        <div class="flex items-center justify-between px-6 py-6 pb-0">
            <div class="text-sm text-red-600 italic">
                @error('attendences')
                    <span class="border-l-4 border-red-500 px-2">{{ $message }}</span>
                @enderror
                @if(session('status'))
                    <span class="border-l-4 border-red-500 px-2">{{ session('status') }}</span>
                @endif
            </div>
            <h3 class="text-gray-700 uppercase font-bold"> Date: {{ date('Y-m-d') }}</h3>
        </div>

        <div class="w-full px-6 py-6">
            <div class="mb-4">
                <input type="text" id="studentSearch" placeholder="Search by name..." class="block w-full bg-gray-200 border border-gray-200 text-gray-700 py-2 px-4 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
            </div>
            <div class="flex items-center bg-gray-200 rounded-tl rounded-tr">
                <div class="w-4/12 text-left text-gray-600 py-2 px-4 font-semibold">Name</div>
                <div class="w-3/12 text-left text-gray-600 py-2 px-4 font-semibold">Roll</div>
                <div class="w-5/12 text-right text-gray-600 py-2 px-4 font-semibold">Attendence</div>
            </div>
            <form action="{{ Auth()->user()->hasRole('Admin') ? route('admin.attendance.store') : route('teacher.attendance.store') }}" method="POST">
                @csrf
                @foreach ($class->students as $student)
                    @php $status = $existingAttendance[$student->id] ?? null; @endphp
                    <div class="flex items-center justify-between border border-gray-200 student-row" data-name="{{ strtolower($student->name) }}">
                        <div class="w-4/12 text-sm text-left text-gray-600 py-3 px-4 font-semibold">{{ $student->name }}</div>
                        <div class="w-3/12 text-sm text-left text-gray-600 py-3 px-4 font-semibold">{{ $student->roll_number }}</div>
                        <div class="w-5/12 text-sm text-right py-3 px-4 flex items-center justify-end">
                            <label class="block text-gray-500 font-semibold sm:border-r sm:pr-4">
                                <input name="attendences[{{ $student->id }}]" class="leading-tight" type="radio" value="present" {{ $status === 'present' ? 'checked' : '' }}>
                                <span class="text-sm">Present</span>
                            </label>
                            <label class="ml-4 block text-gray-500 font-semibold">
                                <input name="attendences[{{ $student->id }}]" class="leading-tight" type="radio" value="absent" {{ $status === 'absent' ? 'checked' : '' }}>
                                <span class="text-sm">Absent</span>
                            </label>
                        </div>
                        <input type="hidden" name="class_id" value="{{ $student->class_id }}">
                    </div>
                @endforeach
                <div class="mt-6">
                    @if(count($existingAttendance) > 0)
                        <button class="shadow bg-green-500 hover:bg-green-400 focus:shadow-outline focus:outline-none text-white font-bold py-2 px-4 rounded" type="submit">
                            Update Attendance
                        </button>
                    @else
                        <button class="shadow bg-blue-500 hover:bg-blue-400 focus:shadow-outline focus:outline-none text-white font-bold py-2 px-4 rounded" type="submit">
                            Save Attendance
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('studentSearch').addEventListener('input', function() {
            var query = this.value.toLowerCase();
            document.querySelectorAll('.student-row').forEach(function(row) {
                var name = row.getAttribute('data-name');
                row.style.display = name.includes(query) ? '' : 'none';
            });
        });
    </script>
@endsection
