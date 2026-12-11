
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Baru - Aldi's POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-danger px-4">
    <a href="{{ route('kasir.dashboard') }}" class="navbar-brand fw-bold">
        ALDI'S POS - KASIR
    </a>
</nav>

<div class="container py-4">

    <div class="d-flex justify-content-between mb-4">
        <h3>Transaksi Penjualan</h3>

        <a href="{{ route('kasir.transactions.index') }}"
           class="btn btn-secondary">
            Riwayat Transaksi
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($products->isEmpty())
        <div class="alert alert-warning">
            Belum ada produk yang memiliki stok. Silakan tambahkan stok produk terlebih dahulu.
        </div>
    @else

    <form action="{{ route('kasir.transactions.store') }}" method="POST">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">

                <h5 class="mb-3">Daftar Produk</h5>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-danger">
                            <tr>
                                <th style="width:45%">Produk</th>
                                <th>Harga</th>
                                <th style="width:15%">Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="product-rows">
                        </tbody>
                    </table>
                </div>

                <template id="product-template">
                    <tr>
                        <td>
                            <select name="items[__INDEX__][product_id]"
                                    class="form-select product-select"
                                    required>
                                <option value="">Pilih produk</option>

                                @foreach($products as $product)
                                    <option value="{{ $product->id }}"
                                            data-price="{{ $product->price }}"
                                            data-stock="{{ $product->stock }}">
                                        {{ $product->name }} (Stok: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </td>

                        <td class="price-display">Rp 0</td>

                        <td>
                            <input type="number"
                                   name="items[__INDEX__][quantity]"
                                   class="form-control quantity-input"
                                   value="1"
                                   min="1"
                                   required>
                        </td>

                        <td class="subtotal-display">Rp 0</td>

                        <td>
                            <button type="button"
                                    class="btn btn-danger btn-sm remove-row">
                                Hapus
                            </button>
                        </td>
                    </tr>
                </template>

                <button type="button" id="add-product"
                        class="btn btn-outline-danger">
                    + Tambah Produk
                </button>

            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <h5 class="mb-3">Pembayaran</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Belanja</label>
                        <input type="text"
                               id="total-display"
                               class="form-control fw-bold"
                               value="Rp 0"
                               readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Uang Pembayaran (Rp)</label>
                        <input type="number"
                               name="paid"
                               id="paid"
                               class="form-control"
                               min="0"
                               step="1"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Estimasi Kembalian</label>
                        <input type="text"
                               id="change-display"
                               class="form-control fw-bold"
                               value="Rp 0"
                               readonly>
                    </div>
                </div>

                <button type="submit" class="btn btn-danger">
                    Simpan Transaksi
                </button>

                <a href="{{ route('kasir.dashboard') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

            </div>
        </div>

    </form>

    @endif

</div>

<script>
    const rows = document.getElementById('product-rows');
    const template = document.getElementById('product-template');
    const addButton = document.getElementById('add-product');
    const paidInput = document.getElementById('paid');

    let rowIndex = 0;

    function rupiah(value) {
        return 'Rp ' + Math.round(value).toLocaleString('id-ID');
    }

    function addRow() {
        const html = template.innerHTML.replaceAll(
            '__INDEX__',
            rowIndex++
        );

        rows.insertAdjacentHTML('beforeend', html);
        updateRows();
    }

    function updateRows() {
        let total = 0;

        rows.querySelectorAll('tr').forEach(row => {
            const select = row.querySelector('.product-select');
            const quantity = row.querySelector('.quantity-input');
            const selected = select.selectedOptions[0];

            const price = Number(selected?.dataset.price || 0);
            const stock = Number(selected?.dataset.stock || 0);

            quantity.max = stock || 1;

            const qty = Math.max(0, Number(quantity.value || 0));
            const subtotal = price * qty;

            row.querySelector('.price-display').textContent =
                rupiah(price);

            row.querySelector('.subtotal-display').textContent =
                rupiah(subtotal);

            total += subtotal;
        });

        document.getElementById('total-display').value = rupiah(total);

        const paid = Number(paidInput.value || 0);
        const change = paid - total;

        document.getElementById('change-display').value =
            rupiah(Math.max(0, change));
    }

    addButton.addEventListener('click', addRow);

    rows.addEventListener('change', updateRows);
    rows.addEventListener('input', updateRows);

    rows.addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-row')) {
            event.target.closest('tr').remove();
            updateRows();
        }
    });

    paidInput.addEventListener('input', updateRows);

    addRow();
</script>

</body>
</html>
