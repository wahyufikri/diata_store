<?php

namespace App\Http\Controllers;

use App\Http\Requests\PermintaanKonsumenRequest;
use App\Models\PermintaanKonsumen;
use Illuminate\Http\Request;

class PermintaanKonsumenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permintaanKonsumens = PermintaanKonsumen::orderBy('id_permintaan', 'desc')->paginate(10);
        return view('content.permintaan_konsumen.index', compact('permintaanKonsumens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.permintaan_konsumen.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PermintaanKonsumenRequest $request)
    {
        $validatedData = $request->validated();

        PermintaanKonsumen::create($validatedData);

        return redirect()->route('permintaan_konsumens.index')->with('success', 'Permintaan konsumen berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $permintaanKonsumen = PermintaanKonsumen::findOrFail($id);
        return view('permintaan_konsumens.show', compact('permintaanKonsumen'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $permintaanKonsumens = PermintaanKonsumen::findOrFail($id);
        return view('content.permintaan_konsumen.edit', compact('permintaanKonsumens'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PermintaanKonsumenRequest $request, string $id)
    {
        $permintaanKonsumen = PermintaanKonsumen::findOrFail($id);
        $permintaanKonsumen->update($request->all());

        return redirect()->route('permintaan_konsumens.index')->with('success', 'Permintaan konsumen berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $permintaanKonsumen = PermintaanKonsumen::findOrFail($id);
        $permintaanKonsumen->delete();
        return redirect()->route('permintaan_konsumens.index')->with('success', 'Permintaan konsumen berhasil dihapus.');
    }
}
