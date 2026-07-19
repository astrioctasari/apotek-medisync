<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasApiTokens;

    protected $table      = 'admin';
    protected $primaryKey = 'id_admin';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = [
        'id_admin',
        'nama_admin',
        'password',
    ];

    protected $hidden = ['password', 'remember_token'];

    // Auto-generate ID
    public static function generateId(): string
    {
        $last = self::orderByDesc('id_admin')->value('id_admin');
        $num  = $last ? (int) substr($last, 1) + 1 : 1;
        return 'A' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function edukasis()
    {
        return $this->hasMany(Edukasi::class, 'id_admin');
    }

    public function verifikasiReseps()
    {
        return $this->hasMany(VerifikasiResep::class, 'id_admin');
    }
}
