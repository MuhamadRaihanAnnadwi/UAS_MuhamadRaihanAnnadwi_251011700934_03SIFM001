
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Vyntara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f5fa;
            font-family: Arial, sans-serif;
            color: #25243a;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #17172f;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .brand-description {
            font-size: 12px;
            color: #9999b5;
            margin-bottom: 40px;
        }

        .menu-title {
            color: #8585a5;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 10px 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #b9b9d0;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 8px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #6c5ce7;
            color: white;
        }

        .sidebar a i {
            font-size: 18px;
        }

        .logout {
            margin-top: auto;
        }

        .logout button {
            width: 100%;
            padding: 12px;
            border-radius: 9px;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .welcome {
            background: linear-gradient(120deg, #29264f, #6c5ce7);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 28px;
        }

        .welcome h3 {
            font-weight: bold;
        }

        .welcome p {
            color: #e2e0ff;
            margin-bottom: 0;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            height: 100%;
        }

        .card-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eeebff;
            color: #6c5ce7;
            border-radius: 12px;
            font-size: 22px;
            margin-bottom: 18px;
        }

        .btn-main {
            display: inline-block;
            background: #6c5ce7;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 12px;
        }

        .btn-main:hover {
            background: #5848ce;
            color: white;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand {
                font-size: 12px;
                letter-spacing: 0;
                text-align: center;
            }

            .brand-description,
            .menu-title,
            .sidebar a span,
            .logout button span {
                display: none;
            }

            .sidebar a {
                justify-content: center;
                padding: 13px 5px;
            }

            .sidebar a i {
                font-size: 21px;
            }

            .logout button {
                padding: 10px 5px;
                font-size: 20px;
            }

            .main {
                margin-left: 75px;
                padding: 20px 14px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="brand">VYNTARA.</div>
        <div class="brand-description">Digital Campaign Management</div>

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('admin.dashboard') }}" class="active">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.campaign.index') }}">
            <i class="bi bi-megaphone"></i>
            <span>Data Campaign</span>
        </a>

        <div class="logout">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>

    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <div class="topbar">
            <div>
                <h3 class="fw-bold mb-1">Dashboard</h3>
                <p class="text-secondary mb-0">
                    Selamat datang di halaman pengelolaan Vyntara.
                </p>
            </div>

            <div class="text-secondary">
                <i class="bi bi-person-circle"></i>
                {{ session('admin_name', 'Administrator') }}
            </div>
        </div>

        <!-- WELCOME -->
        <div class="welcome">
            <h3>Welcome Back, {{ session('admin_name', 'Administrator') }}!</h3>
            <p>
                Kelola campaign iklan produk Anda dengan lebih mudah
                melalui Vyntara Digital Campaign Management.
            </p>

            <a href="{{ route('admin.campaign.index') }}"
               class="btn btn-light mt-3">
                <i class="bi bi-arrow-right-circle"></i>
                Kelola Campaign
            </a>
        </div>

        <!-- CONTENT -->
        <div class="row g-4">

            <div class="col-md-6">
                <div class="content-card">
                    <div class="card-icon">
                        <i class="bi bi-megaphone"></i>
                    </div>

                    <h5 class="fw-bold">Data Campaign</h5>

                    <p class="text-secondary">
                        Lihat dan kelola seluruh data campaign iklan
                        yang sudah tersimpan.
                    </p>

                    <a href="{{ route('admin.campaign.index') }}"
                       class="btn-main">
                        Buka Data Campaign
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="content-card">
                    <div class="card-icon">
                        <i class="bi bi-plus-circle"></i>
                    </div>

                    <h5 class="fw-bold">Tambah Campaign</h5>

                    <p class="text-secondary">
                        Tambahkan campaign iklan baru beserta gambar,
                        platform, durasi, dan biaya.
                    </p>

                    <a href="{{ route('admin.campaign.create') }}"
                       class="btn-main">
                        Tambah Sekarang
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

        </div>

        <div class="content-card mt-4">
            <h5 class="fw-bold">Informasi Sistem</h5>

            <p class="text-secondary mb-0">
                Vyntara merupakan aplikasi pengelolaan data campaign
                iklan yang membantu mencatat informasi produk,
                platform promosi, durasi, dan biaya iklan.
            </p>
        </div>

        <p class="text-center text-secondary mt-4 small">
            © 2026 Vyntara. All Rights Reserved.
        </p>

    </div>

</body>
</html>
