<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Models\DetailUser;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('detailUser')->paginate(10);
        return view('content.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        DB::beginTransaction();
        try {
            // CREATE USER
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // CREATE DETAIL USER
            DetailUser::create([
                'user_id'       => $user->id,
                'role'          => $request->role,
                'nama_lengkap'  => $request->nama_lengkap,
                'username'      => $request->username,
                'jenis_kelamin' => $request->jenis_kelamin,
                'no_telp'       => $request->no_telp,
                'alamat'        => $request->alamat,
            ]);

            DB::commit();

            // 🔴 LOG CREATE
            logActivity(
                'CREATE',
                'Menambahkan user baru: ' . $user->name .
                ' (' . $user->email . ') - Role: ' . $request->role
            );

            return redirect()
                ->route('users.index')
                ->with('success', 'User dan detail berhasil ditambahkan.');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with('detailUser')->findOrFail($id);
        return view('content.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::with('detailUser')->findOrFail($id);
        return view('content.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, string $id)
    {
        DB::beginTransaction();
        try {
            $user = User::with('detailUser')->findOrFail($id);

            // DATA LAMA UNTUK LOG
            $oldEmail = $user->email;
            $oldRole  = $user->detailUser->role ?? '-';

            // UPDATE USER
            $userData = [
                'name'  => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $user->update($userData);

            // UPDATE / CREATE DETAIL USER
            $detailData = [
                'role'          => $request->role,
                'nama_lengkap'  => $request->nama_lengkap,
                'username'      => $request->username,
                'jenis_kelamin' => $request->jenis_kelamin,
                'no_telp'       => $request->no_telp,
                'alamat'        => $request->alamat,
            ];

            if ($user->detailUser) {
                $user->detailUser->update($detailData);
            } else {
                $detailData['user_id'] = $user->id;
                DetailUser::create($detailData);
            }

            DB::commit();

            // 🔴 LOG UPDATE
            logActivity(
                'UPDATE',
                'Mengubah user: ' . $user->name .
                ' | Email: ' . $oldEmail . ' → ' . $user->email .
                ' | Role: ' . $oldRole . ' → ' . $request->role
            );

            return redirect()
                ->route('users.index')
                ->with('success', 'User dan detail berhasil diupdate.');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $user = User::with('detailUser')->findOrFail($id);

            // DATA UNTUK LOG
            $nama  = $user->name;
            $email = $user->email;
            $role  = $user->detailUser->role ?? '-';

            // DELETE DETAIL USER
            if ($user->detailUser) {
                $user->detailUser->delete();
            }

            // DELETE USER
            $user->delete();

            DB::commit();

            // 🔴 LOG DELETE
            logActivity(
                'DELETE',
                'Menghapus user: ' . $nama .
                ' (' . $email . ') - Role: ' . $role
            );

            return redirect()
                ->route('users.index')
                ->with('success', 'User dan detail berhasil dihapus.');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
