<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table      = 'detail_transaksi';
    protected $primaryKey = 'id_detail_transaksi';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = ['id_detail_transaksi', 'id_transaksi', 'id_obat', 'qty', 'subtotal'];

    public static function generateId(): string
    {
        $last = self::orderByDesc('id_detail_transaksi')->value('id_detail_transaksi');
        $num  = $last ? (int) substr($last, 2) + 1 : 1;
        return 'DT' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat');
    }
}
