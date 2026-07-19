<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Edukasi extends Model
{
    protected $table      = 'edukasi';
    protected $primaryKey = 'id_edukasi';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = [
        'id_edukasi', 'judul', 'konten', 'icon', 'kategori', 'id_admin',
    ];

    public static function generateId(): string
    {
        $last = self::orderByDesc('id_edukasi')->value('id_edukasi');
        $num  = $last ? (int) substr($last, 1) + 1 : 1;
        return 'E' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }
}
