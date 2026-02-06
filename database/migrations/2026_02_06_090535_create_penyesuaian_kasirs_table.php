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
        if ($request->ajax()) {
            try {
                $kategoriPembayaran = KtgPembayaran::orderBy('nama_pembayaran')->get();

                $data = LaporanHarianKasir::with(['user', 'details.ktgPembayaran'])
                    ->where('id_user', Auth::id())
                    ->orderBy('tanggal', 'desc')
                    ->get()
                    ->map(function ($row) use ($kategoriPembayaran) {

                        $result = [
                            'id_laporan' => $row->id_laporan,
                            'tanggal' => $row->tanggal->format('d-m-Y'),
                            'uang_laci' => 'Rp ' . number_format($row->uang_laci, 0, ',', '.'),
                            'total_konter_cash' => 'Rp ' . number_format($row->total_konter_cash, 0, ',', '.'),
                            'selisih' => $row->selisih,
                            'selisih_formatted' => '<span class="' .
                                ($row->selisih > 0 ? 'text-success fw-bold' :
                                ($row->selisih < 0 ? 'text-danger fw-bold' : '')) .
                                '">Rp ' . number_format($row->selisih, 0, ',', '.') . '</span>',
                            'keterangan' => $row->keterangan,
                            'total_member' => $row->total_member,
                            'lainnya' => $row->lainnya ?? '-',
                            // Tambahkan tombol aksi jika selisih kurang
                            'aksi' => $row->selisih < 0 ?
                                '<button class="btn btn-sm btn-warning btn-penyesuaian"
                                    data-id="' . $row->id_laporan . '"
                                    data-selisih="' . $row->selisih . '">
                                    <i class="fas fa-edit"></i> Sesuaikan
                                </button>' :
                                '<span class="text-muted">-</span>'
                        ];

                        foreach ($kategoriPembayaran as $kategori) {
                            $detail = $row->details
                                ->firstWhere('id_ktg_pembayaran', $kategori->id_ktg_pembayaran);

                            $result['kategori_' . $kategori->id_ktg_pembayaran] =
                                'Rp ' . number_format($detail ? $detail->total_penjualan : 0, 0, ',', '.');
                        }

                        return $result;
                    });

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('selisih', fn ($row) => $row['selisih_formatted'])
                    ->addColumn('aksi', fn ($row) => $row['aksi'])
                    ->rawColumns(['selisih', 'aksi'])
                    ->make(true);

            } catch (\Exception $e) {
                return response()->json([
                    'error' => $e->getMessage(),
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
        STORE LAPORAN (DENGAN PENYESUAIAN)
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

        DB::beginTransaction();

        try {
            $tanggal = $validated['tanggal'];

            $rekapPenjualan = $this->getRekapPenjualan($tanggal);
            $totalMember = $this->getTotalMember($tanggal);
            $totalCashPenjualan = $this->getTotalCashPenjualan($tanggal);

            $totalSeharusnya = $validated['total_konter_cash'] + $totalCashPenjualan;
            $selisihAwal = $validated['uang_laci'] - $totalSeharusnya;

            // Jika ada penyesuaian dari form
            $penyesuaianNominal = $validated['penyesuaian_nominal'] ?? 0;
            $selisihAkhir = $selisihAwal + $penyesuaianNominal;

            $laporan = LaporanHarianKasir::updateOrCreate(
                [
                    'id_user' => Auth::id(),
                    'tanggal' => $tanggal,
                ],
                [
                    'uang_laci' => $validated['uang_laci'],
                    'total_konter_cash' => $validated['total_konter_cash'],
                    'total_member' => $totalMember,
                    'selisih_awal' => $selisihAwal,
                    'selisih' => $selisihAkhir,
                    'keterangan' => $this->generateKeterangan($selisihAkhir),
                    'lainnya' => $validated['lainnya'],
                ]
            );

            // Hapus detail lama
            DetailLaporanHarian::where('id_laporan', $laporan->id_laporan)->delete();

            // Insert detail baru
            foreach ($rekapPenjualan as $idKategori => $data) {
                DetailLaporanHarian::create([
                    'id_laporan' => $laporan->id_laporan,
                    'id_ktg_pembayaran' => $idKategori,
                    'total_penjualan' => $data->total,
                ]);
            }

            // Simpan penyesuaian jika ada
            if ($penyesuaianNominal > 0) {
                DB::table('penyesuaian_kasir')->insert([
                    'id_laporan' => $laporan->id_laporan,
                    'id_user' => Auth::id(),
                    'nominal' => $penyesuaianNominal,
                    'keterangan' => $validated['penyesuaian_keterangan'] ?? 'Penyesuaian saat input laporan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            return redirect()->route('laporan_harian_kasir.index')
                ->with('success', 'Laporan harian berhasil disimpan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /* =====================================================
        PENYESUAIAN KASIR (FITUR BARU)
    ===================================================== */

    public function penyesuaian(Request $request, $idLaporan)
    {
        $request->validate([
            'nominal' => 'required|numeric',
            'keterangan' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            $laporan = LaporanHarianKasir::findOrFail($idLaporan);

            // Validasi nominal tidak boleh melebihi kekurangan
            if ($request->nominal > abs($laporan->selisih)) {
                return back()->with('error', 'Nominal penyesuaian tidak boleh melebihi kekurangan');
            }

            // Simpan log penyesuaian
            DB::table('penyesuaian_kasir')->insert([
                'id_laporan' => $laporan->id_laporan,
                'id_user' => Auth::id(),
                'nominal' => $request->nominal,
                'keterangan' => $request->keterangan ?? 'Penyesuaian kas dari tabel',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Hitung ulang total penyesuaian
            $totalPenyesuaian = DB::table('penyesuaian_kasir')
                ->where('id_laporan', $laporan->id_laporan)
                ->sum('nominal');

            // Update selisih akhir (AMAN)
            $selisihAkhir = $laporan->selisih_awal + $totalPenyesuaian;

            $laporan->update([
                'selisih' => $selisihAkhir,
                'keterangan' => $this->generateKeterangan($selisihAkhir),
            ]);

            DB::commit();

            return back()->with('success', 'Penyesuaian kas berhasil disimpan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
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
