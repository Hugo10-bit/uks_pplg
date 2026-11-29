<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan form login
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi login menggunakan Nama atau Email (tanpa remember me)
     */
    public function login(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $loginInput = trim($request->input('name'));
        $user = User::where('name', $loginInput)
            ->orWhere('email', $loginInput)
            ->first();

        if ($user && Hash::check($request->input('password'), $user->password)) {
            Auth::login($user, false);
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                ->with('success', "Login berhasil! Selamat datang, {$user->name}.");
        }

        return back()->withErrors([
            'name' => 'Nama pengguna atau kata sandi yang Anda masukkan salah.',
        ])->with('error', 'Login gagal. Periksa kembali nama dan kata sandi Anda.')->onlyInput('name');
    }

    /**
     * Tampilkan form pendaftaran (Sign Up)
     */
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    /**
     * Proses pendaftaran akun baru (default role: petugas, password min. 8 karakter)
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:users,name'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'name.unique' => 'Nama pengguna sudah terdaftar, gunakan nama lain.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        User::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'password' => Hash::make($validated['password']),
            'role' => 'petugas',
        ]);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran akun berhasil! Silakan login menggunakan nama dan kata sandi Anda.');
    }

    /**
     * Tampilkan form lupa kata sandi
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Proses reset kata sandi (minimal 8 karakter)
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama pengguna atau email wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $loginInput = trim($request->input('name'));
        $user = User::where('name', $loginInput)
            ->orWhere('email', $loginInput)
            ->first();

        if (!$user) {
            return back()->withErrors([
                'name' => 'Akun dengan nama atau email tersebut tidak ditemukan.',
            ])->onlyInput('name');
        }

        $user->update([
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->route('login')
            ->with('success', 'Kata sandi berhasil diperbarui. Silakan login kembali dengan kata sandi baru.');
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Logout berhasil! Anda wajib login kembali untuk mengakses sistem.');
    }
}
