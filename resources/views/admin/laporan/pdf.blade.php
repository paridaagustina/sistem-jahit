
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pesanan JAITIN</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #444;
        }

        h2 {
            text-align: center;
            color: #9f7378;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 25px;
            color: #777;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .summary td {
            padding: 9px;
            border: 1px solid #ead8d8;
            background: #fff8f6;
        }

        .summary strong {
            color: #9f7378;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #b8898d;
            color: white;
            padding: 8px 5px;
            border: 1px solid #b8898d;
        }

        table.data td {
            padding: 7px 5px;
            border: 1px solid #ddd;
            text-align: center;
        }

        table.data tr:nth-child(even) {
            background: #fff8f6;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            color: #777;
            font-size: 9px;
        }
    </style>
</head>
<body>

    <h2>LAPORAN PESANAN JAITIN</h2>
    <div class="subtitle">
        Sistem Informasi Pemesanan dan Pengambilan Hasil Jahit
    </div>

    <table class="summary">
        <tr>
            <td>
                <strong>Jumlah Pesanan</strong><br>
                {{ $jumlahPesanan }}
            </td>
            <td>
                <strong>Total Harga</strong><br>
                Rp {{ number_format($totalHarga, 0, ',', '.') }}
            </td>
            <td>
                <strong>Total DP</strong><br>
                Rp {{ number_format($totalDp, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Pelanggan</th>
                <th>Jenis Pakaian</th>
                <th>Jumlah</th>
                <th>Tanggal Pesan</th>
                <th>Estimasi Selesai</th>
                <th>Status</th>
                <th>Total Harga</th>
                <th>DP</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pesanan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->user->nama ?? '-' }}</td>
                    <td>{{ $item->jenis_pakaian ?? '-' }}</td>
                    <td>{{ $item->jumlah ?? 0 }}</td>
                    <td>
                        {{ $item->tanggal_pesan
                            ? \Carbon\Carbon::parse($item->tanggal_pesan)->format('d-m-Y')
                            : '-' }}
                    </td>
                    <td>
                        {{ $item->estimasi_selesai
                            ? \Carbon\Carbon::parse($item->estimasi_selesai)->format('d-m-Y')
                            : '-' }}
                    </td>
                    <td>{{ $item->status ?? '-' }}</td>
                    <td>
                        Rp {{ number_format($item->total_harga ?? 0, 0, ',', '.') }}
                    </td>
                    <td>
                        Rp {{ number_format($item->besaran_dp ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Belum ada data pesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </div>

</body>
</html>
