<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventori Obat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light">

    <div class="container mt-5">
        <h1 class="mb-4">📦 Inventori Obat</h1>
        
        <!-- Menu -->
        <a href="{{ url('/obat') }}" class="btn btn-primary">Daftar Obat</a>
        <a href="{{ url('/transaksi') }}" class="btn btn-success">Transaksi</a>
        <a href="{{ url('/laporan') }}" class="btn btn-secondary">Laporan</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
