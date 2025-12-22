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

    // handle upload file logo (gambar/pdf)
        if ($request->hasFile('logo')) {

            // hapus file lama (kalau ada)
            if ($setting && $setting->logo && Storage::disk('public')->exists($setting->logo)) {
                Storage::disk('public')->delete($setting->logo);
            }

            // simpan file baru, ambil path untuk disimpan ke DB
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        } else {
            // kalau tidak upload logo baru, jangan null-kan logo lama saat update
            if ($setting) {
                unset($validated['logo']);
            }
        }

        if ($setting) {
            $setting->update($validated);
        } else {
            Setting::create($validated);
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
