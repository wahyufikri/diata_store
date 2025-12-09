<?php

namespace App\Http\Controllers;

use App\Http\Requests\PengelolaanModalRequest;
use App\Models\PengelolaanModal;
use App\Models\User;
use Illuminate\Http\Request;

class PengelolaanModalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kelolaModal = PengelolaanModal::with('user')->orderBy('kode_modal', 'desc')->get();

        return view('content.pengelolaan_modal.index', compact('kelolaModal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.pengelolaan_modal.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kelolaModal = PengelolaanModal::findOrFail($id);
        $users = User::all();
        return view('content.pengelolaan_modal.edit', compact('kelolaModal', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PengelolaanModalRequest $request, string $id)
    {
        $kelolaModal = PengelolaanModal::findOrFail($id);
        $kelolaModal->update($request->all());

        return redirect()->route('pengelolaan_modal.index')->with('success', 'Data modal berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kelolaModal = PengelolaanModal::findOrFail($id);
        $kelolaModal->delete();

        return redirect()->route('pengelolaan_modal.index')->with('success', 'Modal berhasil dihapus!');
    }
}
