<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Edukasi;
use Illuminate\Http\Request;

class EdukasiController extends Controller
{
    /**
     * List artikel edukasi
     * GET /api/edukasi
     */
    public function index(Request $request)
    {
        $query = Edukasi::with('admin');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->orderByDesc('created_at')->paginate(12));
    }

    /**
     * Detail artikel
     * GET /api/edukasi/{id}
     */
    public function show(string $id)
    {
        return response()->json(Edukasi::with('admin')->findOrFail($id));
    }

    /**
     * Tambah artikel (Admin)
     * POST /api/admin/edukasi
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'    => 'required|string|max:100',
            'konten'   => 'required|string',
            'icon'     => 'nullable|string|max:10',
            'kategori' => 'nullable|string|max:30',
        ]);

        $edukasi = Edukasi::create([
            'id_edukasi' => Edukasi::generateId(),
            'judul'      => $request->judul,
            'konten'     => $request->konten,
            'icon'       => $request->icon,
            'kategori'   => $request->kategori,
            'id_admin'   => $request->user()->id_admin,
        ]);

        return response()->json([
            'message' => 'Artikel edukasi ditambahkan',
            'edukasi' => $edukasi,
        ], 201);
    }

    /**
     * Update artikel (Admin)
     * PUT /api/admin/edukasi/{id}
     */
    public function update(Request $request, string $id)
    {
        $edukasi = Edukasi::findOrFail($id);

        $request->validate([
            'judul'    => 'sometimes|string|max:100',
            'konten'   => 'sometimes|string',
            'icon'     => 'sometimes|nullable|string|max:10',
            'kategori' => 'sometimes|nullable|string|max:30',
        ]);

        $edukasi->update($request->only(['judul', 'konten', 'icon', 'kategori']));

        return response()->json([
            'message' => 'Artikel diupdate',
            'edukasi' => $edukasi->fresh(),
        ]);
    }

    /**
     * Hapus artikel (Admin)
     * DELETE /api/admin/edukasi/{id}
     */
    public function destroy(string $id)
    {
        Edukasi::findOrFail($id)->delete();
        return response()->json(['message' => 'Artikel dihapus']);
    }
}
