<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $data['result'] = Kategori::all();

        return view('kategori.list', $data);
    }

    public function create()
    {
        return view('kategori.form');
    }

    public function store(Request $request)
    {
        $rules = [
            'nama_kategori' => 'required'
        ];

        $request->validate($rules);

        Kategori::create($request->all());

        return redirect('/kategori')
            ->with('success', 'Data berhasil disimpan');
    }

    public function edit(Kategori $kategori)
    {
        $data['result'] = $kategori;

        return view('kategori.form', $data);
    }

    public function update(Request $request, Kategori $kategori)
    {
        $rules = [
            'nama_kategori' => 'required'
        ];

        $request->validate($rules);

        $kategori->update($request->all());

        return redirect('/kategori')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return redirect('/kategori')
            ->with('success', 'Data berhasil dihapus');
    }
}