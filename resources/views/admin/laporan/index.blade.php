
@extends('layouts.admin')

@section('title', 'Laporan Pesanan - JAITIN')
@section('page-title', 'Laporan Pesanan')
@section('page-description', 'Melihat dan memfilter laporan pesanan JAITIN.')

@section('styles')
<style>
    .report-page {
        color: #4b3832;
    }

    .report-page * {
        box-sizing: border-box;
    }

    /* RINGKASAN */
    .report-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .report-stat-card {
        padding: 22px;
        border: 1px solid #eadbd2;
        border-radius: 16px;
        background: #fffaf6;
        box-shadow: 0 4px 12px rgba(120, 90, 80, .05);
    }

    .report-stat-card p {
        margin-bottom: 8px;
        color: #927f7b;
        font-size: 13px;
    }

    .report-stat-card h2 {
        color: #4b3832;
        font-size: 24px;
        font-weight: 700;
    }

    /* FILTER */
    .report-filter {
        padding: 23px;
        margin-bottom: 25px;
        border: 1px solid #eadbd2;
        border-radius: 16px;
        background: #fffaf6;
        box-shadow: 0 4px 12px rgba(120, 90, 80, .05);
    }

    .report-filter h2 {
        margin-bottom: 18px;
        color: #4b3832;
        font-size: 18px;
    }

    .report-filter-form {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr auto auto;
        gap: 12px;
        align-items: end;
    }

    .report-form-group label {
        display: block;
        margin-bottom: 7px;
        color: #806e69;
        font-size: 13px;
    }

    .report-form-group input,
    .report-form-group select {
        width: 100%;
        min-height: 41px;
        padding: 10px 12px;
        border: 1px solid #decac0;
        border-radius: 8px;
        outline: none;
        background: white;
        color: #4b3832;
        font-family: inherit;
        font-size: 13px;
    }

    .report-form-group input:focus,
    .report-form-group select:focus {
        border-color: #b8898d;
    }

    .report-btn-filter,
    .report-btn-reset,
    .report-btn-pdf {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 41px;
        padding: 10px 18px;
        border: none;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
        white-space: nowrap;
    }

    .report-btn-filter {
        background: #b8898d;
        color: white;
    }

    .report-btn-filter:hover {
        background: #9f7378;
        color: white;
    }

    .report-btn-reset {
        background: #ead6ca;
        color: #5d4843;
    }

    .report-btn-reset:hover {
        background: #dfc8ba;
        color: #5d4843;
    }

    .report-btn-pdf {
        background: #b8898d;
        color: white;
    }

    .report-btn-pdf:hover {
        background: #9f7378;
        color: white;
    }

    /* TABEL LAPORAN */
    .report-table-box {
        padding: 24px;
        overflow: hidden;
        border: 1px solid #eadbd2;
        border-radius: 16px;
        background: #fffaf6;
        box-shadow: 0 4px 12px rgba(120, 90, 80, .05);
    }

    .report-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
    }

    .report-table-header h2 {
        color: #4b3832;
        font-size: 19px;
    }

    .report-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        min-width: 1000px;
        border-collapse: collapse;
    }

    .report-table th {
        padding: 13px;
        background: #ead6ca;
        color: #5d4843;
        text-align: left;
        font-size: 13px;
        white-space: nowrap;
    }

    .report-table td {
        padding: 13px;
        border-bottom: 1px solid #eee0d8;
        color: #5d4843;
        font-size: 13px;
        vertical-align: middle;
    }

    .report-table tbody tr:hover {
        background: #fcf5f0;
    }

    /* STATUS */
    .report-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        white-space: nowrap;
    }

    .report-status-menunggu {
        background: #f5e8d8;
        color: #8a6845;
    }

    .report-status-proses {
        background: #eee0e2;
        color: #8f5d64;
    }

    .report-status-selesai {
        background: #e5f1e5;
        color: #557558;
    }

    .report-status-diambil {
        background: #e1e9f1;
        color: #536b80;
    }

    .report-empty {
        padding: 30px !important;
        color: #927477 !important;
        text-align: center;
    }

    .report-empty i {
        display: block;
        margin-bottom: 10px;
        font-size: 25px;
    }

    .report-empty p {
        margin: 0;
    }

    /* RESPONSIVE */
    @media (max-width: 1100px) {
        .report-filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .report-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .report-stats {
            grid-template-columns: 1fr;
        }

        .report-filter-form {
            grid-template-columns: 1fr;
        }

        .report-table-box {
            padding: 16px;
        }

        .report-filter {
            padding: 17px;
        }

        .report-table-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .report-btn-pdf {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

<div class="report-page">

    {{-- RINGKASAN LAPORAN --}}
    <section class="report-stats">

        <div class="report-stat-card">
            <p>Jumlah Pesanan</p>
            <h2>{{ $jumlahPesanan ?? 0 }}</h2>
        </div>

        <div class="report-stat-card">
            <p>Total Harga</p>
            <h2>
                Rp {{ number_format($totalHarga ?? 0, 0, ',', '.') }}
            </h2>
        </div>

        <div class="report-stat-card">
            <p>Total DP</p>
            <h2>
                Rp {{ number_format($totalDp ?? 0, 0, ',', '.') }}
            </h2>
        </div>

    </section>

    {{-- FILTER LAPORAN --}}
    <section class="report-filter">

        <h2>Filter Laporan</h2>

        <form
            action="{{ route('admin.laporan.index') }}"
            method="GET"
            class="report-filter-form"
        >

            <div class="report-form-group">
                <label for="tanggal_mulai">Tanggal Mulai</label>

                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    value="{{ $tanggalMulai ?? '' }}"
                >
            </div>

            <div class="report-form-group">
                <label for="tanggal_selesai">Tanggal Selesai</label>

                <input
                    type="date"
                    id="tanggal_selesai"
                    name="tanggal_selesai"
                    value="{{ $tanggalSelesai ?? '' }}"
                >
            </div>

            <div class="report-form-group">
                <label for="status">Status Pesanan</label>

                <select name="status" id="status">

                    <option value="">Semua Status</option>

                    <option value="Menunggu"
                        {{ ($status ?? '') == 'Menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="Diproses"
                        {{ ($status ?? '') == 'Diproses' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option value="Selesai"
                        {{ ($status ?? '') == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>

                    <option value="Diambil"
                        {{ ($status ?? '') == 'Diambil' ? 'selected' : '' }}>
                        Diambil
                    </option>

                </select>
            </div>

            <button type="submit" class="report-btn-filter">
                <i class="fa-solid fa-filter"></i>
                &nbsp; Filter
            </button>

            <a
                href="{{ route('admin.laporan.index') }}"
                class="report-btn-reset"
            >
                <i class="fa-solid fa-rotate-left"></i>
                &nbsp; Reset
            </a>

        </form>

    </section>

    {{-- TABEL LAPORAN --}}
    <section class="report-table-box">

        <div class="report-table-header">

            <h2>
                <i class="fa-solid fa-file-lines"></i>
                Laporan Pesanan
            </h2>

            {{-- TOMBOL EXPORT PDF --}}
            <a
                href="{{ route('admin.laporan.pdf', request()->query()) }}"
                class="report-btn-pdf"
            >
                <i class="fa-solid fa-file-pdf"></i>
                &nbsp; Unduh PDF
            </a>

        </div>

        <div class="report-table-wrapper">

            <table class="report-table">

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

                    @forelse($pesanan as $item)

                        @php
                            $statusItem = strtolower(trim(
                                $item->status ?? ''
                            ));
                        @endphp

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $item->user->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $item->jenis_pakaian ?? '-' }}
                            </td>

                            <td>
                                {{ $item->jumlah ?? 0 }}
                            </td>

                            <td>
                                {{ $item->tanggal_pesan
                                    ? \Carbon\Carbon::parse($item->tanggal_pesan)->format('d-m-Y H:i')
                                    : '-'
                                }}
                            </td>

                            <td>
                                {{ $item->estimasi_selesai
                                    ? \Carbon\Carbon::parse($item->estimasi_selesai)->format('d-m-Y')
                                    : '-'
                                }}
                            </td>

                            <td>

                                @if($statusItem == 'selesai')

                                    <span class="report-status report-status-selesai">
                                        Selesai
                                    </span>

                                @elseif($statusItem == 'diambil')

                                    <span class="report-status report-status-diambil">
                                        Diambil
                                    </span>

                                @elseif(
                                    $statusItem == 'diproses' ||
                                    $statusItem == 'sedang dikerjakan' ||
                                    $statusItem == 'menunggu diproses'
                                )

                                    <span class="report-status report-status-proses">
                                        {{ $item->status }}
                                    </span>

                                @else

                                    <span class="report-status report-status-menunggu">
                                        {{ $item->status ?? 'Menunggu' }}
                                    </span>

                                @endif

                            </td>

                            <td>
                                Rp {{ number_format(
                                    $item->total_harga ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </td>

                            <td>
                                Rp {{ number_format(
                                    $item->besaran_dp ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="report-empty">
                                <i class="fa-solid fa-folder-open"></i>
                                <p>Belum ada data laporan pesanan.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>

@endsection
