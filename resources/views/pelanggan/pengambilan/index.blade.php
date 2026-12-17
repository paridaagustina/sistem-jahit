
@extends('layouts.pelanggan')

@section('title', 'Pengambilan Pesanan - JAITIN')
@section('page-title', 'Pengambilan Pesanan')
@section('page-description', 'Pantau pesanan yang sudah selesai dan riwayat pengambilan Anda.')

@section('content')

<style>
    .pickup-page {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e5e3;
        --cream: #fffaf5;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;
        color: var(--ink);
        display: flex;
        flex-direction: column;
        gap: 25px;
        padding-bottom: 25px;
        animation: pickupFade .5s ease;
    }

    .pickup-page *,
    .pickup-page *::before,
    .pickup-page *::after {
        box-sizing: border-box;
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

    /* BANNER */
    .pickup-banner {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 185px;
        padding: 32px 36px;
        border-radius: 22px;
        background: linear-gradient(
            115deg,
            #a9747b 0%,
            #b8898d 52%,
            #d6a9a4 100%
        );
        color: #fff;
        box-shadow: 0 12px 30px rgba(150, 105, 110, .16);
    }

    .pickup-banner::before,
    .pickup-banner::after {
        content: "";
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        background: rgba(255,255,255,.09);
        pointer-events: none;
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
        margin-bottom: 13px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .pickup-banner h2 {
        margin: 0 0 11px;
        color: #fff;
        font-size: clamp(22px, 3vw, 29px);
        font-weight: 750;
        line-height: 1.3;
        letter-spacing: -.5px;
    }

    .pickup-banner p {
        max-width: 570px;
        margin: 0;
        color: rgba(255,255,255,.91);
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
        width: 100px;
        height: 100px;
        border: 1px solid rgba(255,255,255,.28);
        border-radius: 28px;
        background: rgba(255,255,255,.15);
        color: #fff;
        font-size: 46px;
        transform: rotate(-5deg);
        box-shadow: 0 10px 25px rgba(91, 56, 61, .08);
    }

    /* SUMMARY */
    .pickup-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .summary-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 18px;
        min-height: 112px;
        padding: 23px;
        border: 1px solid var(--border);
        border-radius: 18px;
        background: #fffdfb;
        box-shadow: 0 5px 18px rgba(73, 57, 54, .035);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .summary-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(73, 57, 54, .08);
    }

    .summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 55px;
        height: 55px;
        flex-shrink: 0;
        border-radius: 17px;
        font-size: 25px;
    }

    .summary-icon.ready {
        background: #f8eee4;
        color: #ad795d;
    }

    .summary-icon.taken {
        background: #e9f3e9;
        color: #57916a;
    }

    .summary-label {
        margin-bottom: 7px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 500;
    }

    .summary-value {
        color: var(--ink);
        font-size: 28px;
        font-weight: 750;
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
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 13px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 19px;
    }

    .section-heading h3 {
        margin: 0;
        color: var(--ink);
        font-size: 16px;
        font-weight: 750;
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
        min-width: 85px;
        padding: 8px 13px;
        border: 1px solid #eddbd9;
        border-radius: 30px;
        background: #faf0ee;
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* ORDER LIST */
    .pickup-list {
        display: grid;
        gap: 16px;
    }

    .pickup-item {
        padding: 21px;
        border: 1px solid #eee4df;
        border-radius: 16px;
        background: #fff;
        transition: border-color .25s ease, transform .25s ease, box-shadow .25s ease;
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
        font-weight: 800;
        letter-spacing: .7px;
    }

    .pickup-item h4 {
        margin: 0;
        color: var(--ink);
        font-size: 16px;
        font-weight: 750;
        line-height: 1.5;
    }

    .pickup-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 13px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .pickup-badge.ready {
        border: 1px solid #f0dfc9;
        background: #fff5e9;
        color: #a56d37;
    }

    .pickup-badge.taken {
        border: 1px solid #d5e9d8;
        background: #edf7ed;
        color: #47835a;
    }

    .pickup-badge-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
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
        padding: 2px 5px;
    }

    .detail-label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        color: #a18d87;
        font-size: 10px;
        font-weight: 500;
    }

    .detail-value {
        color: #594641;
        font-size: 12px;
        font-weight: 700;
        overflow-wrap: anywhere;
        line-height: 1.5;
    }

    .pickup-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 15px;
        margin-top: 16px;
        border: 1px solid #f0e5d9;
        border-radius: 12px;
        background: #fcf7f0;
        color: #896e60;
        font-size: 11px;
        line-height: 1.8;
    }

    .pickup-note-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 27px;
        height: 27px;
        border-radius: 8px;
        background: #f3e7d8;
        font-size: 13px;
    }

    /* EMPTY STATE */
    .pickup-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 43px 20px;
        text-align: center;
        border: 1px dashed #e5d5cf;
        border-radius: 16px;
        background: #fffaf7;
    }

    .pickup-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 72px;
        height: 72px;
        margin-bottom: 17px;
        border-radius: 22px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 31px;
    }

    .pickup-empty h4 {
        margin: 0 0 8px;
        color: #594641;
        font-size: 14px;
        font-weight: 750;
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
            width: 65px;
            height: 65px;
            border-radius: 19px;
            font-size: 30px;
        }

        .pickup-summary {
            gap: 12px;
        }

        .summary-card {
            min-height: 95px;
            gap: 11px;
            padding: 15px;
            border-radius: 15px;
        }

        .summary-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            font-size: 20px;
        }

        .summary-value {
            font-size: 23px;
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
            width: 38px;
            height: 38px;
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
            gap: 17px 10px;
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
    }

    @media (prefers-reduced-motion: reduce) {
        .pickup-page,
        .pickup-item,
        .summary-card {
            animation: none;
            transition: none;
        }
    }
</style>

<div class="pickup-page">

    {{-- BANNER --}}
    <div class="pickup-banner">
        <div class="pickup-banner-content">
            <div class="pickup-eyebrow">
                <span>✦</span>
                <span>JAITIN CUSTOMER AREA</span>
            </div>

            <h2>Pengambilan Pesanan </h2>

            <p>
                Semua informasi pesanan yang sudah selesai dikerjakan
                dan riwayat pengambilan Anda tersedia di sini.
                Pastikan untuk mengambil pesanan setelah status berubah
                menjadi Siap Diambil.
            </p>
        </div>

        <div class="pickup-banner-icon">📦</div>
    </div>

    {{-- RINGKASAN --}}
    <div class="pickup-summary">

        <div class="summary-card">
            <div class="summary-icon ready">📦</div>
            <div>
                <div class="summary-label">Menunggu Pengambilan</div>
                <div class="summary-value">{{ $siapDiambil->count() }}</div>
                <div class="summary-description">Pesanan siap dibawa pulang</div>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon taken">✓</div>
            <div>
                <div class="summary-label">Sudah Diambil</div>
                <div class="summary-value">{{ $sudahDiambil->count() }}</div>
                <div class="summary-description">Pesanan berhasil diambil</div>
            </div>
        </div>

    </div>

    {{-- PESANAN SIAP DIAMBIL --}}
    <section class="pickup-section">

        <div class="section-heading">
            <div class="section-heading-left">
                <div class="section-heading-icon">📦</div>
                <div>
                    <h3>Pesanan Siap Diambil</h3>
                    <p>Pesanan yang sudah selesai dikerjakan.</p>
                </div>
            </div>

            <span class="section-count">
                {{ $siapDiambil->count() }} Pesanan
            </span>
        </div>

        @forelse($siapDiambil as $item)

            <div class="pickup-item">

                <div class="pickup-item-top">
                    <div>
                        <div class="pickup-order">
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
                        <div class="detail-label">Jumlah Pesanan</div>
                        <div class="detail-value">
                            {{ $item->jumlah ?? 0 }} pcs
                        </div>
                    </div>

                    <div class="detail-box">
                        <div class="detail-label">Tanggal Pesan</div>
                        <div class="detail-value">
                            {{ $item->tanggal_pesan
                                ? \Carbon\Carbon::parse($item->tanggal_pesan)->format('d M Y')
                                : '-' }}
                        </div>
                    </div>

                    <div class="detail-box">
                        <div class="detail-label">Estimasi Selesai</div>
                        <div class="detail-value">
                            {{ $item->estimasi_selesai
                                ? \Carbon\Carbon::parse($item->estimasi_selesai)->format('d M Y')
                                : '-' }}
                        </div>
                    </div>

                </div>

                <div class="pickup-note">
                    <div class="pickup-note-icon">📍</div>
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
                <div class="pickup-empty-icon">📦</div>
                <h4>Belum Ada Pesanan Siap Diambil</h4>
                <p>
                    Pesanan yang sudah selesai dikerjakan akan muncul
                    di halaman ini. Silakan pantau kembali nanti.
                </p>
            </div>

        @endforelse

    </section>

    {{-- RIWAYAT PENGAMBILAN --}}
    <section class="pickup-section">

        <div class="section-heading">
            <div class="section-heading-left">
                <div class="section-heading-icon">✓</div>
                <div>
                    <h3>Riwayat Pengambilan</h3>
                    <p>Daftar pesanan yang sudah Anda ambil.</p>
                </div>
            </div>

            <span class="section-count">
                {{ $sudahDiambil->count() }} Pesanan
            </span>
        </div>

        @forelse($sudahDiambil as $item)

            <div class="pickup-item">

                <div class="pickup-item-top">
                    <div>
                        <div class="pickup-order">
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
                        <div class="detail-label">Jumlah Pesanan</div>
                        <div class="detail-value">
                            {{ $item->jumlah ?? 0 }} pcs
                        </div>
                    </div>

                    <div class="detail-box">
                        <div class="detail-label">Tanggal Pesan</div>
                        <div class="detail-value">
                            {{ $item->tanggal_pesan
                                ? \Carbon\Carbon::parse($item->tanggal_pesan)->format('d M Y')
                                : '-' }}
                        </div>
                    </div>

                    <div class="detail-box">
                        <div class="detail-label">Total Harga</div>
                        <div class="detail-value">
                            Rp {{ number_format((float) $item->total_harga, 0, ',', '.') }}
                        </div>
                    </div>

                </div>

            </div>

        @empty

            <div class="pickup-empty">
                <div class="pickup-empty-icon">🧵</div>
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
