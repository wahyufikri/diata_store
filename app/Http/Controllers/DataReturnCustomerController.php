<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailReturnCustomer;
use App\Models\Penjualan;
use App\Models\ReturnCustomer;
use Illuminate\Http\Request;

class DataReturnCustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Penjualan::with([
                'user',
                'member',
                'ktgPembayaran',
                'returnCustomers',
                'detailPenjualan.barang'
            ])
            ->whereHas('returnCustomers');

        // FILTER TANGGAL
        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal', [
                $request->tanggal_dari,
                $request->tanggal_sampai
            ]);
        }

        $penjualanWithReturn = $query
            ->orderBy('id_penjualan', 'desc')
            ->get();

        return view('content.data_return_customer.index', compact('penjualanWithReturn'));
    }

    public function show($id)
    {
        $returnCustomer = ReturnCustomer::with([
                'penjualan.user',
                'penjualan.member',
                'penjualan.ktgPembayaran',
                'penjualan.detailPenjualan.barang',
                'detailReturnCustomers.barang',
                'user'
            ])
            ->findOrFail($id);

        return view('content.data_return_customer.show', compact('returnCustomer'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
    // public function show(string $id)
    // {
    //     //
    // }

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
