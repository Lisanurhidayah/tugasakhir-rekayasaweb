<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    // CREATE
    public function create(Request $request)
    {
        $pelanggan = new Pelanggan();
        $pelanggan->nama    = $request->nama;
        $pelanggan->email   = $request->email;      // ⬅ pakai email
        $pelanggan->telepon = $request->telepon;
        $pelanggan->save();

        return response()->json([
            'message' => 'Pelanggan berhasil dibuat',
            'data'    => $pelanggan
        ]);
    }

    // READ
    public function read()
    {
        $pelanggan = Pelanggan::all();
        return response()->json($pelanggan);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->nama    = $request->nama;
        $pelanggan->email   = $request->email;      // ⬅ pakai email
        $pelanggan->telepon = $request->telepon;
        $pelanggan->save();

        return response()->json([
            'message' => 'Pelanggan berhasil diperbarui',
            'data'    => $pelanggan
        ]);
    }

    // DELETE
    public function delete($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return response()->json([
            'message' => 'Pelanggan berhasil dihapus'
        ]);
    }
}
