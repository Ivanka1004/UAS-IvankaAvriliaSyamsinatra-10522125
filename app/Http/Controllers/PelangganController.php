<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $data['result'] = Pelanggan::all();

        return view('pelanggan.list', $data);
    }

    public function create()
    {
        return view('pelanggan.form');
    }

    public function store(Request $request)
{
    $rules = [
        'nama_lengkap' => 'required',
        'jenis_kelamin' => 'required',
        'nomor_hp' => 'required',
        'alamat_email' => 'required',
        'foto_pelanggan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ];

    $input = $request->all();
if ($request->hasFile('foto_pelanggan')) {

    $fileName = $request->foto_pelanggan->getClientOriginalName();

    $request->foto_pelanggan->storeAs('pelanggan', $fileName);

    $input['foto_pelanggan'] = $fileName;
}

$request->validate($rules);

Pelanggan::create($input);

return redirect('/pelanggan')
    ->with('success', 'Data berhasil disimpan');
    if ($request->hasFile('foto_pelanggan')) {

        $fileName = $request->foto_pelanggan->getClientOriginalName();

        $request->foto_pelanggan->storeAs('pelanggan', $fileName);

        $input['foto_pelanggan'] = $fileName;
    }

    $request->validate($rules);

    Pelanggan::create($input);

    return redirect('/pelanggan')
        ->with('success', 'Data berhasil disimpan');
}
}