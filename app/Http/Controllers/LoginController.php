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
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    // 2️⃣ Ambil user berdasarkan user_id
    $user = User::find($detailUser->user_id);

    if (!$user) {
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
        return redirect()->intended('/');
    }

    return back()->withErrors([
        'username' => 'Username atau password salah.',
    ])->withInput($request->only('username'));
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
