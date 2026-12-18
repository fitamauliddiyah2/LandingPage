<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // TAMPILKAN HALAMAN LOGIN
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    // PROSES LOGIN DENGAN DATABASE (Email / Username & Password)
    public function login(Request $request)
    {
        $emailInput = $request->input('email') ?? $request->input('login') ?? $request->input('username');

        $request->validate([
            'password' => 'required|string',
        ]);

        if (empty($emailInput)) {
            return back()->with('error', 'Alamat Email wajib diisi!');
        }

        $remember = $request->has('remember');

        // Coba login dengan Email
        if (Auth::attempt(['email' => $emailInput, 'password' => $request->password], $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        // Fallback coba login dengan Username/Name (apabila input cocok)
        if (Auth::attempt(['name' => $emailInput, 'password' => $request->password], $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withInput($request->only('email', 'login', 'username'))->with('error', 'Email atau Password salah!');
    }

    // TAMPILKAN HALAMAN FORGOT / RESET PASSWORD
    public function showForgotPassword()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.forgot-password');
    }

    // PROSES RESET PASSWORD
    public function processForgotPassword(Request $request)
    {
        $request->validate([
            'identifier'          => 'required|string',
            'password'            => 'required|string|min:6|confirmed',
        ], [
            'identifier.required' => 'Email atau Username akun wajib diisi!',
            'password.required'  => 'Password baru wajib diisi!',
            'password.min'       => 'Password minimal 6 karakter!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
        ]);

        $identifier = trim($request->identifier);

        // Cari user berdasarkan email atau name/username
        $user = User::where('email', $identifier)
            ->orWhere('name', $identifier)
            ->first();

        if (!$user) {
            if (User::count() === 1) {
                $user = User::first();
            } else {
                return back()->withInput()->with('error', 'Akun dengan Email/Username tersebut tidak ditemukan.');
            }
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('login')->with('success', 'Password berhasil diperbarui! Silakan login dengan password baru Anda.');
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('home');
    }
}