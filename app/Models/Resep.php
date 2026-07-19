<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table      = 'resep';
    protected $primaryKey = 'id_resep';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = [
        'id_resep', 'email_customer', 'foto_resep',
        'catatan', 'nama_dokter', 'no_sip', 'nama_rs', 'status_verifikasi',
    ];

    protected $hidden = ['foto_resep'];

    public static function generateId(): string
    {
        $last = self::orderByDesc('id_resep')->value('id_resep');
        $num  = $last ? (int) substr($last, 1) + 1 : 1;
        return 'R' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'email_customer', 'email');
    }

    public function verifikasi()
    {
        return $this->hasOne(VerifikasiResep::class, 'id_resep');
    }

    public function transaksi()
    {
        return $this->hasOne(Transaksi::class, 'id_resep');
    }
}
