<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ObatController extends Controller
{
    /**
     * List semua obat (dengan filter & search)
     * GET /api/obat
     * Query: ?search=paracetamol&kategori=K001&perlu_resep=tidak&sort=harga_asc
     */
    public function index(Request $request)
    {
        $query = Obat::with('kategori');

        // Search by nama
        if ($request->filled('search')) {
            $query->where('nama_obat', 'like', '%' . $request->search . '%');
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        // Filter perlu_resep
        if ($request->filled('perlu_resep')) {
            $query->where('perlu_resep', $request->perlu_resep);
        }

        // Filter peringatan
        if ($request->filled('peringatan')) {
            $query->where('peringatan', $request->peringatan);
        }

        // Filter stok tersedia
        if ($request->boolean('tersedia')) {
            $query->where('stok', '>', 0);
        }

        // Sort
        switch ($request->sort) {
            case 'harga_asc':   $query->orderBy('harga', 'asc'); break;
            case 'harga_desc':  $query->orderBy('harga', 'desc'); break;
            case 'nama_asc':    $query->orderBy('nama_obat', 'asc'); break;
            case 'stok_asc':    $query->orderBy('stok', 'asc'); break;
            default:            $query->orderBy('created_at', 'desc');
        }

        $obats = $query->paginate($request->per_page ?? 20);

        // Tambahkan stok_status ke setiap obat
        $obats->getCollection()->transform(function ($obat) {
            $obat->stok_status = $obat->stok_status;
            return $obat;
        });

        return response()->json($obats);
    }

    /**
     * Detail satu obat
     * GET /api/obat/{id}
     */
    public function show(string $id)
    {
        $obat = Obat::with('kategori')->findOrFail($id);
        $obat->stok_status = $obat->stok_status;
        return response()->json($obat);
    }

    /**
     * Tambah obat baru (Admin)
     * POST /api/admin/obat
     */
    public function store(Request $request)
    {
        $request->validate([
            'batch'            => 'nullable|string|max:10',
            'id_kategori'      => 'required|exists:kategori,id_kategori',
            'nama_obat'        => 'required|string|max:20',
            'harga'            => 'required|numeric|min:0',
            'stok'             => 'required|integer|min:0',
            'stok_minimum'     => 'required|integer|min:0',
            'perlu_resep'      => 'required|in:ya,tidak',
            'peringatan'       => 'required|in:aman,keras,alergi',
            'tanggal_expired'  => 'required|date',
            'deskripsi'        => 'nullable|string',
            'foto_obat'        => 'nullable|image|max:2048', // max 2MB
        ]);

        $id = Obat::generateId();

        $fotoData = null;
        if ($request->hasFile('foto_obat')) {
            $fotoData = file_get_contents($request->file('foto_obat')->getRealPath());
        }

        $obat = Obat::create([
            'id_obat'         => $id,
            'batch'           => $request->batch,
            'id_kategori'     => $request->id_kategori,
            'nama_obat'       => $request->nama_obat,
            'harga'           => $request->harga,
            'stok'            => $request->stok,
            'stok_minimum'    => $request->stok_minimum,
            'perlu_resep'     => $request->perlu_resep,
            'peringatan'      => $request->peringatan,
            'tanggal_expired' => $request->tanggal_expired,
            'deskripsi'       => $request->deskripsi,
            'foto_obat'       => $fotoData,
        ]);

        return response()->json([
            'message' => 'Obat berhasil ditambahkan',
            'obat'    => $obat->load('kategori'),
        ], 201);
    }

    /**
     * Update obat (Admin)
     * PUT /api/admin/obat/{id}
     */
    public function update(Request $request, string $id)
    {
        $obat = Obat::findOrFail($id);

        $request->validate([
            'batch'           => 'sometimes|nullable|string|max:10',
            'id_kategori'     => 'sometimes|exists:kategori,id_kategori',
            'nama_obat'       => 'sometimes|string|max:20',
            'harga'           => 'sometimes|numeric|min:0',
            'stok'            => 'sometimes|integer|min:0',
            'stok_minimum'    => 'sometimes|integer|min:0',
            'perlu_resep'     => 'sometimes|in:ya,tidak',
            'peringatan'      => 'sometimes|in:aman,keras,alergi',
            'tanggal_expired' => 'sometimes|date',
            'deskripsi'       => 'sometimes|nullable|string',
            'foto_obat'       => 'sometimes|nullable|image|max:2048',
        ]);

        $data = $request->only([
            'batch', 'id_kategori', 'nama_obat', 'harga',
            'stok', 'stok_minimum', 'perlu_resep', 'peringatan',
            'tanggal_expired', 'deskripsi',
        ]);

        if ($request->hasFile('foto_obat')) {
            $data['foto_obat'] = file_get_contents($request->file('foto_obat')->getRealPath());
        }

        $obat->update($data);

        return response()->json([
            'message' => 'Obat berhasil diupdate',
            'obat'    => $obat->fresh()->load('kategori'),
        ]);
    }

    /**
     * Hapus obat (Admin)
     * DELETE /api/admin/obat/{id}
     */
    public function destroy(string $id)
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();

        return response()->json(['message' => 'Obat berhasil dihapus']);
    }

    /**
     * Ambil foto obat sebagai image
     * GET /api/obat/{id}/foto
     */
    public function foto(string $id)
    {
        $obat = Obat::findOrFail($id);
        $binary = $obat->getAttributes()['foto_obat'] ?? null;

        if (!$binary) {
            return response()->json(['message' => 'Foto tidak tersedia'], 404);
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($binary) ?: 'image/jpeg';

        return response($binary)->header('Content-Type', $mime);
    }

    /**
     * List obat dengan stok menipis (Admin)
     * GET /api/admin/obat/stok-menipis
     */
    public function stokMenipis()
    {
        $obats = Obat::with('kategori')
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok', 'asc')
            ->get()
            ->map(function ($o) {
                $o->stok_status = $o->stok_status;
                return $o;
            });

        return response()->json($obats);
    }
}
