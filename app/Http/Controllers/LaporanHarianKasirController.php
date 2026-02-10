<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\LaporanHarianKasir;
use App\Models\DetailLaporanHarian;
use App\Models\KtgPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class LaporanHarianKasirController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $kategoriPembayaran = KtgPembayaran::orderBy('nama_pembayaran')->get();

                $userRole = Auth::user()->detailUser->role ?? null;

                $query = LaporanHarianKasir::with(['user.detailUser', 'details.ktgPembayaran']);

                if ($userRole === 'kasir') {
                    // Kasir hanya lihat laporan sendiri
                    $query->where('id_user', Auth::id());
                }
                // SPV lihat semua atau berdasarkan filter
                elseif ($userRole === 'spv') {
                    // Jika ada filter tanggal
                    if ($request->has('tanggal_dari') && $request->has('tanggal_sampai')) {
                        $tanggalDari = $request->tanggal_dari;
                        $tanggalSampai = $request->tanggal_sampai;

                        // Validasi tanggal
                        if ($tanggalDari && $tanggalSampai) {
                            $query->whereBetween('tanggal', [$tanggalDari, $tanggalSampai]);
                        }
                    }
                    // Jika tidak ada filter, tampilkan semua (tidak perlu tambahan query)
                }

                $data = $query->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function ($row) use ($kategoriPembayaran, $userRole) {

                        $result = [
                            'DT_RowIndex' => null,
                            'id_laporan' => $row->id_laporan,
                            'kasir' => $row->user->name ?? '-',
                            'tanggal' => $row->tanggal->format('d-m-Y') .
                                '<br><small class="text-muted">' .
                                $row->created_at->format('H:i:s') . '</small>',
                            'uang_laci' => 'Rp ' . number_format($row->uang_laci, 0, ',', '.'),
                            'total_konter_cash' => 'Rp ' . number_format($row->total_konter_cash, 0, ',', '.'),
                            'selisih_awal' => 'Rp ' . number_format($row->selisih_awal ?? 0, 0, ',', '.'),
                            'selisih' => $row->selisih ?? 0,
                            'selisih_formatted' => '<span class="' .
                                (($row->selisih ?? 0) > 0 ? 'text-success fw-bold' : (($row->selisih ?? 0) < 0 ? 'text-danger fw-bold' : '')) .
                                '">Rp ' . number_format($row->selisih ?? 0, 0, ',', '.') . '</span>',
                            'keterangan' => $row->keterangan ?? '-',
                            'total_member' => $row->total_member ?? 0,
                            'lainnya' => $row->lainnya ?? '-',
                        ];

                        // Tambahkan kolom untuk setiap kategori pembayaran
                        foreach ($kategoriPembayaran as $kategori) {
                            $detail = $row->details
                                ->firstWhere('id_ktg_pembayaran', $kategori->id_ktg_pembayaran);

                            $result['kategori_' . $kategori->id_ktg_pembayaran] =
                                'Rp ' . number_format($detail ? $detail->total_penjualan : 0, 0, ',', '.');
                        }

                        // Tombol aksi - HANYA untuk kasir yang punya laporan
                        $isOwner = $row->id_user == Auth::id();
                        $isKasir = $userRole === 'kasir';

                        // Hanya kasir yang bisa sesuaikan DAN harus pemilik laporan
                        if (($row->selisih ?? 0) < 0 && $isOwner && $isKasir) {
                            $result['aksi'] = '<button class="btn btn-sm btn-warning btn-penyesuaian"
                            data-id="' . $row->id_laporan . '"
                            data-selisih="' . $row->selisih . '">
                            <i class="fas fa-edit"></i> Sesuaikan
                        </button>';
                        } else {
                            $result['aksi'] = '<span class="text-muted">-</span>';
                        }

                        return $result;
                    });

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('tanggal', fn($row) => $row['tanggal'])
                    ->addColumn('selisih', fn($row) => $row['selisih_formatted'])
                    ->addColumn('aksi', fn($row) => $row['aksi'])
                    ->rawColumns(['tanggal', 'selisih', 'aksi'])
                    ->make(true);
            } catch (\Exception $e) {
                Log::error('Error DataTables Laporan', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);

                return response()->json([
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ], 500);
            }
        }

        $today = now()->format('Y-m-d');
        $yesterday = now()->subDay()->format('Y-m-d');

        $kategoriPembayaran = KtgPembayaran::orderBy('nama_pembayaran')->get();
        $rekapPenjualan = $this->getRekapPenjualan($today);
        $totalMember = $this->getTotalMember($today);

        return view('content.laporan_harian_kasir.index', compact(
            'kategoriPembayaran',
            'rekapPenjualan',
            'totalMember',
            'today',
            'yesterday'
        ));
    }

    public function getStatistik(Request $request)
    {
        try {
            $userRole = Auth::user()->detailUser->role ?? null;

            // Hanya SPV yang bisa akses
            if ($userRole !== 'spv') {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            $tanggalDari = $request->tanggal_dari ?? now()->startOfMonth()->format('Y-m-d');
            $tanggalSampai = $request->tanggal_sampai ?? now()->format('Y-m-d');

            $query = LaporanHarianKasir::whereBetween('tanggal', [$tanggalDari, $tanggalSampai]);

            $totalLaporan = $query->count();

            // Hitung total selisih positif
            $totalSelisihPositif = $query->clone()
                ->where('selisih', '>', 0)
                ->sum('selisih');

            // Hitung total selisih negatif
            $totalSelisihNegatif = $query->clone()
                ->where('selisih', '<', 0)
                ->sum('selisih');

            // Selisih bersih
            $selisihBersih = $totalSelisihPositif + $totalSelisihNegatif;

            return response()->json([
                'success' => true,
                'data' => [
                    'total_laporan' => $totalLaporan,
                    'total_selisih_positif' => $totalSelisihPositif,
                    'total_selisih_negatif' => $totalSelisihNegatif,
                    'selisih_bersih' => $selisihBersih,
                    'total_selisih_positif_formatted' => 'Rp ' . number_format($totalSelisihPositif, 0, ',', '.'),
                    'total_selisih_negatif_formatted' => 'Rp ' . number_format(abs($totalSelisihNegatif), 0, ',', '.'),
                    'selisih_bersih_formatted' => 'Rp ' . number_format($selisihBersih, 0, ',', '.'),
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error Get Statistik', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data statistik'
            ], 500);
        }
    }
    /* =====================================================
        LOGIC EXISTING (DIPERTAHANKAN)
    ===================================================== */

    private function getRekapPenjualan($tanggal)
    {
        return Penjualan::with('ktgPembayaran')
            ->whereDate('tanggal', $tanggal)
            ->select('id_ktg_pembayaran', DB::raw('SUM(total_pembayaran) as total'))
            ->groupBy('id_ktg_pembayaran')
            ->get()
            ->keyBy('id_ktg_pembayaran');
    }

    private function getTotalMember($tanggal)
    {
        return Penjualan::whereDate('tanggal', $tanggal)
            ->whereNotNull('id_member')
            ->distinct('id_member')
            ->count('id_member');
    }

    private function getTotalCashPenjualan($tanggal)
    {
        return Penjualan::with('ktgPembayaran')
            ->whereDate('tanggal', $tanggal)
            ->whereHas('ktgPembayaran', function ($query) {
                $query->where(function ($q) {
                    $q->where('nama_pembayaran', 'LIKE', '%cash%')
                        ->orWhere('nama_pembayaran', 'LIKE', '%tunai%');
                });
            })
            ->sum('total_pembayaran');
    }

    /* =====================================================
        STORE LAPORAN (DITAMBAH selisih_awal)
    ===================================================== */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date|after_or_equal:' . now()->subDay()->format('Y-m-d') .
                '|before_or_equal:' . now()->format('Y-m-d'),
            'uang_laci' => 'required|numeric|min:0',
            'total_konter_cash' => 'required|numeric|min:0',
            'lainnya' => 'nullable|string',
            'penyesuaian_nominal' => 'nullable|numeric|min:0',
            'penyesuaian_keterangan' => 'nullable|string',
        ]);

        Log::info('=== STORE LAPORAN START ===');
        Log::info('Raw Request All', $request->all());
        Log::info('Validated Data', $validated);

        DB::beginTransaction();

        try {
            $tanggal = $validated['tanggal'];

            $rekapPenjualan = $this->getRekapPenjualan($tanggal);
            $totalMember = $this->getTotalMember($tanggal);
            $totalCashPenjualan = $this->getTotalCashPenjualan($tanggal);

            // Perhitungan selisih
            $totalSeharusnya = $validated['total_konter_cash'] + $totalCashPenjualan;
            $selisihAwal = $validated['uang_laci'] - $totalSeharusnya;

            Log::info('Perhitungan Selisih', [
                'uang_laci' => $validated['uang_laci'],
                'total_konter_cash' => $validated['total_konter_cash'],
                'total_cash_penjualan' => $totalCashPenjualan,
                'total_seharusnya' => $totalSeharusnya,
                'selisih_awal' => $selisihAwal,
            ]);

            // 🔥 GUNAKAN create() LANGSUNG (karena unique constraint sudah dihapus)
            $laporan = LaporanHarianKasir::create([
                'id_user' => Auth::id(),
                'tanggal' => $tanggal,
                'uang_laci' => $validated['uang_laci'],
                'total_konter_cash' => $validated['total_konter_cash'],
                'total_member' => $totalMember,
                'selisih_awal' => $selisihAwal,
                'selisih' => $selisihAwal,
                'lainnya' => $validated['lainnya'],
            ]);

            Log::info('Laporan Created', [
                'id_laporan' => $laporan->id_laporan,
            ]);

            $laporan->update([
                'keterangan' => $this->generateKeterangan(
                    $selisihAwal,
                    $laporan->id_laporan
                )
            ]);

            // Simpan detail penjualan per kategori
            foreach ($rekapPenjualan as $idKategori => $data) {
                DetailLaporanHarian::create([
                    'id_laporan' => $laporan->id_laporan,
                    'id_ktg_pembayaran' => $idKategori,
                    'total_penjualan' => $data->total,
                ]);
            }

            // HANDLE PENYESUAIAN
            if (isset($validated['penyesuaian_nominal']) && $validated['penyesuaian_nominal'] > 0) {

                Log::info('Penyesuaian Detected', [
                    'nominal' => $validated['penyesuaian_nominal'],
                    'keterangan' => $validated['penyesuaian_keterangan'],
                ]);

                DB::table('penyesuaian_kasir')->insert([
                    'id_laporan' => $laporan->id_laporan,
                    'id_user' => Auth::id(),
                    'nominal' => $validated['penyesuaian_nominal'],
                    'keterangan' => $validated['penyesuaian_keterangan'] ?? 'Penyesuaian kas saat input laporan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // 🔥 PERBAIKAN: Logika perhitungan selisih setelah penyesuaian
                if ($selisihAwal < 0) {
                    // Jika selisih KURANG (negatif), penyesuaian MENAMBAH (mengurangi kekurangan)
                    $selisihAkhir = $selisihAwal + $validated['penyesuaian_nominal'];
                } else {
                    // Jika selisih LEBIH (positif), penyesuaian MENGURANGI (mengurangi kelebihan)
                    $selisihAkhir = $selisihAwal - $validated['penyesuaian_nominal'];
                }

                Log::info('Selisih After Penyesuaian', [
                    'selisih_awal' => $selisihAwal,
                    'penyesuaian_nominal' => $validated['penyesuaian_nominal'],
                    'selisih_akhir' => $selisihAkhir,
                ]);

                $laporan->update([
                    'selisih' => $selisihAkhir,
                    'keterangan' => $this->generateKeterangan(
                        $selisihAkhir,
                        $laporan->id_laporan
                    ),
                ]);

                Log::info('Laporan Updated After Penyesuaian', [
                    'id_laporan' => $laporan->id_laporan,
                    'selisih' => $laporan->fresh()->selisih,
                    'keterangan' => $laporan->fresh()->keterangan,
                ]);
            }

            DB::commit();
            Log::info('=== STORE LAPORAN SUCCESS ===');

            return redirect()->route('laporan_harian_kasir.index')
                ->with('success', 'Laporan harian berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('=== STORE LAPORAN ERROR ===', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    /* =====================================================
        PENYESUAIAN KASIR (FITUR BARU)
    ===================================================== */

    public function penyesuaian(Request $request, $idLaporan)
    {
        $request->validate([
            'nominal' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            $laporan = LaporanHarianKasir::lockForUpdate()->findOrFail($idLaporan);

            /**
             * VALIDASI WAJIB
             * selisih_awal HARUS ada dan tidak boleh berubah
             */
            if ($laporan->selisih_awal === null) {
                return response()->json([
                    'error' => 'Selisih awal belum tersimpan. Penyesuaian tidak dapat dilakukan.'
                ], 400);
            }

            /**
             * Ambil total penyesuaian yang SUDAH ADA
             */
            $totalPenyesuaianSebelumnya = DB::table('penyesuaian_kasir')
                ->where('id_laporan', $laporan->id_laporan)
                ->sum('nominal');

            /**
             * Hitung sisa selisih dari SELISIH AWAL
             * contoh:
             * selisih_awal = -240.000
             * total penyesuaian sebelumnya = 0
             * sisa = 240.000
             */
            $sisaSelisih = abs($laporan->selisih_awal) - $totalPenyesuaianSebelumnya;

            if ($sisaSelisih <= 0) {
                return response()->json([
                    'error' => 'Selisih sudah seimbang. Tidak perlu penyesuaian.'
                ], 400);
            }

            /**
             * Validasi nominal tidak boleh melebihi sisa selisih
             */
            if ($request->nominal > $sisaSelisih) {
                return response()->json([
                    'error' => 'Nominal penyesuaian melebihi sisa selisih (Rp ' .
                        number_format($sisaSelisih, 0, ',', '.') . ')'
                ], 400);
            }

            /**
             * Simpan penyesuaian
             */
            DB::table('penyesuaian_kasir')->insert([
                'id_laporan' => $laporan->id_laporan,
                'id_user' => Auth::id(),
                'nominal' => $request->nominal,
                'keterangan' => $request->keterangan ?? 'Penyesuaian kas',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            /**
             * Hitung ulang TOTAL penyesuaian (SUM dari DB)
             */
            $totalPenyesuaian = DB::table('penyesuaian_kasir')
                ->where('id_laporan', $laporan->id_laporan)
                ->sum('nominal');

            /**
             * HITUNG SELISIH AKHIR (INI KUNCI)
             * SELALU dari selisih_awal
             */
            if ($laporan->selisih_awal < 0) {
                // selisih kurang
                $selisihAkhir = $laporan->selisih_awal + $totalPenyesuaian;
            } else {
                // selisih lebih
                $selisihAkhir = $laporan->selisih_awal - $totalPenyesuaian;
            }

            /**
             * Update laporan
             */
            $laporan->update([
                'selisih' => $selisihAkhir,
                'keterangan' => $this->generateKeterangan(
                    $selisihAkhir,
                    $laporan->id_laporan
                ),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Penyesuaian kas berhasil',
                'data' => [
                    'selisih_awal' => $laporan->selisih_awal,
                    'total_penyesuaian' => $totalPenyesuaian,
                    'selisih_akhir' => $selisihAkhir,
                    'selisih_formatted' => 'Rp ' . number_format($selisihAkhir, 0, ',', '.'),
                    'sisa_selisih' => abs($selisihAkhir),
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error penyesuaian kas', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Terjadi kesalahan saat penyesuaian'
            ], 500);
        }
    }


    private function generateKeterangan($selisih, $idLaporan)
    {
        if ($selisih > 0) {
            return 'Berlebih Rp ' . number_format($selisih, 0, ',', '.');
        } elseif ($selisih < 0) {
            return 'Kurang Rp ' . number_format(abs($selisih), 0, ',', '.');
        }
        // $nominalPenyesuaian = DB::table('penyesuaian_kasir')
        //     ->where('id_laporan', $idLaporan)
        //     ->sum('nominal');

        // if ($nominalPenyesuaian > 0) {
        //     return 'Penyesuaian sebesar Rp ' .
        //         number_format($nominalPenyesuaian, 0, ',', '.');
        // }
        return 'Sesuai';
    }

    public function getDataByDate(Request $request)
    {
        $tanggal = $request->tanggal;

        $kategoriPembayaran = KtgPembayaran::orderBy('nama_pembayaran')->get();
        $rekapPenjualan = $this->getRekapPenjualan($tanggal);
        $totalMember = $this->getTotalMember($tanggal);

        $data = [];

        foreach ($kategoriPembayaran as $kategori) {
            $total = $rekapPenjualan[$kategori->id_ktg_pembayaran]->total ?? 0;
            $data['kategori_' . $kategori->id_ktg_pembayaran] =
                number_format($total, 0, ',', '.');
        }

        $data['total_member'] = $totalMember;

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
