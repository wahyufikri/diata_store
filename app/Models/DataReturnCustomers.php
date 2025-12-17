<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataReturnCustomers extends Model
{
    use HasFactory;
    protected $table = 'detail_return_customers';
    protected $primaryKey = 'id_dtl_return_customer';
    protected $fillable = [
        'id_return_'
    ];
}
