<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $setting = Setting::orderByDesc('id_setting')->first();
        return view('content.setting.index', compact('setting'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'nama_toko' => ['required', 'string', 'max:30'],
        'alamat'    => ['required', 'string', 'max:255'],
        'logo'      => 'nullable|mimes:jpg,jpeg,png,webp,gif,pdf|max:5120',
    ]);

    $setting = Setting::orderByDesc('id_setting')->first();
    $oldNama = $setting->nama_toko ?? null;

    // handle upload logo
    if ($request->hasFile('logo')) {
        if ($setting && $setting->logo && Storage::disk('public')->exists($setting->logo)) {
            Storage::disk('public')->delete($setting->logo);
        }
        $validated['logo'] = $request->file('logo')->store('logos', 'public');
    } else {
        if ($setting) {
            unset($validated['logo']);
        }
    }

    if ($setting) {
        $setting->update($validated);

        // 🔴 LOG ACTIVITY (UPDATE)
        logActivity(
            'UPDATE',
            'Mengubah setting toko' .
            ($oldNama && $oldNama !== $validated['nama_toko']
                ? ' dari "' . $oldNama . '" menjadi "' . $validated['nama_toko'] . '"'
                : '')
        );
    } else {
        Setting::create($validated);

        // 🔴 LOG ACTIVITY (CREATE)
        logActivity(
            'CREATE',
            'Membuat setting toko: ' . $validated['nama_toko']
        );
    }

    return redirect()
        ->route('setting.index')
        ->with('success', 'Setting toko berhasil disimpan.');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
