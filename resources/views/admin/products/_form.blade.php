
<div class="mb-3">
    <label class="form-label">Kode Produk (SKU)</label>
    <input type="text"
           name="sku"
           class="form-control"
           value="{{ old('sku', $product->sku ?? '') }}"
           placeholder="Contoh: BRG001"
           required>
    @error('sku')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Produk</label>
    <input type="text"
           name="name"
           class="form-control"
           value="{{ old('name', $product->name ?? '') }}"
           placeholder="Masukkan nama produk"
           required>
    @error('name')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="category" class="form-select" required>
        <option value="">Pilih kategori</option>

        @foreach(['Burger', 'Hotdog', 'Minuman', 'Makanan Tambahan', 'Lainnya'] as $category)
            <option value="{{ $category }}"
                @selected(old('category', $product->category ?? '') == $category)>
                {{ $category }}
            </option>
        @endforeach
    </select>
    @error('category')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Harga Jual (Rp)</label>
    <input type="number"
           name="price"
           class="form-control"
           value="{{ old('price', $product->price ?? '') }}"
           min="0"
           step="1"
           required>
    @error('price')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Jumlah Stok</label>
    <input type="number"
           name="stock"
           class="form-control"
           value="{{ old('stock', $product->stock ?? 0) }}"
           min="0"
           required>
    @error('stock')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi Produk</label>
    <textarea name="description"
              class="form-control"
              rows="3"
              placeholder="Deskripsi produk (opsional)">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>
