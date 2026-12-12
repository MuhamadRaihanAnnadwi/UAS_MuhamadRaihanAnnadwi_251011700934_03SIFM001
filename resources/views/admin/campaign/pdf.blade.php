
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Campaign - Vyntara</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #25243a;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
            font-size: 22px;
            letter-spacing: 2px;
        }

        .subtitle {
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #999;
            padding: 9px 7px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #292b4a;
            color: white;
            font-weight: bold;
        }

        .gambar {
            width: 65px;
            height: 65px;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>

<body>

    <h2>VYNTARA.</h2>
    <p class="subtitle">Laporan Data Campaign Iklan</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Gambar Produk</th>
                <th>Nama Produk</th>
                <th>Platform</th>
                <th>Durasi</th>
                <th>Biaya</th>
            </tr>
        </thead>

        <tbody>
            @forelse($campaigns as $campaign)
                <tr>
                    <td>{{ $campaign->id_campaign }}</td>

                    <td>
                        @php
                            $pathGambar = str_starts_with($campaign->gambar, 'images/')
                                ? public_path($campaign->gambar)
                                : public_path('storage/' . $campaign->gambar);
                        @endphp

                        @if(file_exists($pathGambar))
                            <img src="{{ $pathGambar }}" class="gambar" alt="Gambar Produk">
                        @else
                            Gambar tidak tersedia
                        @endif
                    </td>

                    <td>{{ $campaign->nama_produk }}</td>
                    <td>{{ $campaign->platform }}</td>
                    <td>{{ $campaign->durasi }}</td>

                    <td>
                        Rp {{ number_format($campaign->biaya, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data campaign.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d-m-Y H:i') }}
    </div>

</body>
</html>
