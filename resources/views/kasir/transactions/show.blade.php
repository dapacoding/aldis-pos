
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Struk Transaksi | Aldi's POS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f4f6;
            font-family: Arial, sans-serif;
        }

        .receipt {
            background: white;
            width: 100%;
            max-width: 420px;
            margin: 35px auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }

        .store-name {
            font-size: 24px;
            font-weight: bold;
            color: #b91c1c;
        }

        .receipt-line {
            border-top: 1px dashed #999;
            margin: 15px 0;
        }

        .receipt table {
            font-size: 13px;
        }

        .receipt-footer {
            font-size: 13px;
            text-align: center;
            margin-top: 20px;
        }

        @media print {
            body {
                background: white;
            }

            .receipt {
                box-shadow: none;
                margin: 0 auto;
                border-radius: 0;
                max-width: 100%;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="receipt">

        <!-- IDENTITAS TOKO -->
        <div class="text-center">
            <div class="store-name">ALDI'S POS</div>
            <p class="text-muted small mb-1">
                Point of Sale System
            </p>
            <p class="small mb-0">
                Terima kasih telah berbelanja
            </p>
        </div>

        <div class="receipt-line"></div>

        <!-- INFORMASI TRANSAKSI -->
        <table class="table table-borderless table-sm mb-0">
            <tr>
                <td>Invoice</td>
                <td class="text-end">
                    {{ $sale->invoice_number }}
                </td>
            </tr>

            <tr>
                <td>Tanggal</td>
                <td class="text-end">
                    {{ $sale->created_at->format('d/m/Y H:i') }}
                </td>
            </tr>

            <tr>
                <td>Kasir</td>
                <td class="text-end">
                    {{ $sale->user->name ?? '-' }}
                </td>
            </tr>
        </table>

        <div class="receipt-line"></div>

        <!-- DAFTAR PRODUK -->
        <table class="table table-borderless table-sm">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($sale->items as $item)
                    <tr>
                        <td>
                            {{ $item->product->name }}
                            <br>
                            <small class="text-muted">
                                Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                            </small>
                        </td>

                        <td class="text-center">
                            {{ $item->quantity }}
                        </td>

                        <td class="text-end">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="receipt-line"></div>

        <!-- PEMBAYARAN -->
        <table class="table table-borderless table-sm mb-0">
            <tr class="fw-bold">
                <td>Total</td>
                <td class="text-end">
                    Rp {{ number_format($sale->total, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td>Bayar</td>
                <td class="text-end">
                    Rp {{ number_format($sale->paid, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td>Kembalian</td>
                <td class="text-end">
                    Rp {{ number_format($sale->change_amount, 0, ',', '.') }}
                </td>
            </tr>
        </table>

        <div class="receipt-line"></div>

        <!-- FOOTER -->
        <div class="receipt-footer">
            <p class="fw-bold mb-1">
                Terima kasih atas kunjungan Anda!
            </p>

            <p class="text-muted mb-0">
                Simpan struk ini sebagai bukti transaksi.
            </p>
        </div>

        <!-- TOMBOL -->
        <div class="d-grid gap-2 mt-4 no-print">

            <button onclick="window.print()"
                    class="btn btn-danger">
                Cetak Struk
            </button>

            <a href="{{ route('kasir.transactions.create') }}"
               class="btn btn-outline-danger">
                Transaksi Baru
            </a>

            <a href="{{ route('kasir.transactions.index') }}"
               class="btn btn-secondary">
                Riwayat Transaksi
            </a>

        </div>

    </div>

</body>
</html>
