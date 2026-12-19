
@extends('layouts.pelanggan')

@section('title', 'Pengambilan Pesanan - JAITIN')
@section('page-title', 'Pengambilan Pesanan')
@section('page-description', 'Pantau pesanan yang sudah selesai dan riwayat pengambilan Anda.')

@section('content')

<style>
    .pickup-page {
        --pink: #b87983;
        --pink-dark: #96636f;
        --pink-deep: #80515f;
        --pink-soft: #f8e9e9;
        --mauve: #94718f;
        --mauve-soft: #f0e9f3;
        --peach: #e8b49f;
        --peach-soft: #fff0e8;
        --gold: #c9a75e;
        --gold-soft: #fbf4df;
        --sage: #6f9b78;
        --sage-soft: #eaf4e9;
        --cream: #fffaf5;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;

        color: var(--ink);
        display: flex;
        flex-direction: column;
        gap: 25px;
        padding-bottom: 25px;
        animation: pickupFade .5s ease both;
    }

    .pickup-page *,
    .pickup-page *::before,
    .pickup-page *::after {
        box-sizing: border-box;
    }

    .pickup-page .material-symbols-rounded {
        font-size: inherit;
        line-height: 1;
        vertical-align: middle;
        font-weight: normal;
        font-style: normal;
        font-variation-settings:
            'FILL' 0,
            'wght' 500,
            'GRAD' 0,
            'opsz' 24;
    }

    @keyframes pickupFade {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pickupFloat {
        0%, 100% {
            transform: translateY(0) rotate(-5deg);
        }
        50% {
            transform: translateY(-7px) rotate(-2deg);
        }
    }

    @keyframes pickupCircle {
        0%, 100% {
            transform: translate(0, 0) scale(1);
        }
        50% {
            transform: translate(-10px, 9px) scale(1.06);
        }
    }

    /* BANNER */
    .pickup-banner {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 190px;
        padding: 34px 38px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 23px;
        background:
            radial-gradient(circle at 85% 15%, rgba(255,255,255,.2), transparent 25%),
            linear-gradient(115deg, #a66f7c 0%, #b87983 40%, #a486a5 75%, #c49b9b 100%);
        color: #fff;
        box-shadow: 0 14px 32px rgba(150, 105, 110, .18);
        animation: pickupFade .7s ease both;
    }

    .pickup-banner::before,
    .pickup-banner::after {
        content: "";
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        background: rgba(255,255,255,.09);
        pointer-events: none;
        animation: pickupCircle 7s ease-in-out infinite;
    }

    .pickup-banner::before {
        width: 240px;
        height: 240px;
        right: 75px;
        top: -145px;
    }

    .pickup-banner::after {
        width: 190px;
        height: 190px;
        right: -55px;
        bottom: -120px;
        animation-delay: 1.5s;
    }

    .pickup-banner-content {
        position: relative;
        z-index: 1;
        max-width: 650px;
    }

    .pickup-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        padding: 8px 13px;
        border: 1px solid rgba(255,255,255,.27);
        border-radius: 30px;
        background: rgba(255,255,255,.14);
        color: #fff;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .pickup-eyebrow .material-symbols-rounded {
        color: #ffe5b2;
        font-size: 15px;
    }

    .pickup-banner h2 {
        margin: 0 0 11px;
        color: #fffaf5;
        font-size: clamp(22px, 3vw, 29px);
        font-weight: 850;
        line-height: 1.3;
        letter-spacing: -.5px;
    }

    .pickup-banner p {
        max-width: 570px;
        margin: 0;
        color: rgba(255,255,255,.93);
        font-size: 12px;
        line-height: 1.9;
    }

    .pickup-banner-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 105px;
        height: 105px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        background: linear-gradient(145deg, rgba(255,255,255,.22), rgba(255,255,255,.08));
        color: #fff5e9;
        font-size: 48px;
        transform: rotate(-5deg);
        box-shadow: 0 10px 25px rgba(91, 56, 61, .08);
        animation: pickupFloat 4s ease-in-out infinite;
    }

    /* SUMMARY */
    .pickup-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .summary-card {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 18px;
        min-height: 120px;
        padding: 23px;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: #fffdfb;
        box-shadow: 0 5px 18px rgba(73, 57, 54, .035);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .summary-card::after {
        content: "";
        position: absolute;
        right: -25px;
        bottom: -45px;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: rgba(232,180,159,.10);
        pointer-events: none;
    }

    .summary-card:nth-child(2)::after {
        background: rgba(111,155,120,.10);
    }

    .summary-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(73, 57, 54, .08);
    }

    .summary-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        border-radius: 18px;
        font-size: 27px;
    }

    .summary-icon.ready {
        border: 1px solid #f0dfc9;
        background: linear-gradient(145deg, #fff0df, #f9e8e6);
        color: #ad795d;
    }

    .summary-icon.taken {
        border: 1px solid #d7e8d6;
        background: linear-gradient(145deg, #e7f3e7, #edf2e8);
        color: #57916a;
    }

    .summary-content {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .summary-label {
        margin-bottom: 7px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
    }

    .summary-value {
        color: var(--ink);
        font-size: 29px;
        font-weight: 850;
        line-height: 1.2;
    }

    .summary-description {
        margin-top: 5px;
        color: #a18e87;
        font-size: 10px;
    }

    /* SECTION */
    .pickup-section {
        padding: 26px;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: #fffdfb;
        box-shadow: 0 5px 18px rgba(73, 57, 54, .035);
    }

    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 23px;
        padding-bottom: 18px;
        border-bottom: 1px solid #f0e7e2;
    }

    .section-heading-left {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .section-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        border: 1px solid #eddde7;
        border-radius: 14px;
        background: linear-gradient(145deg, #f8e8e8, #f0e8f3);
        color: var(--pink-dark);
        font-size: 21px;
    }

    .pickup-section:nth-of-type(3) .section-heading-icon {
        border-color: #d9e9d9;
        background: linear-gradient(145deg, #eaf5e9, #f4f3e7);
        color: #5c8b65;
    }

    .section-heading h3 {
        margin: 0;
        color: var(--ink);
        font-size: 16px;
        font-weight: 800;
    }

    .section-heading p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .section-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 85px;
        padding: 9px 13px;
        border: 1px solid #eddbd9;
        border-radius: 30px;
        background: linear-gradient(120deg, #faf0ee, #f5edf5);
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* ORDER LIST */
    .pickup-list {
        display: grid;
        gap: 16px;
    }

    .pickup-item {
        position: relative;
        overflow: hidden;
        padding: 21px;
        border: 1px solid #eee4df;
        border-radius: 17px;
        background: #fff;
        transition: border-color .25s ease, transform .25s ease, box-shadow .25s ease;
    }

    .pickup-item::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(180deg, var(--peach), var(--pink));
        opacity: .8;
    }

    #riwayat-pengambilan .pickup-item::before {
        background: linear-gradient(180deg, #9cc39e, #6f9b78);
    }

    .pickup-item:hover {
        border-color: #d9b5b5;
        transform: translateY(-2px);
        box-shadow: 0 9px 22px rgba(73, 57, 54, .055);
    }

    .pickup-item-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
    }

    .pickup-order {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 850;
        letter-spacing: .7px;
    }

    .pickup-item h4 {
        margin: 0;
        color: var(--ink);
        font-size: 16px;
        font-weight: 800;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .pickup-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 13px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pickup-badge.ready {
        border: 1px solid #f0dfc9;
        background: linear-gradient(120deg, #fff5e9, #fff0e4);
        color: #a56d37;
    }

    .pickup-badge.taken {
        border: 1px solid #d5e9d8;
        background: linear-gradient(120deg, #edf7ed, #e8f3eb);
        color: #47835a;
    }

    .pickup-badge-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        box-shadow: 0 0 0 3px rgba(255,255,255,.5);
    }

    /* DETAILS */
    .pickup-details {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        padding: 17px 0;
        border-top: 1px solid #f1eae6;
        border-bottom: 1px solid #f1eae6;
    }

    .detail-box {
        min-width: 0;
        padding: 13px;
        border: 1px solid #f0e8e3;
        border-radius: 12px;
        background: #fffaf7;
    }

    .detail-box:nth-child(2) {
        border-color: #eae2ed;
        background: #faf7fc;
    }

    .detail-box:nth-child(3) {
        border-color: #eee6d5;
        background: #fffbf1;
    }

    .detail-label {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 8px;
        color: #a18d87;
        font-size: 10px;
        font-weight: 600;
    }

    .detail-label .material-symbols-rounded {
        color: var(--mauve);
        font-size: 15px;
    }

    .detail-value {
        color: #594641;
        font-size: 12px;
        font-weight: 800;
        overflow-wrap: anywhere;
        line-height: 1.5;
    }

    /* NOTE */
    .pickup-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px;
        margin-top: 16px;
        border: 1px solid #f0e5d9;
        border-radius: 13px;
        background: linear-gradient(110deg, #fcf7f0, #fff8f5);
        color: #896e60;
        font-size: 11px;
        line-height: 1.8;
    }

    .pickup-note-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 30px;
        height: 30px;
        border: 1px solid #efdfca;
        border-radius: 9px;
        background: #f8ead8;
        color: #aa8050;
        font-size: 16px;
    }

    /* EMPTY STATE */
    .pickup-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 48px 20px;
        text-align: center;
        border: 1px dashed #e5d5cf;
        border-radius: 17px;
        background:
            radial-gradient(circle at 15% 10%, rgba(232,180,159,.10), transparent 30%),
            radial-gradient(circle at 90% 90%, rgba(148,113,143,.09), transparent 30%),
            #fffaf7;
    }

    .pickup-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 76px;
        height: 76px;
        margin-bottom: 17px;
        border: 1px solid #eddde7;
        border-radius: 23px;
        background: linear-gradient(145deg, #f8e7e9, #f0e9f4, #fff0e7);
        color: var(--pink-dark);
        font-size: 34px;
    }

    .pickup-empty h4 {
        margin: 0 0 8px;
        color: #594641;
        font-size: 15px;
        font-weight: 800;
    }

    .pickup-empty p {
        max-width: 390px;
        margin: 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.9;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .pickup-banner {
            padding: 28px;
        }

        .pickup-section {
            padding: 22px;
        }
    }

    @media (max-width: 650px) {
        .pickup-page {
            gap: 19px;
        }

        .pickup-banner {
            min-height: auto;
            padding: 25px 22px;
            border-radius: 18px;
        }

        .pickup-banner h2 {
            font-size: 22px;
        }

        .pickup-banner p {
            font-size: 11px;
        }

        .pickup-banner-icon {
            width: 68px;
            height: 68px;
            border-radius: 19px;
            font-size: 31px;
        }

        .pickup-summary {
            gap: 12px;
        }

        .summary-card {
            min-height: 100px;
            gap: 11px;
            padding: 15px;
            border-radius: 15px;
        }

        .summary-icon {
            width: 45px;
            height: 45px;
            border-radius: 13px;
            font-size: 21px;
        }

        .summary-value {
            font-size: 24px;
        }

        .summary-label {
            font-size: 10px;
            line-height: 1.5;
        }

        .summary-description {
            font-size: 9px;
        }

        .pickup-section {
            padding: 18px;
            border-radius: 17px;
        }

        .section-heading {
            margin-bottom: 17px;
        }

        .section-heading h3 {
            font-size: 14px;
        }

        .section-heading p {
            font-size: 10px;
        }

        .section-heading-icon {
            width: 39px;
            height: 39px;
        }

        .section-count {
            min-width: auto;
            padding: 7px 10px;
            font-size: 9px;
        }

        .pickup-item {
            padding: 17px;
        }

        .pickup-details {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .pickup-item h4 {
            font-size: 14px;
        }
    }

    @media (max-width: 420px) {
        .pickup-banner-icon {
            display: none;
        }

        .pickup-summary {
            grid-template-columns: 1fr;
        }

        .summary-card {
            min-height: 85px;
        }

        .pickup-item-top {
            flex-direction: column;
            align-items: flex-start;
        }

        .pickup-badge {
            font-size: 9px;
        }

        .section-heading {
            align-items: flex-start;
        }

        .detail-box {
            padding: 11px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .pickup-page,
        .pickup-banner,
        .pickup-banner-icon,
        .pickup-banner::before,
        .pickup-banner::after,
        .pickup-item,
        .summary-card {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="pickup-page">

    {{-- BANNER --}}
    <div class="pickup-banner">
        <div class="pickup-banner-content">
            <div class="pickup-eyebrow">
                <span class="material-symbols-rounded">auto_awesome</span>
                <span>JAITIN CUSTOMER AREA</span>
            </div>

            <h2>Pengambilan Pesanan</h2>

            <p>
                Semua informasi pesanan yang sudah selesai dikerjakan
                dan riwayat pengambilan Anda tersedia di sini.
                Pastikan untuk mengambil pesanan setelah status berubah
                menjadi Siap Diambil.
            </p>
        </div>

        <div class="pickup-banner-icon">
            <span class="material-symbols-rounded">inventory_2</span>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="pickup-summary">

        <div class="summary-card">
            <div class="summary-icon ready">
                <span class="material-symbols-rounded">package_2</span>
            </div>
            <div class="summary-content">
                <div class="summary-label">Menunggu Pengambilan</div>
                <div class="summary-value">{{ $siapDiambil->count() }}</div>
                <div class="summary-description">Pesanan siap dibawa pulang</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon taken">
                <span class="material-symbols-rounded">task_alt</span>
            </div>
            <div class="summary-content">
                <div class="summary-label">Sudah Diambil</div>
                <div class="summary-value">{{ $sudahDiambil->count() }}</div>
                <div class="summary-description">Pesanan berhasil diambil</div>
            </div>
        </div>

    </div>

    {{-- PESANAN SIAP DIAMBIL --}}
    <section class="pickup-section" id="pesanan-siap-diambil">

        <div class="section-heading">
            <div class="section-heading-left">
                <div class="section-heading-icon">
                    <span class="material-symbols-rounded">inventory_2</span>
                </div>
                <div>
                    <h3>Pesanan Siap Diambil</h3>
                    <p>Pesanan yang sudah selesai dikerjakan.</p>
                </div>
            </div>

            <span class="section-count">
                <span class="material-symbols-rounded">shopping_bag</span>
                {{ $siapDiambil->count() }} Pesanan
            </span>
        </div>

        @forelse($siapDiambil as $item)

            <div class="pickup-item">

                <div class="pickup-item-top">
                    <div>
                        <div class="pickup-order">
                            <span class="material-symbols-rounded">receipt_long</span>
                            PESANAN #{{ $item->id_pesanan }}
                        </div>

                        <h4>{{ $item->jenis_pakaian ?? 'Pesanan Jahit' }}</h4>
                    </div>

                    <span class="pickup-badge ready">
                        <span class="pickup-badge-dot"></span>
                        Siap Diambil
                    </span>
                </div>

                <div class="pickup-details">

                    <div class="detail-box">
                        <div class="detail-label">
                            <span class="material-symbols-rounded">layers</span>
                            Jumlah Pesanan
                        </div>
                        <div class="detail-value">
                            {{ $item->jumlah ?? 0 }} pcs
                        </div>
                    </div>

                    <div class="detail-box">
                        <div class="detail-label">
                            <span class="material-symbols-rounded">calendar_month</span>
                            Tanggal Pesan
                        </div>
                        <div class="detail-value">
                            {{ $item->tanggal_pesan
                                ? \Carbon\Carbon::parse($item->tanggal_pesan)->format('d M Y')
                                : '-' }}
                        </div>
                    </div>

                    <div class="detail-box">
                        <div class="detail-label">
                            <span class="material-symbols-rounded">event_available</span>
                            Estimasi Selesai
                        </div>
                        <div class="detail-value">
                            {{ $item->estimasi_selesai
                                ? \Carbon\Carbon::parse($item->estimasi_selesai)->format('d M Y')
                                : '-' }}
                        </div>
                    </div>

                </div>

                <div class="pickup-note">
                    <div class="pickup-note-icon">
                        <span class="material-symbols-rounded">location_on</span>
                    </div>
                    <div>
                        Pesanan Anda sudah selesai. Silakan datang ke
                        Toko Jahit Lina untuk melakukan pengambilan.
                        Jika masih ada sisa pembayaran, silakan selesaikan
                        sebelum pesanan dibawa pulang.
                    </div>
                </div>

            </div>

        @empty

            <div class="pickup-empty">
                <div class="pickup-empty-icon">
                    <span class="material-symbols-rounded">inventory_2</span>
                </div>
                <h4>Belum Ada Pesanan Siap Diambil</h4>
                <p>
                    Pesanan yang sudah selesai dikerjakan akan muncul
                    di halaman ini. Silakan pantau kembali nanti.
                </p>
            </div>

        @endforelse

    </section>

    {{-- RIWAYAT PENGAMBILAN --}}
    <section class="pickup-section" id="riwayat-pengambilan">

        <div class="section-heading">
            <div class="section-heading-left">
                <div class="section-heading-icon">
                    <span class="material-symbols-rounded">task_alt</span>
                </div>
                <div>
                    <h3>Riwayat Pengambilan</h3>
                    <p>Daftar pesanan yang sudah Anda ambil.</p>
                </div>
            </div>

            <span class="section-count">
                <span class="material-symbols-rounded">check_circle</span>
                {{ $sudahDiambil->count() }} Pesanan
            </span>
        </div>

        @forelse($sudahDiambil as $item)

            <div class="pickup-item">

                <div class="pickup-item-top">
                    <div>
                        <div class="pickup-order">
                            <span class="material-symbols-rounded">receipt_long</span>
                            PESANAN #{{ $item->id_pesanan }}
                        </div>

                        <h4>{{ $item->jenis_pakaian ?? 'Pesanan Jahit' }}</h4>
                    </div>

                    <span class="pickup-badge taken">
                        <span class="pickup-badge-dot"></span>
                        Sudah Diambil
                    </span>
                </div>

                <div class="pickup-details">

                    <div class="detail-box">
                        <div class="detail-label">
                            <span class="material-symbols-rounded">layers</span>
                            Jumlah Pesanan
                        </div>
                        <div class="detail-value">
                            {{ $item->jumlah ?? 0 }} pcs
                        </div>
                    </div>

                    <div class="detail-box">
                        <div class="detail-label">
                            <span class="material-symbols-rounded">calendar_month</span>
                            Tanggal Pesan
                        </div>
                        <div class="detail-value">
                            {{ $item->tanggal_pesan
                                ? \Carbon\Carbon::parse($item->tanggal_pesan)->format('d M Y')
                                : '-' }}
                        </div>
                    </div>

                    <div class="detail-box">
                        <div class="detail-label">
                            <span class="material-symbols-rounded">payments</span>
                            Total Harga
                        </div>
                        <div class="detail-value">
                            Rp {{ number_format((float) $item->total_harga, 0, ',', '.') }}
                        </div>
                    </div>

                </div>

            </div>

        @empty

            <div class="pickup-empty">
                <div class="pickup-empty-icon">
                    <span class="material-symbols-rounded">content_cut</span>
                </div>
                <h4>Belum Ada Riwayat Pengambilan</h4>
                <p>
                    Pesanan yang sudah diambil akan tercatat otomatis
                    di bagian riwayat ini.
                </p>
            </div>

        @endforelse

    </section>

</div>

@endsection
