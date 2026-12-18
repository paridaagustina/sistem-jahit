@extends('layouts.admin')

@section('title', 'Data Pelanggan - JAITIN')
@section('page-title', 'Data Pelanggan')
@section('page-description', 'Kelola informasi dan data pelanggan JAITIN.')

@section('styles')
<style>
   
/* =====================================================
   JAITIN - PENYEMPURNAAN HALAMAN DATA PELANGGAN
   MENGIKUTI STANDAR HALAMAN LAPORAN PESANAN
===================================================== */

:root {
    --customer-primary: #b8898d;
    --customer-primary-dark: #96696e;
    --customer-primary-deep: #80575d;
    --customer-pink-soft: #f8ebeb;
    --customer-cream: #fffaf6;
    --customer-text: #493936;
    --customer-muted: #927f7b;
    --customer-border: #eee1da;
    --customer-shadow: 0 9px 28px rgba(103,72,65,.055);
}

/* HALAMAN UTAMA */
.customer-page {
    display: flex;
    flex-direction: column;
    width: 100%;
    min-width: 0;
    gap: 0;
    padding-top: 35px;
    padding-bottom: 35px;
    color: var(--customer-text);
    animation: pageEnter .45s ease both;
}

.customer-page * {
    box-sizing: border-box;
}

@keyframes pageEnter {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}

/* BANNER */
.customer-hero {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    min-height: 205px;
    padding: 35px 40px;
    margin-bottom: 30px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 23px;
    background: linear-gradient(
        115deg,
        #a9747b 0%,
        #b8898d 48%,
        #d6a9a4 100%
    );
    color: #fffaf5;
    box-shadow: 0 14px 32px rgba(153,103,109,.15);
}

.customer-hero::before,
.customer-hero::after {
    content: "";
    position: absolute;
    z-index: -1;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 50%;
    pointer-events: none;
}

.customer-hero::before {
    width: 280px;
    height: 280px;
    right: 115px;
    top: -180px;
}

.customer-hero::after {
    width: 210px;
    height: 210px;
    right: -55px;
    bottom: -140px;
}

.hero-content {
    position: relative;
    z-index: 1;
    min-width: 0;
    max-width: 680px;
}

.hero-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 14px;
    padding: 8px 14px;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 30px;
    background: rgba(255,255,255,.13);
    color: #fff;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
}

.hero-content h2 {
    margin: 0 0 12px;
    color: #fff;
    font-size: clamp(25px,3vw,34px);
    font-weight: 850;
    letter-spacing: -.8px;
    line-height: 1.3;
}

.hero-content p {
    max-width: 540px;
    margin: 0;
    color: rgba(255,255,255,.88);
    font-size: 13px;
    line-height: 1.9;
}

.hero-decoration {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 115px;
    height: 115px;
    margin-right: 15px;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 28px;
    background: rgba(255,255,255,.17);
    box-shadow: 0 8px 25px rgba(90,50,55,.08);
    transform: rotate(-7deg);
    animation: floatIcon 4s ease-in-out infinite;
}

.hero-decoration i {
    color: white;
    font-size: 52px;
    transform: rotate(7deg);
}

@keyframes floatIcon {
    0%,100% { translate: 0 0; }
    50% { translate: 0 -6px; }
}

/* TOMBOL */
.customer-page .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 47px;
    padding: 11px 18px;
    border: 0;
    border-radius: 12px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 750;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: all .22s ease;
}

.customer-page .btn:focus-visible,
.customer-page input:focus-visible,
.customer-page select:focus-visible {
    outline: 3px solid rgba(184,137,141,.3);
    outline-offset: 2px;
}

.customer-page .btn-add {
    position: relative;
    z-index: 2;
    flex-shrink: 0;
    padding: 13px 19px;
    background: #fffaf5;
    color: #80545b;
    box-shadow: 0 5px 15px rgba(76,43,43,.1);
}

.customer-page .btn-add:hover {
    background: #fff;
    color: #70484f;
    transform: translateY(-3px);
    box-shadow: 0 9px 22px rgba(76,43,43,.16);
}

.customer-page .btn-edit {
    background: #f3e4e5;
    color: #8d5f65;
}

.customer-page .btn-edit:hover {
    background: #e9d1d3;
    transform: translateY(-2px);
}

.customer-page .btn-delete {
    background: #fff0ed;
    color: #a74f52;
}

.customer-page .btn-delete:hover {
    background: #f8dcd7;
    transform: translateY(-2px);
}

.customer-page .btn-reset {
    border: 1px solid #eadbd2;
    background: #fff7f1;
    color: #806961;
}

.customer-page .btn-reset:hover {
    background: #eee3dc;
    transform: translateY(-2px);
}

/* NOTIFIKASI */
.customer-alert {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 16px 18px;
    margin-bottom: 22px;
    border-radius: 13px;
    font-size: 12px;
    line-height: 1.7;
    animation: alertEnter .35s ease both;
}

@keyframes alertEnter {
    from { opacity: 0; transform: translateY(-7px); }
    to { opacity: 1; transform: translateY(0); }
}

.customer-alert > i {
    margin-top: 2px;
    font-size: 16px;
}

.customer-alert.success {
    border: 1px solid #d5e8d4;
    background: #edf6ed;
    color: #426b47;
}

.customer-alert.error {
    border: 1px solid #f0d3d1;
    background: #fff0ef;
    color: #985052;
}

.customer-alert.validation {
    border: 1px solid #f0dfbf;
    background: #fff7e9;
    color: #8c7043;
}

.customer-alert ul {
    margin: 7px 0 0;
    padding-left: 18px;
}

/* KARTU STATISTIK */
.customer-stats {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 19px;
    margin-bottom: 30px;
}

.stat-card {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    gap: 17px;
    min-width: 0;
    min-height: 112px;
    padding: 23px;
    border: 1px solid var(--customer-border);
    border-radius: 19px;
    background: linear-gradient(145deg,#fffdfb,#fff8f4);
    box-shadow: 0 8px 25px rgba(103,72,65,.055);
    transition: transform .25s ease,box-shadow .25s ease,
                border-color .25s ease;
}

.stat-card::after {
    content: "";
    position: absolute;
    right: -35px;
    bottom: -55px;
    width: 115px;
    height: 115px;
    border-radius: 50%;
    background: rgba(184,137,141,.07);
    transition: transform .3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    border-color: #dfc2bd;
    box-shadow: 0 15px 30px rgba(103,72,65,.10);
}

.stat-card:hover::after {
    transform: scale(1.3);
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
    background: var(--customer-pink-soft);
    color: var(--customer-primary-dark);
    font-size: 20px;
    transition: transform .25s ease;
}

.stat-card:hover .stat-icon {
    transform: rotate(-7deg) scale(1.06);
}

.stat-icon.peach {
    background: #f9e9dd;
    color: #ae795b;
}

.stat-icon.green {
    background: #e8f1e7;
    color: #638468;
}

.stat-info {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.stat-info span {
    display: block;
    margin-bottom: 8px;
    color: var(--customer-muted);
    font-size: 12px;
    font-weight: 650;
}

.stat-info strong {
    display: block;
    color: var(--customer-text);
    font-size: clamp(18px,1.7vw,23px);
    font-weight: 850;
    line-height: 1.35;
    letter-spacing: -.5px;
}

.stat-info small {
    display: block;
    margin-top: 7px;
    color: #ae9992;
    font-size: 10px;
    line-height: 1.5;
}

/* PANEL DAFTAR PELANGGAN */
.table-box {
    overflow: hidden;
    margin-bottom: 0;
    border: 1px solid var(--customer-border);
    border-radius: 21px;
    background: linear-gradient(145deg,#fffdfb,#fffaf6);
    box-shadow: 0 10px 30px rgba(103,72,65,.06);
    transition: border-color .25s ease,box-shadow .25s ease;
}

.table-box:hover {
    border-color: #e2c9c4;
}

/* HEADER TABEL */
.table-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 27px 29px;
    border-bottom: 1px solid var(--customer-border);
}

.table-title {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.table-title-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 49px;
    height: 49px;
    flex-shrink: 0;
    border-radius: 15px;
    background: var(--customer-pink-soft);
    color: var(--customer-primary-dark);
    font-size: 19px;
}

.table-title h3 {
    margin: 0 0 6px;
    color: var(--customer-text);
    font-size: 16px;
    font-weight: 800;
}

.table-title p {
    margin: 0;
    color: var(--customer-muted);
    font-size: 12px;
    line-height: 1.6;
}

.table-count {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    flex-shrink: 0;
    padding: 9px 13px;
    border: 1px solid #ead5d6;
    border-radius: 30px;
    background: #f8ebeb;
    color: #8d5f65;
    font-size: 11px;
    font-weight: 800;
}

/* PENCARIAN DAN FILTER */
.table-tools {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 17px;
    padding: 22px 29px;
}

.table-description {
    margin: 0;
    color: var(--customer-muted);
    font-size: 12px;
    line-height: 1.7;
}

.table-description i {
    margin-right: 5px;
    color: var(--customer-primary);
}

.filter-tools {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    flex-wrap: wrap;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 280px;
    min-height: 47px;
    padding: 11px 14px;
    border: 1px solid #eadbd2;
    border-radius: 12px;
    background: #fff;
    color: #a17d7c;
    transition: border-color .2s ease,box-shadow .2s ease;
}

.search-box:focus-within {
    border-color: var(--customer-primary);
    box-shadow: 0 0 0 4px rgba(184,137,141,.11);
}

.search-box > i {
    flex-shrink: 0;
}

.search-box input {
    width: 100%;
    min-width: 0;
    border: 0;
    outline: none;
    background: transparent;
    color: var(--customer-text);
    font: inherit;
    font-size: 12px;
}

.search-box input::placeholder {
    color: #b4a09a;
}

.filter-select {
    min-width: 185px;
    min-height: 47px;
    padding: 11px 13px;
    border: 1px solid #eadbd2;
    border-radius: 12px;
    outline: none;
    background: #fff;
    color: #705b55;
    font-family: inherit;
    font-size: 12px;
    cursor: pointer;
    transition: border-color .2s ease,box-shadow .2s ease;
}

.filter-select:hover {
    border-color: #d6b2ae;
}

.filter-select:focus {
    border-color: var(--customer-primary);
    box-shadow: 0 0 0 4px rgba(184,137,141,.11);
}

/* AREA TABEL */
.table-responsive {
    width: 100%;
    overflow-x: auto;
    border-top: 1px solid var(--customer-border);
    scrollbar-width: thin;
    scrollbar-color: #c9a5a5 #f7eeea;
}

.table-responsive::-webkit-scrollbar {
    height: 7px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f7eeea;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #c9a5a5;
    border-radius: 10px;
}

.customer-table {
    width: 100%;
    min-width: 980px;
    border-collapse: separate;
    border-spacing: 0;
}

.customer-table thead th {
    position: sticky;
    top: 0;
    z-index: 1;
    padding: 17px 15px;
    border-bottom: 1px solid var(--customer-border);
    background: #f7ece8;
    color: #806761;
    text-align: left;
    font-size: 10px;
    font-weight: 850;
    letter-spacing: .55px;
    text-transform: uppercase;
    white-space: nowrap;
}

.customer-table tbody td {
    padding: 17px 15px;
    border-bottom: 1px solid #f1e8e3;
    color: #705b55;
    font-size: 12px;
    line-height: 1.6;
    vertical-align: middle;
}

.customer-table tbody tr {
    transition: background .2s ease;
}

.customer-table tbody tr:hover {
    background: #fff4ef;
}

.customer-table tbody tr:last-child td {
    border-bottom: 0;
}

.number-cell {
    width: 55px;
    color: #b1948e !important;
    font-weight: 800;
}

.customer-profile {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 180px;
}

.customer-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    border: 1px solid #ead5d6;
    border-radius: 14px;
    background: linear-gradient(145deg,#f7e8e8,#f0dada);
    color: #94656b;
    font-size: 14px;
    font-weight: 850;
    text-transform: uppercase;
}

.customer-profile strong {
    display: block;
    max-width: 210px;
    color: var(--customer-text);
    font-size: 12px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.customer-profile small {
    display: block;
    margin-top: 4px;
    color: #aa9690;
    font-size: 10px;
}

.email-cell {
    min-width: 190px;
    overflow-wrap: anywhere;
}

.phone-cell {
    white-space: nowrap;
}

.address-cell {
    min-width: 160px;
    max-width: 230px;
    overflow-wrap: anywhere;
}

.role-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 12px;
    border: 1px solid #ead8d9;
    border-radius: 30px;
    background: #f8ebeb;
    color: #8d5f65;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

/* TOMBOL AKSI */
.action-buttons {
    display: flex;
    align-items: center;
    gap: 8px;
}

.action-buttons form {
    margin: 0;
}

/* DATA KOSONG */
.empty {
    padding: 60px 20px !important;
    background: #fffdfb;
    text-align: center;
}

.empty-illustration {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 70px;
    height: 70px;
    margin: 0 auto 15px;
    border-radius: 22px;
    background: #f6e8e6;
    color: #b8898d;
    font-size: 27px;
}

.empty strong {
    display: block;
    margin-bottom: 7px;
    color: var(--customer-text);
    font-size: 14px;
}

.empty p {
    margin: 0;
    color: var(--customer-muted);
    font-size: 13px;
    line-height: 1.7;
}

.no-search-results {
    display: none;
    padding: 45px 15px;
    color: var(--customer-muted);
    text-align: center;
    font-size: 12px;
}

.no-search-results i {
    display: block;
    margin-bottom: 10px;
    color: #b8898d;
    font-size: 30px;
}

.no-search-results strong {
    display: block;
    margin-bottom: 6px;
    color: var(--customer-text);
    font-size: 13px;
}

.no-search-results p {
    margin: 0;
}

/* FOOTER TABEL */
.table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 17px 29px;
    border-top: 1px solid var(--customer-border);
    background: #fffaf6;
    color: var(--customer-muted);
    font-size: 11px;
}

.table-footer i {
    margin-right: 5px;
    color: #b8898d;
}

/* TABLET */
@media (max-width: 1100px) {
    .customer-page {
        padding-top: 28px;
    }

    .customer-stats {
        gap: 15px;
    }

    .stat-card {
        padding: 19px;
        gap: 13px;
    }

    .stat-icon {
        width: 47px;
        height: 47px;
    }

    .table-tools {
        align-items: flex-start;
        flex-direction: column;
    }

    .filter-tools {
        width: 100%;
        justify-content: flex-start;
    }

    .search-box {
        flex: 1;
        min-width: 200px;
    }
}

/* MOBILE */
@media (max-width: 700px) {
    .customer-page {
        padding-top: 22px;
        padding-bottom: 25px;
    }

    .customer-hero {
        align-items: flex-start;
        flex-direction: column;
        min-height: auto;
        padding: 25px 22px;
        margin-bottom: 22px;
        border-radius: 19px;
    }

    .hero-content {
        padding-right: 42px;
    }

    .hero-content h2 {
        font-size: 25px;
    }

    .hero-content p {
        font-size: 12px;
        line-height: 1.8;
    }

    .hero-decoration {
        position: absolute;
        top: 18px;
        right: 16px;
        width: 75px;
        height: 75px;
        margin: 0;
        border-radius: 19px;
    }

    .hero-decoration i {
        font-size: 33px;
    }

    .customer-page .btn-add {
        width: 100%;
    }

    .customer-alert {
        margin-bottom: 18px;
    }

    .customer-stats {
        grid-template-columns: 1fr;
        gap: 12px;
        margin-bottom: 22px;
    }

    .stat-card {
        min-height: 100px;
        padding: 16px;
        border-radius: 16px;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 13px;
        font-size: 17px;
    }

    .stat-info span {
        font-size: 11px;
    }

    .stat-info strong {
        font-size: 18px;
    }

    .table-box {
        border-radius: 18px;
    }

    .table-top {
        align-items: flex-start;
        padding: 20px 17px;
    }

    .table-title {
        gap: 10px;
    }

    .table-title-icon {
        width: 42px;
        height: 42px;
        border-radius: 13px;
        font-size: 16px;
    }

    .table-title h3 {
        font-size: 14px;
    }

    .table-title p {
        font-size: 11px;
        line-height: 1.6;
    }

    .table-count {
        padding: 7px 9px;
        font-size: 10px;
    }

    .table-tools {
        padding: 18px 17px;
        gap: 15px;
    }

    .table-description {
        font-size: 11px;
    }

    .filter-tools {
        align-items: stretch;
        flex-direction: column;
        gap: 10px;
    }

    .search-box,
    .filter-select,
    .customer-page .btn-reset {
        width: 100%;
        min-width: 0;
    }

    .search-box,
    .filter-select {
        min-height: 46px;
    }

    .customer-table {
        min-width: 980px;
    }

    .table-footer {
        align-items: flex-start;
        flex-direction: column;
        padding: 15px 17px;
        line-height: 1.7;
    }
}

/* MOBILE KECIL */
@media (max-width: 400px) {
    .customer-page {
        padding-top: 17px;
    }

    .customer-hero {
        padding: 21px 17px;
    }

    .hero-content {
        padding-right: 0;
    }

    .hero-decoration {
        display: none;
    }

    .customer-stats {
        grid-template-columns: 1fr;
    }

    .table-top {
        flex-direction: column;
        gap: 13px;
    }

    .table-count {
        align-self: flex-start;
    }
}

/* AKSESIBILITAS ANIMASI */
@media (prefers-reduced-motion: reduce) {
    .customer-page *,
    .customer-page *::before,
    .customer-page *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }
}

</style>
@endsection

@section('content')

@php
    $totalPelanggan = $pelanggan->count();

    $totalEmail = $pelanggan->filter(
        fn ($item) => filled($item->email)
    )->count();

    $totalNoHp = $pelanggan->filter(
        fn ($item) => filled($item->no_hp)
    )->count();
@endphp

<div class="customer-page">

    {{-- HERO --}}
    <section class="customer-hero">
        <div class="hero-content">
            <div class="hero-label">
                <i class="fa-solid fa-users"></i>
                MANAJEMEN PELANGGAN
            </div>

            <h2>Data Pelanggan</h2>

            <p>
                Kelola informasi akun dan kontak pelanggan JAITIN
                dengan lebih mudah, rapi, dan terorganisasi.
            </p>
        </div>

        <div class="hero-decoration" aria-hidden="true">
            <i class="fa-solid fa-user-group"></i>
        </div>

        <a href="{{ route('admin.pelanggan.create') }}" class="btn btn-add">
            <i class="fa-solid fa-user-plus"></i>
            Tambah Pelanggan
        </a>
    </section>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="customer-alert success" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="customer-alert error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="customer-alert validation" role="alert">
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
    <section class="customer-stats">

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <div class="stat-info">
                <span>Total Pelanggan</span>
                <strong>{{ $totalPelanggan }}</strong>
                <small>Seluruh akun pelanggan terdaftar</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon peach">
                <i class="fa-solid fa-envelope"></i>
            </div>

            <div class="stat-info">
                <span>Memiliki Email</span>
                <strong>{{ $totalEmail }}</strong>
                <small>Data email yang tersedia</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fa-solid fa-phone"></i>
            </div>

            <div class="stat-info">
                <span>Memiliki Nomor HP</span>
                <strong>{{ $totalNoHp }}</strong>
                <small>Data nomor HP yang tersedia</small>
            </div>
        </div>

    </section>

    {{-- DAFTAR PELANGGAN --}}
    <section class="table-box">

        <div class="table-top">
            <div class="table-title">
                <div class="table-title-icon">
                    <i class="fa-solid fa-address-card"></i>
                </div>

                <div>
                    <h3>Daftar Pelanggan</h3>
                    <p>Informasi akun dan kontak pelanggan JAITIN.</p>
                </div>
            </div>

            <span class="table-count">
                <i class="fa-solid fa-database"></i>
                {{ $totalPelanggan }} Data
            </span>
        </div>

        {{-- SEARCH DAN FILTER --}}
        <div class="table-tools">
            <p class="table-description">
                <i class="fa-solid fa-circle-info"></i>
                Cari dan filter data pelanggan dengan mudah.
            </p>

            <div class="filter-tools">

                <label class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="search"
                        id="customerSearch"
                        placeholder="Cari nama, email, nomor HP..."
                        aria-label="Cari data pelanggan"
                        autocomplete="off"
                    >
                </label>

                <select
                    id="customerFilter"
                    class="filter-select"
                    aria-label="Filter kelengkapan kontak"
                >
                    <option value="all">Semua Pelanggan</option>
                    <option value="email">Memiliki Email</option>
                    <option value="phone">Memiliki Nomor HP</option>
                    <option value="complete">Kontak Lengkap</option>
                    <option value="incomplete">Kontak Belum Lengkap</option>
                </select>

                <button
                    type="button"
                    id="resetCustomerFilter"
                    class="btn btn-reset"
                    title="Reset pencarian dan filter"
                >
                    <i class="fa-solid fa-rotate-left"></i>
                    Reset
                </button>

            </div>
        </div>

        {{-- TABEL --}}
        <div class="table-responsive">

            <table class="customer-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pelanggan</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="customerTableBody">

                    @forelse($pelanggan as $item)

                        @php
                            $hasEmail = filled($item->email);
                            $hasPhone = filled($item->no_hp);
                            $hasCompleteContact = $hasEmail && $hasPhone;
                        @endphp

                        <tr
                            class="customer-row"
                            data-email="{{ $hasEmail ? '1' : '0' }}"
                            data-phone="{{ $hasPhone ? '1' : '0' }}"
                            data-complete="{{ $hasCompleteContact ? '1' : '0' }}"
                        >
                            <td class="number-cell">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <div class="customer-profile">

                                    <div class="customer-avatar">
                                        {{ \Illuminate\Support\Str::upper(
                                            \Illuminate\Support\Str::substr(
                                                trim($item->nama ?? 'P'),
                                                0,
                                                1
                                            )
                                        ) }}
                                    </div>

                                    <div>
                                        <strong>{{ $item->nama ?? '-' }}</strong>
                                        <small>ID pelanggan: {{ $item->id_user }}</small>
                                    </div>

                                </div>
                            </td>

                            <td class="email-cell">
                                {{ $item->email ?? '-' }}
                            </td>

                            <td class="phone-cell">
                                {{ $item->no_hp ?? '-' }}
                            </td>

                            <td class="address-cell">
                                {{ $item->alamat ?? '-' }}
                            </td>

                            <td>
                                <span class="role-badge">
                                    <i class="fa-solid fa-user-tag"></i>
                                    {{ ucfirst($item->role ?? 'pelanggan') }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('admin.pelanggan.edit', $item->id_user) }}"
                                        class="btn btn-edit"
                                        aria-label="Edit pelanggan {{ $item->nama }}"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.pelanggan.destroy', $item->id_user) }}"
                                        method="POST"
                                        class="delete-customer-form"
                                        data-customer-name="{{ $item->nama ?? 'pelanggan ini' }}"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-delete"
                                            aria-label="Hapus pelanggan {{ $item->nama }}"
                                        >
                                            <i class="fa-solid fa-trash-can"></i>
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                <div class="empty-illustration">
                                    <i class="fa-solid fa-users"></i>
                                </div>

                                <strong>Belum Ada Data Pelanggan</strong>

                                <p>
                                    Tambahkan pelanggan baru agar datanya
                                    tampil di halaman ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

            {{-- HASIL PENCARIAN KOSONG --}}
            <div class="no-search-results" id="noSearchResults">
                <i class="fa-solid fa-magnifying-glass"></i>
                <strong>Data Tidak Ditemukan</strong>
                <p>Coba gunakan kata kunci atau filter yang berbeda.</p>
            </div>

        </div>

        {{-- FOOTER --}}
        <div class="table-footer">
            <span>
                <i class="fa-solid fa-shield-heart"></i>
                Kelola data pelanggan dengan cermat.
            </span>

            <span id="visibleCustomerCount">
                Menampilkan {{ $totalPelanggan }} dari
                {{ $totalPelanggan }} data
            </span>
        </div>

    </section>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('customerSearch');
    const filterSelect = document.getElementById('customerFilter');
    const resetButton = document.getElementById('resetCustomerFilter');

    const rows = Array.from(
        document.querySelectorAll('.customer-row')
    );

    const noResults = document.getElementById('noSearchResults');
    const visibleCount = document.getElementById('visibleCustomerCount');

    // PENCARIAN DAN FILTER
    function filterCustomers() {

        const keyword = searchInput
            ? searchInput.value.trim().toLocaleLowerCase('id-ID')
            : '';

        const filter = filterSelect ? filterSelect.value : 'all';

        let visible = 0;

        rows.forEach(function (row) {

            const text = row.textContent.toLocaleLowerCase('id-ID');

            const hasEmail = row.dataset.email === '1';
            const hasPhone = row.dataset.phone === '1';
            const isComplete = row.dataset.complete === '1';

            const matchesSearch = text.includes(keyword);

            let matchesFilter = true;

            switch (filter) {
                case 'email':
                    matchesFilter = hasEmail;
                    break;

                case 'phone':
                    matchesFilter = hasPhone;
                    break;

                case 'complete':
                    matchesFilter = isComplete;
                    break;

                case 'incomplete':
                    matchesFilter = !isComplete;
                    break;

                default:
                    matchesFilter = true;
            }

            const shouldShow = matchesSearch && matchesFilter;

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
        searchInput.addEventListener('input', filterCustomers);
    }

    if (filterSelect) {
        filterSelect.addEventListener('change', filterCustomers);
    }

    // RESET PENCARIAN DAN FILTER
    if (resetButton) {
        resetButton.addEventListener('click', function () {

            if (searchInput) {
                searchInput.value = '';
            }

            if (filterSelect) {
                filterSelect.value = 'all';
            }

            filterCustomers();

            if (searchInput) {
                searchInput.focus();
            }
        });
    }

    // KONFIRMASI PENGHAPUSAN
    document.querySelectorAll('.delete-customer-form').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const customerName = form.dataset.customerName || 'pelanggan ini';

            const confirmed = window.confirm(
                'Apakah kamu yakin ingin menghapus pelanggan "' +
                customerName +
                '"?\n\nData yang dihapus tidak dapat dikembalikan.'
            );

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

    // INISIALISASI JUMLAH DATA
    filterCustomers();

});
</script>
@endsection
