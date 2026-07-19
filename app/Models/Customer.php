<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Customer extends Authenticatable
{
    use HasApiTokens;

    protected $table      = 'customer';
    protected $primaryKey = 'email';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = [
        'email',
        'nama_customer',
        'password',
        'tanggal_lahir',
        'no_hp',
        'jenis_kelamin',
        'alamat',
    ];

    protected $hidden = ['password', 'remember_token'];

    public function keranjangs()
    {
        return $this->hasMany(Keranjang::class, 'email_customer', 'email');
    }

    public function reseps()
    {
        return $this->hasMany(Resep::class, 'email_customer', 'email');
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'email_customer', 'email');
    }
}
