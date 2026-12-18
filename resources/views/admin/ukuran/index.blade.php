
@extends('layouts.admin')

@section('title', 'Data Ukuran - JAITIN')
@section('page-title', 'Data Ukuran Pelanggan')
@section('page-description', 'Kelola, pantau, dan perbarui data ukuran pelanggan.')

@section('styles')
<style>
    :root {
        --size-primary: #b8898d;
        --size-dark: #96696e;
        --size-deep: #80575d;
        --size-pink: #f5e7e7;
        --size-cream: #fffaf5;
        --size-text: #493936;
        --size-muted: #927f7b;
        --size-border: #eadbd2;
        --size-shadow: 0 10px 30px rgba(103,72,65,.055);
    }

    .size-page {
        display: flex;
        flex-direction: column;
        gap: 25px;
        color: var(--size-text);
        padding-bottom: 15px;
    }

    .size-page *,
    .size-page *::before,
    .size-page *::after {
        box-sizing: border-box;
    }

    /* HERO */
    .size-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 185px;
        padding: 32px;
        border-radius: 22px;
        background: linear-gradient(115deg, #a9747b 0%, #b8898d 52%, #d6a9a4 100%);
        color: #fffaf5;
        box-shadow: 0 12px 28px rgba(153,103,109,.16);
        animation: sizeFade .65s ease both;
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
        width: 310px;
        height: 310px;
        right: 100px;
        top: -210px;
        animation: sizeFloat 8s ease-in-out infinite;
    }

    .size-hero::after {
        width: 220px;
        height: 220px;
        right: -55px;
        bottom: -145px;
        animation: sizeFloat 10s ease-in-out infinite reverse;
    }

    .hero-content {
        position: relative;
        z-index: 1;
        max-width: 650px;
        animation: sizeTextIn .7s .1s ease both;
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        padding: 7px 13px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        color: #fffaf5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
    }

    .hero-content h2 {
        margin: 0 0 10px;
        color: #fffaf5;
        font-family: inherit;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.3;
    }

    .hero-content p {
        max-width: 530px;
        margin: 0;
        color: rgba(255,250,245,.91);
        font-family: inherit;
        font-size: .87rem;
        line-height: 1.8;
    }

    .hero-decoration {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 94px;
        height: 94px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 27px;
        background: rgba(255,255,255,.13);
        transform: rotate(-7deg);
        animation: sizeIconIn .8s .2s ease both;
    }

    .hero-decoration i {
        color: #fffaf5;
        font-size: 39px;
        transform: rotate(7deg);
    }

    /* ALERT */
    .size-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 17px;
        border-radius: 13px;
        font-size: 12px;
        line-height: 1.7;
        animation: sizeFade .45s ease both;
    }

    .size-alert > i {
        margin-top: 2px;
        flex-shrink: 0;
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
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
        padding: 23px;
        border: 1px solid var(--size-border);
        border-radius: 19px;
        background: var(--size-cream);
        box-shadow: var(--size-shadow);
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
        animation: sizeFade .55s ease both;
    }

    .stat-card:nth-child(1) { animation-delay: .08s; }
    .stat-card:nth-child(2) { animation-delay: .16s; }
    .stat-card:nth-child(3) { animation-delay: .24s; }

    .stat-card::after {
        content: "";
        position: absolute;
        right: -25px;
        top: -35px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: rgba(184,137,141,.055);
        pointer-events: none;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #d9b9b8;
        box-shadow: 0 16px 35px rgba(103,72,65,.09);
    }

    .stat-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: var(--size-pink);
        color: var(--size-dark);
        font-size: 20px;
        transition: transform .3s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.08) rotate(-5deg);
    }

    .stat-icon.green {
        background: #e8f2e6;
        color: #608362;
    }

    .stat-icon.peach {
        background: #f9eadb;
        color: #a7784e;
    }

    .stat-info {
        position: relative;
        z-index: 1;
        min-width: 0;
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
        font-size: 27px;
        font-weight: 900;
        letter-spacing: -.5px;
        line-height: 1.2;
    }

    .stat-info small {
        display: block;
        margin-top: 6px;
        color: #ad9690;
        font-size: 10px;
        line-height: 1.5;
    }

    /* PANEL TABEL */
    .size-table-card {
        overflow: hidden;
        border: 1px solid var(--size-border);
        border-radius: 21px;
        background: var(--size-cream);
        box-shadow: var(--size-shadow);
        animation: sizeFade .65s .2s ease both;
    }

    .table-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 23px 25px;
        border-bottom: 1px solid var(--size-border);
    }

    .table-title {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .table-title-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: var(--size-pink);
        color: var(--size-dark);
        font-size: 18px;
    }

    .table-title h3 {
        margin: 0 0 5px;
        color: var(--size-text);
        font-size: 15px;
        font-weight: 850;
    }

    .table-title p {
        margin: 0;
        color: var(--size-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .table-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border: 1px solid #ead5d6;
        border-radius: 30px;
        background: #f8ebeb;
        color: #8d5f65;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* TOOLBAR */
    .table-tools {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding: 18px 25px;
    }

    .table-description {
        margin: 0;
        color: var(--size-muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .table-description i {
        margin-right: 5px;
        color: var(--size-primary);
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
        background: #fff;
        color: #a17d7c;
        transition: border-color .2s ease, box-shadow .2s ease;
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
        font-family: inherit;
        font-size: 12px;
    }

    .search-box input::placeholder {
        color: #b4a19b;
    }

    .filter-select {
        min-width: 165px;
        padding: 10px 12px;
        border: 1px solid #eaded8;
        border-radius: 11px;
        outline: none;
        background: #fff;
        color: #705b55;
        font-family: inherit;
        font-size: 12px;
        cursor: pointer;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .filter-select:focus {
        border-color: var(--size-primary);
        box-shadow: 0 0 0 3px rgba(184,137,141,.10);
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
        font-family: inherit;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
        transition: transform .22s ease, box-shadow .22s ease, background .22s ease;
        white-space: nowrap;
    }

    .size-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(103,72,65,.10);
    }

    .size-btn:active {
        transform: translateY(0);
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
        scrollbar-width: thin;
        scrollbar-color: #d6b9b6 #f8efea;
    }

    .ukuran-table {
        width: 100%;
        min-width: 1400px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .ukuran-table thead th {
        padding: 15px 16px;
        background: #f8efea;
        color: #806761;
        text-align: left;
        font-size: 10px;
        font-weight: 850;
        letter-spacing: .55px;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid var(--size-border);
    }

    .ukuran-table tbody td {
        padding: 16px;
        color: #705b55;
        font-size: 12px;
        line-height: 1.6;
        vertical-align: middle;
        border-bottom: 1px solid #f1e8e3;
    }

    .ukuran-table tbody tr {
        transition: background .2s ease;
    }

    .ukuran-table tbody tr:hover {
        background: #fff4ef;
    }

    .ukuran-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .number-cell {
        color: #b1948e !important;
        font-weight: 800;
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
        width: 41px;
        height: 41px;
        border: 1px solid #ead5d6;
        border-radius: 13px;
        background: linear-gradient(145deg,#f7e8e8,#f0dada);
        color: #94656b;
        font-size: 13px;
        font-weight: 850;
        text-transform: uppercase;
    }

    .customer-profile strong {
        display: block;
        max-width: 220px;
        color: var(--size-text);
        font-size: 12px;
        font-weight: 800;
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
        padding: 7px 10px;
        border: 1px solid #efe1da;
        border-radius: 8px;
        background: #fff;
        color: #705750;
        font-size: 11px;
        font-weight: 750;
    }

    .measurement-value small {
        color: #ad918a;
        font-size: 9px;
    }

    .completeness-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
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
        gap: 7px;
    }

    .action-buttons .size-btn {
        width: 34px;
        height: 34px;
        padding: 0;
        border-radius: 9px;
    }

    .delete-form {
        display: inline;
        margin: 0;
    }

    /* EMPTY STATE */
    .ukuran-empty {
        padding: 60px 20px !important;
        text-align: center;
    }

    .empty-illustration {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 70px;
        height: 70px;
        margin: 0 auto 16px;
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
        font-weight: 850;
    }

    .ukuran-empty p {
        margin: 0;
        color: var(--size-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .no-search-results {
        display: none;
        padding: 32px 15px;
        color: var(--size-muted);
        text-align: center;
        font-size: 12px;
    }

    .no-search-results i {
        display: block;
        margin-bottom: 9px;
        color: var(--size-primary);
        font-size: 20px;
    }

    /* FOOTER */
    .table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 25px;
        border-top: 1px solid var(--size-border);
        background: #fffaf6;
        color: var(--size-muted);
        font-size: 11px;
    }

    .table-footer i {
        margin-right: 5px;
        color: #b8898d;
    }

    /* ANIMASI */
    @keyframes sizeFade {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes sizeTextIn {
        from {
            opacity: 0;
            transform: translateX(-12px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes sizeIconIn {
        from {
            opacity: 0;
            transform: rotate(-16deg) scale(.85);
        }
        to {
            opacity: 1;
            transform: rotate(-7deg) scale(1);
        }
    }

    @keyframes sizeFloat {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(12px);
        }
    }

    /* RESPONSIVE */
    @media(max-width:1100px) {
        .table-tools {
            align-items: flex-start;
            flex-direction: column;
        }

        .table-actions {
            width: 100%;
        }
    }

    @media(max-width:1000px) {
        .size-stats {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .size-stats .stat-card:last-child {
            grid-column: 1 / -1;
        }
    }

    @media(max-width:700px) {
        .size-page {
            gap: 17px;
        }

        .size-hero {
            min-height: 175px;
            padding: 24px 22px;
            border-radius: 18px;
        }

        .hero-content {
            padding-right: 35px;
        }

        .hero-label {
            font-size: 9px;
            margin-bottom: 11px;
        }

        .hero-content p {
            font-size: .81rem;
        }

        .hero-decoration {
            position: absolute;
            top: 18px;
            right: 17px;
            width: 55px;
            height: 55px;
            border-radius: 15px;
            opacity: .65;
        }

        .hero-decoration i {
            font-size: 23px;
        }

        .size-stats {
            grid-template-columns: 1fr;
            gap: 11px;
        }

        .size-stats .stat-card:last-child {
            grid-column: auto;
        }

        .stat-card {
            padding: 17px;
        }

        .stat-info strong {
            font-size: 24px;
        }

        .table-top {
            align-items: flex-start;
            padding: 18px;
        }

        .table-title-icon {
            width: 41px;
            height: 41px;
        }

        .table-title h3 {
            font-size: 13px;
        }

        .table-title p {
            font-size: 10px;
        }

        .table-count {
            padding: 7px 9px;
            font-size: 10px;
        }

        .table-tools {
            align-items: stretch;
            flex-direction: column;
            padding: 16px 18px;
        }

        .table-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .search-box,
        .filter-select {
            width: 100%;
            min-width: 0;
        }

        .table-actions .size-btn {
            justify-content: center;
            width: 100%;
        }

        .table-footer {
            align-items: flex-start;
            flex-direction: column;
            padding: 14px 18px;
        }
    }

    @media(max-width:380px) {
        .size-hero {
            padding: 21px 18px;
        }

        .hero-content {
            padding-right: 22px;
        }

        .table-top {
            flex-direction: column;
        }

        .table-count {
            align-self: flex-start;
        }
    }

    @media(prefers-reduced-motion:reduce) {
        .size-page *,
        .size-page *::before,
        .size-page *::after {
            transition: none !important;
            animation: none !important;
            scroll-behavior: auto !important;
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
                   target="_blank"
                   rel="noopener">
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
                                       title="Detail ukuran"
                                       aria-label="Detail ukuran">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.ukuran.edit', $item->id_ukuran) }}"
                                       class="size-btn btn-edit"
                                       title="Edit ukuran"
                                       aria-label="Edit ukuran">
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
                                                title="Hapus ukuran"
                                                aria-label="Hapus ukuran">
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

            <div class="no-search-results" id="noSizeResults" aria-live="polite">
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

            <span id="visibleSizeCount" aria-live="polite">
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

        const keyword = searchInput
            ? searchInput.value.trim().toLocaleLowerCase('id-ID')
            : '';

        const selectedStatus = statusFilter
            ? statusFilter.value
            : 'semua';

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

            if (shouldShow) {
                visible++;
            }
        });

        if (noResults) {
            noResults.style.display =
                rows.length > 0 && visible === 0 ? 'block' : 'none';
        }

        if (visibleCount) {
            visibleCount.textContent =
                'Menampilkan ' + visible + ' dari ' + rows.length + ' data';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterSizes);
    }

    if (statusFilter) {
        statusFilter.addEventListener('change', filterSizes);
    }

    filterSizes();

});
</script>
@endsection
