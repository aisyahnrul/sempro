<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function edit()
    {
        return view('password.edit');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password:web'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        $user = $request->user();

        // This rule supplements different:current_password and remains safe
        // if plaintext validation semantics change in future.
        if (Hash::check($validated['password'], $user->password)) {
            return back()->withErrors(['password' => 'Password baru harus berbeda dari password lama.']);
        }

        $user->update([
            'password' => $validated['password'], // hashed by User model cast
            'must_change_password' => false,
        ]);

        $request->session()->regenerate();

        return redirect()
            ->route('password.edit')
            ->with('success', 'Password berhasil diubah. Anda sekarang dapat membuka dashboard.');
    }
}
