
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Campaign - Vyntara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">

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
            min-height: 100vh;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-header h3 {
            margin-bottom: 6px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            width: 100%;
        }

        .product-image {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 9px;
            background: #f0f0f0;
        }

        .btn-add {
            display: inline-block;
            background: #6c5ce7;
            color: white;
            border: none;
            padding: 10px 17px;
            border-radius: 8px;
            text-decoration: none;
        }

        .btn-add:hover {
            background: #5848ce;
            color: white;
        }

        /* DATATABLES */
        .dt-container .dt-layout-row {
            align-items: center;
            margin-bottom: 15px;
        }

        .dt-container .dt-layout-row:last-child {
            margin-top: 15px;
            margin-bottom: 0;
        }

        .dt-length select {
            min-width: 75px;
            padding: 6px 28px 6px 10px;
            margin: 0 5px;
        }

        .dt-search input {
            padding: 7px 10px;
            border: 1px solid #ced4da;
            border-radius: 7px;
            margin-left: 7px;
        }

        .dt-search input:focus {
            border-color: #6c5ce7;
            box-shadow: 0 0 0 3px rgba(108,92,231,0.12);
            outline: none;
        }

        table.dataTable {
            width: 100% !important;
            margin-top: 10px !important;
        }

        table.dataTable thead th {
            background: #f4f3fb;
            color: #25243a;
            white-space: nowrap;
        }

        table.dataTable tbody td {
            vertical-align: middle;
        }

        .dt-info {
            display: none;
        }

        .dt-paging {
            margin-top: 10px;
        }

        .dt-paging .dt-paging-button {
            border-radius: 6px !important;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #888;
            margin-top: 25px;
            font-size: 12px;
        }

        /* RESPONSIVE */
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

            .content-card {
                padding: 15px;
            }

            .page-header {
                align-items: flex-start;
            }

            .dt-container .dt-layout-row {
                row-gap: 12px;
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

        <!-- HEADER -->
        <div class="page-header">
            <div>
                <h3 class="fw-bold">Data Campaign</h3>
                <p class="text-secondary mb-0">
                    Kelola seluruh campaign iklan Anda.
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.campaign.export-pdf') }}"
                   class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf"></i>
                    Export PDF
                </a>

                <a href="{{ route('admin.campaign.create') }}" class="btn-add">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Campaign
                </a>
            </div>
        </div>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- TABEL CAMPAIGN -->
        <div class="content-card">

            <div class="table-responsive">
                <table id="tabelCampaign"
                       class="table table-striped table-hover align-middle w-100">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Platform</th>
                            <th>Durasi</th>
                            <th>Biaya</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($campaigns as $campaign)
                            <tr>
                                <td>{{ $campaign->id_campaign }}</td>

                                <td>
                                    <img
                                        src="{{ str_starts_with($campaign->gambar, 'images/')
                                            ? asset($campaign->gambar)
                                            : asset('storage/'.$campaign->gambar) }}"
                                        class="product-image"
                                        alt="{{ $campaign->nama_produk }}"
                                        onerror="this.onerror=null;this.src='https://placehold.co/100x100?text=No+Image';"
                                    >
                                </td>

                                <td class="fw-semibold">
                                    {{ $campaign->nama_produk }}
                                </td>

                                <td>{{ $campaign->platform }}</td>

                                <td>{{ $campaign->durasi }}</td>

                                <td data-order="{{ $campaign->biaya }}">
                                    Rp {{ number_format($campaign->biaya, 0, ',', '.') }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.campaign.edit', $campaign->id_campaign) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.campaign.destroy', $campaign->id_campaign) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus campaign ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>

        <!-- FOOTER -->
        <div class="footer">
            © 2026 Vyntara. All Rights Reserved.
        </div>

    </div>

    <!-- JAVASCRIPT -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>

    <script>
        $(document).ready(function () {

            $('#tabelCampaign').DataTable({
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50],
                ordering: true,
                searching: true,
                paging: true,
                pagingType: "simple_numbers",
                info: false,

                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    zeroRecords: "Data tidak ditemukan",
                    emptyTable: "Belum ada data campaign",

                    paginate: {
                        next: "›",
                        previous: "‹"
                    }
                },

                columnDefs: [
                    {
                        orderable: false,
                        searchable: false,
                        targets: [1, 6]
                    }
                ]
            });

        });
    </script>

</body>
</html>
