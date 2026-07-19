<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerifikasiResep extends Model
{
    protected $table      = 'verifikasi_resep';
    protected $primaryKey = 'id_verifikasi';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = ['id_verifikasi', 'id_resep', 'id_admin', 'tanggal_verifikasi', 'catatan'];

    public static function generateId(): string
    {
        $last = self::orderByDesc('id_verifikasi')->value('id_verifikasi');
        $num  = $last ? (int) substr($last, 2) + 1 : 1;
        return 'VR' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }

    public function resep()
    {
        return $this->belongsTo(Resep::class, 'id_resep');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }
}
