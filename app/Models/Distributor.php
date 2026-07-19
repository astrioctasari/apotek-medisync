<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
    protected $table      = 'distributor';
    protected $primaryKey = 'id_distributor';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = ['id_distributor', 'nama_company', 'alamat', 'no_hp'];

    public static function generateId(): string
    {
        $last = self::orderByDesc('id_distributor')->value('id_distributor');
        $num  = $last ? (int) substr($last, 1) + 1 : 1;
        return 'D' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function pembelians()
    {
        return $this->hasMany(PembelianObat::class, 'id_distributor');
    }
}
