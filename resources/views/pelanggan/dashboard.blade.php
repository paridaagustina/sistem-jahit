
@extends('layouts.pelanggan')

@section('title', 'Dashboard Pelanggan - JAITIN')
@section('page-title', 'Dashboard Pelanggan')
@section('page-description', 'Selamat datang di ruang personal JAITIN.')

@section('styles')
<style>
    .dashboard {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e5e3;
        --cream: #fffaf5;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;

        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding-bottom: 12px;
        color: var(--ink);
        font-family: inherit;
    }

    .dashboard,
    .dashboard * {
        box-sizing: border-box;
    }

    /* ==============================
       ANIMASI
    ============================== */

    @keyframes dashboardFadeUp {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes bannerFloat {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    @keyframes bannerGlow {
        0%, 100% {
            opacity: .7;
            transform: scale(1);
        }
        50% {
            opacity: 1;
            transform: scale(1.08);
        }
    }

    .welcome-banner,
    .stats-grid,
    .services-section,
    .progress-section,
    .information-card {
        animation: dashboardFadeUp .65s ease both;
    }

    .stats-grid { animation-delay: .08s; }
    .progress-section { animation-delay: .14s; }
    .services-section { animation-delay: .20s; }
    .information-card { animation-delay: .26s; }

    /* ==============================
       BANNER SAMBUTAN
    ============================== */

    .welcome-banner {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
        padding: clamp(27px, 3vw, 38px);
        margin-bottom: 34px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 24px;
        background: linear-gradient(
            115deg,
            #a9747b 0%,
            #b8898d 52%,
            #d6a9a4 100%
        );
        color: #fffaf5;
        box-shadow: 0 12px 30px rgba(184,137,141,.18);
    }

    .welcome-banner::before,
    .welcome-banner::after {
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .welcome-banner::before {
        width: 260px;
        height: 260px;
        top: -135px;
        right: -55px;
        background: rgba(255,255,255,.12);
        animation: bannerFloat 7s ease-in-out infinite;
    }

    .welcome-banner::after {
        width: 165px;
        height: 165px;
        right: 175px;
        bottom: -110px;
        background: rgba(255,255,255,.09);
        animation: bannerGlow 5s ease-in-out infinite;
    }

    .welcome-text {
        position: relative;
        z-index: 1;
        flex: 1;
        min-width: 0;
        max-width: 700px;
        animation: dashboardFadeUp .75s ease both;
    }

    .welcome-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 13px;
        margin-bottom: 17px;
        border: 1px solid rgba(255,255,255,.27);
        border-radius: 30px;
        background: rgba(255,255,255,.14);
        color: #fffaf5;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .8px;
    }

    .welcome-banner h2 {
        margin: 0 0 12px;
        color: #fffaf5;
        font-family: inherit;
        font-size: clamp(1.55rem, 3vw, 2.1rem);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .welcome-banner p {
        max-width: 590px;
        margin: 0;
        color: rgba(255,250,245,.92);
        font-family: inherit;
        font-size: .87rem;
        line-height: 1.85;
    }

    .welcome-action {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
        animation: dashboardFadeUp .8s ease .12s both;
    }

    .btn-order {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 49px;
        padding: 13px 19px;
        border: 1px solid rgba(255,255,255,.65);
        border-radius: 13px;
        background: #fffaf5;
        color: var(--pink-dark);
        text-decoration: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 800;
        box-shadow: 0 5px 14px rgba(72,43,45,.08);
        transition: background .25s ease, transform .25s ease, box-shadow .25s ease;
    }

    .btn-order:hover {
        background: #f8eae5;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(72,43,45,.15);
    }

    .btn-order:focus-visible,
    .service-card:focus-visible,
    .progress-empty a:focus-visible {
        outline: 3px solid rgba(164,111,118,.45);
        outline-offset: 3px;
    }

    /* ==============================
       JUDUL SECTION
    ============================== */

    .section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 18px;
    }

    .section-heading h2 {
        margin: 0;
        color: #59433d;
        font-family: inherit;
        font-size: 19px;
        font-weight: 800;
        letter-spacing: -.35px;
        line-height: 1.4;
    }

    .section-heading p {
        margin: 6px 0 0;
        color: var(--muted);
        font-family: inherit;
        font-size: 12px;
        line-height: 1.7;
    }

    /* ==============================
       STATISTIK
    ============================== */

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 18px;
        margin-bottom: 36px;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
        padding: 23px;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: var(--cream);
        box-shadow: 0 5px 18px rgba(90,62,49,.035);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        border-color: #dfc0bd;
        box-shadow: 0 13px 27px rgba(90,62,49,.075);
    }

    .stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 53px;
        width: 53px;
        height: 53px;
        border-radius: 16px;
        font-size: 23px;
        transition: transform .25s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.07) rotate(-4deg);
    }

    .stat-icon.pink { background: #f5e2e3; }
    .stat-icon.cream { background: #f5ead8; }
    .stat-icon.green { background: #e1eee2; }

    .stat-info { min-width: 0; }

    .stat-info p {
        margin: 0 0 7px;
        color: #89766f;
        font-family: inherit;
        font-size: 12px;
        line-height: 1.5;
    }

    .stat-info h3 {
        margin: 0;
        color: #59433d;
        font-family: inherit;
        font-size: clamp(24px,2.3vw,29px);
        font-weight: 800;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    /* ==============================
       PROGRES PESANAN
    ============================== */

    .progress-section {
        margin-bottom: 36px;
    }

    .progress-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .progress-card {
        padding: 22px 24px;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: var(--cream);
        box-shadow: 0 5px 18px rgba(90,62,49,.035);
        transition: border-color .25s ease, box-shadow .25s ease, transform .25s ease;
    }

    .progress-card:hover {
        transform: translateY(-3px);
        border-color: #dfc2c0;
        box-shadow: 0 12px 25px rgba(90,62,49,.07);
    }

    .progress-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 18px;
    }

    .progress-order-info { min-width: 0; }

    .progress-order-info h3 {
        margin: 0 0 6px;
        color: #59433d;
        font-family: inherit;
        font-size: 15px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .progress-order-info p {
        margin: 0;
        color: var(--muted);
        font-family: inherit;
        font-size: 12px;
        line-height: 1.6;
    }

    .progress-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        padding: 7px 12px;
        border: 1px solid #ead5d3;
        border-radius: 30px;
        background: #f8e9e7;
        color: #986b71;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        text-align: center;
    }

    .progress-status.status-dikerjakan,
    .progress-status.status-diproses {
        border-color: #eadbbd;
        background: #f8f0df;
        color: #9a7945;
    }

    .progress-status.status-selesai,
    .progress-status.status-siap {
        border-color: #cfe2d0;
        background: #e8f2e8;
        color: #5d8962;
    }

    .progress-status.status-batal {
        border-color: #edcccc;
        background: #f9e8e8;
        color: #a45e5e;
    }

    .progress-track {
        width: 100%;
        height: 9px;
        overflow: hidden;
        border-radius: 20px;
        background: #f0e6e1;
    }

    .progress-fill {
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg,#b8898d,#d6a9a4);
        transition: width .7s ease;
    }

    .progress-fill.progress-complete {
        background: linear-gradient(90deg,#b8898d,#d6a9a4);
    }

    .progress-fill.progress-cancelled {
        background: #c88b8b;
    }

    .progress-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 11px;
    }

    .progress-footer span {
        color: var(--muted);
        font-family: inherit;
        font-size: 11px;
    }

    .progress-footer strong {
        color: var(--pink-dark);
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
    }

    .progress-dates {
        display: flex;
        flex-wrap: wrap;
        gap: 9px 26px;
        margin-top: 18px;
        padding-top: 15px;
        border-top: 1px solid #f0e5df;
    }

    .progress-date-item {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #8c7770;
        font-family: inherit;
        font-size: 11px;
    }

    .progress-date-item strong {
        color: #69534c;
        font-weight: 700;
    }

    /* EMPTY STATE */

    .progress-empty {
        padding: 38px 22px;
        border: 1px dashed #dfc8c0;
        border-radius: 19px;
        background: var(--cream);
        text-align: center;
    }

    .progress-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 57px;
        height: 57px;
        margin: 0 auto 14px;
        border-radius: 17px;
        background: #f5e5e2;
        font-size: 25px;
    }

    .progress-empty h3 {
        margin: 0 0 8px;
        color: #59433d;
        font-family: inherit;
        font-size: 15px;
        font-weight: 800;
    }

    .progress-empty p {
        max-width: 390px;
        margin: 0 auto 18px;
        color: var(--muted);
        font-family: inherit;
        font-size: 12px;
        line-height: 1.8;
    }

    .progress-empty a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 16px;
        border-radius: 11px;
        background: var(--pink);
        color: #fff;
        text-decoration: none;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        transition: background .25s ease, transform .25s ease;
    }

    .progress-empty a:hover {
        background: var(--pink-dark);
        transform: translateY(-2px);
    }

    /* ==============================
       LAYANAN
    ============================== */

    .services-section {
        margin-bottom: 36px;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(3,minmax(0,1fr));
        gap: 18px;
    }

    .service-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        min-height: 210px;
        padding: 23px;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: var(--cream);
        color: var(--ink);
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(90,62,49,.025);
        transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
    }

    .service-card:hover {
        transform: translateY(-5px);
        border-color: #d6a9a4;
        box-shadow: 0 13px 27px rgba(90,62,49,.075);
    }

    .service-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 49px;
        width: 49px;
        height: 49px;
        margin-bottom: 18px;
        border-radius: 15px;
        background: #f4e4e1;
        font-size: 22px;
        transition: transform .25s ease, background .25s ease;
    }

    .service-card:hover .service-icon {
        transform: translateY(-3px) rotate(-5deg);
        background: #f0dcda;
    }

    .service-card h3 {
        margin: 0 0 8px;
        color: #59433d;
        font-family: inherit;
        font-size: 15px;
        font-weight: 800;
        line-height: 1.45;
    }

    .service-card p {
        margin: 0;
        color: #8c7770;
        font-family: inherit;
        font-size: 12px;
        line-height: 1.8;
    }

    .service-arrow {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: auto;
        padding-top: 18px;
        color: #a46f76;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
    }

    .service-arrow span:last-child {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: #f7e9e6;
        transition: transform .25s ease, background .25s ease;
    }

    .service-card:hover .service-arrow span:last-child {
        transform: translateX(4px);
        background: #f0dcda;
    }

    /* ==============================
       INFORMASI
    ============================== */

    .information-card {
        display: flex;
        align-items: flex-start;
        gap: 17px;
        padding: 24px;
        border: 1px solid #ead8cc;
        border-radius: 19px;
        background: linear-gradient(120deg,#f3e4d8,#fff7ef);
    }

    .information-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 47px;
        width: 47px;
        height: 47px;
        border: 1px solid rgba(234,216,204,.8);
        border-radius: 14px;
        background: #fffaf5;
        font-size: 21px;
    }

    .information-card h3 {
        margin: 1px 0 8px;
        color: #59433d;
        font-family: inherit;
        font-size: 15px;
        font-weight: 800;
    }

    .information-card p {
        margin: 0;
        color: #806e69;
        font-family: inherit;
        font-size: 12px;
        line-height: 1.9;
    }

    /* ==============================
       RESPONSIVE
    ============================== */

    @media (max-width: 1100px) {
        .services-grid {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .welcome-banner {
            align-items: flex-start;
            flex-direction: column;
        }

        .welcome-action {
            width: 100%;
        }

        .btn-order {
            max-width: 100%;
        }
    }

    @media (max-width: 800px) {
        .welcome-banner {
            margin-bottom: 27px;
        }

        .stats-grid {
            gap: 13px;
            margin-bottom: 30px;
        }

        .stat-card {
            padding: 18px;
        }

        .services-grid {
            gap: 13px;
        }

        .service-card {
            min-height: 200px;
            padding: 19px;
        }

        .progress-card {
            padding: 19px;
        }

        .progress-section,
        .services-section {
            margin-bottom: 30px;
        }
    }

    @media (max-width: 560px) {
        .welcome-banner {
            gap: 20px;
            padding: 24px 19px;
            border-radius: 19px;
        }

        .welcome-label {
            margin-bottom: 13px;
            font-size: 10px;
        }

        .welcome-banner h2 {
            font-size: 1.5rem;
        }

        .welcome-banner p {
            font-size: 12px;
            line-height: 1.8;
        }

        .welcome-action,
        .btn-order {
            width: 100%;
        }

        .btn-order {
            padding: 13px 12px;
            font-size: 12px;
        }

        .section-heading {
            margin-bottom: 15px;
        }

        .section-heading h2 {
            font-size: 17px;
        }

        .section-heading p {
            font-size: 11px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 11px;
            margin-bottom: 29px;
        }

        .stat-card {
            padding: 16px;
            border-radius: 16px;
        }

        .stat-icon {
            flex-basis: 47px;
            width: 47px;
            height: 47px;
            border-radius: 14px;
            font-size: 21px;
        }

        .stat-info p {
            margin-bottom: 4px;
        }

        .stat-info h3 {
            font-size: 25px;
        }

        .services-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .service-card {
            display: grid;
            grid-template-columns: 47px minmax(0,1fr);
            column-gap: 14px;
            min-height: 0;
            padding: 17px;
            border-radius: 16px;
        }

        .service-icon {
            grid-column: 1;
            grid-row: 1 / span 2;
            width: 47px;
            height: 47px;
            margin: 0;
            border-radius: 14px;
            font-size: 21px;
        }

        .service-card h3 {
            grid-column: 2;
            margin: 1px 0 5px;
            font-size: 14px;
        }

        .service-card p {
            grid-column: 2;
            font-size: 12px;
            line-height: 1.7;
        }

        .service-arrow {
            grid-column: 2;
            padding-top: 13px;
        }

        .progress-card {
            padding: 16px;
            border-radius: 16px;
        }

        .progress-card-top {
            gap: 9px;
        }

        .progress-order-info h3 {
            font-size: 14px;
        }

        .progress-status {
            padding: 6px 9px;
            font-size: 10px;
        }

        .progress-dates {
            flex-direction: column;
            gap: 10px;
        }

        .information-card {
            gap: 12px;
            padding: 18px;
            border-radius: 16px;
        }

        .information-icon {
            flex-basis: 40px;
            width: 40px;
            height: 40px;
            font-size: 19px;
        }

        .information-card h3 {
            font-size: 14px;
        }

        .information-card p {
            font-size: 12px;
            line-height: 1.8;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .dashboard *,
        .dashboard *::before,
        .dashboard *::after {
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            scroll-behavior: auto !important;
        }
    }
</style>
@endsection

@section('content')
<div class="dashboard">

    {{-- BANNER SAMBUTAN --}}
    <section class="welcome-banner">
        <div class="welcome-text">
            <span class="welcome-label">✦ RUANG PERSONAL JAITIN</span>

            <h2>
                Halo, {{ Auth::user()->nama ?? 'Pelanggan' }}! 👋
                <br>Mau jahit apa hari ini?
            </h2>

            <p>
                Wujudkan pakaian impianmu bersama JAITIN.
                Pesan jasa jahit, pantau proses pengerjaan,
                dan kelola kebutuhan jahitanmu dengan mudah
                dalam satu tempat.
            </p>
        </div>

        <div class="welcome-action">
            <a href="{{ route('pelanggan.pesanan.create') }}" class="btn-order">
                <span aria-hidden="true">✂️</span>
                <span>Pesan Jahitan Sekarang</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section aria-labelledby="summary-heading">
        <div class="section-heading">
            <div>
                <h2 id="summary-heading">Ringkasan Pesanan</h2>
                <p>Pantau aktivitas pesanan jahitmu di sini.</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon pink" aria-hidden="true">🧵</div>
                <div class="stat-info">
                    <p>Pesanan Aktif</p>
                    <h3>{{ $pesananAktif ?? 0 }}</h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon cream" aria-hidden="true">💳</div>
                <div class="stat-info">
                    <p>Menunggu Pembayaran</p>
                    <h3>{{ $menungguPembayaran ?? 0 }}</h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green" aria-hidden="true">📦</div>
                <div class="stat-info">
                    <p>Siap Diambil</p>
                    <h3>{{ $siapDiambil ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </section>

    {{-- PROGRES PENGERJAAN PESANAN TERBARU --}}
    <section class="progress-section" aria-labelledby="progress-heading">
        <div class="section-heading">
            <div>
                <h2 id="progress-heading">Progres Pengerjaan Pesanan Terbaru</h2>
                <p>Pantau perkembangan pesanan jahitmu.</p>
            </div>
        </div>

        @if(isset($pesananTerbaru) && $pesananTerbaru->count() > 0)
            <div class="progress-list">
                @foreach($pesananTerbaru as $pesanan)
                    @php
                        $status = strtolower(trim($pesanan->status_pengerjaan ?? 'menunggu'));

                        $progress = 10;
                        $statusLabel = $pesanan->status_pengerjaan ?? 'Menunggu';
                        $statusClass = '';
                        $progressClass = '';

                        if (in_array($status, ['menunggu', 'menunggu diproses'])) {
                            $progress = 10;
                        } elseif ($status === 'diproses') {
                            $progress = 35;
                            $statusClass = 'status-diproses';
                        } elseif (in_array($status, ['dikerjakan', 'sedang dikerjakan', 'dalam pengerjaan'])) {
                            $progress = 65;
                            $statusClass = 'status-dikerjakan';
                        } elseif (in_array($status, ['selesai', 'siap diambil', 'siap diambil pelanggan', 'diambil', 'sudah diambil'])) {
                            $progress = 100;
                            $statusClass = 'status-siap';
                            $progressClass = 'progress-complete';
                        } elseif (in_array($status, ['dibatalkan', 'ditolak'])) {
                            $progress = 0;
                            $statusClass = 'status-batal';
                            $progressClass = 'progress-cancelled';
                        }
                    @endphp

                    <article class="progress-card">
                        <div class="progress-card-top">
                            <div class="progress-order-info">
                                <h3>
                                    {{ $pesanan->model_pakaian ?: $pesanan->jenis_pakaian }}
                                </h3>

                                <p>
                                    Kode Pesanan: #{{ $pesanan->id_pesanan }}
                                </p>
                            </div>

                            <span class="progress-status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <div class="progress-track"
                             role="progressbar"
                             aria-label="Progres pengerjaan pesanan"
                             aria-valuenow="{{ $progress }}"
                             aria-valuemin="0"
                             aria-valuemax="100">
                            <div
                                class="progress-fill {{ $progressClass }}"
                                style="width: {{ $progress }}%">
                            </div>
                        </div>

                        <div class="progress-footer">
                            <span>Progres pengerjaan</span>
                            <strong>{{ $progress }}%</strong>
                        </div>

                        <div class="progress-dates">
                            <div class="progress-date-item">
                                <span aria-hidden="true">📅</span>
                                <span>
                                    Tanggal pesan:
                                    <strong>
                                        {{ $pesanan->tanggal_pesan
                                            ? \Carbon\Carbon::parse($pesanan->tanggal_pesan)->translatedFormat('d M Y')
                                            : '-' }}
                                    </strong>
                                </span>
                            </div>

                            <div class="progress-date-item">
                                <span aria-hidden="true">🗓️</span>
                                <span>
                                    Estimasi selesai:
                                    <strong>
                                        {{ $pesanan->estimasi_selesai
                                            ? \Carbon\Carbon::parse($pesanan->estimasi_selesai)->translatedFormat('d M Y')
                                            : '-' }}
                                    </strong>
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="progress-empty">
                <div class="progress-empty-icon" aria-hidden="true">🧵</div>

                <h3>Belum Ada Pesanan</h3>

                <p>
                    Kamu belum memiliki pesanan jahit.
                    Yuk, mulai buat pesanan pertamamu dan pantau prosesnya di sini.
                </p>

                <a href="{{ route('pelanggan.pesanan.create') }}">
                    <span aria-hidden="true">✂️</span>
                    Buat Pesanan
                </a>
            </div>
        @endif
    </section>

    {{-- LAYANAN --}}
    <section class="services-section" aria-labelledby="services-heading">
        <div class="section-heading">
            <div>
                <h2 id="services-heading">Layanan untukmu</h2>
                <p>Semua kebutuhan jahitmu, praktis dalam satu klik.</p>
            </div>
        </div>

        <div class="services-grid">

            {{-- PESAN JASA JAHIT --}}
            <a href="{{ route('pelanggan.pesanan.create') }}" class="service-card">
                <div class="service-icon" aria-hidden="true">✂️</div>
                <h3>Pesan Jasa Jahit</h3>
                <p>Mulai pesanan baru dan pilih model pakaian sesuai keinginanmu.</p>
                <div class="service-arrow">
                    <span>Buat pesanan</span>
                    <span aria-hidden="true">→</span>
                </div>
            </a>

            {{-- PESANAN SAYA --}}
            <a href="{{ route('pelanggan.pesanan.index') }}" class="service-card">
                <div class="service-icon" aria-hidden="true">📋</div>
                <h3>Pesanan Saya</h3>
                <p>Lihat daftar pesanan dan pantau perkembangan pengerjaannya.</p>
                <div class="service-arrow">
                    <span>Lihat pesanan</span>
                    <span aria-hidden="true">→</span>
                </div>
            </a>

            {{-- UKURAN SAYA --}}
            <a href="{{ route('pelanggan.ukuran.index') }}" class="service-card">
                <div class="service-icon" aria-hidden="true">📏</div>
                <h3>Ukuran Saya</h3>
                <p>Kelola informasi ukuran tubuh untuk kebutuhan jahitan.</p>
                <div class="service-arrow">
                    <span>Kelola ukuran</span>
                    <span aria-hidden="true">→</span>
                </div>
            </a>

            {{-- PEMBAYARAN --}}
            <a href="{{ route('pelanggan.pembayaran.index') }}" class="service-card">
                <div class="service-icon" aria-hidden="true">💳</div>
                <h3>Pembayaran</h3>
                <p>Periksa informasi pembayaran dan status transaksi pesanan.</p>
                <div class="service-arrow">
                    <span>Lihat pembayaran</span>
                    <span aria-hidden="true">→</span>
                </div>
            </a>

            {{-- RIWAYAT REVISI --}}
            <a href="{{ route('pelanggan.revisi.index') }}" class="service-card">
                <div class="service-icon" aria-hidden="true">🪡</div>
                <h3>Riwayat Revisi</h3>
                <p>Lihat catatan perubahan atau revisi pada pesanan jahitmu.</p>
                <div class="service-arrow">
                    <span>Lihat revisi</span>
                    <span aria-hidden="true">→</span>
                </div>
            </a>

            {{-- PENGAMBILAN --}}
            <a href="{{ route('pelanggan.pengambilan.index') }}" class="service-card">
                <div class="service-icon" aria-hidden="true">🎁</div>
                <h3>Pengambilan</h3>
                <p>Periksa informasi penyelesaian dan pengambilan pakaian.</p>
                <div class="service-arrow">
                    <span>Info pengambilan</span>
                    <span aria-hidden="true">→</span>
                </div>
            </a>

        </div>
    </section>

    {{-- INFORMASI --}}
    <section class="information-card" aria-labelledby="tips-heading">
        <div class="information-icon" aria-hidden="true">💡</div>

        <div>
            <h3 id="tips-heading">Tips menggunakan JAITIN</h3>
            <p>
                Mulailah dengan memilih <strong>Pesan Jasa Jahit</strong>.
                Kamu dapat memilih referensi model yang tersedia atau
                mengunggah model pilihan sendiri. Setelah pesanan dikirim,
                admin akan memeriksa detail pesanan dan menginformasikan
                harga serta tahapan selanjutnya. Pastikan informasi ukuran
                dan detail pesanan sudah sesuai sebelum dikirim.
            </p>
        </div>
    </section>

</div>
@endsection
