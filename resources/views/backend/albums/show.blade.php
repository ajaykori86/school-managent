@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-gray-700 uppercase font-bold">{{ $album->title }}</h2>
        </div>
        <div>
            <a href="{{ route('album.index') }}" class="bg-gray-200 text-gray-700 text-sm uppercase py-2 px-4 flex items-center rounded">
                <svg class="w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M134.059 296H436c6.627 0 12-5.373 12-12v-56c0-6.627-5.373-12-12-12H134.059v-46.059c0-21.382-25.851-32.09-40.971-16.971L7.029 239.029c-9.373 9.373-9.373 24.569 0 33.941l86.059 86.059c15.119 15.119 40.971 4.411 40.971-16.971V296z"/></svg>
                <span class="ml-2 text-xs font-semibold">Back</span>
            </a>
        </div>
    </div>

    @if($album->description)
        <div class="bg-white rounded p-4 mb-6">
            <p class="text-gray-600">{{ $album->description }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse ($album->photos as $photo)
            <div class="bg-white rounded shadow overflow-hidden relative group">
                <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->caption }}" class="h-48 w-full object-cover">
                @if($photo->caption)
                    <div class="p-2 text-sm text-gray-600">{{ $photo->caption }}</div>
                @endif
                <form action="{{ route('album.photo.destroy', $photo->id) }}" method="POST" class="absolute top-2 right-2 hidden group-hover:block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white rounded-full p-1" onclick="return confirm('Delete this photo?')">
                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M432 32H312l-9.4-18.7A24 24 0 0 0 281.1 0H166.8a23.72 23.72 0 0 0-21.4 13.3L136 32H16A16 16 0 0 0 0 48v32a16 16 0 0 0 16 16h416a16 16 0 0 0 16-16V48a16 16 0 0 0-16-16z"/></svg>
                    </button>
                </form>
            </div>
        @empty
            <div class="col-span-4 text-center text-gray-500 py-10">No photos in this album.</div>
        @endforelse
    </div>
@endsection
