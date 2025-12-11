<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TamuSales extends Model
{
    /** @use HasFactory<\Database\Factories\TamuSalesFactory> */
    protected $table = 'tamu_sales';       // nama tabel
    protected $primaryKey = 'id_tamu_sales';
    
    use HasFactory;
    protected $fillable = ['nama_sales','perusahaan','produk','no_hp','tanggal'];

}
