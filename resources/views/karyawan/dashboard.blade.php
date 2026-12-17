@extends('layouts.karyawan')

@section('title', 'Dashboard Karyawan - JAITIN')
@section('page-title', 'Dashboard Karyawan')
@section('page-description', 'Pantau pesanan dan kelola proses pengerjaan jahitan.')

@section('content')

<style>
    .dashboard-karyawan {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-light: #f8eeeb;
        --pink-soft: #f3e4e3;
        --cream: #fffaf6;
        --text: #493936;
        --muted: #927f7b;
        --border: #eee1dc;

        color: var(--text);
        animation: dashboardEnter .5s ease;
    }

    .dashboard-karyawan *,
    .dashboard-karyawan *::before,
    .dashboard-karyawan *::after {
        box-sizing: border-box;
    }

    @keyframes dashboardEnter {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* WELCOME BANNER */
    .dashboard-karyawan .welcome {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        overflow: hidden;
        min-height: 205px;
        padding: 32px 35px;
        margin-bottom: 26px;
        border: 1px solid #ead6d3;
        border-radius: 20px;
        background: linear-gradient(120deg, #b8898d 0%, #c99da0 55%, #d9b7b5 100%);
        box-shadow: 0 10px 25px rgba(184, 137, 141, .16);
    }

    .dashboard-karyawan .welcome::before {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        top: -140px;
        right: 80px;
        border-radius: 50%;
        background: rgba(255,255,255,.10);
    }

    .dashboard-karyawan .welcome::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        bottom: -125px;
        right: 230px;
        border-radius: 50%;
        background: rgba(255,255,255,.12);
    }

    .dashboard-karyawan .welcome-content {
        position: relative;
        z-index: 2;
        max-width: 690px;
    }

    .dashboard-karyawan .welcome-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        margin-bottom: 13px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        background: rgba(255,255,255,.17);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .dashboard-karyawan .welcome-label .material-symbols-rounded {
        font-size: 15px;
    }

    .dashboard-karyawan .welcome h2 {
        margin: 0 0 10px;
        color: #fff;
        font-size: clamp(21px, 2.3vw, 28px);
        font-weight: 850;
        letter-spacing: -.7px;
        line-height: 1.3;
    }

    .dashboard-karyawan .welcome p {
        max-width: 620px;
        margin: 0;
        color: rgba(255,255,255,.9);
        font-size: 12px;
        line-height: 1.9;
    }

    .dashboard-karyawan .welcome-illustration {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 145px;
        height: 145px;
        margin-right: 35px;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 35px;
        background: rgba(255,255,255,.18);
        box-shadow: 0 12px 30px rgba(120, 80, 80, .08);
        transform: rotate(5deg);
        transition: transform .3s ease;
    }

    .dashboard-karyawan .welcome:hover .welcome-illustration {
        transform: rotate(0) scale(1.04);
    }

    .dashboard-karyawan .welcome-illustration .material-symbols-rounded {
        color: white;
        font-size: 83px;
    }

    .dashboard-karyawan .welcome-decoration {
        position: absolute;
        right: 25px;
        top: 20px;
        color: rgba(255,255,255,.4);
        font-size: 23px;
    }

    /* SECTION HEADING */
    .dashboard-karyawan .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 17px;
    }

    .dashboard-karyawan .section-heading h2 {
        margin: 0;
        color: var(--text);
        font-size: 16px;
        font-weight: 850;
        letter-spacing: -.2px;
    }

    .dashboard-karyawan .section-heading p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .dashboard-karyawan .section-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border: 1px solid #ead9d5;
        border-radius: 9px;
        background: var(--pink-light);
        color: var(--pink-deep);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* SECTION ICON */
    .dashboard-karyawan .section-heading-main {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .dashboard-karyawan .section-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 12px;
        background: var(--pink-light);
        color: var(--pink-dark);
        transition: .25s ease;
    }

    .dashboard-karyawan .section-heading-icon .material-symbols-rounded {
        font-size: 21px;
    }

    .dashboard-karyawan .section-heading-main:hover .section-heading-icon {
        background: var(--pink);
        color: #fff;
        transform: rotate(-5deg);
    }

    /* SUMMARY */
    .dashboard-karyawan .summary-heading {
        margin-bottom: 15px;
    }

    .dashboard-karyawan .summary-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 29px;
    }

    .dashboard-karyawan .summary-card {
        position: relative;
        overflow: hidden;
        min-width: 0;
        padding: 21px;
        border: 1px solid var(--border);
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 7px 22px rgba(99, 65, 65, .045);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .dashboard-karyawan .summary-card::after {
        content: "";
        position: absolute;
        right: -32px;
        bottom: -45px;
        width: 105px;
        height: 105px;
        border-radius: 50%;
        background: #f8eeeb;
        transition: transform .3s ease;
    }

    .dashboard-karyawan .summary-card:hover {
        transform: translateY(-5px);
        border-color: #d9b5b6;
        box-shadow: 0 13px 28px rgba(99, 65, 65, .09);
    }

    .dashboard-karyawan .summary-card:hover::after {
        transform: scale(1.3);
    }

    .dashboard-karyawan .summary-card-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 18px;
    }

    .dashboard-karyawan .summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        border-radius: 14px;
        background: linear-gradient(145deg, #f8eeeb, #f0dddd);
        color: var(--pink-dark);
        transition: transform .25s ease;
    }

    .dashboard-karyawan .summary-card:hover .summary-icon {
        transform: rotate(-7deg) scale(1.08);
    }

    .dashboard-karyawan .summary-icon .material-symbols-rounded {
        font-size: 24px;
    }

    .dashboard-karyawan .summary-number {
        color: var(--pink-dark);
        font-size: 31px;
        font-weight: 850;
        line-height: 1.2;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums;
    }

    .dashboard-karyawan .summary-card h3 {
        position: relative;
        z-index: 1;
        margin: 0 0 6px;
        color: var(--text);
        font-size: 13px;
        font-weight: 800;
    }

    .dashboard-karyawan .summary-card p {
        position: relative;
        z-index: 1;
        max-width: 220px;
        margin: 0;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.8;
    }

    /* CONTENT SECTION */
    .dashboard-karyawan .content-section {
        padding: 24px;
        margin-bottom: 25px;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: #fff;
        box-shadow: 0 7px 23px rgba(99, 65, 65, .045);
        transition: box-shadow .25s ease;
    }

    .dashboard-karyawan .content-section:hover {
        box-shadow: 0 10px 27px rgba(99, 65, 65, .065);
    }

    /* QUICK MENU */
    .dashboard-karyawan .quick-menu {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .dashboard-karyawan .quick-menu a {
        position: relative;
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        min-height: 100px;
        padding: 17px;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 15px;
        background: linear-gradient(135deg, #fffdfb, #fff9f6);
        color: var(--text);
        text-decoration: none;
        transition: all .25s ease;
    }

    .dashboard-karyawan .quick-menu a::after {
        content: "";
        position: absolute;
        right: -35px;
        bottom: -48px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: rgba(184, 137, 141, .09);
        transition: transform .3s ease;
    }

    .dashboard-karyawan .quick-menu a:hover {
        transform: translateY(-4px);
        border-color: #d9b5b8;
        background: #fff7f5;
        box-shadow: 0 9px 20px rgba(99, 65, 65, .07);
    }

    .dashboard-karyawan .quick-menu a:hover::after {
        transform: scale(1.4);
    }

    .dashboard-karyawan .quick-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 14px;
        background: linear-gradient(145deg, #f8eeeb, #f0dddd);
        color: var(--pink-dark);
        transition: transform .25s ease;
    }

    .dashboard-karyawan .quick-menu a:hover .quick-icon {
        transform: rotate(-7deg) scale(1.05);
        background: var(--pink);
        color: white;
    }

    .dashboard-karyawan .quick-icon .material-symbols-rounded {
        font-size: 25px;
    }

    .dashboard-karyawan .quick-text {
        position: relative;
        z-index: 1;
        min-width: 0;
        flex: 1;
    }

    .dashboard-karyawan .quick-text strong {
        display: block;
        margin-bottom: 5px;
        color: var(--text);
        font-size: 12px;
        font-weight: 800;
    }

    .dashboard-karyawan .quick-text span {
        display: block;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .dashboard-karyawan .quick-arrow {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
        color: #b89a9a;
        font-size: 20px;
        transition: transform .2s ease;
    }

    .dashboard-karyawan .quick-menu a:hover .quick-arrow {
        transform: translateX(4px);
        color: var(--pink-dark);
    }

    /* TABLE */
    .dashboard-karyawan .table-responsive {
        width: 100%;
        overflow-x: auto;
        border: 1px solid var(--border);
        border-radius: 13px;
    }

    .dashboard-karyawan table {
        width: 100%;
        min-width: 740px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .dashboard-karyawan thead th {
        padding: 15px;
        background: #f8eeeb;
        color: #80575d;
        text-align: left;
        font-size: 10px;
        font-weight: 850;
        letter-spacing: .35px;
        white-space: nowrap;
    }

    .dashboard-karyawan tbody td {
        padding: 15px;
        border-bottom: 1px solid #f2e8e3;
        color: #675656;
        font-size: 11px;
        vertical-align: middle;
    }

    .dashboard-karyawan tbody tr:last-child td {
        border-bottom: none;
    }

    .dashboard-karyawan tbody tr {
        transition: background .2s ease;
    }

    .dashboard-karyawan tbody tr:hover {
        background: #fffaf8;
    }

    .dashboard-karyawan .table-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 29px;
        height: 29px;
        border-radius: 9px;
        background: #f8eeeb;
        color: var(--pink-dark);
        font-size: 11px;
        font-weight: 800;
    }

    .dashboard-karyawan .customer-cell {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 150px;
    }

    .dashboard-karyawan .customer-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #f3e4e3;
        color: var(--pink-dark);
        font-size: 11px;
        font-weight: 850;
        text-transform: uppercase;
    }

    .dashboard-karyawan .customer-name {
        color: var(--text);
        font-weight: 800;
    }

    .dashboard-karyawan .clothing-name {
        color: #725c5b;
        font-weight: 650;
    }

    .dashboard-karyawan .quantity {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 8px;
        background: #f8eeeb;
        color: #866b65;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .dashboard-karyawan .status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border: 1px solid #ead5d5;
        border-radius: 20px;
        background: #fbefef;
        color: #8b5d63;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .dashboard-karyawan .status::before {
        content: '';
        width: 6px;
        height: 6px;
        flex-shrink: 0;
        border-radius: 50%;
        background: currentColor;
    }

    .dashboard-karyawan .status.status-selesai {
        border-color: #d5e9dc;
        background: #edf7f0;
        color: #528365;
    }

    .dashboard-karyawan .status.status-proses {
        border-color: #f0e0c9;
        background: #fff6e9;
        color: #a47b42;
    }

    .dashboard-karyawan .status.status-menunggu {
        border-color: #ead5d5;
        background: #fbefef;
        color: #8b5d63;
    }

    .dashboard-karyawan .estimate {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #806e69;
        font-size: 10px;
        white-space: nowrap;
    }

    .dashboard-karyawan .estimate .material-symbols-rounded {
        color: var(--pink);
        font-size: 16px;
    }

    /* EMPTY STATE */
    .dashboard-karyawan .empty {
        padding: 42px 20px !important;
        color: var(--muted);
        text-align: center;
    }

    .dashboard-karyawan .empty .material-symbols-rounded {
        display: block;
        margin-bottom: 10px;
        color: #c6a3a5;
        font-size: 38px;
    }

    .dashboard-karyawan .empty strong {
        display: block;
        margin-bottom: 5px;
        color: var(--text);
        font-size: 12px;
    }

    .dashboard-karyawan .empty span:last-child {
        font-size: 11px;
    }

    /* RESPONSIVE */
    @media (max-width: 1200px) {
        .dashboard-karyawan .summary-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-karyawan .quick-menu {
            grid-template-columns: 1fr;
        }

        .dashboard-karyawan .quick-menu a {
            min-height: 85px;
        }
    }

    @media (max-width: 650px) {
        .dashboard-karyawan .welcome {
            min-height: auto;
            padding: 24px 21px;
        }

        .dashboard-karyawan .welcome-content {
            max-width: 100%;
        }

        .dashboard-karyawan .welcome-illustration {
            position: absolute;
            right: -20px;
            bottom: -25px;
            width: 105px;
            height: 105px;
            margin: 0;
            opacity: .25;
        }

        .dashboard-karyawan .welcome-illustration .material-symbols-rounded {
            font-size: 62px;
        }

        .dashboard-karyawan .welcome h2 {
            max-width: 95%;
            font-size: 21px;
        }

        .dashboard-karyawan .welcome p {
            max-width: 100%;
            font-size: 11px;
        }

        .dashboard-karyawan .summary-cards {
            gap: 11px;
        }

        .dashboard-karyawan .summary-card {
            padding: 16px;
        }

        .dashboard-karyawan .summary-icon {
            width: 37px;
            height: 37px;
        }

        .dashboard-karyawan .summary-number {
            font-size: 25px;
        }

        .dashboard-karyawan .summary-card h3 {
            font-size: 11px;
        }

        .dashboard-karyawan .summary-card p {
            font-size: 9px;
        }

        .dashboard-karyawan .content-section {
            padding: 18px 14px;
        }

        .dashboard-karyawan .section-heading h2 {
            font-size: 14px;
        }

        .dashboard-karyawan .section-heading p {
            font-size: 10px;
        }

        .dashboard-karyawan .quick-menu a {
            padding: 14px;
        }
    }

    @media (max-width: 360px) {
        .dashboard-karyawan .summary-cards {
            grid-template-columns: 1fr;
        }

        .dashboard-karyawan .summary-card {
            padding: 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .dashboard-karyawan *,
        .dashboard-karyawan *::before,
        .dashboard-karyawan *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>

<div class="dashboard-karyawan">

    {{-- WELCOME BANNER --}}
    <section class="welcome">
        <div class="welcome-content">
            <span class="welcome-label">
                <span class="material-symbols-rounded">workspace_premium</span>
                RUANG KERJA JAITIN
            </span>

            <h2>
                Selamat datang, {{ Auth::user()->nama ?? 'Karyawan' }}!
            </h2>

            <p>
                Selamat bekerja! Kelola ukuran pelanggan, pantau riwayat revisi,
                dan perbarui status pengerjaan jahitan melalui dashboard ini.
                Pastikan setiap pesanan ditangani dengan baik agar pelanggan
                mendapatkan hasil jahitan terbaik.
            </p>
        </div>

        <div class="welcome-illustration">
            <span class="material-symbols-rounded">design_services</span>
        </div>

        <span class="material-symbols-rounded welcome-decoration">auto_awesome</span>
    </section>

    {{-- RINGKASAN DATA --}}
    <div class="section-heading summary-heading">
        <div class="section-heading-main">
            <div class="section-heading-icon">
                <span class="material-symbols-rounded">analytics</span>
            </div>
            <div>
                <h2>Ringkasan Aktivitas</h2>
                <p>Gambaran umum aktivitas pesanan dan revisi.</p>
            </div>
        </div>

        <span class="section-tag">
            <span class="material-symbols-rounded" style="font-size:14px;">monitoring</span>
            Statistik
        </span>
    </div>

    <section class="summary-cards">

        <article class="summary-card">
            <div class="summary-card-top">
                <div class="summary-icon">
                    <span class="material-symbols-rounded">receipt_long</span>
                </div>
                <div class="summary-number">{{ $totalPesanan ?? 0 }}</div>
            </div>
            <h3>Total Pesanan</h3>
            <p>Jumlah seluruh pesanan yang tercatat dalam sistem.</p>
        </article>

        <article class="summary-card">
            <div class="summary-card-top">
                <div class="summary-icon">
                    <span class="material-symbols-rounded">apparel</span>
                </div>
                <div class="summary-number">{{ $pesananDiproses ?? 0 }}</div>
            </div>
            <h3>Sedang Dikerjakan</h3>
            <p>Pesanan yang masih berada dalam proses pengerjaan.</p>
        </article>

        <article class="summary-card">
            <div class="summary-card-top">
                <div class="summary-icon">
                    <span class="material-symbols-rounded">task_alt</span>
                </div>
                <div class="summary-number">{{ $pesananSelesai ?? 0 }}</div>
            </div>
            <h3>Pesanan Selesai</h3>
            <p>Pesanan yang sudah selesai dikerjakan.</p>
        </article>

        <article class="summary-card">
            <div class="summary-card-top">
                <div class="summary-icon">
                    <span class="material-symbols-rounded">history</span>
                </div>
                <div class="summary-number">{{ $totalRevisi ?? 0 }}</div>
            </div>
            <h3>Riwayat Revisi</h3>
            <p>Jumlah data revisi yang tercatat di sistem.</p>
        </article>

    </section>

    {{-- MENU KARYAWAN --}}
    <section class="content-section">
        <div class="section-heading">
            <div class="section-heading-main">
                <div class="section-heading-icon">
                    <span class="material-symbols-rounded">grid_view</span>
                </div>
                <div>
                    <h2>Akses Menu Karyawan</h2>
                    <p>Pilih menu untuk melanjutkan pekerjaan Anda.</p>
                </div>
            </div>

            <span class="section-tag">Menu Utama</span>
        </div>

        <div class="quick-menu">

            <a href="{{ route('karyawan.ukuran.index') }}">
                <div class="quick-icon">
                    <span class="material-symbols-rounded">straighten</span>
                </div>
                <div class="quick-text">
                    <strong>Ukuran Pelanggan</strong>
                    <span>Lihat dan kelola data ukuran pelanggan.</span>
                </div>
                <span class="material-symbols-rounded quick-arrow">chevron_right</span>
            </a>

            <a href="{{ route('karyawan.revisi.index') }}">
                <div class="quick-icon">
                    <span class="material-symbols-rounded">history</span>
                </div>
                <div class="quick-text">
                    <strong>Riwayat Revisi</strong>
                    <span>Pantau catatan revisi pesanan jahitan.</span>
                </div>
                <span class="material-symbols-rounded quick-arrow">chevron_right</span>
            </a>

            <a href="{{ route('karyawan.pengerjaan.index') }}">
                <div class="quick-icon">
                    <span class="material-symbols-rounded">content_cut</span>
                </div>
                <div class="quick-text">
                    <strong>Status Pengerjaan</strong>
                    <span>Periksa status dan estimasi penyelesaian.</span>
                </div>
                <span class="material-symbols-rounded quick-arrow">chevron_right</span>
            </a>

        </div>
    </section>

    {{-- PESANAN TERBARU --}}
    <section class="content-section">
        <div class="section-heading">
            <div class="section-heading-main">
                <div class="section-heading-icon">
                    <span class="material-symbols-rounded">inventory_2</span>
                </div>
                <div>
                    <h2>Pesanan Terbaru</h2>
                    <p>Ringkasan pesanan yang tercatat di sistem JAITIN.</p>
                </div>
            </div>

            <span class="section-tag">
                <span class="material-symbols-rounded" style="font-size:14px;">list_alt</span>
                {{ isset($pesananTerbaru) ? $pesananTerbaru->count() : 0 }} Data
            </span>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pelanggan</th>
                        <th>Jenis Pakaian</th>
                        <th>Jumlah</th>
                        <th>Status Pengerjaan</th>
                        <th>Estimasi Selesai</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse(($pesananTerbaru ?? []) as $item)
                        @php
                            $status = $item->status_pengerjaan ?? $item->status ?? '-';

                            $statusClass = match(strtolower(trim($status))) {
                                'selesai', 'diambil' => 'status-selesai',
                                'sedang dikerjakan', 'proses', 'diproses' => 'status-proses',
                                'menunggu' => 'status-menunggu',
                                default => '',
                            };

                            $namaPelanggan = $item->user->nama ?? '-';

                            $inisial = $namaPelanggan !== '-'
                                ? mb_strtoupper(mb_substr($namaPelanggan, 0, 1))
                                : '?';
                        @endphp

                        <tr>
                            <td>
                                <span class="table-number">{{ $loop->iteration }}</span>
                            </td>

                            <td>
                                <div class="customer-cell">
                                    <span class="customer-avatar">{{ $inisial }}</span>
                                    <span class="customer-name">{{ $namaPelanggan }}</span>
                                </div>
                            </td>

                            <td>
                                <span class="clothing-name">
                                    {{ $item->jenis_pakaian ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="quantity">
                                    {{ $item->jumlah ?? 0 }} pcs
                                </span>
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ $status }}
                                </span>
                            </td>

                            <td>
                                <span class="estimate">
                                    <span class="material-symbols-rounded">calendar_month</span>

                                    @if(!empty($item->estimasi_selesai))
                                        {{ $item->estimasi_selesai instanceof \Carbon\Carbon
                                            ? $item->estimasi_selesai->format('d M Y')
                                            : $item->estimasi_selesai }}
                                    @else
                                        Belum ditentukan
                                    @endif
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                <span class="material-symbols-rounded">inventory_2</span>
                                <strong>Belum Ada Pesanan</strong>
                                <span>Pesanan pelanggan yang masuk akan ditampilkan di sini.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

@endsection