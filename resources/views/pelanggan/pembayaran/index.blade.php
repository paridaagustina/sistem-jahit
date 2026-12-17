
@extends('layouts.pelanggan')

@section('title', 'Pembayaran Saya - JAITIN')
@section('page-title', 'Pembayaran Saya')
@section('page-description', 'Pantau riwayat transaksi, pembayaran DP, dan pelunasan pesanan jahitan Anda.')

@section('styles')
<style>
    .payment-page {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e5e3;
        --pink-pale: #fff2ef;
        --cream: #fffaf5;
        --cream-dark: #f7eee7;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;

        width: 100%;
        min-width: 0;
        color: var(--ink);
        animation: paymentEnter .65s ease both;
    }

    .payment-page *,
    .payment-page *::before,
    .payment-page *::after {
        box-sizing: border-box;
    }

    @keyframes paymentEnter {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes paymentFadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes paymentFloat {
        0%, 100% { transform: translateY(0) rotate(0); }
        50% { transform: translateY(-8px) rotate(4deg); }
    }

    @keyframes paymentPulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(255,255,255,.16); }
        50% { box-shadow: 0 0 0 9px rgba(255,255,255,0); }
    }

    /* BANNER */
    .payment-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 195px;
        padding: clamp(25px, 3vw, 36px);
        margin-bottom: 30px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 24px;
        background: linear-gradient(120deg, #a9747b 0%, #b8898d 48%, #d6a9a4 100%);
        color: #fff;
        box-shadow: 0 12px 30px rgba(184,137,141,.18);
        animation: paymentFadeUp .65s ease both;
    }

    .payment-hero::before,
    .payment-hero::after {
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .payment-hero::before {
        width: 260px;
        height: 260px;
        top: -135px;
        right: -45px;
        background: rgba(255,255,255,.13);
    }

    .payment-hero::after {
        width: 175px;
        height: 175px;
        right: 180px;
        bottom: -120px;
        background: rgba(255,255,255,.09);
    }

    .payment-hero-content {
        position: relative;
        z-index: 1;
        flex: 1;
        min-width: 0;
        max-width: 650px;
    }

    .payment-hero-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        margin-bottom: 14px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.15);
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .8px;
    }

    .payment-hero h2 {
        margin: 0;
        color: #fff;
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(26px, 3vw, 35px);
        font-weight: 700;
        line-height: 1.3;
    }

    .payment-hero p {
        max-width: 550px;
        margin: 11px 0 0;
        color: #fff8f6;
        font-size: 13px;
        line-height: 1.9;
    }

    .payment-hero-art {
        position: relative;
        z-index: 1;
        display: grid;
        place-items: center;
        flex: 0 0 105px;
        width: 105px;
        height: 105px;
        border: 1px solid rgba(255,255,255,.45);
        border-radius: 28px;
        background: rgba(255,255,255,.16);
        box-shadow: 0 10px 25px rgba(72,43,45,.09);
        font-size: 48px;
        animation: paymentFloat 4s ease-in-out infinite;
    }

    /* HEADING */
    .payment-toolbar {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 18px;
    }

    .payment-intro h2 {
        margin: 0;
        color: #59433d;
        font-size: 20px;
        font-weight: 800;
        letter-spacing: -.3px;
    }

    .payment-intro p {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .payment-total-badge {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 9px 14px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--cream);
        color: var(--pink-dark);
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .payment-total-badge span:first-child {
        display: grid;
        place-items: center;
        width: 30px;
        height: 30px;
        border-radius: 9px;
        background: var(--pink-soft);
    }

    /* ALERT */
    .payment-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 16px;
        margin-bottom: 18px;
        border: 1px solid;
        border-radius: 13px;
        font-size: 13px;
        line-height: 1.7;
        animation: paymentFadeUp .45s ease both;
    }

    .payment-alert > span {
        display: grid;
        place-items: center;
        flex: 0 0 24px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: rgba(255,255,255,.6);
        font-weight: 900;
    }

    .payment-alert.success {
        color: #875d64;
        background: #f9eceb;
        border-color: #ebd1d0;
    }

    .payment-alert.error {
        color: #984b58;
        background: #fff0ef;
        border-color: #f0d2ce;
    }

    .payment-alert.warning {
        color: #87651e;
        background: #fff5e6;
        border-color: #f0dfbd;
    }

    /* SUMMARY */
    .payment-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 30px;
    }

    .payment-summary-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
        padding: 22px;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: var(--cream);
        box-shadow: 0 5px 18px rgba(90,62,49,.035);
        animation: paymentFadeUp .6s ease both;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .payment-summary-card:nth-child(1) { animation-delay: .08s; }
    .payment-summary-card:nth-child(2) { animation-delay: .16s; }
    .payment-summary-card:nth-child(3) { animation-delay: .24s; }

    .payment-summary-card::after {
        position: absolute;
        top: -45px;
        right: -40px;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: rgba(184,137,141,.07);
        content: "";
        transition: transform .3s ease;
    }

    .payment-summary-card:hover {
        transform: translateY(-5px);
        border-color: #d8b7b6;
        box-shadow: 0 12px 25px rgba(90,62,49,.08);
    }

    .payment-summary-card:hover::after {
        transform: scale(1.5);
    }

    .payment-summary-icon {
        position: relative;
        z-index: 1;
        display: grid;
        place-items: center;
        flex: 0 0 52px;
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: #f5e2e3;
        color: var(--pink-dark);
        font-size: 23px;
        transition: transform .3s ease;
    }

    .payment-summary-card:hover .payment-summary-icon {
        transform: rotate(-8deg) scale(1.08);
    }

    .payment-summary-info {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .payment-summary-info p {
        margin: 0 0 7px;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .payment-summary-info h3 {
        margin: 0;
        color: #59433d;
        font-size: clamp(18px, 2vw, 23px);
        font-weight: 850;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    /* TABLE SECTION */
    .payment-section {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 8px 25px rgba(90,62,49,.045);
        animation: paymentFadeUp .7s .2s ease both;
    }

    .payment-section-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 22px 24px;
        border-bottom: 1px solid #f0e4dd;
        background: linear-gradient(110deg, #fffaf5, #f8eae8);
    }

    .payment-section-icon {
        display: grid;
        place-items: center;
        flex: 0 0 46px;
        width: 46px;
        height: 46px;
        border-radius: 15px;
        background: #f5e2e3;
        font-size: 22px;
        animation: paymentPulse 3s ease infinite;
    }

    .payment-section-header h3 {
        margin: 0;
        color: #59433d;
        font-size: 15px;
        font-weight: 800;
    }

    .payment-section-header p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .payment-table-wrap {
        width: 100%;
        overflow-x: auto;
        overscroll-behavior-x: contain;
        scrollbar-width: thin;
        scrollbar-color: #d6b7b3 #fbf2ed;
    }

    .payment-table {
        width: 100%;
        min-width: 950px;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
    }

    .payment-table th {
        padding: 15px 16px;
        background: #f8eeeb;
        color: #795e59;
        font-size: 11px;
        font-weight: 850;
        text-transform: uppercase;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    .payment-table td {
        padding: 17px 16px;
        border-bottom: 1px solid #f2e8e2;
        color: #604e48;
        font-size: 12px;
        vertical-align: middle;
    }

    .payment-table tbody tr {
        transition: background .2s ease;
        animation: paymentFadeUp .45s ease both;
    }

    .payment-table tbody tr:nth-child(1) { animation-delay: .04s; }
    .payment-table tbody tr:nth-child(2) { animation-delay: .09s; }
    .payment-table tbody tr:nth-child(3) { animation-delay: .14s; }
    .payment-table tbody tr:nth-child(4) { animation-delay: .19s; }
    .payment-table tbody tr:nth-child(5) { animation-delay: .24s; }

    .payment-table tbody tr:hover {
        background: #fff7f4;
    }

    .payment-table tbody tr:last-child td {
        border-bottom: 0;
    }

    /* BARIS TRANSAKSI YANG DISEMBUNYIKAN */
    .payment-table tbody tr.payment-hidden-row {
        display: none;
    }

    .transaction-id {
        color: var(--pink-dark);
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .transaction-order {
        color: var(--ink);
        font-weight: 850;
    }

    .transaction-name {
        display: block;
        margin-top: 5px;
        color: var(--muted);
        font-size: 11px;
        white-space: normal;
    }

    .payment-type {
        display: inline-block;
        padding: 7px 10px;
        border: 1px solid #eadbd2;
        border-radius: 9px;
        background: #f7e9e6;
        color: #895f65;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .payment-amount {
        color: #68474c !important;
        font-weight: 850;
        white-space: nowrap;
    }

    .payment-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 11px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 800;
        line-height: 1.4;
        white-space: nowrap;
    }

    .payment-status::before {
        width: 7px;
        height: 7px;
        flex: 0 0 7px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .payment-status.success {
        color: #875d64;
        background: #f5e5e6;
    }

    .payment-status.pending {
        color: #987342;
        background: #fff1dc;
    }

    .payment-status.failed {
        color: #a34e58;
        background: #fce8e8;
    }

    .payment-status.neutral {
        color: #786761;
        background: #eee9e6;
    }

    /* TOMBOL LIHAT SEMUA */
    .payment-show-more-wrap {
        display: flex;
        justify-content: center;
        padding: 20px;
        border-top: 1px solid #f2e8e2;
        background: #fffdfb;
    }

    .payment-show-more {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-width: 190px;
        padding: 12px 20px;
        border: 1px solid #d9b9b9;
        border-radius: 11px;
        background: #f8eae8;
        color: #895f65;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: .25s ease;
    }

    .payment-show-more:hover {
        transform: translateY(-2px);
        border-color: var(--pink);
        background: var(--pink);
        color: #fff;
        box-shadow: 0 7px 16px rgba(184,137,141,.2);
    }

    .payment-show-more .show-more-arrow {
        display: inline-block;
        font-size: 15px;
        transition: transform .25s ease;
    }

    .payment-show-more.expanded .show-more-arrow {
        transform: rotate(180deg);
    }

    /* EMPTY STATE */
    .payment-empty {
        padding: 55px 20px !important;
        text-align: center;
    }

    .payment-empty-icon {
        display: grid;
        place-items: center;
        width: 76px;
        height: 76px;
        margin: 0 auto 17px;
        border-radius: 23px;
        background: #f5e2e3;
        font-size: 34px;
        animation: paymentFloat 3.5s ease-in-out infinite;
    }

    .payment-empty strong {
        display: block;
        margin-bottom: 8px;
        color: #59433d;
        font-size: 16px;
        font-weight: 850;
    }

    .payment-empty p {
        max-width: 390px;
        margin: 0 auto;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.8;
        white-space: normal;
    }

    .payment-back-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        margin-top: 20px;
        padding: 12px 17px;
        border-radius: 11px;
        background: var(--pink);
        color: #fff !important;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 5px 13px rgba(184,137,141,.2);
        transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
    }

    .payment-back-link:hover {
        transform: translateY(-3px);
        background: var(--pink-dark);
        box-shadow: 0 9px 18px rgba(150,105,110,.2);
    }

    .payment-table-hint {
        display: none;
        padding: 12px 16px;
        border-top: 1px solid #f0e4dd;
        background: #fff8f5;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    @media (max-width: 1000px) {
        .payment-summary {
            gap: 12px;
        }

        .payment-summary-card {
            padding: 17px;
            gap: 11px;
        }

        .payment-summary-icon {
            flex-basis: 45px;
            width: 45px;
            height: 45px;
        }
    }

    @media (max-width: 760px) {
        .payment-hero {
            min-height: 160px;
            padding: 25px;
        }

        .payment-hero-art {
            flex-basis: 82px;
            width: 82px;
            height: 82px;
            border-radius: 23px;
            font-size: 38px;
        }

        .payment-summary {
            grid-template-columns: 1fr;
        }

        .payment-summary-card {
            padding: 18px;
        }

        .payment-section {
            border-radius: 16px;
        }

        .payment-section-header {
            padding: 18px;
        }

        .payment-table-hint {
            display: block;
        }
    }

    @media (max-width: 480px) {
        .payment-hero {
            align-items: flex-start;
            gap: 12px;
            padding: 23px 19px;
            border-radius: 19px;
        }

        .payment-hero h2 {
            font-size: 25px;
        }

        .payment-hero p {
            font-size: 12px;
        }

        .payment-hero-art {
            flex-basis: 58px;
            width: 58px;
            height: 58px;
            border-radius: 16px;
            font-size: 27px;
        }

        .payment-hero-label {
            font-size: 10px;
        }

        .payment-toolbar {
            align-items: flex-start;
            gap: 12px;
        }

        .payment-intro h2 {
            font-size: 18px;
        }

        .payment-intro p {
            font-size: 12px;
        }

        .payment-total-badge {
            padding: 8px 10px;
            font-size: 11px;
        }

        .payment-section-header {
            gap: 10px;
            padding: 16px;
        }

        .payment-section-icon {
            flex-basis: 40px;
            width: 40px;
            height: 40px;
        }

        .payment-section-header p {
            font-size: 11px;
        }

        .payment-show-more {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .payment-page *,
        .payment-page *::before,
        .payment-page *::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endsection

@section('content')
@php
    $daftarPembayaran = collect($pembayaran ?? []);

    $statusBerhasil = [
        'berhasil',
        'sukses',
        'lunas',
        'success',
        'paid',
    ];

    $statusMenunggu = [
        'menunggu verifikasi',
        'menunggu',
        'pending',
    ];

    $statusGagal = [
        'ditolak',
        'gagal',
        'failed',
        'cancelled',
        'canceled',
        'dibatalkan',
        'expire',
        'expired',
    ];

    $totalDibayar = $daftarPembayaran
        ->filter(function ($item) use ($statusBerhasil) {
            return in_array(
                strtolower(trim((string) ($item->status_pembayaran ?? ''))),
                $statusBerhasil,
                true
            );
        })
        ->sum('jumlah');

    $jumlahMenunggu = $daftarPembayaran
        ->filter(function ($item) use ($statusMenunggu) {
            return in_array(
                strtolower(trim((string) ($item->status_pembayaran ?? ''))),
                $statusMenunggu,
                true
            );
        })
        ->count();

    $jumlahTransaksi = $daftarPembayaran->count();
    $batasTampilan = 5;
@endphp

<div class="payment-page">

    {{-- BANNER --}}
    <section class="payment-hero">
        <div class="payment-hero-content">
            <div class="payment-hero-label">
                <span>✦</span>
                JAITIN PAYMENT CENTER
            </div>

            <h2>Pembayaran Saya</h2>

            <p>
                Semua transaksi pembayaran pesanan jahitan Anda tersimpan
                di sini. Pantau pembayaran DP, pelunasan, dan status transaksi
                dengan lebih mudah dan praktis.
            </p>
        </div>

        <div class="payment-hero-art" aria-hidden="true">
            💳
        </div>
    </section>

    {{-- RINGKASAN --}}
    <div class="payment-toolbar">
        <div class="payment-intro">
            <h2>Ringkasan Pembayaran</h2>
            <p>Lihat transaksi, pembayaran uang muka (DP), dan pelunasan pesanan Anda.</p>
        </div>

        <div class="payment-total-badge">
            <span aria-hidden="true">🧾</span>
            <span>{{ $jumlahTransaksi }} transaksi</span>
        </div>
    </div>

    {{-- ALERT --}}
    @if (session('success'))
        <div class="payment-alert success" role="status">
            <span aria-hidden="true">✓</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="payment-alert error" role="alert">
            <span aria-hidden="true">!</span>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if (session('warning'))
        <div class="payment-alert warning" role="status">
            <span aria-hidden="true">!</span>
            <div>{{ session('warning') }}</div>
        </div>
    @endif

    {{-- KARTU RINGKASAN --}}
    <section class="payment-summary">

        <div class="payment-summary-card">
            <div class="payment-summary-icon" aria-hidden="true">✓</div>

            <div class="payment-summary-info">
                <p>Total pembayaran berhasil</p>
                <h3>Rp {{ number_format((float) $totalDibayar, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="payment-summary-card">
            <div class="payment-summary-icon" aria-hidden="true">🧾</div>

            <div class="payment-summary-info">
                <p>Total transaksi</p>
                <h3>{{ $jumlahTransaksi }} transaksi</h3>
            </div>
        </div>

        <div class="payment-summary-card">
            <div class="payment-summary-icon" aria-hidden="true">⏳</div>

            <div class="payment-summary-info">
                <p>Menunggu pembayaran/verifikasi</p>
                <h3>{{ $jumlahMenunggu }} transaksi</h3>
            </div>
        </div>

    </section>

    {{-- RIWAYAT TRANSAKSI --}}
    <section class="payment-section" aria-labelledby="payment-history-heading">

        <div class="payment-section-header">
            <div class="payment-section-icon" aria-hidden="true">
                💳
            </div>

            <div>
                <h3 id="payment-history-heading">Riwayat Transaksi</h3>
                <p>Daftar pembayaran yang tercatat untuk pesanan Anda.</p>
            </div>
        </div>

        @if ($daftarPembayaran->isEmpty())

            <div class="payment-empty">
                <div class="payment-empty-icon" aria-hidden="true">
                    🧾
                </div>

                <strong>Belum Ada Riwayat Pembayaran</strong>

                <p>
                    Transaksi pembayaran akan muncul di halaman ini
                    setelah Anda memulai pembayaran pesanan.
                </p>

                <a href="{{ route('pelanggan.pesanan.index') }}" class="payment-back-link">
                    Lihat Pesanan Saya
                    <span aria-hidden="true">→</span>
                </a>
            </div>

        @else

            <div
                class="payment-table-wrap"
                role="region"
                tabindex="0"
                aria-label="Tabel riwayat pembayaran. Geser secara horizontal untuk melihat semua kolom."
            >
                <table class="payment-table">
                    <thead>
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">ID Transaksi</th>
                            <th scope="col">Pesanan</th>
                            <th scope="col">Jenis Pembayaran</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Metode</th>
                            <th scope="col">Nominal</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($daftarPembayaran as $item)
                            @php
                                $status = strtolower(trim((string) ($item->status_pembayaran ?? '')));
                                $statusClass = 'neutral';

                                if (in_array($status, $statusBerhasil, true)) {
                                    $statusClass = 'success';
                                } elseif (in_array($status, $statusMenunggu, true)) {
                                    $statusClass = 'pending';
                                } elseif (in_array($status, $statusGagal, true)) {
                                    $statusClass = 'failed';
                                }

                                $tanggalTampil = '-';

                                if (!empty($item->tanggal_pembayaran)) {
                                    try {
                                        $tanggalTampil = \Illuminate\Support\Carbon::parse(
                                            $item->tanggal_pembayaran
                                        )->format('d M Y, H:i');
                                    } catch (\Throwable $e) {
                                        $tanggalTampil = '-';
                                    }
                                }
                            @endphp

                            <tr class="{{ $loop->iteration > $batasTampilan ? 'payment-hidden-row' : '' }}">
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <span class="transaction-id">
                                        {{ $item->transaksi_id ?: '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="transaction-order">
                                        #{{ $item->id_pesanan ?? '-' }}
                                    </span>

                                    @if ($item->pesanan)
                                        <span class="transaction-name">
                                            {{ $item->pesanan->jenis_pakaian ?? 'Pesanan jahit' }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="payment-type">
                                        {{ $item->jenis_pembayaran ?: '-' }}
                                    </span>
                                </td>

                                <td>{{ $tanggalTampil }}</td>

                                <td>{{ $item->metode_pembayaran ?: '-' }}</td>

                                <td class="payment-amount">
                                    Rp {{ number_format((float) ($item->jumlah ?? 0), 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="payment-status {{ $statusClass }}">
                                        {{ $item->status_pembayaran ?: 'Belum ada status' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- PETUNJUK TABEL --}}
            <div class="payment-table-hint">
                <span aria-hidden="true">↔</span>
                Geser tabel ke samping untuk melihat seluruh kolom transaksi.
            </div>

            {{-- TOMBOL LIHAT SEMUA --}}
            @if ($jumlahTransaksi > $batasTampilan)
                <div class="payment-show-more-wrap">
                    <button
                        type="button"
                        class="payment-show-more"
                        id="paymentShowMore"
                        aria-expanded="false"
                    >
                        <span id="paymentShowMoreText">Lihat Semua Riwayat</span>
                        <span class="show-more-arrow" aria-hidden="true">⌄</span>
                    </button>
                </div>
            @endif

        @endif

    </section>

</div>

{{-- JAVASCRIPT LIHAT SEMUA --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const button = document.getElementById('paymentShowMore');

    if (!button) return;

    const hiddenRows = document.querySelectorAll(
        '.payment-table tbody tr.payment-hidden-row'
    );

    const buttonText = document.getElementById('paymentShowMoreText');

    let isExpanded = false;

    button.addEventListener('click', function () {
        isExpanded = !isExpanded;

        hiddenRows.forEach(function (row) {
            row.style.display = isExpanded ? 'table-row' : 'none';
        });

        button.classList.toggle('expanded', isExpanded);
        button.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');

        buttonText.textContent = isExpanded
            ? 'Tampilkan Lebih Sedikit'
            : 'Lihat Semua Riwayat';
    });
});
</script>
@endsection
