<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Transaksi;
use App\Models\BatchObat;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $obats = Obat::all();
        return view('transaksi.index', compact('obats'));
    }

    public function create()
    {
        $obats = Obat::all();
        return view('transaksi.create', compact('obats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'obat_id'   => 'required|exists:obats,id',
            'jenis'     => 'required|in:masuk,keluar',
            'jumlah'    => 'required|integer|min:1',
            'tanggal'   => 'required|date',
            'keterangan' => 'nullable|string',
            'tanggal_exp' => 'nullable|date|required_if:jenis,masuk', // exp wajib kalau masuk
        ]);

        $obat = Obat::findOrFail($request->obat_id);

        if ($request->jenis == 'keluar') {
            if ($obat->stok_sisa < $request->jumlah) {
                return back()->withErrors(['jumlah' => 'Stok tidak mencukupi!']);
            }

            $sisaKeluar = $request->jumlah;

            // ambil batch paling lama yg masih ada stok
            $batches = $obat->batchObats()
                ->where('jumlah', '>', 0)
                ->orderBy('tanggal_masuk', 'asc')
                ->get();

            foreach ($batches as $batch) {
                if ($sisaKeluar <= 0) break;

                if ($batch->jumlah >= $sisaKeluar) {
                    // batch ini cukup untuk menutup sisa keluar
                    $batch->jumlah -= $sisaKeluar;
                    $batch->save();
                    $sisaKeluar = 0;
                } else {
                    // batch ini habis, lanjut ke batch berikutnya
                    $sisaKeluar -= $batch->jumlah;
                    $batch->jumlah = 0;
                    $batch->save();
                }
            }

            // update stok obat global
            $obat->stok_sisa -= $request->jumlah;
            $obat->save();
        } else {
            // jenis masuk → tambahkan batch baru
            $obat->batchObats()->create([
                'jumlah' => $request->jumlah,
                'tanggal_masuk' => $request->tanggal,
                'tanggal_exp' => $request->tanggal_exp,
            ]);
            $obat->stok_sisa += $request->jumlah;
            $obat->save();
        }


        // simpan transaksi
        Transaksi::create([
            'obat_id'    => $request->obat_id,
            'jenis'      => $request->jenis,
            'jumlah'     => $request->jumlah,
            'tanggal'    => $request->tanggal,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('/transaksi')->with('success', 'Transaksi berhasil dicatat!');
    }
}
