<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnCustomer extends Model
{
    use HasFactory;
    protected $table = 'return_customers';
    protected $primaryKey = 'id_return_customer';
    protected $fillable = [
        'no_nota',
        'id_barang',
        'tanggal',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function detailReturnCustomers()
    {
        return $this->hasMany(DetailReturnCustomer::class, 'id_return_customer', 'id_return_customer');
    }
}
