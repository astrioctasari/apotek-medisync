<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembelianObat extends Model
{
    protected $table      = 'pembelian_obat';
    protected $primaryKey = 'id_pembelian';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = [
        'id_pembelian', 'id_distributor', 'id_obat', 'harga_beli',
        'total_harga', 'jumlah_diterima', 'diterima_oleh',
        'tanggal_expired', 'tanggal_pembelian', 'tanggal_diterima',
    ];

    public static function generateId(): string
    {
        $last = self::orderByDesc('id_pembelian')->value('id_pembelian');
        $num  = $last ? (int) substr($last, 1) + 1 : 1;
        return 'P' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function distributor()
    {
        return $this->belongsTo(Distributor::class, 'id_distributor');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat');
    }
}
