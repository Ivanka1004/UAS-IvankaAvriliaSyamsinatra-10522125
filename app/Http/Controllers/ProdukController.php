<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
{
    $q = $request->get('q');

    $data['result'] = Produk::where(function ($query) use ($q) {

        $query->where('nama_produk', 'like', '%' . $q . '%')
              ->orWhere('stok', 'like', '%' . $q . '%')
              ->orWhere('harga_produk', 'like', '%' . $q . '%')
              ->orWhereHas('kategori', function ($queryKategori) use ($q) {

                    $queryKategori->where(
                        'nama_kategori',
                        'like',
                        '%' . $q . '%'
                    );

              });

    })->paginate();

    $data['q'] = $q;

    return view('produk.list', $data);
}
    public function create()
    {
        return view('produk.form');
    }

    public function store(Request $request, Produk $produk = null)
{
    $rules = [
    'kategori_produk' => 'required',
    'nama_produk' => 'required',
    'stok' => 'required|numeric',
    'harga_produk' => 'required|numeric|min:1000',
    'foto_produk' => 'nullable|mimes:jpg,jpeg,png|max:2048'
];

    $input = $request->all();

    if ($request->hasFile('foto_produk')) {
        $fileName = $request->foto_produk->getClientOriginalName();
        $request->foto_produk->storeAs('produk', $fileName);
        $input['foto_produk'] = $fileName;
    }

    $request->validate($rules);

    Produk::updateOrCreate(
        ['id' => @$produk->id],
        $input
    );

    return redirect('/produk')
        ->with('success', 'Data berhasil disimpan');
}
}