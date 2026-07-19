<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\Keranjang;
use App\Models\Obat;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Riwayat transaksi customer yang login
     * GET /api/transaksi
     */
    public function index(Request $request)
    {
        $transaksis = Transaksi::with(['details.obat', 'resep'])
            ->where('email_customer', $request->user()->email)
            ->orderByDesc('tanggal_transaksi')
            ->paginate(10);

        return response()->json($transaksis);
    }

    /**
     * Detail satu transaksi
     * GET /api/transaksi/{id}
     */
    public function show(Request $request, string $id)
    {
        $transaksi = Transaksi::with(['details.obat.kategori', 'resep', 'customer'])
            ->where('id_transaksi', $id)
            ->where('email_customer', $request->user()->email)
            ->firstOrFail();

        return response()->json($transaksi);
    }

    /**
     * Checkout - buat transaksi baru dari keranjang
     * POST /api/transaksi/checkout
     * Body: { metode_pembayaran, id_resep (opsional), item_ids[] }
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required|in:tunai,qris,debit,e-wallet',
            'id_resep'          => 'nullable|exists:resep,id_resep',
            'item_ids'          => 'nullable|array',   // pilih item tertentu, kosong = semua
            'item_ids.*'        => 'string|exists:keranjang,id_keranjang',
        ]);

        $email = $request->user()->email;

        // Ambil item keranjang
        $query = Keranjang::with('obat')->where('email_customer', $email);
        if ($request->filled('item_ids')) {
            $query->whereIn('id_keranjang', $request->item_ids);
        }
        $items = $query->get();

        if ($items->isEmpty()) {
            return response()->json(['message' => 'Keranjang kosong'], 422);
        }

        // Validasi resep untuk obat keras
        $rxItems = $items->filter(fn($i) => $i->obat?->perlu_resep === 'ya');
        if ($rxItems->isNotEmpty() && !$request->filled('id_resep')) {
            return response()->json([
                'message'  => 'Keranjang mengandung obat yang memerlukan resep dokter',
                'rx_items' => $rxItems->pluck('obat.nama_obat'),
            ], 422);
        }

        DB::beginTransaction();
        try {
            $total = $items->sum('subtotal');
            // Tambahkan pajak 10%
            $tax   = $total * 0.1;
            $grandTotal = $total + $tax;

            $idTransaksi   = Transaksi::generateId();
            $kodeTransaksi = Transaksi::generateKode();

            $transaksi = Transaksi::create([
                'id_transaksi'      => $idTransaksi,
                'kode_transaksi'    => $kodeTransaksi,
                'email_customer'    => $email,
                'id_resep'          => $request->id_resep,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pesanan'    => 'menunggu pembayaran',
                'status_pembayaran' => 'belum bayar',
                'total'             => $grandTotal,
            ]);

            // Buat detail transaksi & kurangi stok
            foreach ($items as $item) {
                DetailTransaksi::create([
                    'id_detail_transaksi' => DetailTransaksi::generateId(),
                    'id_transaksi'        => $idTransaksi,
                    'id_obat'             => $item->id_obat,
                    'qty'                 => $item->qty,
                    'subtotal'            => $item->subtotal,
                ]);

                // Kurangi stok
                Obat::where('id_obat', $item->id_obat)->decrement('stok', $item->qty);
            }

            // Hapus item dari keranjang
            $items->each(fn($i) => $i->delete());

            DB::commit();

            return response()->json([
                'message'        => 'Transaksi berhasil dibuat',
                'transaksi'      => $transaksi->load('details.obat'),
                'subtotal'       => $total,
                'pajak_10pct'    => $tax,
                'total'          => $grandTotal,
                'kode_transaksi' => $kodeTransaksi,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Transaksi gagal: ' . $e->getMessage(),
            ], 500);
        }
    }

    // ===========================
    // ADMIN
    // ===========================

    /**
     * Semua transaksi (Admin)
     * GET /api/admin/transaksi
     */
    public function adminIndex(Request $request)
    {
        $query = Transaksi::with(['details.obat', 'customer', 'resep'])
            ->orderByDesc('tanggal_transaksi');

        if ($request->filled('status_pesanan')) {
            $query->where('status_pesanan', $request->status_pesanan);
        }
        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }
        if ($request->filled('search')) {
            $query->where('kode_transaksi', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->paginate(20));
    }

    /**
     * Update status transaksi (Admin)
     * PUT /api/admin/transaksi/{id}
     */
    public function adminUpdate(Request $request, string $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $request->validate([
            'status_pesanan'    => 'sometimes|in:menunggu pembayaran,di proses,di kirim,selesai',
            'status_pembayaran' => 'sometimes|in:belum bayar,lunas',
        ]);

        $transaksi->update($request->only(['status_pesanan', 'status_pembayaran']));

        return response()->json([
            'message'   => 'Status transaksi diupdate',
            'transaksi' => $transaksi->fresh()->load('details.obat', 'customer'),
        ]);
    }

    /**
     * Statistik dashboard admin
     * GET /api/admin/statistik
     */
    public function statistik()
    {
        $totalPendapatan = Transaksi::where('status_pembayaran', 'lunas')->sum('total');
        $totalTransaksi  = Transaksi::count();
        $totalCustomer   = \App\Models\Customer::count();
        $totalObat       = \App\Models\Obat::count();
        $stokMenipis     = \App\Models\Obat::whereColumn('stok', '<=', 'stok_minimum')->count();

        // Transaksi 7 hari terakhir
        $transaksiMingguan = Transaksi::where('tanggal_transaksi', '>=', now()->subDays(7))
            ->selectRaw('DATE(tanggal_transaksi) as tanggal, SUM(total) as total, COUNT(*) as jumlah')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // Top 5 obat terlaris
        $topObat = DetailTransaksi::with('obat')
            ->selectRaw('id_obat, SUM(qty) as total_terjual')
            ->groupBy('id_obat')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        return response()->json([
            'total_pendapatan'    => $totalPendapatan,
            'total_transaksi'     => $totalTransaksi,
            'total_customer'      => $totalCustomer,
            'total_obat'          => $totalObat,
            'stok_menipis'        => $stokMenipis,
            'transaksi_mingguan'  => $transaksiMingguan,
            'top_obat_terlaris'   => $topObat,
        ]);
    }
}
