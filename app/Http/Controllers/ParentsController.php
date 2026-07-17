<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Parents;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ParentsController extends Controller
{
    public function index()
    {
        $query = Parents::with(['children']);

        if (request()->has('search') && request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $parents = $query->latest()->paginate(10)->appends(request()->query());

        return view('backend.parents.index', compact('parents'));
    }

    public function create()
    {
        return view('backend.parents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|string|email|max:255|unique:users',
            'password'          => 'required|string|min:8',
            'gender'            => 'required|string|max:255',
            'phone'             => 'required|string|max:255',
            'current_address'   => 'required|string|max:255',
            'permanent_address' => 'required|string|max:255',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($request->hasFile('profile_picture')) {
            $profile = Str::slug($user->name).'-'.$user->id.'.'.$request->profile_picture->getClientOriginalExtension();
            $request->profile_picture->move(public_path('images/profile'), $profile);
        } else {
            $profile = 'avatar.png';
        }
        $user->update([
            'profile_picture' => $profile,
        ]);

        $user->parent()->create([
            'name'              => $request->name,
            'email'             => $request->email,
            'profile_picture'   => $profile,
            'gender'            => $request->gender,
            'phone'             => $request->phone,
            'current_address'   => $request->current_address,
            'permanent_address' => $request->permanent_address,
        ]);

        $user->assignRole('Parent');

        return redirect()->route('parents.index');
    }

    public function show(Parents $parents)
    {
        //
    }

    public function edit($id)
    {
        $parent = Parents::findOrFail($id);

        return view('backend.parents.edit', compact('parent'));
    }

    public function update(Request $request, $id)
    {
        $parents = Parents::findOrFail($id);

        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|string|email|max:255|unique:users,email,'.$parents->user_id,
            'gender'            => 'required|string',
            'phone'             => 'required|string|max:255',
            'current_address'   => 'required|string|max:255',
            'permanent_address' => 'required|string|max:255',
        ]);

        if ($request->hasFile('profile_picture')) {
            $profile = Str::slug($parents->name).'-'.$parents->user->id.'.'.$request->profile_picture->getClientOriginalExtension();
            $request->profile_picture->move(public_path('images/profile'), $profile);
        } else {
            $profile = $parents->profile_picture ?? $parents->user->profile_picture ?? 'avatar.png';
        }

        $parents->user()->update([
            'name'            => $request->name,
            'email'           => $request->email,
            'profile_picture' => $profile,
        ]);

        $parents->update([
            'name'              => $request->name,
            'email'             => $request->email,
            'profile_picture'   => $profile,
            'gender'            => $request->gender,
            'phone'             => $request->phone,
            'current_address'   => $request->current_address,
            'permanent_address' => $request->permanent_address,
        ]);

        return redirect()->route('parents.index');
    }

    public function destroy($id)
    {
        $parent = Parents::findOrFail($id);

        $user = User::findOrFail($parent->user_id);
        $user->removeRole('Parent');

        if ($user->delete()) {
            if ($parent->profile_picture && $parent->profile_picture != 'avatar.png') {
                $image_path = public_path().'/images/profile/'.$parent->profile_picture;
                if (is_file($image_path) && file_exists($image_path)) {
                    unlink($image_path);
                }
            }
        }

        $parent->delete();

        return back();
    }
}
