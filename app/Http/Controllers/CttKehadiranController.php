<?php

namespace App\Http\Controllers;

use App\Models\CttKehadiran;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CttKehadiranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $from = $request->input('from', Carbon::now()->startOfMonth()->toDateString());
        $to   = $request->input('to', Carbon::now()->endOfMonth()->toDateString());
        $kasirId = $request->input('kasir', 'all');

        $listKasir = User::query()
            ->whereHas('detailUser', fn($q) => $q->where('role', 'kasir'))
            ->with('detailUser')
            ->orderBy('name')
            ->get();

        $query = CttKehadiran::query()
            ->with(['user.detailUser'])
            ->whereBetween('tanggal', [$from, $to])
            ->orderByDesc('tanggal');

        if ($kasirId !== 'all') {
            $query->where('id_user', $kasirId);
        }

        $data = $query->get();

        return view('content.catatan_kehadiran.index', compact('data', 'from', 'to', 'listKasir', 'kasirId'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $listKasir = User::query()
            ->whereHas('detailUser', fn($q) => $q->where('role', 'kasir'))
            ->with('detailUser')
            ->orderBy('name')
            ->get();

        return view('content.catatan_kehadiran.create', compact('listKasir'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_user' => ['required', 'integer', 'exists:users,id'],
            'tanggal' => ['required', 'date'],
            'status'  => ['required', Rule::in(['hadir', 'izin', 'sakit', 'alpha'])],
            'keterangan' => ['nullable', 'string'],
        ]);

        $isKasir = User::where('id', $validated['id_user'])
            ->whereHas('detailUser', fn($q) => $q->where('role', 'kasir'))
            ->exists();

        if (!$isKasir) {
            return back()->with('error', 'User yang dipilih bukan kasir.')->withInput();
        }

        CttKehadiran::updateOrCreate(
            ['id_user' => $validated['id_user'], 'tanggal' => $validated['tanggal']],
            ['status' => $validated['status'], 'keterangan' => $validated['keterangan']]
        );

        return redirect()->route('catatan_kehadiran.index')->with('success', 'Catatan kehadiran berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    
    public function show($id)
    {
        $row = CttKehadiran::with(['user.detailUser'])->where('id_kehadiran', $id)->firstOrFail();
        return view('content.catatan_kehadiran.show', compact('row'));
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
    public function destroy($id)
    {
        CttKehadiran::where('id_kehadiran', $id)->delete();
        return back()->with('success', 'Data berhasil dihapus.');
    }
}
