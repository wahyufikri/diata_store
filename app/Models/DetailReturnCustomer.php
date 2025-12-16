<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailReturnCustomer extends Model
{
    use HasFactory;
    protected $table = 'detail_return_customers';
    protected $fillable = [
        'id_return_customer',
        'quantity',
        'harga',
        'subtotal',
    ];

    public function returnCustomer()
    {
        return $this->belongsTo(ReturnCustomer::class, 'id_return_customer', 'id_return_customer');
    }
}
