<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\AlbumPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::with('photos')->latest()->paginate(12);

        return view('backend.albums.index', compact('albums'));
    }

    public function create()
    {
        return view('backend.albums.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $album = Album::create([
            'title'       => $request->title,
            'description' => $request->description,
            'created_by'  => auth()->id(),
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('albums', 'public');
                AlbumPhoto::create([
                    'album_id'   => $album->id,
                    'image_path' => $path,
                    'caption'    => $request->caption ?? null,
                ]);
            }
        }

        return redirect()->route('album.index');
    }

    public function show(Album $album)
    {
        $album->load('photos');

        return view('backend.albums.show', compact('album'));
    }

    public function edit(Album $album)
    {
        $album->load('photos');

        return view('backend.albums.edit', compact('album'));
    }

    public function update(Request $request, Album $album)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $album->update([
            'title'       => $request->title,
            'description' => $request->description,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('albums', 'public');
                AlbumPhoto::create([
                    'album_id'   => $album->id,
                    'image_path' => $path,
                    'caption'    => $request->caption ?? null,
                ]);
            }
        }

        return redirect()->route('album.index');
    }

    public function destroy(Album $album)
    {
        foreach ($album->photos as $photo) {
            $fullPath = storage_path('app/public/' . $photo->image_path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
        $album->delete();

        return back();
    }

    public function destroyPhoto(AlbumPhoto $photo)
    {
        $fullPath = storage_path('app/public/' . $photo->image_path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
        $photo->delete();

        return back();
    }
}
