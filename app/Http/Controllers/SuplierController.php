<?php 

namespace App\Http\Controllers;

use App\Models\Suplier;
use Illuminate\Http\Request;

class SuplierController extends Controller
{
    public function index()
    {
        $suplier = Suplier::orderBy('id_supplier', 'desc')->paginate(10);
        return view('content.suplier.index', compact('suplier'));
    }

    public function create()
    {
        return view('content.suplier.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_supplier'   => 'required|string|max:50|unique:supliers,nama_supplier',
            'nama_sales'      => 'required|string|max:50',
            'notelp_sales'    => 'required|string|max:15',
            'alamat'          => 'required|string|max:100',
            'notelp_supplier' => 'required|string|max:15',
            'noizin_pt'       => 'required|string|max:100',
            'npwp'            => 'required|string|max:50|unique:supliers,npwp',
        ]);

        Suplier::create($validated);

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $suplier = Suplier::findOrFail($id);

        return view('content.suplier.edit', compact('suplier'));
    }

    public function update(Request $request, $id)
    {
        $suplier = Suplier::findOrFail($id);

        $validated = $request->validate([
            'nama_supplier'   => 'required|string|max:50|unique:supliers,nama_supplier,' . $id . ',id_supplier',
            'nama_sales'      => 'required|string|max:50',
            'notelp_sales'    => 'required|string|max:15',
            'alamat'          => 'required|string|max:100',
            'notelp_supplier' => 'required|string|max:15',
            'noizin_pt'       => 'required|string|max:100',
            'npwp'            => 'required|string|max:50|unique:supliers,npwp,' . $id . ',id_supplier',
        ]);

        $suplier->update($validated);

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $suplier = Suplier::findOrFail($id);
        $suplier->delete();

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
