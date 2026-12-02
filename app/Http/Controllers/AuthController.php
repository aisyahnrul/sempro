<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(){
        return view('auth.login');
    }
    public function login(Request $request){
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->must_change_password) {
                return redirect()->route('password.edit');
            }

            if ($user->aktifKaprodi()) return redirect()->route('kaprodi.dashboard');
            if ($user->hasRole('admin')) return redirect()->route('admin.dashboard');
            if ($user->hasRole('dosen')) return redirect()->route('dosen.dashboard');
            if ($user->hasRole('mahasiswa')) return redirect()->route('mahasiswa.dashboard');
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['username'=>'Role belum ditetapkan.']);
            // return redirect()->route('dashboard');

            // return response()->json([
            //     'message'=>'Login berhasil',
            //     'user' => $user,
            // ]);
        }
        return back()->withErrors([
            'username' => 'Username atau password salah',
        ])->onlyInput('username');
        // return response()->json([
        //     'message'=>'Username atau password salah',], 400
        // );
    }
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
