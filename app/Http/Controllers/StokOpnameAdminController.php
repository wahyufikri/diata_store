<?php

namespace App\Http\Controllers;

use App\Models\DetailStokOpname;
use App\Models\LogStok;
use App\Models\Stok;
use App\Models\StokOpname;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class StokOpnameAdminController extends Controller
{
    /**
     * PAGE: daftar stok opname (render blade)
     */
    public function index(Request $request)
    {
        $from = $request->input('from', Carbon::now()->startOfMonth()->toDateString());
        $to   = $request->input('to', Carbon::now()->endOfMonth()->toDateString());

        return view('content.stok_opname.admin.index', compact('from', 'to'));
    }

    public function datatable(Request $request)
    {
        $from = $request->input('from', Carbon::now()->startOfMonth()->toDateString());
        $to   = $request->input('to', Carbon::now()->endOfMonth()->toDateString());

        $subLastHeader = StokOpname::selectRaw('MAX(id_stok_opname) as id_stok_opname')
            ->whereBetween('tanggal', [$from, $to])
            ->groupBy('tanggal', 'id_user');

        $q = StokOpname::query()
            ->with(['user.detailUser'])
            ->whereIn('id_stok_opname', $subLastHeader)
            ->orderByDesc('tanggal')
            ->orderByDesc('id_stok_opname');

        $subLastDetailIdsRange = DetailStokOpname::query()
            ->selectRaw('MAX(detail_stok_opnames.id_detail) as id_detail')
            ->join('stok_opnames', 'stok_opnames.id_stok_opname', '=', 'detail_stok_opnames.id_stok_opname')
            ->whereBetween('stok_opnames.tanggal', [$from, $to])
            ->groupBy(
                DB::raw('DATE(stok_opnames.tanggal)'),
                'stok_opnames.id_user',
                'detail_stok_opnames.id_barang'
            );

        $totalSelisih = (float) DetailStokOpname::query()
            ->whereIn('id_detail', $subLastDetailIdsRange)
            ->sum('nilai_selisih');

        return DataTables::of($q)
            ->addIndexColumn()
            ->addColumn('tanggal', function ($h) {
                $raw = $h->getRawOriginal('tanggal');
                return $raw
                    ? Carbon::createFromFormat('Y-m-d', $raw)->locale('id')->translatedFormat('d F Y')
                    : '-';
            })

            ->addColumn('user', function ($h) {
                return optional(optional($h->user)->detailUser)->nama_lengkap
                    ?? optional($h->user)->name
                    ?? '-';
            })

            ->addColumn('selisih', function ($h) {
                $tanggal = $h->getRawOriginal('tanggal');
                $userId  = $h->id_user;

                $subDetailIds = DetailStokOpname::query()
                    ->selectRaw('MAX(detail_stok_opnames.id_detail) as id_detail')
                    ->join('stok_opnames', 'stok_opnames.id_stok_opname', '=', 'detail_stok_opnames.id_stok_opname')
                    ->whereDate('stok_opnames.tanggal', $tanggal)
                    ->where('stok_opnames.id_user', $userId)
                    ->groupBy('detail_stok_opnames.id_barang');

                $total = (float) DetailStokOpname::whereIn('id_detail', $subDetailIds)->sum('nilai_selisih');

                return number_format($total, 0, ',', '.');
            })

            ->addColumn('aksi', function ($h) {
                return '<a href="' . route('stok_opname.admin.show', $h->id_stok_opname) . '" class="btn btn-warning btn-icon btn-icon-sm">
                            <i class="fa fa-search"></i>
                        </a>';
            })


            ->with('total_selisih_raw', (float) $totalSelisih)
            ->with('total_selisih', number_format((float)$totalSelisih, 0, ',', '.'))

            ->rawColumns(['aksi'])
            ->make(true);
    }

    /**
     * PAGE: detail stok opname (render blade)
     */
    // public function showTanggalUser($tanggal, $id_user)
    // {
    //     try {
    //         $tanggalObj = Carbon::createFromFormat('Y-m-d', $tanggal);
    //     } catch (\Throwable $e) {
    //         abort(404, 'Format tanggal tidak valid');
    //     }

    //     // header terakhir user tsb pada tanggal tsb (buat label, dll)
    //     $header = StokOpname::with(['user.detailUser'])
    //         ->whereDate('tanggal', $tanggal)
    //         ->where('id_user', $id_user)
    //         ->orderByDesc('id_stok_opname')
    //         ->firstOrFail();

    //     $namaUser = optional(optional($header->user)->detailUser)->nama_lengkap
    //         ?? optional($header->user)->name
    //         ?? '-';

    //     $tanggalLabel = $tanggalObj->locale('id')->translatedFormat('d F Y');

    //     // ambil id_detail TERAKHIR per barang untuk user+tanggal tsb
    //     $subDetailIds = DetailStokOpname::query()
    //         ->selectRaw('MAX(detail_stok_opnames.id_detail) as id_detail')
    //         ->join('stok_opnames', 'stok_opnames.id_stok_opname', '=', 'detail_stok_opnames.id_stok_opname')
    //         ->whereDate('stok_opnames.tanggal', $tanggal)
    //         ->where('stok_opnames.id_user', $id_user)
    //         ->groupBy('detail_stok_opnames.id_barang');

    //     $detailRows = DetailStokOpname::with('barang')
    //         ->whereIn('id_detail', $subDetailIds)
    //         ->orderBy('jam')
    //         ->get();

    //     $details = $detailRows->map(function ($d) {
    //         $hargaModal = (float) ($d->harga_modal ?? 0);
    //         $stokSisa   = (int) ($d->stok_sistem ?? 0);
    //         $stokInput  = (int) ($d->stok_input ?? 0);
    //         $selisih    = (int) ($d->selisih_qty ?? 0);

    //         return (object) [
    //             'id_detail'           => $d->id_detail,
    //             'jam'                 => $d->jam,
    //             'nama_barang'         => optional($d->barang)->nama_barang ?? '-',
    //             'stok_sisa'           => $stokSisa,
    //             'stok_input'          => $stokInput,
    //             'selisih'             => $selisih,
    //             'total_harga_stok'    => $stokInput * $hargaModal,
    //             'total_harga_selisih' => (float) ($d->nilai_selisih ?? ($selisih * $hargaModal)),
    //         ];
    //     });

    //     return view('content.stok_opname.admin.show', [
    //         'header'       => $header,
    //         'details'      => $details,
    //         'tanggalLabel' => $tanggalLabel,
    //         'namaUser'     => $namaUser,
    //     ]);
    // }

    // public function approve($id)
    // {
    //     DB::transaction(function () use ($id) {
    //         $header = StokOpname::where('id_stok_opname', $id)
    //             ->lockForUpdate()
    //             ->firstOrFail();

    //         if ($header->status !== 'pending') {
    //             return;
    //         }

    //         $details = DetailStokOpname::where('id_stok_opname', $header->id_stok_opname)->get();

    //         foreach ($details as $d) {
    //             $stok = Stok::firstOrCreate(
    //                 ['id_barang' => $d->id_barang],
    //                 ['jumlah_stok' => 0]
    //             );

    //             $stokAwal  = (int) $stok->jumlah_stok;
    //             $stokAkhir = (int) $d->stok_input;
    //             $delta     = $stokAkhir - $stokAwal;

    //             $stok->update(['jumlah_stok' => $stokAkhir]);

    //             if ($delta !== 0) {
    //                 LogStok::create([
    //                     'id_barang'      => $d->id_barang,
    //                     'jenis_mutasi'   => $delta > 0 ? 'masuk' : 'keluar',
    //                     'jumlah_mutasi'  => abs($delta),
    //                     'tanggal_mutasi' => $header->getRawOriginal('tanggal') ?? now()->toDateString(),
    //                     'status'         => 'disetujui',
    //                     'keterangan'     => 'Stok Opname #' . $header->id_stok_opname,
    //                 ]);
    //             }
    //         }

    //         $header->status = 'approved';
    //         $header->approved_by = Auth::id();
    //         $header->approved_at = now();
    //         $header->save();
    //     });

    //     return back()->with('success', 'Stok opname disetujui. Stok & log stok berhasil diperbarui.');
    // }

    // public function reject(Request $request, $id)
    // {
    //     $request->validate([
    //         'reason' => ['nullable', 'string', 'max:255'],
    //     ]);

    //     DB::transaction(function () use ($request, $id) {
    //         $header = StokOpname::where('id_stok_opname', $id)
    //             ->lockForUpdate()
    //             ->firstOrFail();

    //         if ($header->status !== 'pending') {
    //             return;
    //         }

    //         $header->update([
    //             'status'        => 'rejected',
    //             'rejected_by'   => Auth::id(),
    //             'rejected_at'   => now(),
    //             'reject_reason' => $request->reason,
    //         ]);
    //     });

    //     return back()->with('success', 'Stok opname ditolak.');
    // }

    public function destroyDetail($id_detail)
    {
        DB::transaction(function () use ($id_detail) {
            $detail = DetailStokOpname::where('id_detail', $id_detail)
                ->lockForUpdate()
                ->firstOrFail();

            $headerId = $detail->id_stok_opname;
            $detail->delete();

            $header = StokOpname::where('id_stok_opname', $headerId)
                ->lockForUpdate()
                ->first();

            if ($header) {
                $header->update([
                    'total_nilai_selisih' => (float) DetailStokOpname::where('id_stok_opname', $headerId)->sum('nilai_selisih'),
                ]);
            }
        });

        return back()->with('success', 'Detail barang berhasil dihapus.');
    }
    public function show($id)
    {
        $header = StokOpname::with(['user.detailUser'])
            ->where('id_stok_opname', $id)
            ->firstOrFail();

        $tanggal = $header->getRawOriginal('tanggal');
        $userId  = $header->id_user;

        $namaUser = optional(optional($header->user)->detailUser)->nama_lengkap
            ?? optional($header->user)->name
            ?? '-';

        $tanggalLabel = $tanggal
            ? Carbon::createFromFormat('Y-m-d', $tanggal)->locale('id')->translatedFormat('d F Y')
            : '-';

        $subDetailIds = DetailStokOpname::query()
            ->selectRaw('MAX(detail_stok_opnames.id_detail) as id_detail')
            ->join('stok_opnames', 'stok_opnames.id_stok_opname', '=', 'detail_stok_opnames.id_stok_opname')
            ->whereDate('stok_opnames.tanggal', $tanggal)
            ->where('stok_opnames.id_user', $userId)
            ->groupBy('detail_stok_opnames.id_barang');

        $detailRows = DetailStokOpname::with('barang')
            ->whereIn('id_detail', $subDetailIds)
            ->orderBy('jam')
            ->get();

        $details = $detailRows->map(function ($d) {
            $hargaModal = (float) ($d->harga_modal ?? 0);
            $stokSisa   = (int) ($d->stok_sistem ?? 0);
            $stokInput  = (int) ($d->stok_input ?? 0);
            $selisih    = (int) ($d->selisih_qty ?? 0);

            return (object) [
                'id_detail'           => $d->id_detail,
                'jam'                 => $d->jam,
                'nama_barang'         => optional($d->barang)->nama_barang ?? '-',
                'stok_sisa'           => $stokSisa,
                'stok_input'          => $stokInput,
                'selisih'             => $selisih,
                'total_harga_stok'    => $stokInput * $hargaModal,
                'total_harga_selisih' => (float) ($d->nilai_selisih ?? ($selisih * $hargaModal)),
            ];
        });

        return view('content.stok_opname.admin.show', [
            'header'       => $header,        
            'details'      => $details,       
            'tanggalLabel' => $tanggalLabel,
            'namaUser'     => $namaUser,
        ]);
    }
}