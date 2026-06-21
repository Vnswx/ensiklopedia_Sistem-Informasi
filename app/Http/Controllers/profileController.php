<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class profileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $article = $user->article()
            ->latest()
            ->get();
        return view('main.profile.profile', compact('user', 'article'));
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('main.profile.edit-profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'nullable',
            'email' => 'nullable',
            'password' => 'confirmed',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => '|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('image')) {
            if ($user->image !== 'users/default.jpg') {
                Storage::disk('public')->delete($user->image);
            }

            $data['image'] = $request->file('image')->store('users', 'public');
        }

        $user->update($data);
        // dd($user);
        return redirect()->route('homepage')->with('success', 'udah diubah');
    }
}
