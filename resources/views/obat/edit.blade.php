@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Obat</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                   <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('obat.update', $obat->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Kode Obat</label>
            <input type="text" name="kode_obat" class="form-control" value="{{ $obat->kode_obat }}" required>
        </div>

        <div class="mb-3">
            <label>Nama Obat</label>
            <input type="text" name="nama_obat" class="form-control" value="{{ $obat->nama_obat }}" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <input type="text" name="kategori" class="form-control" value="{{ $obat->kategori }}">
        </div>

        <div class="mb-3">
            <label>Satuan</label>
            <input type="text" name="satuan" class="form-control" value="{{ $obat->satuan }}">
        </div>

        <div class="mb-3">
            <label>Stok Awal</label>
            <input type="number" name="stok_awal" class="form-control" value="{{ $obat->stok_awal }}" required>
        </div>

        <div class="mb-3">
            <label>Stok Sisa</label>
            <input type="number" name="stok_sisa" class="form-control" value="{{ $obat->stok_sisa }}" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control" value="{{ $obat->tanggal_masuk }}" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Expired</label>
            <input type="date" name="tanggal_exp" class="form-control" value="{{ $obat->tanggal_exp }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="/obat" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
