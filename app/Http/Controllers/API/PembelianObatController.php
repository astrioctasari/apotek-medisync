<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\PembelianObat;
use Illuminate\Http\Request;

class PembelianObatController extends Controller
{
    public function index(Request $request)
    {
        $query = PembelianObat::with(['obat', 'distributor'])
            ->orderByDesc('created_at');

        if ($request->filled('id_obat')) {
            $query->where('id_obat', $request->id_obat);
        }
        if ($request->filled('id_distributor')) {
            $query->where('id_distributor', $request->id_distributor);
        }

        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_distributor'    => 'required|exists:distributor,id_distributor',
            'id_obat'           => 'required|exists:obat,id_obat',
            'harga_beli'        => 'required|numeric|min:0',
            'jumlah_diterima'   => 'required|integer|min:1',
            'diterima_oleh'     => 'nullable|string|max:25',
            'tanggal_expired'   => 'nullable|date',
            'tanggal_pembelian' => 'required|date',
            'tanggal_diterima'  => 'nullable|date',
        ]);

        $totalHarga = $request->harga_beli * $request->jumlah_diterima;

        $pembelian = PembelianObat::create([
            'id_pembelian'      => PembelianObat::generateId(),
            'id_distributor'    => $request->id_distributor,
            'id_obat'           => $request->id_obat,
            'harga_beli'        => $request->harga_beli,
            'total_harga'       => $totalHarga,
            'jumlah_diterima'   => $request->jumlah_diterima,
            'diterima_oleh'     => $request->diterima_oleh,
            'tanggal_expired'   => $request->tanggal_expired,
            'tanggal_pembelian' => $request->tanggal_pembelian,
            'tanggal_diterima'  => $request->tanggal_diterima,
        ]);

        // Tambah stok obat
        Obat::where('id_obat', $request->id_obat)
            ->increment('stok', $request->jumlah_diterima);

        return response()->json([
            'message'   => 'Pembelian dicatat, stok obat ditambahkan',
            'pembelian' => $pembelian->load('obat', 'distributor'),
        ], 201);
    }
}
