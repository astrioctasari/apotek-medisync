<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Resep;
use App\Models\VerifikasiResep;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    /**
     * Riwayat resep customer yang login
     * GET /api/resep
     */
    public function index(Request $request)
    {
        $reseps = Resep::where('email_customer', $request->user()->email)
            ->with('verifikasi.admin')
            ->orderByDesc('tanggal_upload')
            ->get();

        return response()->json($reseps);
    }

    /**
     * Upload resep baru
     * POST /api/resep
     */
    public function store(Request $request)
    {
        $request->validate([
            'foto_resep' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', // max 5MB
            'catatan'    => 'nullable|string',
            'nama_dokter'=> 'nullable|string|max:25',
            'no_sip'     => 'nullable|string|max:25',
            'nama_rs'    => 'nullable|string|max:25',
        ]);

        $fotoData = file_get_contents($request->file('foto_resep')->getRealPath());

        $resep = Resep::create([
            'id_resep'         => Resep::generateId(),
            'email_customer'   => $request->user()->email,
            'foto_resep'       => $fotoData,
            'catatan'          => $request->catatan,
            'nama_dokter'      => $request->nama_dokter,
            'no_sip'           => $request->no_sip,
            'nama_rs'          => $request->nama_rs,
            'status_verifikasi'=> 'pending',
        ]);

        return response()->json([
            'message' => 'Resep berhasil diupload, menunggu verifikasi',
            'resep'   => $resep,
        ], 201);
    }

    /**
     * Foto resep (binary)
     * GET /api/resep/{id}/foto
     */
    public function foto(Request $request, string $id)
    {
        $resep = Resep::where('id_resep', $id)
            ->where('email_customer', $request->user()->email)
            ->firstOrFail();

        $foto = $resep->getAttributes()['foto_resep'];
        if (!$foto) {
            return response()->json(['message' => 'Foto tidak tersedia'], 404);
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($foto) ?: 'application/octet-stream';

        return response($foto)->header('Content-Type', $mime);
    }

    // ===========================
    // ADMIN
    // ===========================

    /**
     * Semua resep pending (Admin)
     * GET /api/admin/resep
     */
    public function adminIndex(Request $request)
    {
        $query = Resep::with(['customer', 'verifikasi.admin'])
            ->orderByDesc('tanggal_upload');

        if ($request->filled('status')) {
            $query->where('status_verifikasi', $request->status);
        }

        return response()->json($query->paginate(20));
    }

    /**
     * Foto resep oleh admin
     * GET /api/admin/resep/{id}/foto
     */
    public function adminFoto(string $id)
    {
        $resep = Resep::findOrFail($id);
        $foto  = $resep->getAttributes()['foto_resep'];

        if (!$foto) {
            return response()->json(['message' => 'Foto tidak tersedia'], 404);
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($foto) ?: 'application/octet-stream';

        return response($foto)->header('Content-Type', $mime);
    }

    /**
     * Verifikasi resep oleh admin
     * POST /api/admin/resep/{id}/verifikasi
     * Body: { status: 'diterima'|'ditolak', catatan }
     */
    public function verifikasi(Request $request, string $id)
    {
        $resep = Resep::findOrFail($id);

        $request->validate([
            'status'  => 'required|in:diterima,ditolak',
            'catatan' => 'nullable|string',
        ]);

        $admin = $request->user();

        // Update status resep
        $resep->update(['status_verifikasi' => $request->status]);

        // Hapus verifikasi lama kalau ada
        VerifikasiResep::where('id_resep', $id)->delete();

        // Buat record verifikasi
        $ver = VerifikasiResep::create([
            'id_verifikasi'     => VerifikasiResep::generateId(),
            'id_resep'          => $id,
            'id_admin'          => $admin->id_admin,
            'tanggal_verifikasi'=> now(),
            'catatan'           => $request->catatan,
        ]);

        $statusText = $request->status === 'diterima' ? 'diterima' : 'ditolak';

        return response()->json([
            'message'    => 'Resep berhasil ' . $statusText,
            'resep'      => $resep->fresh()->load('verifikasi.admin', 'customer'),
            'verifikasi' => $ver,
        ]);
    }
}
