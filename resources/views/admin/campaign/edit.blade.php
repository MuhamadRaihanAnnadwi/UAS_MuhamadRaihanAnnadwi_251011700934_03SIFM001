
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Campaign - Vyntara</title>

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

        /* SIDEBAR */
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

        /* MAIN CONTENT */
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

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            max-width: 900px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            padding: 11px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6c5ce7;
            box-shadow: 0 0 0 0.2rem rgba(108,92,231,0.15);
        }

        .product-image {
            width: 180px;
            height: 140px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #eee;
            display: block;
        }

        .btn-save {
            background: #6c5ce7;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 8px;
        }

        .btn-save:hover {
            background: #5848ce;
            color: white;
        }

        .btn-back {
            padding: 11px 18px;
            border-radius: 8px;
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

        <a href="{{ route('admin.dashboard') }}">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.campaign.index') }}" class="active">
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
                <h3 class="fw-bold mb-1">Edit Campaign</h3>
                <p class="text-secondary mb-0">
                    Perbarui informasi campaign iklan Anda.
                </p>
            </div>

            <div class="text-secondary">
                <i class="bi bi-person-circle"></i>
                {{ session('admin_name', 'Administrator') }}
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- FORM EDIT -->
        <div class="content-card">

            <form action="{{ route('admin.campaign.update', $campaign->id_campaign) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- NAMA PRODUK -->
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>

                    <input type="text"
                           name="nama_produk"
                           class="form-control"
                           value="{{ old('nama_produk', $campaign->nama_produk) }}"
                           required>

                    @error('nama_produk')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- PLATFORM -->
                <div class="mb-3">
                    <label class="form-label">Platform</label>

                    <select name="platform" class="form-select" required>
                        <option value="">-- Pilih Platform --</option>

                        @foreach(['Instagram', 'Facebook', 'TikTok', 'YouTube', 'Google Ads'] as $platform)
                            <option value="{{ $platform }}"
                                {{ old('platform', $campaign->platform) == $platform ? 'selected' : '' }}>
                                {{ $platform }}
                            </option>
                        @endforeach
                    </select>

                    @error('platform')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- DURASI -->
                <div class="mb-3">
                    <label class="form-label">Durasi Campaign</label>

                    <input type="text"
                           name="durasi"
                           class="form-control"
                           value="{{ old('durasi', $campaign->durasi) }}"
                           required>

                    @error('durasi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- BIAYA -->
                <div class="mb-4">
                    <label class="form-label">Biaya Campaign (Rp)</label>

                    <input type="number"
                           name="biaya"
                           class="form-control"
                           value="{{ old('biaya', $campaign->biaya) }}"
                           min="0"
                           required>

                    @error('biaya')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- GAMBAR -->
                <div class="mb-4">

                    <label class="form-label d-block">
                        Gambar Produk Saat Ini
                    </label>

                    @if($campaign->gambar)

                        <img src="{{ str_starts_with($campaign->gambar, 'images/')
                            ? asset($campaign->gambar)
                            : asset('storage/'.$campaign->gambar) }}"
                             class="product-image mb-3"
                             alt="Gambar Produk">

                    @else

                        <p class="text-secondary">
                            Belum ada gambar produk.
                        </p>

                    @endif

                    <label class="form-label d-block">
                        Ganti Gambar (Opsional)
                    </label>

                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/jpeg,image/png,image/jpg">

                    <small class="text-secondary">
                        Kosongkan jika tidak ingin mengganti gambar.
                        Format JPG, JPEG, atau PNG maksimal 2 MB.
                    </small>

                    @error('gambar')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror

                </div>

                <!-- TOMBOL -->
                <div class="d-flex gap-2 flex-wrap">

                    <button type="submit" class="btn-save">
                        <i class="bi bi-save"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.campaign.index') }}"
                       class="btn btn-secondary btn-back">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                </div>

            </form>

        </div>

        <p class="text-center text-secondary mt-4 small">
            © 2026 Vyntara. All Rights Reserved.
        </p>

    </div>

</body>
</html>
