
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Campaign - Vyntara</title>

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

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            max-width: 850px;
        }

        .form-label {
            font-weight: 600;
        }

        .form-control,
        .form-select {
            padding: 11px;
            border-radius: 8px;
        }

        .btn-save {
            background: #6c5ce7;
            color: white;
            border: none;
            padding: 11px 22px;
            border-radius: 8px;
        }

        .btn-save:hover {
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

        <div class="mb-4">
            <h3 class="fw-bold">Tambah Campaign</h3>
            <p class="text-secondary">
                Masukkan informasi campaign iklan baru.
            </p>
        </div>

        <div class="form-card">

            <form action="{{ route('admin.campaign.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <!-- NAMA PRODUK -->
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text"
                           name="nama_produk"
                           class="form-control"
                           value="{{ old('nama_produk') }}"
                           placeholder="Contoh: Sepatu Sport"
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

                        <option value="Instagram" {{ old('platform') == 'Instagram' ? 'selected' : '' }}>Instagram</option>
                        <option value="Facebook" {{ old('platform') == 'Facebook' ? 'selected' : '' }}>Facebook</option>
                        <option value="TikTok" {{ old('platform') == 'TikTok' ? 'selected' : '' }}>TikTok</option>
                        <option value="YouTube" {{ old('platform') == 'YouTube' ? 'selected' : '' }}>YouTube</option>
                        <option value="Google Ads" {{ old('platform') == 'Google Ads' ? 'selected' : '' }}>Google Ads</option>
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
                           value="{{ old('durasi') }}"
                           placeholder="Contoh: 30 Hari"
                           required>

                    @error('durasi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- BIAYA -->
                <div class="mb-3">
                    <label class="form-label">Biaya Campaign (Rp)</label>

                    <input type="number"
                           name="biaya"
                           class="form-control"
                           value="{{ old('biaya') }}"
                           placeholder="Contoh: 1500000"
                           min="0"
                           required>

                    @error('biaya')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- GAMBAR PRODUK PALING BAWAH -->
                <div class="mb-4">
                    <label class="form-label">Gambar Produk</label>

                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/jpeg,image/png,image/jpg"
                           required>

                    <small class="text-secondary">
                        Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                    </small>

                    @error('gambar')
                        <br>
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- TOMBOL -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-save"></i> Simpan Campaign
                    </button>

                    <a href="{{ route('admin.campaign.index') }}"
                       class="btn btn-secondary">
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
