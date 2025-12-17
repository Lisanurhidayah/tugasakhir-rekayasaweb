<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function create(Request $r)
    {
        return Produk::create($r->all());
    }

    public function read()
    {
        return Produk::all();
    }

    public function update(Request $r)
    {
        $p = Produk::find($r->id);
        $p->update($r->all());
        return $p;
    }

    public function delete(Request $r)
    {
        Produk::find($r->id)->delete();
        return ['message'=>'Produk dihapus'];
    }
}