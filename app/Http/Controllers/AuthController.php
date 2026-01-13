<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
{
    $request->validate([
        'nama_pelanggan' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:pelanggan',
        'no_hp' => [
            'required',
            'digits:12', // wajib 12 angka
            'regex:/^[0-9]{12}$/' // memastikan hanya angka
        ],
        'password' => [
            'required',
            'string',
            'min:8', // minimal 8 karakter
            'regex:/^(?=.*[A-Za-z])(?=.*[\W_]).{8,}$/', // huruf + karakter khusus
            'confirmed'
        ],
    ], [
        'no_hp.required' => 'Nomor HP wajib diisi.',
        'no_hp.digits' => 'Nomor HP harus terdiri dari 12 angka.',
        'no_hp.regex' => 'Nomor HP hanya boleh angka.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 8 karakter.',
        'password.regex' => 'Password harus mengandung huruf dan karakter khusus.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.'
    ]);

    Pelanggan::create([
        'nama_pelanggan' => $request->nama_pelanggan,
        'email' => $request->email,
        'no_hp' => $request->no_hp,
        'password' => Hash::make($request->password),
        'role' => 'pelanggan'
    ]);

    return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login.');
}


    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::guard('pelanggan')->attempt($credentials)) {
        $user = Auth::guard('pelanggan')->user();

        // Redirect berdasarkan role
        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        } else {
            return redirect()->intended('/pesan');
        }
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->withInput();
}

    public function dashboard()
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        return view('auth.dashboard', compact('pelanggan'));
    }

    public function logout()
    {
        Auth::guard('pelanggan')->logout();
        return redirect()->route('home')->with('success', 'Anda berhasil logout.');
    }
}
