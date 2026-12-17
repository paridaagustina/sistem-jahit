
@extends('layouts.admin')

@section('title', 'Status Pengerjaan - JAITIN')
@section('page-title', 'Status Pengerjaan')
@section('page-description', 'Pantau perkembangan pesanan pelanggan dan status pengerjaan pakaian JAITIN.')

@section('styles')
<style>
    :root {
        --status-primary: #b8898d;
        --status-dark: #96696e;
        --status-pink: #f5e7e7;
        --status-cream: #fffaf6;
        --status-text: #493936;
        --status-muted: #927f7b;
        --status-border: #eee3de;
        --status-shadow: 0 10px 30px rgba(103,72,65,.055);
    }

    .status-page {
        width: 100%;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 23px;
        color: var(--status-text);
    }

    .status-page *,
    .status-page *::before,
    .status-page *::after {
        box-sizing: border-box;
    }

    /* ANIMASI */

    @keyframes statusFadeUp {
        from { opacity: 0; transform: translateY(22px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes statusFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes statusFloat {
        0%, 100% { transform: translateY(0) rotate(-8deg); }
        50% { transform: translateY(-10px) rotate(-5deg); }
    }

    @keyframes statusPulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(255,255,255,.12); }
        50% { box-shadow: 0 0 0 12px rgba(255,255,255,0); }
    }

    .animate-entry {
        animation: statusFadeUp .65s ease both;
    }

    .status-page .summary-card:nth-child(1) {
        animation: statusFadeUp .55s ease .08s both;
    }

    .status-page .summary-card:nth-child(2) {
        animation: statusFadeUp .55s ease .16s both;
    }

    .status-page .summary-card:nth-child(3) {
        animation: statusFadeUp .55s ease .24s both;
    }

    .status-page .summary-card:nth-child(4) {
        animation: statusFadeUp .55s ease .32s both;
    }

    .status-page .table-box {
        animation: statusFadeUp .65s ease .38s both;
    }

    /* BANNER */

    .status-banner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 205px;
        padding: 31px 34px;
        overflow: hidden;
        isolation: isolate;
        border-radius: 22px;
        background: linear-gradient(120deg, #a9777e 0%, #bd8c91 52%, #d6aaa1 100%);
        color: #fff;
        box-shadow: 0 13px 30px rgba(153,103,109,.17);
    }

    .status-banner::before,
    .status-banner::after {
        content: "";
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255,255,255,.17);
        border-radius: 50%;
        pointer-events: none;
    }

    .status-banner::before {
        width: 290px;
        height: 290px;
        top: -190px;
        right: 125px;
    }

    .status-banner::after {
        width: 230px;
        height: 230px;
        right: -60px;
        bottom: -155px;
    }

    .banner-decoration {
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
        pointer-events: none;
    }

    .banner-decoration.one {
        width: 150px;
        height: 150px;
        top: -75px;
        right: 38%;
    }

    .banner-decoration.two {
        width: 90px;
        height: 90px;
        bottom: -40px;
        left: 43%;
    }

    .banner-content {
        position: relative;
        z-index: 2;
        max-width: 650px;
    }

    .banner-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 13px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.26);
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.3px;
        text-transform: uppercase;
    }

    .banner-content h2 {
        margin: 0 0 10px;
        color: #fff;
        font-size: clamp(23px, 3vw, 31px);
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -.7px;
    }

    .banner-content p {
        max-width: 540px;
        margin: 0;
        color: rgba(255,255,255,.88);
        font-size: 12px;
        line-height: 1.9;
    }

    .banner-info {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 20px;
    }

    .banner-info-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 11px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 9px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: 10px;
        font-weight: 650;
    }

    .banner-illustration {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 116px;
        height: 116px;
        margin-right: 24px;
        border: 1px solid rgba(255,255,255,.28);
        border-radius: 32px;
        background: rgba(255,255,255,.14);
        animation: statusFloat 4s ease-in-out infinite;
    }

    .banner-illustration i {
        color: #fff;
        font-size: 49px;
    }

    .banner-illustration::after {
        content: "";
        position: absolute;
        inset: -9px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 39px;
        animation: statusPulse 3s ease-in-out infinite;
    }

    /* ALERT */

    .status-page .alert {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        padding: 14px 17px;
        border: 1px solid #d5e8d4;
        border-radius: 13px;
        background: #edf6ed;
        color: #426b47;
        font-size: 12px;
        font-weight: 650;
        line-height: 1.7;
        animation: statusFadeUp .45s ease both;
    }

    /* STATISTIK */

    .summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0,1fr));
        gap: 15px;
        width: 100%;
    }

    .summary-card {
        position: relative;
        overflow: hidden;
        min-width: 0;
        padding: 20px;
        border: 1px solid var(--status-border);
        border-radius: 18px;
        background: var(--status-cream);
        box-shadow: var(--status-shadow);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .summary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 32px rgba(103,72,65,.10);
    }

    .summary-card::after {
        content: "";
        position: absolute;
        top: -30px;
        right: -25px;
        width: 105px;
        height: 105px;
        border-radius: 50%;
        background: var(--accent-soft);
        opacity: .72;
        transition: transform .35s ease;
    }

    .summary-card:hover::after {
        transform: scale(1.2);
    }

    .summary-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .summary-title {
        color: var(--status-muted);
        font-size: 11px;
        font-weight: 750;
        line-height: 1.5;
    }

    .summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 43px;
        height: 43px;
        border-radius: 14px;
        background: var(--accent-soft);
        color: var(--accent);
        font-size: 18px;
        transition: transform .25s ease;
    }

    .summary-card:hover .summary-icon {
        transform: rotate(-8deg) scale(1.08);
    }

    .summary-number {
        position: relative;
        z-index: 1;
        margin-top: 15px;
        color: var(--status-text);
        font-size: 30px;
        font-weight: 850;
        letter-spacing: -1px;
        line-height: 1.2;
    }

    .summary-note {
        position: relative;
        z-index: 1;
        margin-top: 7px;
        color: var(--status-muted);
        font-size: 10px;
    }

    .accent-pink { --accent: #98656c; --accent-soft: #f3e3e2; }
    .accent-amber { --accent: #946b36; --accent-soft: #fbefd9; }
    .accent-purple { --accent: #80658e; --accent-soft: #eee5f3; }
    .accent-green { --accent: #477653; --accent-soft: #e4f2e6; }

    /* TABEL */

    .table-box {
        width: 100%;
        min-width: 0;
        margin-bottom: 20px;
        padding: 23px;
        overflow: hidden;
        border: 1px solid var(--status-border);
        border-radius: 20px;
        background: var(--status-cream);
        box-shadow: var(--status-shadow);
    }

    .table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }

    .table-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .table-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        border-radius: 14px;
        background: var(--status-pink);
        color: var(--status-dark);
        font-size: 17px;
    }

    .table-heading h2 {
        margin: 0;
        color: var(--status-text);
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -.3px;
    }

    .table-heading p {
        margin: 5px 0 0;
        color: var(--status-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .table-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        padding: 9px 12px;
        border: 1px solid #ead5d6;
        border-radius: 30px;
        background: #f8ebeb;
        color: #8d5f65;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* FILTER */

    .filter-panel {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 18px;
        padding: 17px;
        border: 1px solid var(--status-border);
        border-radius: 15px;
        background: #fffdfb;
    }

    .filter-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--status-text);
        font-size: 12px;
        font-weight: 800;
    }

    .filter-heading i {
        color: var(--status-dark);
        font-size: 14px;
    }

    .filter-controls {
        display: grid;
        grid-template-columns: minmax(220px, 1.5fr) repeat(3, minmax(145px, 1fr)) auto;
        gap: 11px;
        align-items: end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .filter-group label {
        color: #806b65;
        font-size: 10px;
        font-weight: 750;
    }

    .filter-input,
    .filter-select {
        width: 100%;
        height: 42px;
        padding: 0 12px;
        outline: none;
        border: 1px solid #eaded8;
        border-radius: 10px;
        background: #fff;
        color: var(--status-text);
        font-family: inherit;
        font-size: 11px;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .filter-input:focus,
    .filter-select:focus {
        border-color: var(--status-primary);
        box-shadow: 0 0 0 3px rgba(184,137,141,.12);
    }

    .filter-input::placeholder {
        color: #b3a29d;
    }

    .filter-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 42px;
        padding: 0 14px;
        border: 1px solid #e5d2d0;
        border-radius: 10px;
        background: #f7eaea;
        color: #8e6268;
        font-family: inherit;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
        white-space: nowrap;
        transition: all .2s ease;
    }

    .filter-reset:hover {
        background: #eedbdc;
        transform: translateY(-2px);
    }

    .filter-result {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        color: var(--status-muted);
        font-size: 10px;
    }

    .filter-result strong {
        color: var(--status-dark);
    }

    .filter-empty {
        display: none;
        padding: 35px 20px;
        text-align: center;
        color: var(--status-muted);
    }

    .filter-empty i {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        margin: 0 auto 12px;
        border-radius: 15px;
        background: var(--status-pink);
        color: var(--status-dark);
        font-size: 20px;
    }

    .filter-empty strong {
        display: block;
        color: var(--status-text);
        font-size: 12px;
    }

    .filter-empty p {
        margin: 6px 0 0;
        font-size: 10px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        border: 1px solid var(--status-border);
        border-radius: 13px;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: #c9a5a5 #f7eeea;
    }

    .table-wrapper::-webkit-scrollbar { height: 7px; }
    .table-wrapper::-webkit-scrollbar-track { background: #f7eeea; }
    .table-wrapper::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background: #c9a5a5;
    }

    .status-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .status-table thead th {
        padding: 14px 15px;
        border-bottom: 1px solid var(--status-border);
        background: #f8efea;
        color: #806761;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .55px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .status-table tbody td {
        padding: 15px;
        border-bottom: 1px solid #f1e8e3;
        color: #705b55;
        font-size: 11px;
        line-height: 1.7;
        vertical-align: middle;
    }

    .status-table tbody tr {
        transition: background .2s ease, transform .2s ease;
        animation: statusFadeIn .45s ease both;
    }

    .status-table tbody tr:hover {
        background: #fff4ef;
    }

    .status-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .status-table tbody tr:nth-child(1) { animation-delay: .05s; }
    .status-table tbody tr:nth-child(2) { animation-delay: .10s; }
    .status-table tbody tr:nth-child(3) { animation-delay: .15s; }
    .status-table tbody tr:nth-child(4) { animation-delay: .20s; }
    .status-table tbody tr:nth-child(5) { animation-delay: .25s; }

    .number-cell {
        color: #b1948e !important;
        font-weight: 800;
    }

    .order-number {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border: 1px solid #eadcda;
        border-radius: 8px;
        background: #fff;
        color: #8c6768;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .customer-name {
        color: var(--status-text);
        font-size: 11px;
        font-weight: 750;
    }

    .secondary {
        margin-top: 3px;
        color: #aa9690;
        font-size: 10px;
    }

    /* STATUS BADGE */

    .status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status::before {
        content: "";
        width: 6px;
        height: 6px;
        flex-shrink: 0;
        border-radius: 50%;
        background: currentColor;
    }

    .status-menunggu { background: #fbefd9; color: #98713e; }
    .status-proses { background: #f1e2e7; color: #936070; }
    .status-selesai { background: #e6f2e5; color: #547a56; }
    .status-diambil { background: #e6edf5; color: #597594; }
    .status-lain { background: #eee8f5; color: #78638e; }

    /* TANGGAL */

    .date-main {
        color: #705b55;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .date-time {
        margin-top: 3px;
        color: var(--status-muted);
        font-size: 10px;
        white-space: nowrap;
    }

    /* DATA KOSONG */

    .empty {
        padding: 55px 20px !important;
        color: var(--status-muted);
        text-align: center;
    }

    .empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        margin: 0 auto 15px;
        border-radius: 21px;
        background: var(--status-pink);
        color: var(--status-dark);
        font-size: 26px;
    }

    .empty strong {
        display: block;
        color: var(--status-text);
        font-size: 13px;
    }

    .empty p {
        margin: 7px 0 0;
        color: var(--status-muted);
        font-size: 11px;
    }

    /* PAGINATION */

    .pagination {
        padding-top: 20px;
        overflow-x: auto;
    }

    .pagination nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .pagination nav div p {
        color: var(--status-muted);
        font-size: 11px;
    }

    .pagination nav a,
    .pagination nav span[aria-current="page"] span {
        display: inline-block;
        margin: 2px;
        padding: 8px 12px;
        border: 1px solid var(--status-border);
        border-radius: 9px;
        background: #fffdfa;
        color: var(--status-dark);
        font-size: 11px;
        text-decoration: none;
        transition: .2s ease;
    }

    .pagination nav a:hover {
        border-color: var(--status-primary);
        background: var(--status-pink);
    }

    .pagination nav span[aria-current="page"] span {
        border-color: var(--status-primary);
        background: var(--status-primary);
        color: #fff;
    }

    /* RESPONSIVE */

    @media (max-width: 1200px) {
        .summary {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .filter-controls {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .filter-reset {
            width: 100%;
        }
    }

    @media (max-width: 800px) {
        .status-banner {
            min-height: 190px;
            padding: 25px;
        }

        .banner-illustration {
            width: 90px;
            height: 90px;
            margin-right: 10px;
            border-radius: 25px;
        }

        .banner-illustration i {
            font-size: 38px;
        }
    }

    @media (max-width: 600px) {
        .status-page {
            gap: 17px;
        }

        .status-banner {
            align-items: flex-start;
            min-height: 0;
            padding: 23px 20px;
            border-radius: 18px;
        }

        .banner-content {
            padding-right: 25px;
        }

        .banner-content h2 {
            font-size: 23px;
        }

        .banner-content p {
            font-size: 11px;
        }

        .banner-illustration {
            position: absolute;
            top: 19px;
            right: 13px;
            width: 55px;
            height: 55px;
            margin: 0;
            border-radius: 16px;
            opacity: .65;
        }

        .banner-illustration i {
            font-size: 23px;
        }

        .banner-illustration::after {
            display: none;
        }

        .banner-info {
            gap: 7px;
            margin-top: 15px;
        }

        .banner-info-item {
            padding: 7px 9px;
            font-size: 9px;
        }

        .summary {
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 10px;
        }

        .summary-card {
            padding: 14px;
            border-radius: 15px;
        }

        .summary-title { font-size: 10px; }

        .summary-icon {
            width: 35px;
            height: 35px;
            border-radius: 11px;
            font-size: 15px;
        }

        .summary-number {
            margin-top: 12px;
            font-size: 25px;
        }

        .summary-note {
            font-size: 9px;
            line-height: 1.5;
        }

        .table-box {
            padding: 15px;
            border-radius: 16px;
        }

        .table-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 15px;
        }

        .table-heading-icon {
            width: 39px;
            height: 39px;
            font-size: 15px;
        }

        .table-heading h2 { font-size: 14px; }
        .table-heading p { font-size: 10px; }

        .table-tag { padding: 8px 10px; }

        .filter-panel {
            padding: 13px;
        }

        .filter-controls {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .filter-input,
        .filter-select,
        .filter-reset {
            height: 41px;
        }
    }

    @media (max-width: 360px) {
        .status-banner {
            padding: 19px 16px;
        }

        .banner-content h2 { font-size: 20px; }

        .summary { gap: 8px; }

        .summary-card { padding: 11px; }

        .summary-number { font-size: 22px; }

        .table-box { padding: 12px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .status-page *,
        .status-page *::before,
        .status-page *::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endsection

@section('content')
<div class="status-page">

    {{-- BANNER HEADER --}}
    <section class="status-banner animate-entry">
        <div class="banner-decoration one"></div>
        <div class="banner-decoration two"></div>

        <div class="banner-content">
            <div class="banner-label">
                <i class="fa-solid fa-scissors"></i>
                JAITIN MANAGEMENT SYSTEM
            </div>

            <h2>Status Pengerjaan</h2>

            <p>
                Pantau setiap perkembangan pesanan pelanggan JAITIN.
                Lihat riwayat perubahan status, karyawan yang bertugas,
                hingga waktu pembaruan pengerjaan dalam satu halaman.
            </p>

            <div class="banner-info">
                <div class="banner-info-item">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    Riwayat Pengerjaan
                </div>

                <div class="banner-info-item">
                    <i class="fa-solid fa-list-check"></i>
                    Monitoring Pesanan
                </div>
            </div>
        </div>

        <div class="banner-illustration" aria-hidden="true">
            <i class="fa-solid fa-clipboard-check"></i>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- STATISTIK --}}
    <section class="summary">

        <div class="summary-card accent-pink">
            <div class="summary-top">
                <div class="summary-title">Total Pesanan Tercatat</div>
                <div class="summary-icon">
                    <i class="fa-solid fa-receipt"></i>
                </div>
            </div>
            <div class="summary-number">
                {{ number_format($totalPesanan, 0, ',', '.') }}
            </div>
            <div class="summary-note">Pesanan dengan riwayat status</div>
        </div>

        <div class="summary-card accent-amber">
            <div class="summary-top">
                <div class="summary-title">Menunggu</div>
                <div class="summary-icon">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
            <div class="summary-number">
                {{ number_format($totalMenunggu, 0, ',', '.') }}
            </div>
            <div class="summary-note">Menunggu proses pengerjaan</div>
        </div>

        <div class="summary-card accent-purple">
            <div class="summary-top">
                <div class="summary-title">Dalam Proses</div>
                <div class="summary-icon">
                    <i class="fa-solid fa-person-digging"></i>
                </div>
            </div>
            <div class="summary-number">
                {{ number_format($totalProses, 0, ',', '.') }}
            </div>
            <div class="summary-note">Pesanan sedang dikerjakan</div>
        </div>

        <div class="summary-card accent-green">
            <div class="summary-top">
                <div class="summary-title">Selesai</div>
                <div class="summary-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
            <div class="summary-number">
                {{ number_format($totalSelesai, 0, ',', '.') }}
            </div>
            <div class="summary-note">Selesai atau siap diambil</div>
        </div>

    </section>

    {{-- TABEL RIWAYAT STATUS --}}
    <section class="table-box">

        <div class="table-header">
            <div class="table-heading">
                <div class="table-heading-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>

                <div>
                    <h2>Riwayat Status Pengerjaan</h2>
                    <p>Daftar pembaruan status pesanan yang tercatat di sistem.</p>
                </div>
            </div>

            <div class="table-tag">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Riwayat terbaru
            </div>
        </div>

        {{-- FILTER PENCARIAN --}}
        <div class="filter-panel">

            <div class="filter-heading">
                <i class="fa-solid fa-filter"></i>
                Filter Riwayat Pengerjaan
            </div>

            <div class="filter-controls">

                <div class="filter-group">
                    <label for="statusSearch">Cari Pesanan</label>
                    <input
                        type="search"
                        id="statusSearch"
                        class="filter-input"
                        placeholder="Cari ID, pelanggan, pakaian, karyawan..."
                        autocomplete="off"
                    >
                </div>

                <div class="filter-group">
                    <label for="statusFilter">Status Pengerjaan</label>
                    <select id="statusFilter" class="filter-select">
                        <option value="">Semua Status</option>
                        <option value="status-menunggu">Menunggu</option>
                        <option value="status-proses">Dalam Proses</option>
                        <option value="status-selesai">Selesai</option>
                        <option value="status-diambil">Diambil</option>
                        <option value="status-lain">Lainnya</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="statusDateFrom">Dari Tanggal</label>
                    <input
                        type="date"
                        id="statusDateFrom"
                        class="filter-input"
                    >
                </div>

                <div class="filter-group">
                    <label for="statusDateTo">Sampai Tanggal</label>
                    <input
                        type="date"
                        id="statusDateTo"
                        class="filter-input"
                    >
                </div>

                <button type="button" class="filter-reset" id="resetStatusFilter">
                    <i class="fa-solid fa-rotate-left"></i>
                    Reset Filter
                </button>

            </div>

            <div class="filter-result">
                <span>
                    Menampilkan <strong id="statusVisibleCount">0</strong>
                    dari <strong id="statusTotalCount">0</strong> riwayat pada halaman ini
                </span>
                <span id="statusFilterInfo">Semua data ditampilkan</span>
            </div>

        </div>

        <div class="table-wrapper">
            <table class="status-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Jenis Pakaian</th>
                        <th>Karyawan</th>
                        <th>Status Pengerjaan</th>
                        <th>Keterangan</th>
                        <th>Tanggal Pembaruan</th>
                    </tr>
                </thead>

                <tbody id="statusTableBody">

                    @forelse ($statusPengerjaan as $item)

                        @php
                            $pesanan = $item->pesanan;
                            $status = strtolower(trim($item->status ?? ''));

                            if (
                                str_contains($status, 'siap diambil') ||
                                str_contains($status, 'sudah diambil') ||
                                $status === 'diambil'
                            ) {
                                $statusClass = 'status-diambil';
                            } elseif (str_contains($status, 'selesai')) {
                                $statusClass = 'status-selesai';
                            } elseif (
                                str_contains($status, 'proses') ||
                                str_contains($status, 'dikerjakan')
                            ) {
                                $statusClass = 'status-proses';
                            } elseif (str_contains($status, 'menunggu')) {
                                $statusClass = 'status-menunggu';
                            } else {
                                $statusClass = 'status-lain';
                            }

                            $tanggalFilter = $item->tanggal_status
                                ? \Illuminate\Support\Carbon::parse($item->tanggal_status)->format('Y-m-d')
                                : '';
                        @endphp

                        <tr
                            class="status-row"
                            data-status="{{ $statusClass }}"
                            data-date="{{ $tanggalFilter }}"
                        >

                            <td class="number-cell">
                                {{ method_exists($statusPengerjaan, 'firstItem')
                                    ? $statusPengerjaan->firstItem() + $loop->index
                                    : $loop->iteration }}
                            </td>

                            <td>
                                <span class="order-number">
                                    #{{ $item->id_pesanan }}
                                </span>
                            </td>

                            <td>
                                <div class="customer-name">
                                    {{ $pesanan?->user?->nama
                                        ?? $pesanan?->user?->name
                                        ?? 'Pelanggan tidak ditemukan' }}
                                </div>
                            </td>

                            <td>
                                <div class="customer-name" style="font-weight:600;">
                                    {{ $pesanan?->jenis_pakaian ?? '-' }}
                                </div>

                                @if ($pesanan?->model_pakaian)
                                    <div class="secondary">
                                        {{ $pesanan->model_pakaian }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                {{ $pesanan?->karyawan?->nama
                                    ?? $pesanan?->karyawan?->name
                                    ?? 'Belum ditentukan' }}
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ $item->status ?? 'Belum ada status' }}
                                </span>
                            </td>

                            <td>
                                {{ $item->keterangan ?: '-' }}
                            </td>

                            <td>
                                @if ($item->tanggal_status)
                                    <div class="date-main">
                                        {{ \Illuminate\Support\Carbon::parse($item->tanggal_status)->translatedFormat('d M Y') }}
                                    </div>

                                    <div class="date-time">
                                        <i class="fa-regular fa-clock"></i>
                                        {{ \Illuminate\Support\Carbon::parse($item->tanggal_status)->format('H:i') }}
                                        WIB
                                    </div>
                                @else
                                    -
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty">
                                <div class="empty-icon">
                                    <i class="fa-solid fa-box-open"></i>
                                </div>

                                <strong>Belum ada riwayat status pengerjaan</strong>

                                <p>
                                    Data akan tampil setelah status pengerjaan pesanan tercatat.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PESAN JIKA FILTER TIDAK MENEMUKAN DATA --}}
        <div class="filter-empty" id="statusFilterEmpty">
            <i class="fa-solid fa-magnifying-glass"></i>
            <strong>Data tidak ditemukan</strong>
            <p>Coba ubah kata kunci atau sesuaikan filter yang digunakan.</p>
        </div>

        {{-- PAGINATION --}}
        @if (method_exists($statusPengerjaan, 'links'))
            <div class="pagination">
                {{ $statusPengerjaan->links() }}
            </div>
        @endif

    </section>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('statusSearch');
    const statusFilter = document.getElementById('statusFilter');
    const dateFrom = document.getElementById('statusDateFrom');
    const dateTo = document.getElementById('statusDateTo');
    const resetButton = document.getElementById('resetStatusFilter');

    const rows = Array.from(document.querySelectorAll('.status-row'));
    const tableWrapper = document.querySelector('.table-wrapper');
    const emptyMessage = document.getElementById('statusFilterEmpty');

    const visibleCount = document.getElementById('statusVisibleCount');
    const totalCount = document.getElementById('statusTotalCount');
    const filterInfo = document.getElementById('statusFilterInfo');

    if (!searchInput || !statusFilter || !dateFrom || !dateTo) {
        return;
    }

    totalCount.textContent = rows.length;

    function filterStatusRows() {
        const keyword = searchInput.value.trim().toLocaleLowerCase('id-ID');
        const selectedStatus = statusFilter.value;
        const fromDate = dateFrom.value;
        const toDate = dateTo.value;

        let visible = 0;

        rows.forEach(function (row) {
            const rowText = row.textContent.toLocaleLowerCase('id-ID');
            const rowStatus = row.dataset.status || '';
            const rowDate = row.dataset.date || '';

            const matchesKeyword = !keyword || rowText.includes(keyword);

            const matchesStatus =
                !selectedStatus || rowStatus === selectedStatus;

            let matchesDate = true;

            if (fromDate || toDate) {
                if (!rowDate) {
                    matchesDate = false;
                } else {
                    if (fromDate && rowDate < fromDate) {
                        matchesDate = false;
                    }

                    if (toDate && rowDate > toDate) {
                        matchesDate = false;
                    }
                }
            }

            const isVisible =
                matchesKeyword && matchesStatus && matchesDate;

            row.style.display = isVisible ? '' : 'none';

            if (isVisible) {
                visible++;
            }
        });

        visibleCount.textContent = visible;

        if (emptyMessage) {
            emptyMessage.style.display =
                rows.length > 0 && visible === 0 ? 'block' : 'none';
        }

        if (tableWrapper) {
            tableWrapper.style.display =
                rows.length > 0 && visible === 0 ? 'none' : '';
        }

        const activeFilters = [];

        if (keyword) activeFilters.push('Pencarian');
        if (selectedStatus) activeFilters.push('Status');
        if (fromDate || toDate) activeFilters.push('Tanggal');

        filterInfo.textContent = activeFilters.length
            ? 'Filter aktif: ' + activeFilters.join(', ')
            : 'Semua data ditampilkan';
    }

    searchInput.addEventListener('input', filterStatusRows);
    statusFilter.addEventListener('change', filterStatusRows);
    dateFrom.addEventListener('change', filterStatusRows);
    dateTo.addEventListener('change', filterStatusRows);

    resetButton.addEventListener('click', function () {
        searchInput.value = '';
        statusFilter.value = '';
        dateFrom.value = '';
        dateTo.value = '';

        filterStatusRows();
    });

    // Mencegah tanggal awal lebih besar dari tanggal akhir.
    dateFrom.addEventListener('change', function () {
        dateTo.min = dateFrom.value || '';
    });

    dateTo.addEventListener('change', function () {
        dateFrom.max = dateTo.value || '';
    });

    filterStatusRows();
});
</script>
@endsection
