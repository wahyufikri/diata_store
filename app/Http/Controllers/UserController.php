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
            // Create User
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Create Detail User
            DetailUser::create([
                'user_id' => $user->id,
                'role' => $request->role,
                'nama_lengkap' => $request->nama_lengkap,
                'username' => $request->username,
                'jenis_kelamin' => $request->jenis_kelamin,
                'no_telp' => $request->no_telp,
                'alamat' => $request->alamat,
            ]);

            DB::commit();
            return redirect()->route('users.index')->with('success', 'User dan detail berhasil ditambahkan.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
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
            $user = User::findOrFail($id);

            // Update User
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            // Update password hanya jika diisi
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $user->update($userData);

            // Update atau Create Detail User
            $detailData = [
                'role' => $request->role,
                'nama_lengkap' => $request->nama_lengkap,
                'username' => $request->username,
                'jenis_kelamin' => $request->jenis_kelamin,
                'no_telp' => $request->no_telp,
                'alamat' => $request->alamat,
            ];

            if ($user->detailUser) {
                // Update existing detail
                $user->detailUser->update($detailData);
            } else {
                // Create new detail
                $detailData['user_id'] = $user->id;
                DetailUser::create($detailData);
            }

            DB::commit();
            return redirect()->route('users.index')->with('success', 'User dan detail berhasil diupdate!');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $user = User::findOrFail($id);

            // Hapus detail user jika ada
            if ($user->detailUser) {
                $user->detailUser->delete();
            }

            // Hapus user
            $user->delete();

            DB::commit();
            return redirect()->route('users.index')->with('success', 'User dan detail berhasil dihapus!');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
