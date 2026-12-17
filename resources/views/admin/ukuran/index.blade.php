
@extends('layouts.admin')

@section('title', 'Data Ukuran - JAITIN')
@section('page-title', 'Data Ukuran Pelanggan')
@section('page-description', 'Kelola, pantau, dan perbarui data ukuran pelanggan.')

@section('styles')
<style>
    :root {
        --size-primary: #b8898d;
        --size-dark: #96696e;
        --size-pink: #f5e7e7;
        --size-cream: #fffaf6;
        --size-text: #493936;
        --size-muted: #927f7b;
        --size-border: #eee3de;
        --size-shadow: 0 10px 30px rgba(103,72,65,.055);
    }

    .size-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: var(--size-text);
    }

    .size-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 30px;
        border-radius: 22px;
        background: linear-gradient(120deg,#a9767d,#c18f94 58%,#dfb9ad);
        color: white;
        box-shadow: 0 12px 28px rgba(153,103,109,.16);
        animation: sizeFade .5s ease both;
    }

    .size-hero::before,
    .size-hero::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 50%;
        pointer-events: none;
    }

    .size-hero::before {
        width: 280px;
        height: 280px;
        right: 100px;
        top: -190px;
    }

    .size-hero::after {
        width: 200px;
        height: 200px;
        right: -50px;
        bottom: -130px;
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 13px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
    }

    .hero-content h2 {
        margin: 0 0 9px;
        color: white;
        font-size: clamp(22px,3vw,29px);
        font-weight: 800;
    }

    .hero-content p {
        max-width: 530px;
        margin: 0;
        color: rgba(255,255,255,.88);
        font-size: 13px;
        line-height: 1.8;
    }

    .hero-decoration {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 95px;
        height: 95px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 27px;
        background: rgba(255,255,255,.13);
        transform: rotate(-7deg);
    }

    .hero-decoration i {
        color: white;
        font-size: 39px;
        transform: rotate(7deg);
    }

    /* ALERT */
    .size-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 16px;
        border-radius: 13px;
        font-size: 12px;
        line-height: 1.7;
    }

    .size-alert-success {
        background: #edf6ed;
        color: #426b47;
        border: 1px solid #d5e8d4;
    }

    .size-alert-error {
        background: #fff0ef;
        color: #985052;
        border: 1px solid #f0d3d1;
    }

    .size-alert ul {
        margin: 7px 0 0;
        padding-left: 19px;
    }

    /* STATISTIK */
    .size-stats {
        display: grid;
        grid-template-columns: repeat(3,minmax(0,1fr));
        gap: 15px;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
        padding: 21px;
        border: 1px solid var(--size-border);
        border-radius: 18px;
        background: var(--size-cream);
        box-shadow: var(--size-shadow);
        transition: .25s ease;
        animation: sizeFade .5s ease both;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 32px rgba(103,72,65,.09);
    }

    .stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 49px;
        height: 49px;
        border-radius: 15px;
        background: var(--size-pink);
        color: var(--size-dark);
        font-size: 20px;
    }

    .stat-icon.green {
        background: #e8f2e6;
        color: #608362;
    }

    .stat-icon.peach {
        background: #f9eadb;
        color: #a7784e;
    }

    .stat-info span {
        display: block;
        margin-bottom: 6px;
        color: var(--size-muted);
        font-size: 11px;
        font-weight: 650;
    }

    .stat-info strong {
        display: block;
        color: var(--size-text);
        font-size: 26px;
        font-weight: 800;
    }

    .stat-info small {
        display: block;
        margin-top: 5px;
        color: #ad9690;
        font-size: 10px;
    }

    /* PANEL TABEL */
    .size-table-card {
        overflow: hidden;
        border: 1px solid var(--size-border);
        border-radius: 20px;
        background: var(--size-cream);
        box-shadow: var(--size-shadow);
        animation: sizeFade .6s ease both;
    }

    .table-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 22px 24px;
        border-bottom: 1px solid var(--size-border);
    }

    .table-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .table-title-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: var(--size-pink);
        color: var(--size-dark);
        font-size: 18px;
    }

    .table-title h3 {
        margin: 0 0 5px;
        color: var(--size-text);
        font-size: 15px;
        font-weight: 800;
    }

    .table-title p {
        margin: 0;
        color: var(--size-muted);
        font-size: 11px;
    }

    .table-count {
        padding: 8px 12px;
        border: 1px solid #ead5d6;
        border-radius: 30px;
        background: #f8ebeb;
        color: #8d5f65;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* TOOLBAR */
    .table-tools {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 17px 24px;
    }

    .table-description {
        margin: 0;
        color: var(--size-muted);
        font-size: 11px;
    }

    .table-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 9px;
        width: 225px;
        padding: 10px 13px;
        border: 1px solid #eaded8;
        border-radius: 11px;
        background: white;
        color: #a17d7c;
    }

    .search-box:focus-within {
        border-color: var(--size-primary);
        box-shadow: 0 0 0 3px rgba(184,137,141,.12);
    }

    .search-box input {
        width: 100%;
        min-width: 0;
        border: 0;
        outline: none;
        background: transparent;
        color: var(--size-text);
        font-size: 12px;
    }

    .filter-select {
        min-width: 155px;
        padding: 10px 12px;
        border: 1px solid #eaded8;
        border-radius: 11px;
        outline: none;
        background: white;
        color: #705b55;
        font-size: 12px;
    }

    .filter-select:focus {
        border-color: var(--size-primary);
    }

    /* TOMBOL */
    .size-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 13px;
        border: 0;
        border-radius: 10px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
        transition: .2s ease;
        white-space: nowrap;
    }

    .size-btn:hover {
        transform: translateY(-2px);
    }

    .btn-excel {
        background: #e9f3e8;
        color: #537c56;
    }

    .btn-pdf {
        background: #f9e9e7;
        color: #a65e5c;
    }

    .btn-detail {
        background: #f1e9f4;
        color: #86628d;
    }

    .btn-edit {
        background: #fff1df;
        color: #a5763f;
    }

    .btn-delete {
        background: #ffeded;
        color: #b45d60;
    }

    /* TABEL */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        border-top: 1px solid var(--size-border);
    }

    .ukuran-table {
        width: 100%;
        min-width: 1400px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .ukuran-table thead th {
        padding: 14px 15px;
        background: #f8efea;
        color: #806761;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid var(--size-border);
    }

    .ukuran-table tbody td {
        padding: 15px;
        color: #705b55;
        font-size: 12px;
        line-height: 1.6;
        vertical-align: middle;
        border-bottom: 1px solid #f1e8e3;
    }

    .ukuran-table tbody tr:hover {
        background: #fff4ef;
    }

    .ukuran-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .number-cell {
        color: #b1948e !important;
        font-weight: 750;
    }

    .customer-profile {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 180px;
    }

    .customer-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        border: 1px solid #ead5d6;
        border-radius: 12px;
        background: linear-gradient(145deg,#f7e8e8,#f0dada);
        color: #94656b;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .customer-profile strong {
        display: block;
        max-width: 220px;
        color: var(--size-text);
        font-size: 12px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .customer-profile small {
        display: block;
        margin-top: 3px;
        color: #aa9690;
        font-size: 10px;
    }

    .measurement-cell {
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .measurement-value {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border: 1px solid #efe1da;
        border-radius: 8px;
        background: white;
        color: #705750;
        font-size: 11px;
        font-weight: 700;
    }

    .measurement-value small {
        color: #ad918a;
        font-size: 9px;
    }

    .completeness-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .completeness-complete {
        border: 1px solid #d5e8d4;
        background: #edf6ed;
        color: #547a57;
    }

    .completeness-incomplete {
        border: 1px solid #f0dfc8;
        background: #fff5e8;
        color: #a47742;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .action-buttons .size-btn {
        padding: 8px 10px;
    }

    .delete-form {
        display: inline;
        margin: 0;
    }

    .ukuran-empty {
        padding: 55px 20px !important;
        text-align: center;
    }

    .empty-illustration {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 68px;
        height: 68px;
        margin: 0 auto 15px;
        border-radius: 22px;
        background: #f6e8e6;
        color: #b8898d;
        font-size: 27px;
    }

    .ukuran-empty strong {
        display: block;
        margin-bottom: 7px;
        color: var(--size-text);
        font-size: 14px;
    }

    .ukuran-empty p {
        margin: 0;
        color: var(--size-muted);
        font-size: 12px;
    }

    .no-search-results {
        display: none;
        padding: 30px 15px;
        color: var(--size-muted);
        text-align: center;
        font-size: 12px;
    }

    .table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 24px;
        border-top: 1px solid var(--size-border);
        background: #fffaf6;
        color: var(--size-muted);
        font-size: 11px;
    }

    .table-footer i {
        margin-right: 5px;
        color: #b8898d;
    }

    @keyframes sizeFade {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media(max-width:1000px) {
        .size-stats {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }
    }

    @media(max-width:700px) {
        .size-page {
            gap: 16px;
        }

        .size-hero {
            padding: 23px;
        }

        .hero-content {
            padding-right: 35px;
        }

        .hero-decoration {
            position: absolute;
            top: 19px;
            right: 17px;
            width: 56px;
            height: 56px;
            border-radius: 16px;
            opacity: .65;
        }

        .hero-decoration i {
            font-size: 24px;
        }

        .size-stats {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .stat-card {
            padding: 15px;
        }

        .table-top {
            padding: 17px;
        }

        .table-tools {
            align-items: stretch;
            flex-direction: column;
            padding: 15px 17px;
        }

        .table-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .search-box,
        .filter-select {
            width: 100%;
            box-sizing: border-box;
        }

        .table-footer {
            align-items: flex-start;
            flex-direction: column;
            padding: 13px 17px;
        }
    }

    @media(prefers-reduced-motion:reduce) {
        .size-page *,
        .size-page *::before,
        .size-page *::after {
            transition: none !important;
            animation: none !important;
        }
    }
</style>
@endsection

@section('content')

@php
    $semuaUkuran = $ukuran;

    $kolomUkuran = [
        'panjang_baju',
        'lebar_bahu',
        'lingkar_dada',
        'lingkar_pinggang',
        'lingkar_lengan',
    ];

    $jumlahUkuranLengkap = $semuaUkuran->filter(function ($item) use ($kolomUkuran) {
        foreach ($kolomUkuran as $kolom) {
            if ($item->{$kolom} === null || $item->{$kolom} === '') {
                return false;
            }
        }

        return true;
    })->count();

    $jumlahUkuranBelumLengkap = $semuaUkuran->count() - $jumlahUkuranLengkap;
@endphp

<div class="size-page">

    {{-- HEADER --}}
    <section class="size-hero">
        <div class="hero-content">
            <div class="hero-label">
                <i class="fa-solid fa-ruler-combined"></i>
                MANAJEMEN UKURAN
            </div>

            <h2>Data Ukuran Pelanggan</h2>

            <p>
                Kelola dan pantau catatan ukuran pelanggan untuk mendukung
                proses pembuatan pakaian yang lebih rapi dan terorganisasi.
            </p>
        </div>

        <div class="hero-decoration" aria-hidden="true">
            <i class="fa-solid fa-shirt"></i>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="size-alert size-alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="size-alert size-alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="size-alert size-alert-error">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <div>
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- STATISTIK --}}
    <section class="size-stats">

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="stat-info">
                <span>Total Catatan Ukuran</span>
                <strong>{{ $semuaUkuran->count() }}</strong>
                <small>Seluruh data ukuran pelanggan</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="stat-info">
                <span>Ukuran Lengkap</span>
                <strong>{{ $jumlahUkuranLengkap }}</strong>
                <small>Semua kolom ukuran terisi</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon peach">
                <i class="fa-solid fa-clipboard-list"></i>
            </div>
            <div class="stat-info">
                <span>Belum Lengkap</span>
                <strong>{{ $jumlahUkuranBelumLengkap }}</strong>
                <small>Masih ada ukuran kosong</small>
            </div>
        </div>

    </section>

    {{-- TABEL DATA --}}
    <section class="size-table-card">

        <div class="table-top">
            <div class="table-title">
                <div class="table-title-icon">
                    <i class="fa-solid fa-ruler-combined"></i>
                </div>

                <div>
                    <h3>Daftar Ukuran Pelanggan</h3>
                    <p>Rincian ukuran badan sebagai referensi jahitan.</p>
                </div>
            </div>

            <span class="table-count">
                <i class="fa-solid fa-database"></i>
                {{ $semuaUkuran->count() }} data
            </span>
        </div>

        {{-- TOOLBAR --}}
        <div class="table-tools">

            <p class="table-description">
                <i class="fa-solid fa-circle-info"></i>
                Seluruh ukuran ditampilkan dalam satuan sentimeter (cm).
            </p>

            <div class="table-actions">

                <label class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="search"
                        id="sizeSearch"
                        placeholder="Cari nama pelanggan..."
                        autocomplete="off"
                    >
                </label>

                <select id="sizeStatusFilter" class="filter-select">
                    <option value="semua">Semua Kelengkapan</option>
                    <option value="lengkap">Ukuran Lengkap</option>
                    <option value="belum-lengkap">Belum Lengkap</option>
                </select>

                {{-- EXPORT --}}
                <a href="{{ route('admin.ukuran.export.excel') }}"
                   class="size-btn btn-excel">
                    <i class="fa-solid fa-file-excel"></i>
                    Excel
                </a>

                <a href="{{ route('admin.ukuran.export.pdf') }}"
                   class="size-btn btn-pdf"
                   target="_blank">
                    <i class="fa-solid fa-file-pdf"></i>
                    PDF
                </a>

            </div>
        </div>

        {{-- TABEL --}}
        <div class="table-responsive">

            <table class="ukuran-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pelanggan</th>
                        <th>Panjang Baju</th>
                        <th>Lebar Bahu</th>
                        <th>Lingkar Dada</th>
                        <th>Lingkar Pinggang</th>
                        <th>Lingkar Lengan</th>
                        <th>Kelengkapan</th>
                        <th>Tanggal Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="sizeTableBody">

                    @forelse($semuaUkuran as $item)

                        @php
                            $namaPelanggan = $item->user->nama
                                ?? $item->user->name
                                ?? 'Pelanggan';

                            $inisial = \Illuminate\Support\Str::substr(
                                trim($namaPelanggan),
                                0,
                                1
                            );

                            $ukuranLengkap = true;

                            foreach($kolomUkuran as $kolom) {
                                if($item->{$kolom} === null || $item->{$kolom} === '') {
                                    $ukuranLengkap = false;
                                    break;
                                }
                            }
                        @endphp

                        <tr class="size-row"
                            data-status="{{ $ukuranLengkap ? 'lengkap' : 'belum-lengkap' }}">

                            <td class="number-cell">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <div class="customer-profile">
                                    <div class="customer-avatar">
                                        {{ $inisial }}
                                    </div>

                                    <div>
                                        <strong>{{ $namaPelanggan }}</strong>
                                        <small>Data ukuran pelanggan</small>
                                    </div>
                                </div>
                            </td>

                            @foreach($kolomUkuran as $kolom)
                                <td class="measurement-cell">
                                    @if($item->{$kolom} !== null && $item->{$kolom} !== '')
                                        <span class="measurement-value">
                                            {{ number_format((float)$item->{$kolom}, 2, ',', '.') }}
                                            <small>cm</small>
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                            @endforeach

                            <td>
                                @if($ukuranLengkap)
                                    <span class="completeness-badge completeness-complete">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Lengkap
                                    </span>
                                @else
                                    <span class="completeness-badge completeness-incomplete">
                                        <i class="fa-solid fa-clock"></i>
                                        Belum Lengkap
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($item->tanggal)
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="action-buttons">

                                    <a href="{{ route('admin.ukuran.show', $item->id_ukuran) }}"
                                       class="size-btn btn-detail"
                                       title="Detail ukuran">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.ukuran.edit', $item->id_ukuran) }}"
                                       class="size-btn btn-edit"
                                       title="Edit ukuran">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.ukuran.destroy', $item->id_ukuran) }}"
                                        method="POST"
                                        class="delete-form"
                                        onsubmit="return confirm('Yakin ingin menghapus data ukuran ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="size-btn btn-delete"
                                                title="Hapus ukuran">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="ukuran-empty">

                                <div class="empty-illustration">
                                    <i class="fa-solid fa-ruler-combined"></i>
                                </div>

                                <strong>Belum ada data ukuran</strong>

                                <p>
                                    Data ukuran pelanggan akan ditampilkan
                                    di sini setelah tersedia.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            <div class="no-search-results" id="noSizeResults">
                <i class="fa-solid fa-magnifying-glass"></i>
                Data yang kamu cari tidak ditemukan.
            </div>

        </div>

        {{-- FOOTER --}}
        <div class="table-footer">

            <span>
                <i class="fa-solid fa-shield-heart"></i>
                Data ukuran untuk referensi pengerjaan jahitan.
            </span>

            <span id="visibleSizeCount">
                Menampilkan {{ $semuaUkuran->count() }} data
            </span>

        </div>

    </section>

</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('sizeSearch');
    const statusFilter = document.getElementById('sizeStatusFilter');
    const rows = Array.from(document.querySelectorAll('.size-row'));

    const noResults = document.getElementById('noSizeResults');
    const visibleCount = document.getElementById('visibleSizeCount');

    function filterSizes() {

        const keyword = searchInput.value
            .trim()
            .toLocaleLowerCase('id-ID');

        const selectedStatus = statusFilter.value;

        let visible = 0;

        rows.forEach(function(row) {

            const rowText = row.textContent.toLocaleLowerCase('id-ID');
            const rowStatus = row.dataset.status;

            const matchesSearch = rowText.includes(keyword);

            const matchesStatus =
                selectedStatus === 'semua' ||
                rowStatus === selectedStatus;

            const shouldShow = matchesSearch && matchesStatus;

            row.style.display = shouldShow ? '' : 'none';

            if(shouldShow) {
                visible++;
            }
        });

        if(noResults) {
            noResults.style.display =
                rows.length > 0 && visible === 0 ? 'block' : 'none';
        }

        if(visibleCount) {
            visibleCount.textContent =
                'Menampilkan ' + visible + ' dari ' + rows.length + ' data';
        }
    }

    if(searchInput) {
        searchInput.addEventListener('input', filterSizes);
    }

    if(statusFilter) {
        statusFilter.addEventListener('change', filterSizes);
    }

});
</script>
@endsection
