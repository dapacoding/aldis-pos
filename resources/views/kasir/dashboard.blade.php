<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Kasir | Aldi's POS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: white;
            border-right: 1px solid #eee;
            padding: 25px 18px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #b91c1c;
            margin-bottom: 40px;
        }

        .menu-label {
            font-size: 11px;
            color: #999;
            font-weight: bold;
            margin: 25px 10px 10px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            margin-bottom: 7px;
            border-radius: 9px;
            text-decoration: none;
            color: #666;
            font-size: 14px;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #fef2f2;
            color: #b91c1c;
            font-weight: bold;
        }

        .sidebar-link i {
            font-size: 18px;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar, .stat-card, .action-card, .info-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .topbar {
            padding: 18px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .profile-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #fee2e2;
            color: #b91c1c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-card {
            padding: 22px;
            height: 100%;
        }

        .stat-icon, .action-icon {
            width: 48px;
            height: 48px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 22px;
            margin-bottom: 15px;
        }

        .stat-label {
            color: #888;
            font-size: 13px;
        }

        .stat-value {
            font-size: 22px;
            font-weight: bold;
            margin-top: 7px;
        }

        .action-card {
            padding: 25px;
            height: 100%;
            transition: .2s;
        }

        .action-card:hover {
            transform: translateY(-3px);
        }

        .action-card p {
            color: #888;
            font-size: 13px;
            min-height: 40px;
        }

        .btn-main {
            background: #b91c1c;
            color: white;
            border: none;
        }

        .btn-main:hover {
            background: #991b1b;
            color: white;
        }

        .info-card {
            padding: 20px;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: #fff1f2;
            color: #b91c1c;
            text-align: left;
            padding: 13px;
            border-radius: 9px;
        }

        .logout-button:hover {
            background: #fee2e2;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 9px;
            }

            .brand {
                font-size: 0;
                text-align: center;
            }

            .brand i {
                font-size: 23px;
            }

            .sidebar-link {
                justify-content: center;
                font-size: 0;
            }

            .sidebar-link i {
                font-size: 20px;
            }

            .menu-label {
                display: none;
            }

            .logout-button {
                text-align: center;
                font-size: 0;
            }

            .logout-button i {
                font-size: 20px;
            }

            .main-content {
                margin-left: 70px;
                padding: 18px 12px;
            }

            .topbar {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <i class="bi bi-shop"></i> ALDI'S POS
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('kasir.dashboard') }}" class="sidebar-link active">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <a href="{{ route('kasir.transactions.create') }}" class="sidebar-link">
            <i class="bi bi-cart-plus"></i> Transaksi Baru
        </a>

        <a href="{{ route('kasir.transactions.index') }}" class="sidebar-link">
            <i class="bi bi-clock-history"></i> Riwayat Transaksi
        </a>

        <div class="menu-label">AKUN</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="topbar">
            <div>
                <h4 class="fw-bold mb-1">Dashboard Kasir</h4>
                <p class="text-muted small mb-0">
                    Selamat bekerja dan layani pelanggan dengan baik.
                </p>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end">
                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                    <small class="text-muted">Kasir</small>
                </div>

                <div class="profile-icon">
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <h5 class="fw-bold">
                Selamat datang, {{ Auth::user()->name }}!
            </h5>
            <p class="text-muted small">
                {{ now()->format('d/m/Y') }}
            </p>
        </div>

        <!-- STATUS -->
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-shop"></i>
                    </div>
                    <div class="stat-label">Status Operasional</div>
                    <div class="stat-value text-success">Aktif</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div class="stat-label">Nama Kasir</div>
                    <div class="stat-value">{{ Auth::user()->name }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="stat-label">Tanggal Operasional</div>
                    <div class="stat-value">{{ now()->format('d/m/Y') }}</div>
                </div>
            </div>

        </div>

        <!-- MENU KASIR -->
        <h5 class="fw-bold mb-3">Menu Kasir</h5>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="action-card">
                    <div class="action-icon">
                        <i class="bi bi-cart-plus"></i>
                    </div>

                    <h5 class="fw-bold">Transaksi Baru</h5>

                    <p>
                        Masukkan produk yang dibeli pelanggan,
                        hitung total pembayaran, dan proses transaksi.
                    </p>

                    <a href="{{ route('kasir.transactions.create') }}"
                       class="btn btn-main btn-sm">
                        Mulai Transaksi
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="action-card">
                    <div class="action-icon">
                        <i class="bi bi-receipt"></i>
                    </div>

                    <h5 class="fw-bold">Riwayat Transaksi</h5>

                    <p>
                        Periksa transaksi sebelumnya dan buka
                        kembali struk pembayaran pelanggan.
                    </p>

                    <a href="{{ route('kasir.transactions.index') }}"
                       class="btn btn-main btn-sm">
                        Lihat Riwayat
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

        </div>

        <!-- INFORMASI -->
        <h5 class="fw-bold mt-4 mb-3">Informasi Akun</h5>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="info-card">
                    <small class="text-muted">Nama Pengguna</small>
                    <h6 class="fw-bold mt-2 mb-0">
                        {{ Auth::user()->name }}
                    </h6>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-card">
                    <small class="text-muted">Hak Akses</small>
                    <h6 class="mt-2 mb-0">
                        <span class="badge bg-danger">Kasir</span>
                    </h6>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <small class="text-muted">
                Aldi's POS &copy; {{ date('Y') }}. All Rights Reserved.
            </small>
        </div>

    </main>

</body>
</html>
