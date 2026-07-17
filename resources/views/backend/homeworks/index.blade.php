@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div><h2 class="text-gray-700 uppercase font-bold">Homework</h2></div>
        <div class="flex items-center gap-2">
            @role('Teacher')
            <a href="{{ route('homework.create') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"/></svg>
                <span class="ml-2 text-xs font-semibold">Add Homework</span>
            </a>
            @endrole
        </div>
    </div>

    <div class="w-full bg-white rounded mb-6">
        <form action="{{ route('homework.index') }}" method="GET" class="flex flex-wrap items-center px-6 py-4 gap-4">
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
                <label class="block text-gray-500 font-bold text-sm mb-1">Teacher</label>
                <select name="teacher_id" class="block appearance-none bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
                    <option value="">--All--</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>{{ $teacher->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-gray-500 font-bold text-sm mb-1">Month</label>
                <select name="month" class="block appearance-none bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
                    <option value="">--Month--</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ Carbon\Carbon::create()->month($m)->format('F') }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-gray-500 font-bold text-sm mb-1">Year</label>
                <select name="year" class="block appearance-none bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
                    <option value="">--Year--</option>
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="pt-5">
                <button class="shadow bg-blue-500 hover:bg-blue-400 text-white font-bold py-2 px-4 rounded text-sm" type="submit">Filter</button>
                <a href="{{ route('homework.index') }}" class="shadow bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded text-sm ml-2">Reset</a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded border-b-4 border-gray-300">
        <div class="flex flex-wrap items-center uppercase text-sm font-semibold bg-gray-300 text-gray-600 rounded-tl rounded-tr">
            <div class="w-1/12 px-4 py-3">Assigned</div>
            <div class="w-1/12 px-4 py-3">Due</div>
            <div class="w-1/12 px-4 py-3">Class</div>
            <div class="w-2/12 px-4 py-3">Subject</div>
            <div class="w-2/12 px-4 py-3">Teacher</div>
            <div class="w-3/12 px-4 py-3">Title</div>
            <div class="w-1/12 px-4 py-3">Description</div>
            <div class="w-1/12 px-4 py-3 text-right">Action</div>
        </div>
        @forelse ($homeworks as $hw)
            <div class="flex flex-wrap items-center text-gray-700 border-t-2 border-l-4 border-r-4 border-gray-300">
                <div class="w-1/12 px-4 py-3 text-sm">{{ $hw->assigned_date }}</div>
                <div class="w-1/12 px-4 py-3 text-sm">
                    @if($hw->due_date < date('Y-m-d'))
                        <span class="text-red-500">{{ $hw->due_date }}</span>
                    @else
                        <span class="text-green-600">{{ $hw->due_date }}</span>
                    @endif
                </div>
                <div class="w-1/12 px-4 py-3 text-sm font-semibold">{{ $hw->class->class_name }}</div>
                <div class="w-2/12 px-4 py-3 text-sm">{{ $hw->subject->name }}</div>
                <div class="w-2/12 px-4 py-3 text-sm">{{ $hw->teacher->user->name }}</div>
                <div class="w-3/12 px-4 py-3 text-sm font-semibold">{{ $hw->title }}</div>
                <div class="w-1/12 px-4 py-3 text-sm text-gray-600">{{ Str::limit($hw->description ?? '-', 20) }}</div>
                <div class="w-1/12 flex items-center justify-end px-3">
                    @role('Teacher')
                    <a href="{{ route('homework.edit', $hw->id) }}" class="text-gray-600">
                        <svg class="h-5 w-5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M400 480H48c-26.5 0-48-21.5-48-48V80c0-26.5 21.5-48 48-48h352c26.5 0 48 21.5 48 48v352c0 26.5-21.5 48-48 48z"/></svg>
                    </a>
                    <form action="{{ route('homework.destroy', $hw->id) }}" method="POST" class="inline-flex ml-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-gray-600 block p-1 border border-gray-600 rounded-sm">
                            <svg class="h-3 w-3 fill-current text-gray-100" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M432 32H312l-9.4-18.7A24 24 0 0 0 281.1 0H166.8a23.72 23.72 0 0 0-21.4 13.3L136 32H16A16 16 0 0 0 0 48v32a16 16 0 0 0 16 16h416a16 16 0 0 0 16-16V48a16 16 0 0 0-16-16zM53.2 467a48 48 0 0 0 47.9 45h245.8a48 48 0 0 0 47.9-45L416 128H32z"/></svg>
                        </button>
                    </form>
                    @endrole
                </div>
            </div>
        @empty
            <div class="px-4 py-6 text-center text-gray-500">No homework found.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $homeworks->links() }}</div>
@endsection
