<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Distributor;
use Illuminate\Http\Request;

class DistributorController extends Controller
{
    public function index()
    {
        return response()->json(Distributor::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_company' => 'required|string|max:25',
            'alamat'       => 'nullable|string',
            'no_hp'        => 'nullable|string|max:15',
        ]);

        $dist = Distributor::create([
            'id_distributor' => Distributor::generateId(),
            'nama_company'   => $request->nama_company,
            'alamat'         => $request->alamat,
            'no_hp'          => $request->no_hp,
        ]);

        return response()->json(['message' => 'Distributor ditambahkan', 'distributor' => $dist], 201);
    }

    public function update(Request $request, string $id)
    {
        $dist = Distributor::findOrFail($id);
        $request->validate([
            'nama_company' => 'sometimes|string|max:25',
            'alamat'       => 'sometimes|nullable|string',
            'no_hp'        => 'sometimes|nullable|string|max:15',
        ]);
        $dist->update($request->only(['nama_company', 'alamat', 'no_hp']));

        return response()->json(['message' => 'Distributor diupdate', 'distributor' => $dist]);
    }

    public function destroy(string $id)
    {
        Distributor::findOrFail($id)->delete();
        return response()->json(['message' => 'Distributor dihapus']);
    }
}
