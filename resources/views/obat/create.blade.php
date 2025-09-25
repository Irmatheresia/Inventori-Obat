@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Obat</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                   <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/obat" method="POST">
        @csrf
        <div class="mb-3">
            <label>Kode Obat</label>
            <input type="text" name="kode_obat" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nama Obat</label>
            <input type="text" name="nama_obat" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <input type="text" name="kategori" class="form-control", placeholder="Antibiotik, Vitamin, Analgesik, Antipiretik, Sirup Anak">
        </div>

        <div class="mb-3">
            <label>Satuan</label>
            <input type="text" name="satuan" class="form-control" placeholder="Tablet, Botol, Strip, dll">
        </div>

        <div class="mb-3">
            <label>Stok Awal</label>
            <input type="number" name="stok_awal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Expired</label>
            <input type="date" name="tanggal_exp" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="/obat" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
