<?php

namespace App\Http\Controllers;

use App\Http\Requests\KritikSaranRequest;
use App\Models\KritikSaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KritikSaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = KritikSaran::with('user');

        if ($request->filled('created_by')) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        $kritikSarans = $query
            ->orderBy('created_at', 'desc')
            ->get();

        $users = User::orderBy('name', 'asc')->get();

        return view('content.kritik-saran.index', compact('kritikSarans', 'users'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.kritik-saran.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(KritikSaranRequest $request)
    {
        KritikSaran::create([
            'kritik'     => $request->kritik,
            'saran'      => $request->saran,
            'created_by' => Auth::id(),
        ]);
        logActivity(
            'CREATE',
            'Menambahkan kritik dan saran'
        );
        return redirect()
            ->route('kritik-saran.index')
            ->with('success', 'Kritik & saran berhasil ditambahkan');
    }


    /**
     * Display the specified resource.
     */
    public function show(KritikSaran $kritikSaran)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kritikSaran = KritikSaran::with('user')->findOrFail($id);

        return view('content.kritik-saran.edit', [
            'kritikSaran' => $kritikSaran
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(KritikSaranRequest $request, KritikSaran $kritikSaran)
    {
        $kritikSaran->update([
            'kritik' => $request->kritik,
            'saran'  => $request->saran,
        ]);

        // 🔴 LOG ACTIVITY
        logActivity(
            'UPDATE',
            'Memperbarui kritik dan saran ID: ' . $kritikSaran->id
        );

        return redirect()
            ->route('kritik-saran.index')
            ->with('success', 'Kritik & saran berhasil diperbarui');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KritikSaran $kritikSaran)
    {
        $id = $kritikSaran->id;

        $kritikSaran->delete();

        // 🔴 LOG ACTIVITY
        logActivity(
            'DELETE',
            'Menghapus kritik dan saran ID: ' . $id
        );

        return redirect()
            ->route('kritik-saran.index')
            ->with('success', 'Kritik & saran berhasil dihapus');
    }
}
