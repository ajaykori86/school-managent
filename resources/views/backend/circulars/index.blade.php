@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-gray-700 uppercase font-bold">Circulars</h2>
        </div>
        <div class="flex flex-wrap items-center">
            <a href="{{ route('circular.create') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"/></svg>
                <span class="ml-2 text-xs font-semibold">Add Circular</span>
            </a>
        </div>
    </div>

    <div class="w-full bg-white rounded mb-6">
        <form action="{{ route('circular.index') }}" method="GET" class="flex flex-wrap items-center px-6 py-4 gap-4">
            <div>
                <label class="block text-gray-500 font-bold text-sm mb-1">Type</label>
                <select name="type" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-600 py-2 px-3 rounded leading-tight focus:outline-none focus:bg-white">
                    <option value="">--All Types--</option>
                    <option value="holiday" {{ request('type') == 'holiday' ? 'selected' : '' }}>Holiday</option>
                    <option value="trip" {{ request('type') == 'trip' ? 'selected' : '' }}>Trip</option>
                    <option value="general" {{ request('type') == 'general' ? 'selected' : '' }}>General</option>
                    <option value="event" {{ request('type') == 'event' ? 'selected' : '' }}>Event</option>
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
                <a href="{{ route('circular.index') }}" class="shadow bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded text-sm ml-2">Reset</a>
            </div>
        </form>
    </div>

    <div class="mt-4 bg-white rounded border-b-4 border-gray-300">
        <div class="flex items-center uppercase text-sm font-semibold bg-gray-300 text-gray-600 rounded-tl rounded-tr">
            <div class="w-2/12 px-4 py-3">Date</div>
            <div class="w-1/12 px-4 py-3">Type</div>
            <div class="w-2/12 px-4 py-3">Title</div>
            <div class="w-3/12 px-4 py-3">Description</div>
            <div class="w-2/12 px-4 py-3">Class</div>
            <div class="w-2/12 px-4 py-3 text-right">Action</div>
        </div>
        @forelse ($circulars as $circular)
            <div class="flex items-center text-gray-700 border-t-2 border-l-4 border-r-4 border-gray-300">
                <div class="w-2/12 px-4 py-3 text-sm font-semibold">{{ $circular->date }}</div>
                <div class="w-1/12 px-4 py-3">
                    @if($circular->type == 'holiday')
                        <span class="text-xs text-white bg-red-500 px-2 py-1 rounded">Holiday</span>
                    @elseif($circular->type == 'trip')
                        <span class="text-xs text-white bg-blue-500 px-2 py-1 rounded">Trip</span>
                    @elseif($circular->type == 'event')
                        <span class="text-xs text-white bg-purple-500 px-2 py-1 rounded">Event</span>
                    @else
                        <span class="text-xs text-white bg-green-500 px-2 py-1 rounded">General</span>
                    @endif
                </div>
                <div class="w-2/12 px-4 py-3 text-sm font-semibold">{{ $circular->title }}</div>
                <div class="w-3/12 px-4 py-3 text-sm text-gray-600">{{ Str::limit($circular->description, 50) }}</div>
                <div class="w-2/12 px-4 py-3 text-sm font-semibold">{{ $circular->class ? $circular->class->class_name : 'All' }}</div>
                <div class="w-2/12 px-4 py-3 flex items-center justify-end">
                    <a href="{{ route('circular.edit', $circular->id) }}" class="text-gray-600 hover:text-blue-500">
                        <svg class="h-5 w-5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M400 480H48c-26.5 0-48-21.5-48-48V80c0-26.5 21.5-48 48-48h352c26.5 0 48 21.5 48 48v352c0 26.5-21.5 48-48 48zM238.1 177.9L102.4 313.6l-6.3 57.1c-.8 7.6 5.6 14.1 13.3 13.3l57.1-6.3L302.2 242c2.3-2.3 2.3-6.1 0-8.5L246.7 178c-2.5-2.4-6.3-2.4-8.6-.1zM345 165.1L314.9 135c-9.4-9.4-24.6-9.4-33.9 0l-23.1 23.1c-2.3 2.3-2.3 6.1 0 8.5l55.5 55.5c2.3 2.3 6.1 2.3 8.5 0L345 199c9.3-9.3 9.3-24.5 0-33.9z"/></svg>
                    </a>
                    <form action="{{ route('circular.destroy', $circular->id) }}" method="POST" class="inline-flex ml-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-gray-600 hover:text-red-500">
                            <svg class="h-5 w-5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M432 32H312l-9.4-18.7A24 24 0 0 0 281.1 0H166.8a23.72 23.72 0 0 0-21.4 13.3L136 32H16A16 16 0 0 0 0 48v32a16 16 0 0 0 16 16h416a16 16 0 0 0 16-16V48a16 16 0 0 0-16-16zM53.2 467a48 48 0 0 0 47.9 45h245.8a48 48 0 0 0 47.9-45L416 128H32z"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="px-4 py-6 text-center text-gray-500">No circulars found.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $circulars->links() }}</div>
@endsection
