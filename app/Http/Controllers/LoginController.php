<?php

namespace App\Http\Controllers;

use App\Models\DetailUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        return view('login');
    }


    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // 1️⃣ Cari username di detail_users
        $detailUser = DetailUser::where('username', $request->username)->first();

        if (!$detailUser) {

            // 🔴 LOG ACTIVITY (FAILED LOGIN)
            logActivity(
                'LOGIN_FAILED',
                'Percobaan login gagal. Username tidak ditemukan: ' . $request->username
            );

            return back()->withErrors([
                'username' => 'Username atau password salah.',
            ]);
        }

        // 2️⃣ Ambil user berdasarkan user_id
        $user = User::find($detailUser->user_id);

        if (!$user) {

            // 🔴 LOG ACTIVITY (FAILED LOGIN)
            logActivity(
                'LOGIN_FAILED',
                'Percobaan login gagal. User tidak ditemukan untuk username: ' . $request->username
            );

            return back()->withErrors([
                'username' => 'Username atau password salah.',
            ]);
        }

        // 3️⃣ Login pakai user_id + password
        if (Auth::attempt([
            'id' => $user->id,
            'password' => $request->password,
        ])) {

            $request->session()->regenerate();

            // 🔴 LOG ACTIVITY (SUCCESS LOGIN)
            logActivity(
                'LOGIN',
                'User login berhasil: ' . $user->name
            );

            return redirect()->intended('/');
        }

        // 🔴 LOG ACTIVITY (FAILED LOGIN)
        logActivity(
            'LOGIN_FAILED',
            'Percobaan login gagal. Password salah untuk username: ' . $request->username
        );

        return back()
            ->withErrors([
                'username' => 'Username atau password salah.',
            ])
            ->withInput($request->only('username'));
    }

    public function logout(Request $request)
    {
        $userName = Auth::user()->name ?? 'Unknown User';

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 🔴 LOG ACTIVITY
        logActivity(
            'LOGOUT',
            'User logout: ' . $userName
        );

        return redirect('/login');
    }
}
