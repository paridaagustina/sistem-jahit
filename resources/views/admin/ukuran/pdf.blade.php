
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Ukuran Pelanggan JAITIN</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #493936;
            font-size: 10px;
        }

        h2 {
            margin-bottom: 5px;
            text-align: center;
            color: #96696e;
        }

        .subtitle {
            margin-bottom: 22px;
            text-align: center;
            color: #927f7b;
            font-size: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 10px 6px;
            background: #f1dede;
            color: #684b49;
            border: 1px solid #e4ceca;
            text-align: center;
        }

        td {
            padding: 9px 6px;
            border: 1px solid #eaded8;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #fff8f4;
        }

        .footer {
            margin-top: 18px;
            text-align: right;
            color: #927f7b;
            font-size: 9px;
        }
    </style>
</head>
<body>

    <h2>JAITIN - DATA UKURAN PELANGGAN</h2>

    <div class="subtitle">
        Laporan data ukuran pelanggan
        <br>
        Dicetak pada {{ now()->format('d-m-Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Pelanggan</th>
                <th>Panjang Baju</th>
                <th>Lebar Bahu</th>
                <th>Lingkar Dada</th>
                <th>Lingkar Pinggang</th>
                <th>Lingkar Lengan</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($ukuran as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->user->nama ?? $item->user->name ?? '-' }}</td>
                    <td>{{ $item->panjang_baju ?? '-' }}</td>
                    <td>{{ $item->lebar_bahu ?? '-' }}</td>
                    <td>{{ $item->lingkar_dada ?? '-' }}</td>
                    <td>{{ $item->lingkar_pinggang ?? '-' }}</td>
                    <td>{{ $item->lingkar_lengan ?? '-' }}</td>
                    <td>{{ $item->tanggal?->format('d-m-Y') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data ukuran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total data: {{ $ukuran->count() }} pelanggan
    </div>

</body>
</html>
