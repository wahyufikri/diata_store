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
        $users = User::all();
        return view('content.pengelolaan_modal.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PengelolaanModalRequest $request)
    {
        $validatedData = $request->validated();

        PengelolaanModal::create($validatedData);

        return redirect()->route('pengelolaan_modal.index')->with('success', 'Modal berhasil ditambahkan.');
    }

    /**
     * Show the form for creating a new resource kasir.
     */
    public function kasirCreate()
    {
        // Ambil kode_modal terakhir
        $last = PengelolaanModal::orderBy('kode_modal', 'desc')->first();
        $nextKode = $last ? $last->kode_modal + 1 : 1;

        return view('content.pengelolaan_modal.kasir_create', compact('nextKode'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function kasirStore(PengelolaanModalRequest $request)
    {
        $validatedData = $request->validated();

        // Ambil kode_modal terbaru
        $last = PengelolaanModal::orderBy('kode_modal', 'desc')->first();
        $validatedData['kode_modal'] = $last ? $last->kode_modal + 1 : 1;

        // Default tanpa auth
        $validatedData['user_id'] = 1;
        $validatedData['tanggal'] = now()->format('Y-m-d');

        PengelolaanModal::create($validatedData);

        return redirect()->route('pengelolaan_modal.index')
            ->with('success', 'Modal berhasil ditambahkan.');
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
