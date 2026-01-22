<?php

namespace App\Http\Controllers;

use App\Http\Requests\PengelolaanModalRequest;
use App\Models\PengelolaanModal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PengelolaanModalController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    // public function index()
    // {
    //     $kelolaModal = PengelolaanModal::with('user')->orderBy('kode_modal', 'asc')->get();

    //     return view('content.pengelolaan_modal.index', compact('kelolaModal'));
    // }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = PengelolaanModal::with('user');

            // Filter berdasarkan user
            if ($request->has('id_user') && $request->id_user != '') {
                if ($request->id_user === 'NULL') {
                    $query->whereNull('id_user');
                } else {
                    $query->where('id_user', $request->id_user);
                }
            }

            return datatables()
                ->eloquent($query)
                ->addIndexColumn()
                ->addColumn('kasir', function ($data) {
                    return $data->user->name ?? 'N/A';
                })
                ->editColumn('jumlah_modal', function ($data) {
                    return 'Rp ' . number_format($data->jumlah_modal, 0, ',', '.');
                })
                ->editColumn('tanggal', function ($data) {
                    return Carbon::parse($data->tanggal)->format('d/m/Y');
                })
                ->addColumn('action', function ($data) {
                    $button = '<div class="d-flex gap-1">';

                    // Button View
                    // $button .= '<a href="' . route('pengelolaan_modal.show', $data->id_modal) . '"
                    //                class="btn btn-info btn-sm"
                    //                title="Detail">
                    //                <i class="fas fa-eye"></i>
                    //             </a>';

                    // Button Edit
                    $button .= '<a href="' . route('pengelolaan_modal.edit', $data->id_modal) . '"
                                   class="btn btn-warning btn-sm"
                                   title="Edit">
                                   <i class="fas fa-pen"></i>
                                </a>';

                    // Button Delete - TANPA onsubmit confirm (biar SweetAlert yang handle)
                    $button .= '<form action="' . route('pengelolaan_modal.destroy', $data->id_modal) . '"
                                   method="POST"
                                   class="d-inline delete-form">
                                   ' . csrf_field() . method_field('DELETE') . '
                                   <button type="button"
                                           class="btn btn-danger btn-sm btn-delete"
                                           title="Hapus">
                                       <i class="fas fa-trash"></i>
                                   </button>
                                </form>';

                    $button .= '</div>';

                    return $button;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('content.pengelolaan_modal.index');
    }
    public function getUserList(Request $request)
    {
        $search = $request->q;

        $users = User::select('id', 'name')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'text' => $user->name
                ];
            });

        return response()->json($users);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view('content.pengelolaan_modal.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PengelolaanModalRequest $request)
{
    $validatedData = $request->validated();

    $modal = PengelolaanModal::create($validatedData);

    // 🔴 LOG ACTIVITY
    logActivity(
        'CREATE',
        'Menambahkan modal sebesar Rp ' . number_format($modal->jumlah_modal, 0, ',', '.')
        . ($modal->user ? ' untuk kasir ' . $modal->user->name : '')
    );

    return redirect()
        ->route('pengelolaan_modal.index')
        ->with('success', 'Modal berhasil ditambahkan.');
}


    /**
     * Show the form for creating a new resource kasir.
     */
    public function kasirCreate()
    {
        // Ambil kode_modal terakhir
        $last = PengelolaanModal::orderBy('kode_modal', 'desc')->first();
        $nextKode = $last ? $last->kode_modal + 1 : 1;

        return view('content.pengelolaan_modal.kasir_create', compact('nextKode'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function kasirStore(PengelolaanModalRequest $request)
{
    $validatedData = $request->validated();

    $last = PengelolaanModal::orderBy('kode_modal', 'desc')->first();
    $validatedData['kode_modal'] = $last ? $last->kode_modal + 1 : 1;
    $validatedData['id_user'] = auth()->id();
    $validatedData['tanggal'] = now()->toDateString();

    $modal = PengelolaanModal::create($validatedData);

    auth()->user()->detailUser->update([
        'last_modal_date' => now()->toDateString()
    ]);

    // 🔴 LOG ACTIVITY
    logActivity(
        'CREATE',
        'Kasir menambahkan modal harian sebesar Rp '
        . number_format($modal->jumlah_modal, 0, ',', '.')
    );

    return redirect()
        ->route('dashboard')
        ->with('success', 'Modal hari ini berhasil disimpan');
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
        $kelolaModal = PengelolaanModal::findOrFail($id);
        $users = User::all();
        return view('content.pengelolaan_modal.edit', compact('kelolaModal', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PengelolaanModalRequest $request, string $id)
{
    $kelolaModal = PengelolaanModal::findOrFail($id);

    $oldJumlah = $kelolaModal->jumlah_modal;

    $kelolaModal->update($request->all());

    // 🔴 LOG ACTIVITY
    logActivity(
        'UPDATE',
        'Mengubah modal dari Rp '
        . number_format($oldJumlah, 0, ',', '.')
        . ' menjadi Rp '
        . number_format($kelolaModal->jumlah_modal, 0, ',', '.')
    );

    return redirect()
        ->route('pengelolaan_modal.index')
        ->with('success', 'Data modal berhasil diperbarui!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $kelolaModal = PengelolaanModal::findOrFail($id);

    $jumlah = $kelolaModal->jumlah_modal;
    $kasir  = $kelolaModal->user->name ?? 'N/A';

    $kelolaModal->delete();

    // 🔴 LOG ACTIVITY
    logActivity(
        'DELETE',
        'Menghapus modal Rp '
        . number_format($jumlah, 0, ',', '.')
        . ' milik kasir ' . $kasir
    );

    return redirect()
        ->route('pengelolaan_modal.index')
        ->with('success', 'Modal berhasil dihapus!');
}

}
