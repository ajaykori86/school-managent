@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-gray-700 uppercase font-bold">Circular Details</h2>
        </div>
        <div>
            <a href="{{ route('circular.index') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M134.059 296H436c6.627 0 12-5.373 12-12v-56c0-6.627-5.373-12-12-12H134.059v-46.059c0-21.382-25.851-32.09-40.971-16.971L7.029 239.029c-9.373 9.373-9.373 24.569 0 33.941l86.059 86.059c15.119 15.119 40.971 4.411 40.971-16.971V296z"/></svg>
                <span class="ml-2 text-xs font-semibold">Back</span>
            </a>
        </div>
    </div>

    <div class="w-full bg-white rounded p-6">
        <div class="mb-4"><strong>Date:</strong> {{ $circular->date }}</div>
        <div class="mb-4"><strong>Type:</strong> {{ ucfirst($circular->type) }}</div>
        <div class="mb-4"><strong>Title:</strong> {{ $circular->title }}</div>
        <div class="mb-4"><strong>Class:</strong> {{ $circular->class ? $circular->class->class_name : 'All' }}</div>
        <div class="mb-4"><strong>Posted by:</strong> {{ $circular->creator->name }}</div>
        <div class="mb-4"><strong>Description:</strong></div>
        <div class="bg-gray-100 p-4 rounded">{{ $circular->description }}</div>
    </div>
@endsection
