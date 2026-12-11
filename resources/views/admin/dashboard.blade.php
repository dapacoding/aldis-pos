<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Aldi's POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-danger px-4">
    <span class="navbar-brand fw-bold">ALDI'S POS - ADMIN</span>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-light btn-sm">Logout</button>
    </form>
</nav>

<div class="container mt-5">
    
<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">
        <h5>Manajemen Produk</h5>
        <p class="text-muted">
            Tambah, edit, hapus, dan lihat persediaan produk.
        </p>

        <a href="{{ route('admin.products.index') }}"
           class="btn btn-danger">
            Kelola Produk
        </a>

        <a href="{{ route('admin.reports.index') }}" class="btn btn-danger">
    Laporan Penjualan
</a>
    </div>
</div>


    <div class="row mt-4">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3">
                <h5>Manajemen Produk</h5>
                <p class="text-muted">Mengelola data produk.</p>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3">
                <h5>Manajemen Stok</h5>
                <p class="text-muted">Memantau persediaan barang.</p>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3">
                <h5>Laporan Penjualan</h5>
                <p class="text-muted">Melihat laporan transaksi.</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
