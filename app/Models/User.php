<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function detailUser()
    {
        return $this->hasOne(DetailUser::class, 'user_id', 'id');
    }

    public function pengelolaanModals()
    {
        return $this->hasMany(PengelolaanModal::class, 'id_user', 'id');
    }
    public function pembelians()
    {
        return $this->hasMany(\App\Models\Pembelian::class, 'id_user', 'id');
    }
    public function catatanKehadirans()
    {
        return $this->hasMany(\App\Models\CttKehadiran::class, 'id_user', 'id');
    }

}
