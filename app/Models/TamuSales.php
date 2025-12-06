<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TamuSales extends Model
{
    /** @use HasFactory<\Database\Factories\TamuSalesFactory> */
    use HasFactory;
    protected $fillable = ['nama','perusahaan','no_hp','tanggal'];

}
