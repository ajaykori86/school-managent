@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-gray-700 uppercase font-bold">Timetable</h2>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @role('Admin|Teacher')
            <a href="{{ route('timetable.create') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"/></svg>
                <span class="ml-2 text-xs font-semibold">Add Timetable</span>
            </a>
            @endrole
            <a href="{{ route('home') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M134.059 296H436c6.627 0 12-5.373 12-12v-56c0-6.627-5.373-12-12-12H134.059v-46.059c0-21.382-25.851-32.09-40.971-16.971L7.029 239.029c-9.373 9.373-9.373 24.569 0 33.941l86.059 86.059c15.119 15.119 40.971 4.411 40.971-16.971V296z"/></svg>
                <span class="ml-2 text-xs font-semibold">Back</span>
            </a>
        </div>
    </div>

    <div class="w-full bg-white rounded mb-6">
        <form action="{{ route('timetable.index') }}" method="GET" class="flex flex-wrap items-center px-6 py-4 gap-4">
            <div>
                <label class="block text-gray-500 font-bold text-sm mb-1">Class</label>
                <select name="class_id" class="block appearance-none bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
                    <option value="">--All Classes--</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="pt-5">
                <button class="shadow bg-blue-500 hover:bg-blue-400 text-white font-bold py-2 px-4 rounded text-sm" type="submit">Filter</button>
                <a href="{{ route('timetable.index') }}" class="shadow bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded text-sm ml-2">Reset</a>
            </div>
        </form>
    </div>

    @php
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        $grouped = $timetables->groupBy(fn($t) => $t->class->class_name);
    @endphp

    <div class="bg-white rounded p-4">
        @if($timetables->isEmpty())
            <div class="text-center text-gray-500 py-6">No timetable entries found.</div>
        @else
            @foreach ($grouped as $className => $entries)
                <div class="mb-6">
                    {{-- Class Header --}}
                    <div class="flex items-center gap-3 mb-3 bg-blue-500 text-white px-4 py-2 rounded">
                        <svg class="w-4 h-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path fill="currentColor" d="M320 32c-8.1 0-16.1 1.4-23.7 4.1L15.8 137.4C6.3 140.9 0 149.9 0 160s6.3 19.1 15.8 22.6l57.4 20.9C57.6 193.5 64 179.6 64 164c0-26.5-21.5-48-48-48S-32 137.5-32 164s21.5 48 48 48c4.3 0 8.5-.5 12.5-1.5l4.5 16.4C27 231.3 25.6 235.6 25.6 240v16c0 50.4 42 91.6 92.5 95.4L186 416h148l-32-64.6c50.5-3.8 92.5-45 92.5-95.4v-16c0-4.4-1.4-8.7-3.9-12.2l4.5-16.4c4 .9 8.2 1.5 12.5 1.5 26.5 0 48-21.5 48-48s-21.5-48-48-48-48 21.5-48 48c0 15.6 6.4 29.5 16.2 39.4l57.4 20.9c9.5 3.4 15.8 12.5 15.8 22.1s-6.3 18.7-15.8 22.2L343.7 363.9c7.6 2.7 15.6 4.1 23.7 4.1s16.1-1.4 23.7-4.1L624.2 260.6c9.5-3.4 15.8-12.5 15.8-22.1s-6.3-18.7-15.8-22.2L544.7 161.4c7.6-2.7 15.6-4.1 23.7-4.1C596.7 157.3 640 200.6 640 253.1v33.8c0 45.2-31.7 83.8-75 93.5L384 416 320 352l-64 64-64-64-81 0c-43.3-9.7-75-48.3-75-93.5V253.1C136 200.6 179.3 157.3 232 157.3c8.1 0 16.1 1.4 23.7 4.1L320 182.2l64.3-20.8z"/></svg>
                        <span class="font-bold text-lg">Class {{ $className }}</span>
                        <span class="bg-blue-400 text-white text-xs px-2 py-0.5 rounded-full">{{ $entries->count() }} {{ Str::plural('period', $entries->count()) }}</span>
                    </div>

                    {{-- Days --}}
                    @foreach ($days as $day)
                        @php
                            $dayEntries = $entries->filter(fn($t) => $t->day === $day)->sortBy('start_time');
                        @endphp
                        @if($dayEntries->count() > 0)
                            <div class="ml-4 mb-3">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-xs font-bold text-blue-700 bg-blue-100 px-2 py-0.5 rounded uppercase">{{ ucfirst($day) }}</span>
                                </div>
                                <div class="ml-2 space-y-1">
                                    @foreach ($dayEntries as $t)
                                        <div class="flex items-center gap-4 py-2 px-3 bg-gray-50 rounded text-sm border border-gray-100">
                                            <div class="w-36 text-gray-500 font-mono text-xs">
                                                {{ \Carbon\Carbon::parse($t->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($t->end_time)->format('h:i A') }}
                                            </div>
                                            <div class="w-36">
                                                <span class="inline-block px-2 py-0.5 bg-green-100 text-green-700 text-xs font-semibold rounded">{{ $t->subject->name }}</span>
                                            </div>
                                            <div class="text-gray-600 text-xs">{{ $t->teacher->user->name }}</div>
                                            @role('Admin|Teacher')
                                            <div class="ml-auto flex items-center gap-2">
                                                <a href="{{ route('timetable.edit', $t->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white text-xs py-1 px-2 rounded" title="Edit">Edit</a>
                                                <form action="{{ route('timetable.destroy', $t->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this entry?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs py-1 px-2 rounded" title="Delete">Delete</button>
                                                </form>
                                            </div>
                                            @endrole
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        @endif
    </div>
    <div class="mt-4">{{ $timetables->links() }}</div>
@endsection
