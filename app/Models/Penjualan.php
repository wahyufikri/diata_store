<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'id_penjualan';
    protected $fillable = [
        'id_user',
        'no_nota',
        'tanggal',
        'id_member',
        'id_ktg_pembayaran',
        'diskon_persen',
        'sub_total_pembayaran',
        'diskon_rupiah',
        'total_pembayaran',
        'jumlah_bayar',
        'kembalian',
        'total_kotor',
        'total_diskon',
    ];
    public $timestamps = true;
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user','id');
    }
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang','id_barang');
    }
    public function member()
    {
        return $this->belongsTo(DataMember::class, 'id_member','id_member');
    }
    public function ktgPembayaran()
    {
        return $this->belongsTo(KtgPembayaran::class, 'id_ktg_pembayaran','id_ktg_pembayaran');
    }
    public function returnCustomers()
    {
        return $this->hasMany(ReturnCustomer::class, 'id_penjualan', 'id_penjualan');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan', 'id_penjualan');
    }

    public function kasMasuk()
    {
        return $this->hasOne(KasMasuk::class, 'id_penjualan', 'id_penjualan');
    }

}
