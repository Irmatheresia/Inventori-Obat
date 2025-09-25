@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Transaksi Obat</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ url('/transaksi') }}" method="POST" id="formTransaksi">
        @csrf
        <div class="mb-3">
            <label for="obat_id">Pilih Obat</label>
            <select name="obat_id" class="form-control" required>
                <option value="">-- Pilih Obat --</option>
                @foreach ($obats as $obat)
                    <option value="{{ $obat->id }}">{{ $obat->nama_obat }} (Stok: {{ $obat->stok_sisa }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="jenis">Jenis Transaksi</label>
            <select name="jenis" id="jenis" class="form-control" required>
                <option value="masuk">Masuk</option>
                <option value="keluar">Keluar</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="jumlah">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <!-- input exp hanya muncul kalau masuk -->
        <div class="mb-3" id="expWrapper">
            <label for="tanggal_exp">Tanggal Expired</label>
            <input type="date" name="tanggal_exp" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const jenisSelect = document.getElementById("jenis");
    const expWrapper = document.getElementById("expWrapper");

    function toggleExp() {
        if (jenisSelect.value === "masuk") {
            expWrapper.style.display = "block";
        } else {
            expWrapper.style.display = "none";
        }
    }

    jenisSelect.addEventListener("change", toggleExp);
    toggleExp(); // load awal
});
</script>
@endsection
