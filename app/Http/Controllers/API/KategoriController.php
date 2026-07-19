<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return response()->json(Kategori::withCount('obats')->get());
    }

    public function store(Request $request)
    {
        $request->validate(['nama_kategori' => 'required|string|max:20']);

        $kat = Kategori::create([
            'id_kategori'   => Kategori::generateId(),
            'nama_kategori' => $request->nama_kategori,
        ]);

        return response()->json(['message' => 'Kategori ditambahkan', 'kategori' => $kat], 201);
    }

    public function update(Request $request, string $id)
    {
        $kat = Kategori::findOrFail($id);
        $request->validate(['nama_kategori' => 'required|string|max:20']);
        $kat->update(['nama_kategori' => $request->nama_kategori]);

        return response()->json(['message' => 'Kategori diupdate', 'kategori' => $kat]);
    }

    public function destroy(string $id)
    {
        Kategori::findOrFail($id)->delete();
        return response()->json(['message' => 'Kategori dihapus']);
    }
}
