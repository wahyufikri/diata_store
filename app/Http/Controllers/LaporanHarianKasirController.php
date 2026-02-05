<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\LaporanHarianKasir;
use App\Models\DetailLaporanHarian;
use App\Models\KtgPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class LaporanHarianKasirController extends Controller
{
    public function index(Request $request)
    {
        // Jika request dari DataTables (AJAX)
        if ($request->ajax()) {
            try {
                $kategoriPembayaran = KtgPembayaran::orderBy('nama_pembayaran')->get();

                $data = LaporanHarianKasir::with(['user', 'details.ktgPembayaran'])
                    ->where('id_user', Auth::id())
                    ->orderBy('tanggal', 'desc')
                    ->get()
                    ->map(function($row) use ($kategoriPembayaran) {
                        $result = [
                            'id_laporan' => $row->id_laporan,
                            'tanggal' => $row->tanggal->format('d-m-Y'),
                            'uang_laci' => 'Rp ' . number_format($row->uang_laci, 0, ',', '.'),
                            'total_konter_cash' => 'Rp ' . number_format($row->total_konter_cash, 0, ',', '.'),
                            'selisih' => $row->selisih,
                            'selisih_formatted' => '<span class="' . ($row->selisih > 0 ? 'text-success fw-bold' : ($row->selisih < 0 ? 'text-danger fw-bold' : '')) . '">Rp ' . number_format($row->selisih, 0, ',', '.') . '</span>',
                            'keterangan' => $row->keterangan,
                            'total_member' => $row->total_member,
                            'lainnya' => $row->lainnya ?? '-',
                        ];

                        // Tambahkan kolom untuk setiap kategori pembayaran
                        foreach ($kategoriPembayaran as $kategori) {
                            $detail = $row->details->firstWhere('id_ktg_pembayaran', $kategori->id_ktg_pembayaran);
                            $result['kategori_' . $kategori->id_ktg_pembayaran] = 'Rp ' . number_format($detail ? $detail->total_penjualan : 0, 0, ',', '.');
                        }

                        return $result;
                    });

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('selisih', function($row) {
                        return $row['selisih_formatted'];
                    })
                    ->rawColumns(['selisih'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json([
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ], 500);
            }
        }

        $today = now()->format('Y-m-d');
        $yesterday = now()->subDay()->format('Y-m-d');

        // Ambil semua kategori pembayaran
        $kategoriPembayaran = KtgPembayaran::orderBy('nama_pembayaran')->get();

        // Ambil rekap penjualan hari ini per kategori pembayaran
        $rekapPenjualan = $this->getRekapPenjualan($today);

        // Ambil total member yang transaksi hari ini
        $totalMember = $this->getTotalMember($today);

        return view('content.laporan_harian_kasir.index', compact(
            'kategoriPembayaran',
            'rekapPenjualan',
            'totalMember',
            'today',
            'yesterday'
        ));
    }

    private function getRekapPenjualan($tanggal)
    {
        // Ambil total penjualan per kategori pembayaran untuk tanggal tertentu
        $rekap = Penjualan::with('ktgPembayaran')
            ->whereDate('tanggal', $tanggal)
            ->where('id_user', Auth::id())
            ->select('id_ktg_pembayaran', DB::raw('SUM(total_pembayaran) as total'))
            ->groupBy('id_ktg_pembayaran')
            ->get()
            ->keyBy('id_ktg_pembayaran');

        return $rekap;
    }

    private function getTotalMember($tanggal)
    {
        return Penjualan::whereDate('tanggal', $tanggal)
            ->where('id_user', Auth::id())
            ->whereNotNull('id_member')
            ->distinct('id_member')
            ->count('id_member');
    }

    private function getTotalCashPenjualan($tanggal)
    {
        // Hitung total penjualan CASH dari kategori pembayaran yang mengandung kata 'cash' atau 'tunai'
        $totalCash = Penjualan::with('ktgPembayaran')
            ->whereDate('tanggal', $tanggal)
            ->where('id_user', Auth::id())
            ->whereHas('ktgPembayaran', function($query) {
                $query->where(function($q) {
                    $q->where('nama_pembayaran', 'LIKE', '%cash%')
                      ->orWhere('nama_pembayaran', 'LIKE', '%Cash%')
                      ->orWhere('nama_pembayaran', 'LIKE', '%CASH%')
                      ->orWhere('nama_pembayaran', 'LIKE', '%tunai%')
                      ->orWhere('nama_pembayaran', 'LIKE', '%Tunai%')
                      ->orWhere('nama_pembayaran', 'LIKE', '%TUNAI%');
                });
            })
            ->sum('total_pembayaran');

        return $totalCash;
    }

    public function store(Request $request)
    {
        // Validasi dasar
        $validated = $request->validate([
            'tanggal' => 'required|date|after_or_equal:' . now()->subDay()->format('Y-m-d') . '|before_or_equal:' . now()->format('Y-m-d'),
            'uang_laci' => 'required|numeric|min:0',
            'total_konter_cash' => 'required|numeric|min:0',
            'lainnya' => 'nullable|string',
        ], [
            'tanggal.after_or_equal' => 'Tanggal hanya boleh hari ini atau kemarin.',
            'tanggal.before_or_equal' => 'Tanggal hanya boleh hari ini atau kemarin.',
        ]);

        try {
            DB::beginTransaction();

            $tanggal = $validated['tanggal'];

            // Ambil data penjualan otomatis dari sistem
            $rekapPenjualan = $this->getRekapPenjualan($tanggal);
            $totalMember = $this->getTotalMember($tanggal);
            $totalCashPenjualan = $this->getTotalCashPenjualan($tanggal);

            // Hitung selisih
            // Selisih = Uang Laci - (Total Konter Cash + Total Cash dari Penjualan)
            $totalSeharusnya = $validated['total_konter_cash'] + $totalCashPenjualan;
            $selisih = $validated['uang_laci'] - $totalSeharusnya;

            // Generate keterangan otomatis
            $keterangan = $this->generateKeterangan($selisih);

            // Simpan atau update laporan utama
            $laporan = LaporanHarianKasir::updateOrCreate(
                [
                    'id_user' => Auth::id(),
                    'tanggal' => $tanggal,
                ],
                [
                    'uang_laci' => $validated['uang_laci'],
                    'total_konter_cash' => $validated['total_konter_cash'],
                    'total_member' => $totalMember,
                    'selisih' => $selisih,
                    'keterangan' => $keterangan,
                    'lainnya' => $validated['lainnya'],
                ]
            );

            // Hapus detail lama jika ada
            DetailLaporanHarian::where('id_laporan', $laporan->id_laporan)->delete();

            // Simpan detail per kategori pembayaran
            foreach ($rekapPenjualan as $idKategori => $data) {
                DetailLaporanHarian::create([
                    'id_laporan' => $laporan->id_laporan,
                    'id_ktg_pembayaran' => $idKategori,
                    'total_penjualan' => $data->total,
                ]);
            }

            DB::commit();

            return redirect()->route('laporan_harian_kasir.index')
                ->with('success', 'Laporan harian berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    private function generateKeterangan($selisih)
    {
        if ($selisih > 0) {
            return 'Berlebih Rp ' . number_format($selisih, 0, ',', '.');
        } elseif ($selisih < 0) {
            return 'Kurang Rp ' . number_format(abs($selisih), 0, ',', '.');
        }
        return 'Sesuai';
    }

    public function getDataByDate(Request $request)
    {
        try {
            $tanggal = $request->tanggal;

            if (!$tanggal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tanggal tidak boleh kosong'
                ], 400);
            }

            $kategoriPembayaran = KtgPembayaran::orderBy('nama_pembayaran')->get();
            $rekapPenjualan = $this->getRekapPenjualan($tanggal);
            $totalMember = $this->getTotalMember($tanggal);

            // Format data untuk response
            $data = [];

            // Tambahkan data untuk setiap kategori pembayaran
            foreach ($kategoriPembayaran as $kategori) {
                $total = 0;
                if (isset($rekapPenjualan[$kategori->id_ktg_pembayaran])) {
                    $total = $rekapPenjualan[$kategori->id_ktg_pembayaran]->total;
                }
                $data['kategori_' . $kategori->id_ktg_pembayaran] = number_format($total, 0, ',', '.');
            }

            $data['total_member'] = $totalMember;

            return response()->json([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
