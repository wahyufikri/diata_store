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
        'id_user',
        'tanggal',
        'total_return',
    ];

    public function detailReturnCustomers()
    {
        return $this->hasMany(DetailReturnCustomer::class, 'id_return_customer', 'id_return_customer');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
