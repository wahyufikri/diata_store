<?php

namespace App\Http\Controllers;

use App\Http\Requests\DetailUserRequest;
use App\Models\DetailUser;
use App\Models\User;
use Illuminate\Http\Request;

class DetailUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detailUsers = DetailUser::orderBy('id_detail', 'desc')->paginate(10);
        $users = User::all();
        return view('content.user_details.index', compact('detailUsers', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $users = User::all();
        $users = User::whereDoesntHave('detailUser')->get();
        return view('content.user_details.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DetailUserRequest $request)
    {
        $validatedData = $request->validated();


        DetailUser::create($validatedData);

        return redirect()->route('detail_users.index')->with('success', 'Detail user berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $detailUser = DetailUser::findOrFail($id);
        return view('content.user_details.show', compact('detailUser'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $detailUser = DetailUser::findOrFail($id);
        $users = User::all();
        return view('content.user_details.edit', compact('detailUser', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DetailUserRequest $request, string $id)
    {
        $detailUser = DetailUser::findOrFail($id);
        $detailUser->update($request->all());

        return redirect()->route('detail_users.index')->with('success', 'Detail user berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $detailUser = DetailUser::findOrFail($id);
        $detailUser->delete();

        return redirect()->route('detail_users.index')->with('success', 'Detail user berhasil dihapus.');
    }
}
