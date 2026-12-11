<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Aldi's POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-danger px-4">
    <a href="{{ route('kasir.dashboard') }}" class="navbar-brand fw-bold">
        ALDI'S POS - KASIR
    </a>
</nav>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Riwayat Transaksi</h3>

        <a href="{{ route('kasir.transactions.create') }}"
           class="btn btn-danger">
            + Transaksi Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-danger">
                    <tr>
                        <th>No</th>
                        <th>Nomor Invoice</th>
                        <th>Kasir</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sales as $index => $sale)
                        <tr>
                            <td>{{ $sales->firstItem() + $index }}</td>
                            <td>{{ $sale->invoice_number }}</td>
                            <td>{{ $sale->user->name }}</td>
                            <td>
                                Rp {{ number_format($sale->total, 0, ',', '.') }}
                            </td>
                            <td>{{ $sale->created_at->format('d-m-Y H:i') }}</td>
                            <td>
                                <a href="{{ route('kasir.transactions.show', $sale->id) }}"
                                   class="btn btn-primary btn-sm">
                                    Lihat Struk
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $sales->links() }}

        </div>
    </div>

</div>

</body>
</html>
