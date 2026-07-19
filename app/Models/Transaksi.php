<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table      = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = [
        'id_transaksi', 'kode_transaksi', 'email_customer', 'id_resep',
        'metode_pembayaran', 'status_pesanan', 'status_pembayaran', 'total',
    ];

    public static function generateId(): string
    {
        $last = self::orderByDesc('id_transaksi')->value('id_transaksi');
        $num  = $last ? (int) substr($last, 1) + 1 : 1;
        return 'T' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public static function generateKode(): string
    {
        return 'TRX-' . strtoupper(uniqid());
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'email_customer', 'email');
    }

    public function resep()
    {
        return $this->belongsTo(Resep::class, 'id_resep');
    }

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi');
    }
}
