<?php

namespace App\Http\Controllers;

use App\Models\DetailUser;
use App\Models\LaporanHarianKasir;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class SelisihUangKasirController extends Controller
{
    public function index(Request $request)
    {
        // Jika request dari DataTables (AJAX)
        if ($request->ajax()) {
            try {
                $query = LaporanHarianKasir::with(['user'])
                    ->select('laporan_harian_kasir.*');

                // Filter Kasir
                if ($request->has('id_kasir') && $request->id_kasir != '') {
                    $query->where('user_id', $request->id_kasir);
                }

                // Filter Tanggal
                if ($request->has('tanggal_dari') && $request->tanggal_dari != '') {
                    $query->whereDate('tanggal', '>=', $request->tanggal_dari);
                }

                if ($request->has('tanggal_sampai') && $request->tanggal_sampai != '') {
                    $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
                }

                return DataTables::eloquent($query)
                    ->addIndexColumn()
                    ->addColumn('tanggal', function($row) {
                        return $row->tanggal->format('d-m-Y');
                    })
                    ->addColumn('nama_kasir', function($row) {
                        return $row->user ? $row->user->name : '-';
                    })
                    ->addColumn('uang_laci', function($row) {
                        return 'Rp ' . number_format($row->uang_laci, 0, ',', '.');
                    })
                    ->addColumn('uang_selisih', function($row) {
                        $class = $row->selisih > 0 ? 'text-success fw-bold' : ($row->selisih < 0 ? 'text-danger fw-bold' : '');
                        return '<span class="' . $class . '">Rp ' . number_format($row->selisih, 0, ',', '.') . '</span>';
                    })
                    ->addColumn('kasir_setelah', function($row) {
                        return '-';
                    })
                    ->addColumn('tanggal_serah_terima', function($row) {
                        return '-';
                    })
                    ->addColumn('selisih_stok_opname', function($row) {
                        return 'Rp 0';
                    })
                    ->addColumn('selisih_total', function($row) {
                        $total = $row->selisih;
                        $class = $total > 0 ? 'text-success fw-bold' : ($total < 0 ? 'text-danger fw-bold' : '');
                        return '<span class="' . $class . '">Rp ' . number_format($total, 0, ',', '.') . '</span>';
                    })
                    ->addColumn('keterangan', function($row) {
                        return $row->keterangan;
                    })
                    ->rawColumns(['uang_selisih', 'selisih_total'])
                    ->make(true);

            } catch (\Exception $e) {
                return response()->json([
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ], 500);
            }
        }

        // Ambil daftar kasir untuk filter
        // Cara 1: Menggunakan whereIn langsung
        $kasirList = User::join('detail_users', 'users.id', '=', 'detail_users.user_id')
            ->whereIn('detail_users.role', ['kasir', 'admin'])
            ->select('users.id', 'users.name', 'detail_users.nama_lengkap')
            ->orderBy('users.name')
            ->get();

        // Atau Cara 2: Ambil semua user (paling simple)
        // $kasirList = User::orderBy('name')->get();

        return view('content.selisih_uang_kasir.index', compact('kasirList'));
    }
}
