@extends('layouts.app')

@section('content')
    <div class="create">

        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-gray-700 uppercase font-bold">Attendance Record</h2>
            </div>
            <div class="flex flex-wrap items-center">
                <a href="{{ url()->previous() }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                    <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M134.059 296H436c6.627 0 12-5.373 12-12v-56c0-6.627-5.373-12-12-12H134.059v-46.059c0-21.382-25.851-32.09-40.971-16.971L7.029 239.029c-9.373 9.373-9.373 24.569 0 33.941l86.059 86.059c15.119 15.119 40.971 4.411 40.971-16.971V296z"/></svg>
                    <span class="ml-2 text-xs font-semibold">Back</span>
                </a>
            </div>
        </div>

        <div class="w-full mt-8 bg-white rounded">
            <div class="px-6 py-4 border-b">
                <h3 class="text-gray-700 uppercase font-bold">{{ $student->name ?? '' }}</h3>
                <p class="text-sm text-gray-500">Class: {{ $student->class->class_name ?? 'N/A' }}</p>
            </div>

            <div class="w-full px-6 py-6">
                @if ($attendances->count())
                    @php
                        $presentCount = $attendances->where('attendence_status', true)->count();
                        $absentCount = $attendances->where('attendence_status', false)->count();
                        $total = $presentCount + $absentCount;
                        $percentage = $total > 0 ? round(($presentCount / $total) * 100, 1) : 0;
                    @endphp

                    <div class="flex gap-4 mb-6">
                        <div class="bg-green-100 border border-green-300 rounded px-4 py-2 text-center">
                            <div class="text-2xl font-bold text-green-600">{{ $presentCount }}</div>
                            <div class="text-xs text-green-700 uppercase">Present</div>
                        </div>
                        <div class="bg-red-100 border border-red-300 rounded px-4 py-2 text-center">
                            <div class="text-2xl font-bold text-red-600">{{ $absentCount }}</div>
                            <div class="text-xs text-red-700 uppercase">Absent</div>
                        </div>
                        <div class="bg-blue-100 border border-blue-300 rounded px-4 py-2 text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ $percentage }}%</div>
                            <div class="text-xs text-blue-700 uppercase">Attendance</div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full border border-gray-300">
                            <thead>
                                <tr class="bg-gray-200 text-gray-600 text-sm uppercase">
                                    <th class="px-4 py-3 text-left border border-gray-300">#</th>
                                    <th class="px-4 py-3 text-left border border-gray-300">Date</th>
                                    <th class="px-4 py-3 text-left border border-gray-300">Class</th>
                                    <th class="px-4 py-3 text-left border border-gray-300">Teacher</th>
                                    <th class="px-4 py-3 text-center border border-gray-300">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($attendances as $index => $attendance)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 border border-gray-300 text-gray-600">{{ $index + 1 }}</td>
                                        <td class="px-4 py-2 border border-gray-300 font-semibold text-gray-700">
                                            {{ \Carbon\Carbon::parse($attendance->attendence_date)->format('d M Y (l)') }}
                                        </td>
                                        <td class="px-4 py-2 border border-gray-300 text-gray-700">
                                            {{ $attendance->class->class_name ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-2 border border-gray-300 text-gray-700">
                                            {{ $attendance->teacher->user->name ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-2 border border-gray-300 text-center">
                                            @if ($attendance->attendence_status)
                                                <span class="inline-block bg-green-500 text-white text-xs font-bold px-3 py-1 rounded">Present</span>
                                            @else
                                                <span class="inline-block bg-red-500 text-white text-xs font-bold px-3 py-1 rounded">Absent</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-4 py-6 text-center text-gray-500">No attendance records found.</div>
                @endif
            </div>
        </div>

    </div>
@endsection
