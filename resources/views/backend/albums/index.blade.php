@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-gray-700 uppercase font-bold">Albums</h2>
        </div>
        <div>
            <a href="{{ route('album.create') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"/></svg>
                <span class="ml-2 text-xs font-semibold">Create Album</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse ($albums as $album)
            <div class="bg-white rounded shadow overflow-hidden">
                <div class="h-40 bg-gray-200 flex items-center justify-center">
                    @if($album->photos->count() > 0)
                        <img src="{{ asset('storage/' . $album->photos->first()->image_path) }}" alt="{{ $album->title }}" class="h-40 w-full object-cover">
                    @else
                        <svg class="h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-gray-700">{{ $album->title }}</h3>
                    <p class="text-sm text-gray-500">{{ $album->photos->count() }} photos</p>
                    <div class="mt-3 flex items-center gap-2">
                        <a href="{{ route('album.show', $album->id) }}" class="text-blue-500 text-sm hover:underline">View</a>
                        <a href="{{ route('album.edit', $album->id) }}" class="text-green-500 text-sm hover:underline">Edit</a>
                        <form action="{{ route('album.destroy', $album->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 text-sm hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-4 text-center text-gray-500 py-10">No albums found.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $albums->links() }}</div>
@endsection
