
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Ukuran Pelanggan</title>

    <style>
        @page {
            margin: 25px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #493b37;
            font-size: 10px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #c98291;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 6px;
            font-size: 19px;
            color: #70534b;
        }

        .header p {
            margin: 0;
            color: #88736d;
            font-size: 10px;
        }

        .report-info {
            margin-bottom: 16px;
            line-height: 1.7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f3dfe4;
            color: #654b45;
            font-weight: bold;
            padding: 9px 6px;
            border: 1px solid #e6d2d0;
            text-align: center;
        }

        td {
            padding: 8px 6px;
            border: 1px solid #e9dfdb;
            text-align: center;
            font-size: 9px;
        }

        tbody tr:nth-child(even) {
            background: #fff9f6;
        }

        .text-left {
            text-align: left;
        }

        .status-complete {
            color: #348653;
            font-weight: bold;
        }

        .status-incomplete {
            color: #ad7925;
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
            color: #88736d;
        }

        .summary {
            margin-top: 15px;
            padding: 10px;
            background: #fff6f4;
            border: 1px solid #f0dfda;
            line-height: 1.8;
        }
    </style>
</head>

<body>

@php
    $total = $ukuran->count();

    $lengkap = $ukuran->filter(function ($item) {
        return collect([
            $item->panjang_baju,
            $item->lebar_bahu,
            $item->lingkar_dada,
            $item->lingkar_pinggang,
            $item->lingkar_lengan,
        ])->every(fn($value) => $value !== null && $value !== '');
    })->count();

    $belumLengkap = $total - $lengkap;
@endphp

<div class="header">
    <h2>JAITIN</h2>
    <p>LAPORAN DATA UKURAN PELANGGAN</p>
    <p>Dokumentasi Data Pengukuran Pelanggan</p>
</div>

<div class="report-info">
    <strong>Tanggal Cetak:</strong>
    {{ now()->translatedFormat('d F Y, H:i') }}
    <br>

    <strong>Jumlah Data:</strong>
    {{ $total }} pelanggan
</div>

<table>
    <thead>
        <tr>
            <th width="4%">No</th>
            <th width="17%">Nama Pelanggan</th>
            <th>Panjang Baju<br>(cm)</th>
            <th>Lebar Bahu<br>(cm)</th>
            <th>Lingkar Dada<br>(cm)</th>
            <th>Lingkar Pinggang<br>(cm)</th>
            <th>Lingkar Lengan<br>(cm)</th>
            <th>Tanggal Pengukuran</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @forelse($ukuran as $index => $item)
            @php
                $nilaiUkuran = [
                    $item->panjang_baju,
                    $item->lebar_bahu,
                    $item->lingkar_dada,
                    $item->lingkar_pinggang,
                    $item->lingkar_lengan,
                ];

                $isLengkap = collect($nilaiUkuran)->every(
                    fn($value) => $value !== null && $value !== ''
                );
            @endphp

            <tr>
                <td>{{ $index + 1 }}</td>

                <td class="text-left">
                    {{ $item->user->nama ?? '-' }}
                </td>

                <td>{{ $item->panjang_baju ?? '-' }}</td>
                <td>{{ $item->lebar_bahu ?? '-' }}</td>
                <td>{{ $item->lingkar_dada ?? '-' }}</td>
                <td>{{ $item->lingkar_pinggang ?? '-' }}</td>
                <td>{{ $item->lingkar_lengan ?? '-' }}</td>

                <td>
                    {{ $item->tanggal?->format('d/m/Y') ?? '-' }}
                </td>

                <td class="{{ $isLengkap ? 'status-complete' : 'status-incomplete' }}">
                    {{ $isLengkap ? 'Lengkap' : 'Belum Lengkap' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9">Belum ada data ukuran pelanggan.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="summary">
    <strong>Ringkasan Data</strong><br>
    Total Data: {{ $total }} pelanggan<br>
    Ukuran Lengkap: {{ $lengkap }} pelanggan<br>
    Ukuran Belum Lengkap: {{ $belumLengkap }} pelanggan
</div>

<div class="footer">
    Dicetak melalui Sistem JAITIN
</div>

</body>
</html>
