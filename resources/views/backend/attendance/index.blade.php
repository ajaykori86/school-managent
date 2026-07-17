@extends('layouts.app')

@section('content')
    <div class="create">

        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-gray-700 uppercase font-bold">Student Attendance Report</h2>
            </div>
            <div class="flex flex-wrap items-center">
                <a href="{{ route('home') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                    <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M134.059 296H436c6.627 0 12-5.373 12-12v-56c0-6.627-5.373-12-12-12H134.059v-46.059c0-21.382-25.851-32.09-40.971-16.971L7.029 239.029c-9.373 9.373-9.373 24.569 0 33.941l86.059 86.059c15.119 15.119 40.971 4.411 40.971-16.971V296z"/></svg>
                    <span class="ml-2 text-xs font-semibold">Back</span>
                </a>
            </div>
        </div>

        <div class="w-full mt-8 bg-white rounded">
            <form action="{{ route('attendance.index') }}" method="GET" class="flex flex-wrap items-end gap-4 px-6 py-6 pb-0">
                <div>
                    <label class="block text-gray-500 font-bold text-sm mb-1">Month</label>
                    <select name="month" class="block appearance-none bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
                        <option value="">--All Months--</option>
                        @foreach ($monthNames as $value => $label)
                            <option value="{{ $value }}" {{ $selectedMonth == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-500 font-bold text-sm mb-1">Class</label>
                    <select name="class_id" class="block appearance-none bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
                        <option value="">--All Classes--</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button class="shadow bg-blue-500 hover:bg-blue-400 text-white font-bold py-2 px-4 rounded text-sm" type="submit">Show Report</button>
                    <a href="{{ route('attendance.index') }}" class="shadow bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded text-sm ml-2">Reset</a>
                </div>
            </form>

            <div class="w-full px-6 py-6">
                @if ($selectedMonth)
                    @forelse ($attendances as $classId => $records)
                        @php $className = $records->first()->class->class_name ?? 'N/A'; @endphp
                        <div class="mb-8">
                            <h3 class="bg-gray-300 text-gray-700 font-bold uppercase px-4 py-2 rounded-t">
                                Class: {{ $className }}
                            </h3>
                            <div class="overflow-x-auto">
                                <table class="w-full border border-gray-300">
                                    <thead>
                                        <tr class="bg-gray-200 text-gray-600 text-sm uppercase">
                                            <th class="px-4 py-3 text-left border border-gray-300">Student Name</th>
                                            @php $dates = $records->pluck('attendence_date')->unique()->sort()->values(); @endphp
                                            @foreach ($dates as $date)
                                                <th class="px-3 py-3 text-center border border-gray-300 min-w-[60px]">
                                                    {{ \Carbon\Carbon::parse($date)->format('d') }}<br>
                                                    <span class="text-xs font-normal">{{ \Carbon\Carbon::parse($date)->format('M') }}</span>
                                                </th>
                                            @endforeach
                                            <th class="px-4 py-3 text-center border border-gray-300">Present</th>
                                            <th class="px-4 py-3 text-center border border-gray-300">Absent</th>
                                            <th class="px-4 py-3 text-center border border-gray-300">Total %</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $students = $records->groupBy('student_id'); @endphp
                                        @foreach ($students as $studentId => $studentRecords)
                                            @php $studentName = $studentRecords->first()->student->name ?? 'N/A'; @endphp
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-2 border border-gray-300 font-semibold text-gray-700">{{ $studentName }}</td>
                                                @foreach ($dates as $date)
                                                    @php $rec = $studentRecords->where('attendence_date', $date)->first(); @endphp
                                                    <td class="px-3 py-2 border border-gray-300 text-center">
                                                        @if ($rec)
                                                            @if ($rec->attendence_status)
                                                                <span class="inline-block bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">P</span>
                                                            @else
                                                                <span class="inline-block bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">A</span>
                                                            @endif
                                                        @else
                                                            <span class="text-gray-400">-</span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                                @php
                                                    $presentCount = $studentRecords->where('attendence_status', true)->count();
                                                    $absentCount = $studentRecords->where('attendence_status', false)->count();
                                                    $total = $presentCount + $absentCount;
                                                    $percentage = $total > 0 ? round(($presentCount / $total) * 100, 1) : 0;
                                                @endphp
                                                <td class="px-4 py-2 border border-gray-300 text-center">
                                                    <span class="text-green-600 font-bold">{{ $presentCount }}</span>
                                                </td>
                                                <td class="px-4 py-2 border border-gray-300 text-center">
                                                    <span class="text-red-600 font-bold">{{ $absentCount }}</span>
                                                </td>
                                                <td class="px-4 py-2 border border-gray-300 text-center">
                                                    <span class="font-bold {{ $percentage >= 75 ? 'text-green-600' : ($percentage >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                                        {{ $percentage }}%
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-6 text-center text-gray-500">No attendance records found for the selected period.</div>
                    @endforelse
                @else
                    <div class="px-4 py-6 text-center text-gray-500">Please select a month to view attendance report.</div>
                @endif
            </div>
        </div>

    </div>
@endsection
