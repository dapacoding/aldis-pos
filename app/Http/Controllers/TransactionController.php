<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    // Menampilkan riwayat transaksi
    public function index()
    {
        $sales = Sale::with('user')
            ->latest()
            ->paginate(10);

        return view('kasir.transactions.index', compact('sales'));
    }

    // Menampilkan halaman transaksi
    public function create()
    {
        $products = Product::where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('kasir.transactions.create', compact('products'));
    }

    // Menyimpan transaksi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'paid' => ['required', 'numeric', 'min:0'],
        ], [
            'items.required' => 'Pilih minimal satu produk.',
            'items.*.product_id.distinct' => 'Produk yang sama tidak boleh dimasukkan dua kali.',
            'items.*.quantity.min' => 'Jumlah produk minimal satu.',
            'paid.required' => 'Uang pembayaran wajib diisi.',
        ]);

        $sale = DB::transaction(function () use ($validated) {

            $preparedItems = [];
            $total = 0;

            // Memeriksa stok dan menghitung harga dari database
            foreach ($validated['items'] as $item) {

                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = (int) $item['quantity'];

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->stock}.",
                    ]);
                }

                $unitPrice = (float) $product->price;
                $subtotal = round($unitPrice * $quantity, 2);

                $total += $subtotal;

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];
            }

            $total = round($total, 2);
            $paid = round((float) $validated['paid'], 2);

            if ($paid < $total) {
                throw ValidationException::withMessages([
                    'paid' => 'Uang pembayaran kurang dari total transaksi.',
                ]);
            }

            // Membuat nomor invoice
            $invoice = 'TRX-' . now()->format('YmdHis')
                . '-' . strtoupper(Str::random(4));

            // Menyimpan transaksi utama
            $sale = Sale::create([
                'invoice_number' => $invoice,
                'user_id' => Auth::id(),
                'total' => $total,
                'paid' => $paid,
                'change_amount' => round($paid - $total, 2),
            ]);

            // Menyimpan detail dan mengurangi stok
            foreach ($preparedItems as $item) {

                $sale->items()->create([
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $item['product']->decrement(
                    'stock',
                    $item['quantity']
                );
            }

            return $sale;
        });

        return redirect()
            ->route('kasir.transactions.show', $sale->id)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    // Menampilkan struk transaksi
    public function show(Sale $sale)
    {
        $sale->load(['items.product', 'user']);

        return view('kasir.transactions.show', compact('sale'));
    }
}
