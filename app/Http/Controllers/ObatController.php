<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::all();
        return view('obat.index', compact('obats'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_obat' => 'required|unique:obats',
            'nama_obat' => 'required',
            'kategori' => 'nullable',
            'satuan' => 'nullable',
            'stok_awal' => 'required|integer',
            'tanggal_masuk' => 'required|date',
            'tanggal_exp' => 'required|date',
        ]);

        Obat::create([
            'kode_obat' => $request->kode_obat,
            'nama_obat' => $request->nama_obat,
            'kategori' => $request->kategori,
            'satuan' => $request->satuan,
            'stok_awal' => $request->stok_awal,
            'stok_sisa' => $request->stok_awal,
            'tanggal_masuk' => $request->tanggal_masuk,
            'tanggal_exp' => $request->tanggal_exp,
        ]);

        return redirect('/obat')->with('success', 'Obat berhasil ditambahkan!');
    }
    public function edit($id)
{
    $obat = Obat::findOrFail($id);
    return view('obat.edit', compact('obat'));
}

public function update(Request $request, $id)
{
    $obat = Obat::findOrFail($id);

    $request->validate([
        'kode_obat' => 'required|unique:obats,kode_obat,' . $obat->id,
        'nama_obat' => 'required',
        'stok_awal' => 'required|integer',
        'stok_sisa' => 'required|integer',
        'tanggal_masuk' => 'required|date',
        'tanggal_exp' => 'required|date',
    ]);

    $obat->update($request->all());

    return redirect('/obat')->with('success', 'Data obat berhasil diperbarui!');
}

public function destroy($id)
{
    $obat = Obat::findOrFail($id);
    $obat->delete();

    return redirect('/obat')->with('success', 'Data obat berhasil dihapus!');
}

public function show($id)
{
    $obat = Obat::with('batchObats')->findOrFail($id);
    return view('obat.show', compact('obat'));
}


}
