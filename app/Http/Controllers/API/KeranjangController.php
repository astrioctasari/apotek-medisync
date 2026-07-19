<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Obat;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    /**
     * Lihat isi keranjang customer yang login
     * GET /api/keranjang
     */
    public function index(Request $request)
    {
        $items = Keranjang::with(['obat.kategori'])
            ->where('email_customer', $request->user()->email)
            ->get();

        // Hitung total
        $total = $items->sum('subtotal');

        return response()->json([
            'items'    => $items,
            'total'    => $total,
            'count'    => $items->count(),
        ]);
    }

    /**
     * Tambah item ke keranjang
     * POST /api/keranjang
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_obat' => 'required|exists:obat,id_obat',
            'qty'     => 'required|integer|min:1',
            'catatan' => 'nullable|string',
        ]);

        $obat = Obat::findOrFail($request->id_obat);

        // Cek stok
        if ($obat->stok < $request->qty) {
            return response()->json([
                'message' => 'Stok tidak mencukupi. Stok tersedia: ' . $obat->stok,
            ], 422);
        }

        // Kalau obat butuh resep, informasikan
        $needsResep = $obat->perlu_resep === 'ya';

        // Cek apakah item sudah ada di keranjang
        $existing = Keranjang::where('email_customer', $request->user()->email)
            ->where('id_obat', $request->id_obat)
            ->first();

        if ($existing) {
            $newQty = $existing->qty + $request->qty;
            if ($obat->stok < $newQty) {
                return response()->json([
                    'message' => 'Total qty melebihi stok tersedia (' . $obat->stok . ')',
                ], 422);
            }
            $existing->update([
                'qty'      => $newQty,
                'subtotal' => $obat->harga * $newQty,
                'catatan'  => $request->catatan ?? $existing->catatan,
            ]);
            return response()->json([
                'message'     => 'Qty keranjang diupdate',
                'item'        => $existing->load('obat'),
                'needs_resep' => $needsResep,
            ]);
        }

        $item = Keranjang::create([
            'id_keranjang'  => Keranjang::generateId(),
            'email_customer'=> $request->user()->email,
            'id_obat'       => $request->id_obat,
            'qty'           => $request->qty,
            'subtotal'      => $obat->harga * $request->qty,
            'catatan'       => $request->catatan,
        ]);

        return response()->json([
            'message'     => 'Item berhasil ditambahkan ke keranjang',
            'item'        => $item->load('obat'),
            'needs_resep' => $needsResep,
        ], 201);
    }

    /**
     * Update qty item di keranjang
     * PUT /api/keranjang/{id_keranjang}
     */
    public function update(Request $request, string $id)
    {
        $item = Keranjang::where('id_keranjang', $id)
            ->where('email_customer', $request->user()->email)
            ->firstOrFail();

        $request->validate([
            'qty'     => 'required|integer|min:1',
            'catatan' => 'nullable|string',
        ]);

        $obat = Obat::findOrFail($item->id_obat);

        if ($obat->stok < $request->qty) {
            return response()->json([
                'message' => 'Stok tidak mencukupi. Stok: ' . $obat->stok,
            ], 422);
        }

        $item->update([
            'qty'      => $request->qty,
            'subtotal' => $obat->harga * $request->qty,
            'catatan'  => $request->catatan ?? $item->catatan,
        ]);

        return response()->json([
            'message' => 'Keranjang diupdate',
            'item'    => $item->load('obat'),
        ]);
    }

    /**
     * Hapus item dari keranjang
     * DELETE /api/keranjang/{id_keranjang}
     */
    public function destroy(Request $request, string $id)
    {
        $item = Keranjang::where('id_keranjang', $id)
            ->where('email_customer', $request->user()->email)
            ->firstOrFail();

        $item->delete();

        return response()->json(['message' => 'Item dihapus dari keranjang']);
    }

    /**
     * Kosongkan semua keranjang customer
     * DELETE /api/keranjang
     */
    public function clear(Request $request)
    {
        Keranjang::where('email_customer', $request->user()->email)->delete();
        return response()->json(['message' => 'Keranjang dikosongkan']);
    }
}
