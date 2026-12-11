# ALDI'S POS – Aplikasi Kasir Berbasis Web

Aldi's POS merupakan aplikasi Point of Sale (POS) berbasis web yang digunakan untuk membantu proses pengelolaan produk, stok barang, transaksi penjualan, pencetakan struk, dan laporan penjualan.

Aplikasi ini dikembangkan menggunakan framework Laravel dengan database MySQL.

## 1. Teknologi yang Digunakan

- PHP 8.x
- Laravel 13
- MySQL
- HTML, CSS, dan JavaScript
- Bootstrap 5
- Git dan GitHub

## 2. Fitur Aplikasi

### Admin
- Login dan logout.
- Dashboard Admin.
- Mengelola data produk.
- Menambahkan produk.
- Mengubah data produk.
- Menghapus produk.
- Melihat stok produk.
- Melihat laporan penjualan berdasarkan tanggal.

### Kasir
- Login dan logout.
- Dashboard Kasir.
- Melakukan transaksi penjualan.
- Memilih produk dan jumlah pembelian.
- Menghitung total pembayaran.
- Menghitung uang kembalian.
- Menyimpan transaksi ke database.
- Melihat riwayat transaksi.
- Melihat dan mencetak struk transaksi.

### Sistem
- Hak akses berdasarkan role Admin dan Kasir.
- Pengurangan stok otomatis setelah transaksi berhasil.
- Penyimpanan data transaksi dan detail transaksi.
- Validasi pembayaran dan ketersediaan stok.

## 3. Persyaratan Instalasi

Pastikan perangkat telah memiliki:

- PHP 8.x
- Composer
- MySQL atau MariaDB
- Node.js dan NPM
- Git

Disarankan menggunakan Laragon atau lingkungan pengembangan PHP lainnya.

## 4. Cara Instalasi

### A. Clone Repository

```bash
git clone https://github.com/dapacoding/aldis-pos.git
```

Masuk ke folder proyek:

```bash
cd aldis-pos
```

### B. Install Dependency

```bash
composer install
```

Kemudian:

```bash
npm install
```

### C. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### D. Konfigurasi Database

Buat database MySQL dengan nama:

```text
aldis_pos
```

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aldis_pos
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL masing-masing.

### E. Jalankan Migration

```bash
php artisan migrate
```

Buat akun Admin dan Kasir menggunakan seeder:

```bash
php artisan db:seed --class=UserSeeder
```

### F. Jalankan Aplikasi

Jalankan proses build frontend:

```bash
npm run build
```

Kemudian jalankan Laravel:

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## 5. Akun Login Demo

### Admin

- Email: admin@aldispos.com
- Password: Admin12345

### Kasir

- Email: kasir@aldispos.com
- Password: Kasir12345

Catatan: Akun demo dibuat melalui UserSeeder. Gunakan hanya untuk kebutuhan pengujian lokal.

## 6. Struktur Role

**Admin:** Memiliki akses untuk mengelola produk dan melihat laporan penjualan.

**Kasir:** Memiliki akses untuk melakukan transaksi dan melihat riwayat transaksi.

## 7. Repository

GitHub: https://github.com/dapacoding/aldis-pos

## 8. Pengembang

Proyek ini dibuat untuk memenuhi tugas mata kuliah Pemrograman Web 2.