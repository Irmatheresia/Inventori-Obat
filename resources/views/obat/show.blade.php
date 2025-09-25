@extends('layouts.app')

@section('content')
<div class="mb-3">
    <h2>Detail Obat</h2>
    <a href="{{ route('obat.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h5 class="card-title">{{ $obat->nama_obat }} ({{ $obat->kode_obat }})</h5>
        <p><strong>Kategori:</strong> {{ $obat->kategori }}</p>
        <p><strong>Satuan:</strong> {{ $obat->satuan }}</p>
        <p><strong>Stok Awal:</strong> {{ $obat->stok_awal }}</p>
        <p><strong>Stok Sisa:</strong> {{ $obat->stok_sisa }}</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <strong>Daftar Batch</strong>
    </div>
    <div class="card-body p-0">
        @if ($obat->batchObats->count())
            <table class="table table-bordered table-sm m-0">
                <thead class="table-light">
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
        @else
            <div class="p-3">
                <em>Belum ada data batch.</em>
            </div>
        @endif
    </div>
</div>
@endsection
