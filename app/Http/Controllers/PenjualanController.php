<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('content.penjualan.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString(); // YYYY-MM-DD
        $noNota = $this->generateNoNota();
        
        return view('content.penjualan.create',compact('today', 'noNota'));
    }

    private function generateNoNota(): string
    {
        // 6 digit tanggal: ymd (2 digit year)
        $prefix = Carbon::now('Asia/Jakarta')->format('ymd'); // contoh: 251219

        // 5 digit angka unik (00001 - 99999)
        for ($i = 0; $i < 50; $i++) {
            $rand = str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
            $no = $prefix . $rand;

            // panjang tidak harus 50, tapi tetap aman
            if (strlen($no) <= 50 && !Penjualan::where('no_nota', $no)->exists()) {
                return $no;
            }
        }

        // fallback terakhir: tambah timestamp pendek
        return $prefix . Carbon::now('Asia/Jakarta')->format('His');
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
