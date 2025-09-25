@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Data Obat</h2>
    <a href="{{ route('obat.create') }}" class="btn btn-primary">+ Tambah Obat</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped align-middle">
    <thead class="table-light">
        <tr>
            <th>Kode</th>
            <th>Nama Obat</th>
            <th>Kategori</th>
            <th>Satuan</th>
            <th>Stok Awal</th>
            <th>Stok Sisa</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($obats as $obat)
        <tr>
            <td>{{ $obat->kode_obat }}</td>
            <td>{{ $obat->nama_obat }}</td>
            <td>{{ $obat->kategori }}</td>
            <td>{{ $obat->satuan }}</td>
            <td>{{ $obat->stok_awal }}</td>
            <td>{{ $obat->stok_sisa }}</td>
            <td>
                <a href="{{ route('obat.edit', $obat->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('obat.destroy', $obat->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin hapus obat ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
                <a href="{{ route('obat.show', $obat->id) }}" class="btn btn-info btn-sm">Detail</a>
            </td>

        </tr>
        {{-- <!-- Tambahkan baris batch -->
        @if($obat->batchObats->count())
            <tr>
                <td colspan="7">
                    <strong>Batch:</strong>
                    <table class="table table-sm table-bordered mt-2">
                        <thead class="table-secondary">
                            <tr>
                                <th>No</th>
                                <th>Tanggal Masuk</th>
                                <th>Tanggal Exp</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($obat->batchObats as $i => $batch)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::parse($batch->tanggal_masuk)->format('d-m-Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($batch->tanggal_exp)->format('d-m-Y') }}</td>
                                    <td>{{ $batch->jumlah }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
        @endif --}}
    @endforeach
    </tbody>
</table>
@endsection
