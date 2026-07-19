<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table      = 'kategori';
    protected $primaryKey = 'id_kategori';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = ['id_kategori', 'nama_kategori'];

    public static function generateId(): string
    {
        $last = self::orderByDesc('id_kategori')->value('id_kategori');
        $num  = $last ? (int) substr($last, 1) + 1 : 1;
        return 'K' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }

    public function obats()
    {
        return $this->hasMany(Obat::class, 'id_kategori');
    }
}
