
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laporan Penjualan | Aldi's POS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #b91c1c;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
        }

        .summary-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .summary-card h4 {
            font-weight: bold;
            margin-top: 10px;
        }

        .report-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .btn-danger {
            background-color: #b91c1c;
            border-color: #b91c1c;
        }

        .btn-danger:hover {
            background-color: #991b1b;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white;
            }

            .card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg mb-4 no-print">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                ALDI'S POS
            </a>

            <div class="ms-auto">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Laporan Penjualan</h3>
                <p class="text-muted mb-0">
                    Ringkasan dan detail transaksi penjualan
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="btn btn-secondary no-print">
                Kembali
            </a>
        </div>

        <!-- FILTER TANGGAL -->
        <div class="card report-card mb-4 no-print">
            <div class="card-body">
                <form action="{{ route('admin.reports.index') }}"
                      method="GET">

                    <label class="form-label fw-semibold">
                        Pilih Tanggal Laporan
                    </label>

                    <div class="row g-2">
                        <div class="col-md-4">
                            <input
                                type="date"
                                name="date"
                                class="form-control"
                                value="{{ $date }}"
                                required
                            >
                        </div>

                        <div class="col-md-2">
                            <button type="submit"
                                    class="btn btn-danger w-100">
                                Tampilkan
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>

        <!-- TANGGAL LAPORAN -->
        <div class="mb-3">
            <h6 class="text-muted">
                Tanggal laporan:
                <strong>{{ \Carbon\Carbon::parse($date)->format('d F Y') }}</strong>
            </h6>
        </div>

        <!-- RINGKASAN -->
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card summary-card">
                    <div class="card-body">
                        <p class="text-muted mb-1">
                            Total Penjualan
                        </p>

                        <h4 class="text-danger">
                            Rp {{ number_format($totalSales, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card summary-card">
                    <div class="card-body">
                        <p class="text-muted mb-1">
                            Jumlah Transaksi
                        </p>

                        <h4>
                            {{ $totalTransactions }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card summary-card">
                    <div class="card-body">
                        <p class="text-muted mb-1">
                            Produk Terjual
                        </p>

                        <h4>
                            {{ $totalProductsSold }}
                        </h4>
                    </div>
                </div>
            </div>

        </div>

        <!-- DETAIL TRANSAKSI -->
        <div class="card report-card">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">
                        Detail Transaksi
                    </h5>

                    <button onclick="window.print()"
                            class="btn btn-danger no-print">
                        Cetak Laporan
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nomor Invoice</th>
                                <th>Nama Kasir</th>
                                <th>Total Penjualan</th>
                                <th>Jumlah Produk</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($sales as $sale)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $sale->invoice_number }}
                                    </td>

                                    <td>
                                        {{ $sale->user->name ?? '-' }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($sale->total, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ $sale->items->sum('quantity') }}
                                    </td>

                                    <td>
                                        {{ $sale->created_at->format('H:i') }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6"
                                        class="text-center text-muted py-4">
                                        Belum ada transaksi pada tanggal ini.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                        @if ($sales->isNotEmpty())
                            <tfoot>
                                <tr class="fw-bold">
                                    <td colspan="3" class="text-end">
                                        Total
                                    </td>

                                    <td>
                                        Rp {{ number_format($totalSales, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ $totalProductsSold }}
                                    </td>

                                    <td></td>
                                </tr>
                            </tfoot>
                        @endif

                    </table>
                </div>

            </div>
        </div>

        <p class="text-muted text-center mt-4 small">
            Aldi's POS &copy; {{ date('Y') }}
        </p>

    </div>

</body>
</html>
