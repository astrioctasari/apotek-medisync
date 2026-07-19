<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    protected $table      = 'keranjang';
    protected $primaryKey = 'id_keranjang';
    public $incrementing  = false;
    protected $keyType    = 'string';
    public $timestamps    = false;

    protected $fillable = [
        'id_keranjang', 'email_customer', 'id_obat', 'qty', 'subtotal', 'catatan',
    ];

    public static function generateId(): string
    {
        $last = self::orderByDesc('id_keranjang')->value('id_keranjang');
        $num  = $last ? (int) substr($last, 2) + 1 : 1;
        return 'KR' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'email_customer', 'email');
    }
}
