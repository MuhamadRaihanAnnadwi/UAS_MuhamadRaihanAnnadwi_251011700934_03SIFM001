
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - Vyntara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(120deg, #17172f, #38346d, #6c5ce7);
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 38px;
            border-radius: 18px;
            box-shadow: 0 15px 45px rgba(0,0,0,0.2);
        }

        .brand {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 3px;
            color: #17172f;
        }

        .subtitle {
            text-align: center;
            color: #888;
            margin-bottom: 30px;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: #6c5ce7;
            border: none;
            color: white;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #5848ce;
        }

        .btn-back {
            display: block;
            text-align: center;
            text-decoration: none;
            color: #6c5ce7;
            margin-top: 20px;
            font-weight: 600;
        }

        .btn-back:hover {
            color: #5848ce;
        }

        .demo-account {
            margin-top: 22px;
            padding: 14px;
            background: #f3f1ff;
            border: 1px solid #ddd7ff;
            border-radius: 10px;
            font-size: 13px;
            color: #38346d;
        }

        .demo-account strong {
            color: #17172f;
        }

        .demo-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="brand">VYNTARA.</div>

        <p class="subtitle">Digital Campaign Management</p>

        <h4 class="text-center fw-bold mb-2">Welcome Back!</h4>

        <p class="text-center text-secondary mb-4">
            Silakan login untuk masuk ke dashboard.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    id="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    value="{{ old('username') }}"
                    required
                    autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required>
            </div>

            <button type="submit" class="btn-login">
                Login Sekarang
                <i class="bi bi-arrow-right"></i>
            </button>

            <!-- Informasi Akun Demo -->
            <div class="demo-account">
                <div class="demo-title">
                    <i class="bi bi-info-circle-fill"></i>
                    Akun Demo untuk Pengujian
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Username</span>
                    <strong>admin</strong>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Password</span>
                    <strong>admin12345</strong>
                </div>
            </div>

        </form>

        <a href="{{ route('beranda') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Beranda
        </a>

    </div>

</body>
</html>
