
@extends('layouts.admin')

@section('title', 'Data Pelanggan - JAITIN')
@section('page-title', 'Data Pelanggan')
@section('page-description', 'Kelola informasi dan data pelanggan JAITIN.')

@section('styles')
<style>
    :root {
        --customer-primary: #b8898d;
        --customer-primary-dark: #96696e;
        --customer-primary-deep: #80575d;
        --customer-pink-soft: #f5e5e3;
        --customer-cream: #fffaf5;
        --customer-text: #493936;
        --customer-muted: #927f7b;
        --customer-border: #eadbd2;
        --customer-shadow: 0 10px 30px rgba(103, 72, 65, .055);
    }

    .customer-page {
        display: flex;
        flex-direction: column;
        gap: 25px;
        color: var(--customer-text);
        animation: customerPageIn .65s ease both;
    }

    @keyframes customerPageIn {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* HERO BANNER */
    .customer-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 22px;
        min-height: 190px;
        padding: 30px;
        border-radius: 22px;
        background: linear-gradient(
            115deg,
            #a9747b 0%,
            #b8898d 52%,
            #d6a9a4 100%
        );
        color: #fffaf5;
        box-shadow: 0 12px 28px rgba(153, 103, 109, .16);
        isolation: isolate;
        animation: customerHeroIn .75s ease both;
    }

    @keyframes customerHeroIn {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .customer-hero::before,
    .customer-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 50%;
        pointer-events: none;
    }

    .customer-hero::before {
        width: 270px;
        height: 270px;
        right: 100px;
        top: -175px;
        animation: heroCircle 12s ease-in-out infinite alternate;
    }

    .customer-hero::after {
        width: 200px;
        height: 200px;
        right: -55px;
        bottom: -135px;
        animation: heroCircle 10s ease-in-out infinite alternate-reverse;
    }

    @keyframes heroCircle {
        from {
            transform: translateY(0) rotate(0deg);
        }
        to {
            transform: translateY(12px) rotate(12deg);
        }
    }

    .hero-content {
        position: relative;
        z-index: 1;
        min-width: 0;
        animation: heroTextIn .8s .12s ease both;
    }

    @keyframes heroTextIn {
        from {
            opacity: 0;
            transform: translateX(-14px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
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
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.3;
    }

    .hero-content p {
        max-width: 520px;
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
        width: 100px;
        height: 100px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 28px;
        background: rgba(255,255,255,.13);
        transform: rotate(-7deg);
        animation: heroIconIn .8s .2s ease both, heroFloat 4s 1s ease-in-out infinite;
    }

    @keyframes heroIconIn {
        from {
            opacity: 0;
            transform: translateY(12px) rotate(-15deg) scale(.85);
        }
        to {
            opacity: 1;
            transform: translateY(0) rotate(-7deg) scale(1);
        }
    }

    @keyframes heroFloat {
        0%, 100% {
            translate: 0 0;
        }
        50% {
            translate: 0 -6px;
        }
    }

    .hero-decoration i {
        color: #fff;
        font-size: 43px;
        transform: rotate(7deg);
    }

    /* BUTTON */
    .customer-page .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 11px 15px;
        border: 0;
        border-radius: 11px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: background .22s ease, color .22s ease,
                    transform .22s ease, box-shadow .22s ease;
    }

    .customer-page .btn-add {
        position: relative;
        z-index: 2;
        flex-shrink: 0;
        padding: 13px 18px;
        background: #fffaf5;
        color: #895c63;
        box-shadow: 0 5px 15px rgba(76, 43, 43, .10);
        animation: heroButtonIn .8s .3s ease both;
    }

    @keyframes heroButtonIn {
        from {
            opacity: 0;
            transform: translateX(12px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .customer-page .btn-add:hover {
        background: #fff;
        color: #70484f;
        transform: translateY(-3px);
        box-shadow: 0 9px 20px rgba(76, 43, 43, .15);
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

    /* STATISTIK */
    .customer-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
        padding: 22px;
        border: 1px solid var(--customer-border);
        border-radius: 18px;
        background: var(--customer-cream);
        box-shadow: var(--customer-shadow);
        transition: transform .25s ease, box-shadow .25s ease;
        animation: statCardIn .65s ease both;
    }

    .stat-card:nth-child(1) {
        animation-delay: .08s;
    }

    .stat-card:nth-child(2) {
        animation-delay: .16s;
    }

    .stat-card:nth-child(3) {
        animation-delay: .24s;
    }

    @keyframes statCardIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .stat-card::after {
        content: "";
        position: absolute;
        width: 100px;
        height: 100px;
        right: -38px;
        bottom: -52px;
        border-radius: 50%;
        background: rgba(184,137,141,.07);
        transition: transform .35s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 30px rgba(103,72,65,.10);
    }

    .stat-card:hover::after {
        transform: scale(1.35);
    }

    .stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 52px;
        height: 52px;
        border-radius: 15px;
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
        margin-bottom: 7px;
        color: var(--customer-muted);
        font-size: 11px;
        font-weight: 650;
    }

    .stat-info strong {
        display: block;
        color: var(--customer-text);
        font-size: 27px;
        line-height: 1.1;
        font-weight: 850;
        letter-spacing: -.7px;
    }

    .stat-info small {
        display: block;
        margin-top: 6px;
        color: #ae9992;
        font-size: 10px;
        line-height: 1.5;
    }

    /* NOTIFIKASI */
    .customer-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 17px;
        border-radius: 13px;
        font-size: 12px;
        line-height: 1.7;
        animation: alertIn .4s ease both;
    }

    @keyframes alertIn {
        from {
            opacity: 0;
            transform: translateY(-7px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .customer-alert > i {
        margin-top: 2px;
        font-size: 16px;
    }

    .customer-alert.success {
        background: #edf6ed;
        border: 1px solid #d5e8d4;
        color: #426b47;
    }

    .customer-alert.error {
        background: #fff0ef;
        border: 1px solid #f0d3d1;
        color: #985052;
    }

    .customer-alert.validation {
        background: #fff7e9;
        border: 1px solid #f0dfbf;
        color: #8c7043;
    }

    .customer-alert ul {
        margin: 7px 0 0;
        padding-left: 18px;
    }

    /* TABLE CONTAINER */
    .table-box {
        overflow: hidden;
        border: 1px solid var(--customer-border);
        border-radius: 20px;
        background: var(--customer-cream);
        box-shadow: var(--customer-shadow);
        animation: tableIn .7s .18s ease both;
    }

    @keyframes tableIn {
        from {
            opacity: 0;
            transform: translateY(14px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .table-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 22px 24px;
        border-bottom: 1px solid var(--customer-border);
    }

    .table-title {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .table-title-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        border-radius: 14px;
        background: var(--customer-pink-soft);
        color: var(--customer-primary-dark);
        font-size: 18px;
    }

    .table-title h3 {
        margin: 0 0 5px;
        color: var(--customer-text);
        font-size: 15px;
        font-weight: 800;
    }

    .table-title p {
        margin: 0;
        color: var(--customer-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .table-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        flex-shrink: 0;
        border: 1px solid #ead5d6;
        border-radius: 30px;
        background: #f8ebeb;
        color: #8d5f65;
        font-size: 11px;
        font-weight: 800;
    }

    /* SEARCH DAN FILTER */
    .table-tools {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        padding: 18px 24px;
    }

    .table-description {
        margin: 0;
        color: var(--customer-muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .table-description i {
        margin-right: 5px;
        color: var(--customer-primary);
    }

    .filter-tools {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 9px;
        width: 260px;
        padding: 11px 13px;
        border: 1px solid #eaded8;
        border-radius: 11px;
        background: #fff;
        color: #a17d7c;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .search-box:focus-within {
        border-color: var(--customer-primary);
        box-shadow: 0 0 0 3px rgba(184,137,141,.12);
    }

    .search-box input {
        width: 100%;
        min-width: 0;
        border: 0;
        outline: none;
        background: transparent;
        color: var(--customer-text);
        font: inherit;
        font-size: 11px;
    }

    .search-box input::placeholder {
        color: #b4a09a;
    }

    .filter-select {
        min-width: 175px;
        padding: 11px 12px;
        border: 1px solid #eaded8;
        border-radius: 11px;
        outline: none;
        background: #fff;
        color: #705b55;
        font-family: inherit;
        font-size: 11px;
        cursor: pointer;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .filter-select:focus {
        border-color: var(--customer-primary);
        box-shadow: 0 0 0 3px rgba(184,137,141,.12);
    }

    .btn-reset {
        padding: 11px 12px !important;
        background: #f5efeb;
        color: #8a7169;
    }

    .btn-reset:hover {
        background: #eee3dc;
        transform: translateY(-2px);
    }

    /* TABLE */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        border-top: 1px solid var(--customer-border);
    }

    .customer-table {
        width: 100%;
        min-width: 980px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .customer-table thead th {
        padding: 16px;
        background: #f8efea;
        color: #806761;
        text-align: left;
        font-size: 10px;
        font-weight: 850;
        letter-spacing: .7px;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid var(--customer-border);
    }

    .customer-table tbody td {
        padding: 16px;
        color: #705b55;
        font-size: 12px;
        line-height: 1.6;
        vertical-align: middle;
        border-bottom: 1px solid #f1e8e3;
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
        gap: 11px;
        min-width: 180px;
    }

    .customer-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border: 1px solid #ead5d6;
        border-radius: 14px;
        background: linear-gradient(145deg, #f7e8e8, #f0dada);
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
        margin-top: 3px;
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
        padding: 7px 10px;
        border: 1px solid #ead8d9;
        border-radius: 30px;
        background: #f8ebeb;
        color: #8d5f65;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .action-buttons form {
        margin: 0;
    }

    /* EMPTY STATE */
    .empty {
        padding: 55px 20px !important;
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
        font-size: 12px;
    }

    .no-search-results {
        display: none;
        padding: 35px 15px;
        color: var(--customer-muted);
        text-align: center;
        font-size: 12px;
    }

    .no-search-results i {
        display: block;
        margin-bottom: 10px;
        color: #b8898d;
        font-size: 25px;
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

    /* FOOTER */
    .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 15px 24px;
        border-top: 1px solid var(--customer-border);
        background: #fffaf6;
        color: var(--customer-muted);
        font-size: 11px;
    }

    .table-footer i {
        margin-right: 5px;
        color: #b8898d;
    }

    /* RESPONSIVE */
    @media (max-width: 1100px) {
        .customer-stats {
            gap: 13px;
        }

        .stat-card {
            padding: 17px;
            gap: 12px;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
        }

        .stat-info strong {
            font-size: 24px;
        }

        .table-tools {
            align-items: flex-start;
            flex-direction: column;
        }

        .filter-tools {
            width: 100%;
        }

        .search-box {
            flex: 1;
        }
    }

    @media (max-width: 700px) {
        .customer-page {
            gap: 17px;
        }

        .customer-hero {
            align-items: flex-start;
            flex-direction: column;
            min-height: auto;
            padding: 24px;
            border-radius: 18px;
        }

        .hero-content {
            padding-right: 42px;
        }

        .hero-content h2 {
            font-size: 1.45rem;
        }

        .hero-content p {
            font-size: .82rem;
        }

        .hero-decoration {
            position: absolute;
            top: 20px;
            right: 17px;
            width: 55px;
            height: 55px;
            border-radius: 16px;
            opacity: .65;
        }

        .hero-decoration i {
            font-size: 25px;
        }

        .customer-page .btn-add {
            width: 100%;
        }

        .customer-stats {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .stat-card {
            padding: 17px;
        }

        .table-box {
            border-radius: 16px;
        }

        .table-top {
            padding: 17px;
        }

        .table-title {
            gap: 10px;
        }

        .table-title-icon {
            width: 40px;
            height: 40px;
        }

        .table-count {
            padding: 7px 9px;
            font-size: 10px;
        }

        .table-tools {
            align-items: stretch;
            flex-direction: column;
            padding: 15px 17px;
        }

        .filter-tools {
            width: 100%;
            align-items: stretch;
            flex-direction: column;
        }

        .search-box,
        .filter-select {
            width: 100%;
        }

        .table-footer {
            align-items: flex-start;
            flex-direction: column;
            padding: 13px 17px;
        }
    }

    @media (max-width: 420px) {
        .customer-hero {
            padding: 21px;
        }

        .hero-content {
            padding-right: 0;
        }

        .hero-content h2 {
            font-size: 1.35rem;
        }

        .hero-decoration {
            width: 43px;
            height: 43px;
            top: 15px;
            right: 14px;
        }

        .hero-decoration i {
            font-size: 20px;
        }

        .table-top {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .customer-page *,
        .customer-page *::before,
        .customer-page *::after {
            transition: none !important;
            animation: none !important;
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

    {{-- HEADER --}}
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

    {{-- TABEL PELANGGAN --}}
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

                            {{-- NAMA PELANGGAN --}}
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
                                        <strong>
                                            {{ $item->nama ?? '-' }}
                                        </strong>

                                        <small>
                                            ID pelanggan: {{ $item->id_user }}
                                        </small>
                                    </div>

                                </div>
                            </td>

                            {{-- EMAIL --}}
                            <td class="email-cell">
                                {{ $item->email ?? '-' }}
                            </td>

                            {{-- NOMOR HP --}}
                            <td class="phone-cell">
                                {{ $item->no_hp ?? '-' }}
                            </td>

                            {{-- ALAMAT --}}
                            <td class="address-cell">
                                {{ $item->alamat ?? '-' }}
                            </td>

                            {{-- ROLE --}}
                            <td>
                                <span class="role-badge">
                                    <i class="fa-solid fa-user-tag"></i>
                                    {{ ucfirst($item->role ?? 'pelanggan') }}
                                </span>
                            </td>

                            {{-- AKSI --}}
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

                <p>
                    Coba gunakan kata kunci atau filter yang berbeda.
                </p>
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

        const keyword = searchInput.value
            .trim()
            .toLocaleLowerCase('id-ID');

        const filter = filterSelect.value;

        let visible = 0;

        rows.forEach(function (row) {

            const text = row.textContent
                .toLocaleLowerCase('id-ID');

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
                rows.length > 0 && visible === 0
                    ? 'block'
                    : 'none';
        }

        if (visibleCount) {
            visibleCount.textContent =
                'Menampilkan ' + visible +
                ' dari ' + rows.length + ' data';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterCustomers);
    }

    if (filterSelect) {
        filterSelect.addEventListener('change', filterCustomers);
    }

    // RESET FILTER
    if (resetButton) {

        resetButton.addEventListener('click', function () {

            searchInput.value = '';
            filterSelect.value = 'all';

            filterCustomers();

            searchInput.focus();

        });

    }

    // KONFIRMASI HAPUS
    document.querySelectorAll('.delete-customer-form').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const customerName = form.dataset.customerName;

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

});
</script>
@endsection
