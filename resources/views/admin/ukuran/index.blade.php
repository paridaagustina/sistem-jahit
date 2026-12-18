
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

    .size-page,
    .size-page *,
    .size-page *::before,
    .size-page *::after {
        box-sizing: border-box;
    }

    .size-page {
        display: flex;
        flex-direction: column;
        gap: 30px;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        padding-top: 35px;
        padding-bottom: 35px;
        color: var(--size-text);
        animation: sizePageEnter .65s ease both;
    }

    @keyframes sizePageEnter {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* =========================
       BANNER
    ========================= */

    .size-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        min-height: 195px;
        padding: 34px 38px;
        border-radius: 22px;
        background: linear-gradient(
            115deg,
            #a9747b 0%,
            #b8898d 52%,
            #d6a9a4 100%
        );
        color: #fffaf5;
        box-shadow: 0 15px 35px rgba(153,103,109,.17);
        isolation: isolate;
    }

    .size-hero::before,
    .size-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 50%;
        pointer-events: none;
        animation: sizeCircleFloat 8s ease-in-out infinite;
    }

    .size-hero::before {
        width: 270px;
        height: 270px;
        right: 100px;
        top: -185px;
    }

    .size-hero::after {
        width: 200px;
        height: 200px;
        right: -45px;
        bottom: -130px;
        animation-delay: -3s;
    }

    @keyframes sizeCircleFloat {
        0%, 100% { transform: translateY(0) rotate(0); }
        50% { transform: translateY(12px) rotate(8deg); }
    }

    .hero-content {
        position: relative;
        z-index: 1;
        min-width: 0;
        max-width: 650px;
        animation: sizeTextEnter .75s ease both;
    }

    @keyframes sizeTextEnter {
        from { opacity: 0; transform: translateX(-15px); }
        to { opacity: 1; transform: translateX(0); }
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
        color: #fffaf5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .hero-content h2 {
        margin: 0 0 9px;
        color: #fffaf5;
        font-family: inherit;
        font-size: clamp(1.6rem, 3vw, 2.15rem);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.3;
    }

    .hero-content p {
        max-width: 530px;
        margin: 0;
        color: rgba(255,250,245,.91);
        font-family: inherit;
        font-size: .9rem;
        line-height: 1.9;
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
        animation: sizeDecorationFloat 4s ease-in-out infinite;
    }

    .hero-decoration i {
        color: #fffaf5;
        font-size: 39px;
        transform: rotate(7deg);
    }

    @keyframes sizeDecorationFloat {
        0%, 100% { transform: translateY(0) rotate(-7deg); }
        50% { transform: translateY(-8px) rotate(-3deg); }
    }

    /* =========================
       ALERT
    ========================= */

    .size-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 17px 20px;
        border-radius: 16px;
        font-size: 12px;
        line-height: 1.7;
        box-shadow: 0 5px 16px rgba(103,72,65,.035);
        animation: sizeAlertEnter .4s ease both;
    }

    @keyframes sizeAlertEnter {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .size-alert > i {
        margin-top: 2px;
        flex-shrink: 0;
        font-size: 16px;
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

    /* =========================
       STATISTIK
    ========================= */

    .size-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 20px;
        width: 100%;
        min-width: 0;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
        min-height: 120px;
        padding: 23px;
        border: 1px solid var(--size-border);
        border-radius: 20px;
        background: linear-gradient(145deg,#fffdfb,#fff8f4);
        box-shadow: var(--size-shadow);
        animation: sizeStatEnter .65s ease both;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .stat-card:nth-child(1) { animation-delay: .08s; }
    .stat-card:nth-child(2) { animation-delay: .15s; }
    .stat-card:nth-child(3) { animation-delay: .22s; }

    @keyframes sizeStatEnter {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .stat-card::after {
        content: "";
        position: absolute;
        width: 95px;
        height: 95px;
        right: -42px;
        bottom: -53px;
        border-radius: 50%;
        background: rgba(184,137,141,.07);
        pointer-events: none;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #d9b8b2;
        box-shadow: 0 15px 32px rgba(103,72,65,.10);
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
        background: #f5e7e7;
        color: #96696e;
        font-size: 19px;
        transition: transform .25s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.08) rotate(-5deg);
    }

    .stat-icon.green {
        background: #e6f1e5;
        color: #5c805e;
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
        margin-bottom: 8px;
        color: var(--size-muted);
        font-size: 12px;
        font-weight: 650;
        line-height: 1.5;
    }

    .stat-info strong {
        display: block;
        color: var(--size-text);
        font-size: 27px;
        font-weight: 850;
        line-height: 1.1;
    }

    .stat-info small {
        display: block;
        margin-top: 7px;
        color: #ad9690;
        font-size: 10px;
        line-height: 1.5;
    }

    /* =========================
       PANEL TABEL
    ========================= */

    .size-table-card {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--size-border);
        border-radius: 21px;
        background: var(--size-cream);
        box-shadow: var(--size-shadow);
        animation: sizeSectionEnter .7s ease .28s both;
    }

    @keyframes sizeSectionEnter {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .table-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 25px 28px;
        border-bottom: 1px solid var(--size-border);
        background: linear-gradient(110deg,#fffaf6,#fffdfb);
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
        width: 49px;
        height: 49px;
        border-radius: 15px;
        background: var(--size-pink);
        color: var(--size-dark);
        font-size: 18px;
    }

    .table-title h3 {
        margin: 0 0 6px;
        color: var(--size-text);
        font-size: 16px;
        font-weight: 800;
    }

    .table-title p {
        margin: 0;
        color: var(--size-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .table-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        flex-shrink: 0;
        border: 1px solid #ead5d6;
        border-radius: 30px;
        background: #f8ebeb;
        color: #8d5f65;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* =========================
       TOOLBAR
    ========================= */

    .table-tools {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 20px 28px;
    }

    .table-description {
        margin: 0;
        color: var(--size-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .table-description i {
        margin-right: 5px;
        color: var(--size-primary);
    }

    .table-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        min-width: 0;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 10px;
        width: min(100%,320px);
        min-width: 0;
        padding: 13px 15px;
        border: 1px solid #eaded8;
        border-radius: 12px;
        background: #fff;
        color: #a17d7c;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .search-box:focus-within {
        border-color: var(--size-primary);
        box-shadow: 0 0 0 3px rgba(184,137,141,.13);
    }

    .search-box input {
        width: 100%;
        min-width: 0;
        border: 0;
        outline: none;
        background: transparent;
        color: var(--size-text);
        font-family: inherit;
        font-size: 13px;
    }

    .search-box input::placeholder {
        color: #b4a09a;
    }

    .filter-select {
        min-width: 180px;
        height: 43px;
        padding: 0 13px;
        border: 1px solid #eaded8;
        border-radius: 12px;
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

    /* =========================
       TOMBOL
    ========================= */

    .size-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 0 15px;
        border: 0;
        border-radius: 11px;
        text-decoration: none;
        font-family: inherit;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
        white-space: nowrap;
        transition: transform .22s ease, box-shadow .22s ease, filter .22s ease;
    }

    .size-btn:hover {
        transform: translateY(-2px);
        filter: brightness(.97);
        box-shadow: 0 5px 12px rgba(103,72,65,.12);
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
        background: #c49a9b;
        color: #fff;
    }

    .btn-edit {
        background: #b89b7d;
        color: #fff;
    }

    .btn-delete {
        background: #986c72;
        color: #fff;
    }

    /* =========================
       TABEL RESPONSIF
    ========================= */

    .table-responsive {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        border-top: 1px solid var(--size-border);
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

    .ukuran-table {
        width: 100%;
        min-width: 1400px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .ukuran-table thead th {
        padding: 17px 16px;
        background: #f7ece8;
        color: #806761;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid var(--size-border);
    }

    .ukuran-table tbody td {
        padding: 18px 16px;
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
        background: #fff5f1;
    }

    .ukuran-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .number-cell {
        color: #b1948e !important;
        font-weight: 750;
    }

    /* PROFIL PELANGGAN */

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
        flex-shrink: 0;
        width: 42px;
        height: 42px;
        border: 1px solid #ead5d6;
        border-radius: 13px;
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

    /* NILAI UKURAN */

    .measurement-cell {
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .measurement-value {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 8px 11px;
        border: 1px solid #efe1da;
        border-radius: 9px;
        background: #fff;
        color: #705750;
        font-size: 11px;
        font-weight: 750;
    }

    .measurement-value small {
        color: #ad918a;
        font-size: 9px;
    }

    /* STATUS KELENGKAPAN */

    .completeness-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .completeness-complete {
        border: 1px solid #d5e8d4;
        background: #e6f2e5;
        color: #547a56;
    }

    .completeness-incomplete {
        border: 1px solid #f0dfc8;
        background: #fbefd9;
        color: #98713e;
    }

    /* =========================
       AKSI
    ========================= */

    .action-buttons {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        white-space: nowrap;
    }

    .action-buttons .size-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 37px;
        height: 37px;
        min-height: 37px;
        padding: 0;
        border-radius: 10px;
        font-size: 0;
        flex-shrink: 0;
    }

    .action-buttons .size-btn i {
        font-size: 13px;
        line-height: 1;
    }

    .delete-form {
        display: flex;
        margin: 0;
    }

    /* =========================
       DATA KOSONG
    ========================= */

    .ukuran-empty {
        padding: 58px 20px !important;
        text-align: center;
    }

    .empty-illustration {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 70px;
        height: 70px;
        margin: 0 auto 16px;
        border-radius: 22px;
        background: #f6e8e6;
        color: #b8898d;
        font-size: 28px;
    }

    .ukuran-empty strong {
        display: block;
        margin-bottom: 7px;
        color: var(--size-text);
        font-size: 14px;
        font-weight: 800;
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

    /* =========================
       FOOTER
    ========================= */

    .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 17px 28px;
        border-top: 1px solid var(--size-border);
        background: #fffaf6;
        color: var(--size-muted);
        font-size: 11px;
    }

    .table-footer i {
        margin-right: 5px;
        color: #b8898d;
    }

    /* =========================
       RESPONSIVE TABLET
    ========================= */

    @media (max-width: 1200px) {
        .size-page {
            padding-top: 28px;
            gap: 25px;
        }

        .size-stats {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .size-stats .stat-card:last-child {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 950px) {
        .table-tools {
            align-items: flex-start;
            flex-direction: column;
        }

        .table-actions {
            width: 100%;
            justify-content: flex-start;
        }
    }

    /* =========================
       RESPONSIVE MOBILE
    ========================= */

    @media (max-width: 700px) {
        .size-page {
            gap: 21px;
            padding-top: 22px;
            padding-bottom: 24px;
        }

        .size-hero {
            align-items: flex-start;
            flex-direction: column;
            min-height: 0;
            padding: 25px 22px;
            border-radius: 18px;
        }

        .hero-content {
            padding-right: 35px;
        }

        .hero-content h2 {
            font-size: 1.45rem;
        }

        .hero-content p {
            font-size: .82rem;
        }

        .hero-decoration {
            position: absolute;
            top: 19px;
            right: 17px;
            width: 55px;
            height: 55px;
            border-radius: 16px;
            opacity: .65;
        }

        .hero-decoration i {
            font-size: 24px;
        }

        .size-stats {
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 12px;
        }

        .size-stats .stat-card:last-child {
            grid-column: 1 / -1;
        }

        .stat-card {
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
            min-height: 110px;
            padding: 16px;
            border-radius: 15px;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            font-size: 15px;
        }

        .stat-info span {
            font-size: 10px;
        }

        .stat-info strong {
            font-size: 22px;
        }

        .stat-info small {
            font-size: 9px;
        }

        .table-top {
            align-items: flex-start;
            padding: 18px 17px;
        }

        .table-title {
            gap: 9px;
        }

        .table-title-icon {
            width: 39px;
            height: 39px;
            font-size: 15px;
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
            gap: 13px;
            padding: 16px 17px;
        }

        .table-description {
            font-size: 10px;
        }

        .table-actions {
            align-items: stretch;
            flex-direction: column;
            gap: 10px;
        }

        .search-box,
        .filter-select,
        .table-actions .size-btn {
            width: 100%;
            min-width: 0;
        }

        .table-actions .size-btn {
            justify-content: center;
        }

        .table-footer {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
            padding: 14px 17px;
        }
    }

    /* =========================
       MOBILE KECIL
    ========================= */

    @media (max-width: 380px) {
        .size-page {
            padding-top: 17px;
            gap: 18px;
        }

        .size-hero {
            padding: 20px 17px;
        }

        .hero-content h2 {
            font-size: 1.3rem;
        }

        .size-stats {
            gap: 9px;
        }

        .stat-card {
            padding: 12px;
        }

        .stat-info span {
            font-size: 9px;
        }

        .stat-info strong {
            font-size: 20px;
        }

        .table-top {
            flex-wrap: wrap;
        }

        .table-count {
            margin-left: 46px;
        }
    }

    /* =========================
       AKSESIBILITAS
    ========================= */

    @media (prefers-reduced-motion: reduce) {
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
