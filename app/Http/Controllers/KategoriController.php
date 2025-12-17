<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    // CREATE
    public function create(Request $request)
    {
        $kategori = new Kategori();
        $kategori->nama = $request->nama;
        $kategori->save();

        return response()->json([
            'message' => 'Kategori berhasil dibuat',
            'data' => $kategori
        ]);
    }

    // READ
    public function read()
    {
        $kategori = Kategori::all();

        return response()->json($kategori);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $kategori->nama = $request->nama;
        $kategori->save();

        return response()->json([
            'message' => 'Kategori berhasil diperbarui',
            'data' => $kategori
        ]);
    }

    // DELETE
    public function delete($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return response()->json([
            'message' => 'Kategori berhasil dihapus'
        ]);
    }
}
