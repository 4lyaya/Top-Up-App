<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        return view('user.profile.show', compact('user'));
    }

    public function update(Request $request)
    {
        $user = User::find(auth()->id());
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user->update($request->only('name'));
        return back()->with('success', 'Profil berhasil diupdate.');
}
}
