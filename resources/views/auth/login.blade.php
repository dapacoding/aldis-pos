<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aldi's POS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f3f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .brand {
            color: #dc3545;
            font-weight: bold;
        }

        .btn-login {
            background: #dc3545;
            color: white;
            padding: 11px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #bb2d3b;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <h2 class="brand">ALDI'S POS</h2>
        <p class="text-muted">Point of Sale Management System</p>
        <h5 class="mt-4">Login Akun</h5>
        <small class="text-muted">
            Silakan masuk untuk melanjutkan
        </small>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                required
                autofocus
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <div class="mb-3 form-check">
            <input
                type="checkbox"
                name="remember"
                value="1"
                class="form-check-input"
                id="remember"
            >
            <label class="form-check-label" for="remember">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-login w-100">
            Login
        </button>
    </form>

    <div class="text-center mt-4">
        <small class="text-muted">
            &copy; 2026 Aldi's POS
        </small>
    </div>

</div>

</body>
</html>
