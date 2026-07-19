<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';

    protected $primaryKey = 'id_obat';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'id_obat',
        'batch',
        'id_kategori',
        'nama_obat',
        'harga',
        'stok',
        'stok_minimum',
        'perlu_resep',
        'peringatan',
        'tanggal_expired',
        'deskripsi',
        'foto_obat',
    ];

    // Binary foto disembunyikan dari JSON (diambil lewat endpoint /obat/{id}/foto)
    protected $hidden = ['foto_obat'];

    // Otomatis muncul di setiap response JSON obat
    protected $appends = ['stok_status', 'foto_url'];

    protected $casts = [
        'harga'           => 'float',
        'stok'            => 'integer',
        'stok_minimum'    => 'integer',
        'tanggal_expired' => 'date',
    ];

    public static function generateId(): string
    {
        $last = self::orderByDesc('id_obat')->value('id_obat');
        $num  = $last ? (int) substr($last, 1) + 1 : 1;
        return 'O' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function keranjangs()
    {
        return $this->hasMany(Keranjang::class, 'id_obat');
    }

    // Status stok: habis / menipis / aman — dipakai FE untuk badge warna
    public function getStokStatusAttribute(): string
    {
        if ((int) $this->stok <= 0) {
            return 'habis';
        }
        if ((int) $this->stok <= (int) $this->stok_minimum) {
            return 'menipis';
        }
        return 'aman';
    }

    // URL foto obat, null kalau tidak ada foto
    public function getFotoUrlAttribute(): ?string
    {
        if (empty($this->getAttributes()['foto_obat'])) {
            return null;
        }
        return url('/api/obat/' . $this->id_obat . '/foto');
    }
}
