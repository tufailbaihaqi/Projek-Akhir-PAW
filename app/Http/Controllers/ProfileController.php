<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $localPhone = ltrim(preg_replace('/^\+62/', '', $user->phone ?? ''), '0');

        return view('admin.profile', compact('user', 'localPhone'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'branch' => ['nullable', 'string', 'max:100'],
        ]);

        $user->update([
            'name' => $data['name'],
            'phone' => '+62' . ltrim($data['phone'], '0'),
            'branch' => $data['branch'] ?? $user->branch,
        ]);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}