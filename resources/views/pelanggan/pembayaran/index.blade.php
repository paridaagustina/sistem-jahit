
@extends('layouts.pelanggan')

@section('title', 'Pembayaran Saya - JAITIN')
@section('page-title', 'Pembayaran Saya')
@section('page-description', 'Pantau riwayat transaksi, pembayaran DP, dan pelunasan pesanan jahitan Anda.')

@section('styles')
<style>
    .payment-page {
        --pink: #b87983;
        --pink-dark: #965d6a;
        --pink-deep: #794956;
        --pink-soft: #f8e3e5;
        --cream: #fffaf5;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;
        --mauve: #94718f;
        --peach: #e8b49f;
        --gold: #d6b779;
        --sage: #7b9b83;

        width: 100%;
        min-width: 0;
        color: var(--ink);
        animation: paymentEnter .55s ease both;
    }

    .payment-page *,
    .payment-page *::before,
    .payment-page *::after {
        box-sizing: border-box;
    }

    .payment-page .material-symbols-rounded {
        font-size: inherit;
        line-height: 1;
        vertical-align: middle;
        font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
    }

    @keyframes paymentEnter {
        from { opacity: 0; transform: translateY(14px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes paymentFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }

    /* HERO */

    .payment-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 205px;
        padding: clamp(25px, 4vw, 38px);
        margin-bottom: 30px;
        overflow: hidden;
        border-radius: 24px;
        background:
            radial-gradient(circle at 85% 20%, rgba(255,255,255,.23), transparent 25%),
            radial-gradient(circle at 65% 100%, rgba(232,180,159,.42), transparent 30%),
            linear-gradient(115deg, #895766, #b87983 48%, #d39b98);
        color: white;
        box-shadow: 0 14px 35px rgba(150,93,106,.22);
    }

    .payment-hero::before {
        position: absolute;
        z-index: -1;
        width: 290px;
        height: 290px;
        top: -155px;
        right: -50px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 50%;
        box-shadow: 0 0 0 35px rgba(255,255,255,.045),
                    0 0 0 75px rgba(255,255,255,.035);
        content: "";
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
        padding: 8px 13px;
        margin-bottom: 16px;
        border: 1px solid rgba(255,255,255,.38);
        border-radius: 30px;
        background: rgba(255,255,255,.19);
        color: white;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .payment-hero-label .material-symbols-rounded {
        font-size: 16px;
    }

    .payment-hero h2 {
        margin: 0;
        color: white;
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(27px, 3vw, 37px);
        font-weight: 700;
        line-height: 1.3;
    }

    .payment-hero p {
        max-width: 540px;
        margin: 12px 0 0;
        color: #fff5f2;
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
        border: 1px solid rgba(255,255,255,.4);
        border-radius: 30px;
        background: linear-gradient(145deg, rgba(255,255,255,.25), rgba(255,255,255,.08));
        color: white;
        font-size: 49px;
        box-shadow: 0 12px 30px rgba(74,42,51,.16);
        animation: paymentFloat 4s ease-in-out infinite;
    }

    /* ALERT */

    .payment-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 16px;
        margin-bottom: 17px;
        border: 1px solid;
        border-radius: 13px;
        font-size: 12px;
        line-height: 1.7;
    }

    .payment-alert > .material-symbols-rounded {
        flex: 0 0 23px;
        font-size: 21px;
    }

    .payment-alert.success {
        color: #487c55;
        background: #edf6ed;
        border-color: #d3e7d5;
    }

    .payment-alert.error {
        color: #a34e58;
        background: #fff0f0;
        border-color: #efd0d3;
    }

    .payment-alert.warning {
        color: #98713a;
        background: #fff5e5;
        border-color: #f0dfbd;
    }

    /* SECTION HEADING */

    .payment-toolbar {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 19px;
    }

    .payment-intro h2 {
        margin: 0;
        color: #59433d;
        font-size: 20px;
        font-weight: 850;
        letter-spacing: -.4px;
    }

    .payment-intro p {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .payment-total-badge {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 9px 13px;
        border: 1px solid #ead4d8;
        border-radius: 12px;
        background: linear-gradient(120deg, #fff7f2, #f9eaf0);
        color: var(--pink-dark);
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .payment-total-badge .material-symbols-rounded {
        display: grid;
        place-items: center;
        width: 30px;
        height: 30px;
        border-radius: 9px;
        background: #f1dce1;
        font-size: 18px;
    }

    /* SUMMARY */

    .payment-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 30px;
    }

    .payment-summary-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        padding: 19px;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 18px;
        box-shadow: 0 5px 18px rgba(90,62,49,.035);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .payment-summary-card:nth-child(1) {
        background: linear-gradient(135deg, #fff9f6, #fce8e9);
        border-color: #efd4d5;
    }

    .payment-summary-card:nth-child(2) {
        background: linear-gradient(135deg, #fffaf5, #f0e8f4);
        border-color: #e3d6e9;
    }

    .payment-summary-card:nth-child(3) {
        background: linear-gradient(135deg, #fffaf4, #eaf3e9);
        border-color: #d9e8d8;
    }

    .payment-summary-card:nth-child(4) {
        background: linear-gradient(135deg, #fffaf4, #fff0dc);
        border-color: #efdfc2;
    }

    .payment-summary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(90,62,49,.08);
    }

    .payment-summary-icon {
        display: grid;
        place-items: center;
        flex: 0 0 46px;
        width: 46px;
        height: 46px;
        border-radius: 15px;
        font-size: 23px;
    }

    .payment-summary-card:nth-child(1) .payment-summary-icon {
        background: #f2d5da;
        color: #965d6a;
    }

    .payment-summary-card:nth-child(2) .payment-summary-icon {
        background: #e7d8ed;
        color: #80618b;
    }

    .payment-summary-card:nth-child(3) .payment-summary-icon {
        background: #dcebdd;
        color: #487c55;
    }

    .payment-summary-card:nth-child(4) .payment-summary-icon {
        background: #f5e3c5;
        color: #a47a3e;
    }

    .payment-summary-info {
        min-width: 0;
    }

    .payment-summary-info p {
        margin: 0 0 7px;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .payment-summary-info h3 {
        margin: 0;
        font-size: clamp(15px, 1.5vw, 20px);
        font-weight: 850;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .payment-summary-card:nth-child(1) h3 { color: #965d6a; }
    .payment-summary-card:nth-child(2) h3 { color: #80618b; }
    .payment-summary-card:nth-child(3) h3 { color: #487c55; }
    .payment-summary-card:nth-child(4) h3 { color: #a47a3e; }

    /* INFORMATION NOTE */

    .payment-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 17px;
        margin-bottom: 28px;
        border: 1px solid #e8d9e9;
        border-radius: 13px;
        background: linear-gradient(110deg, #fff8f4, #f8f0f8);
        color: #765c75;
        font-size: 11px;
        line-height: 1.8;
    }

    .payment-note .material-symbols-rounded {
        flex: 0 0 21px;
        margin-top: 1px;
        font-size: 20px;
    }

    /* SECTION */

    .payment-section {
        margin-bottom: 27px;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: white;
        box-shadow: 0 8px 25px rgba(90,62,49,.045);
    }

    .payment-section-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 22px 24px;
        border-bottom: 1px solid #f0e4dd;
        background: linear-gradient(110deg, #fff5f1, #f2e7f3);
    }

    .payment-section-icon {
        display: grid;
        place-items: center;
        flex: 0 0 46px;
        width: 46px;
        height: 46px;
        border-radius: 15px;
        background: linear-gradient(145deg, #f3d8dc, #ead9ed);
        color: #895b72;
        font-size: 23px;
    }

    .payment-section-header h3 {
        margin: 0;
        color: #59433d;
        font-size: 15px;
        font-weight: 850;
    }

    .payment-section-header p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    /* TABLE */

    .payment-table-wrap {
        width: 100%;
        overflow-x: auto;
        overscroll-behavior-x: contain;
        scrollbar-width: thin;
        scrollbar-color: #d6b7b3 #fbf2ed;
    }

    .payment-table {
        width: 100%;
        min-width: 850px;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
    }

    .payment-table th {
        padding: 15px 16px;
        background: linear-gradient(110deg, #f6e8e9, #eee6f1);
        color: #76536c;
        font-size: 10px;
        font-weight: 850;
        text-transform: uppercase;
        letter-spacing: .6px;
        white-space: nowrap;
    }

    .payment-table td {
        padding: 16px;
        border-bottom: 1px solid #f2e8e2;
        color: #604e48;
        font-size: 11px;
        vertical-align: middle;
    }

    .payment-table tbody tr:nth-child(even) {
        background: #fffcfa;
    }

    .payment-table tbody tr:hover {
        background: linear-gradient(90deg, #fff1ee, #faf1f8);
    }

    .payment-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .payment-table tbody tr.payment-hidden-row {
        display: none;
    }

    .transaction-id {
        color: var(--pink-dark);
        font-weight: 850;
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
        font-size: 10px;
        white-space: normal;
    }

    .payment-type {
        display: inline-block;
        padding: 7px 10px;
        border: 1px solid #e6d5e5;
        border-radius: 9px;
        background: #f4e8f2;
        color: #80618b;
        font-size: 10px;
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
        padding: 7px 10px;
        border-radius: 9px;
        font-size: 10px;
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
        background: #e6f2e8;
        color: #487c55;
    }

    .payment-status.pending {
        background: #fff0d7;
        color: #a57527;
    }

    .payment-status.failed {
        background: #fbe5e7;
        color: #ad4d5b;
    }

    .payment-status.neutral {
        background: #eee9e6;
        color: #786761;
    }

    /* ORDER PAYMENT STATUS */

    .order-payment-info {
        min-width: 175px;
    }

    .order-payment-info strong {
        display: block;
        margin-bottom: 5px;
        color: #59433d;
        font-size: 12px;
    }

    .order-payment-info small {
        display: block;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .order-payment-progress {
        width: 100%;
        height: 7px;
        margin-top: 9px;
        overflow: hidden;
        border-radius: 20px;
        background: #f1e9e5;
    }

    .order-payment-progress span {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #b87983, #94718f);
    }

    .payment-table-hint {
        display: none;
        padding: 12px 16px;
        border-top: 1px solid #f0e4dd;
        background: #fff8f5;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .payment-table-hint .material-symbols-rounded {
        margin-right: 5px;
        font-size: 16px;
    }

    /* SHOW MORE */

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
        min-width: 200px;
        padding: 12px 20px;
        border: 1px solid transparent;
        border-radius: 11px;
        background: linear-gradient(110deg, #b87983, #94718f);
        color: white;
        font-size: 11px;
        font-weight: 850;
        cursor: pointer;
        box-shadow: 0 6px 15px rgba(150,93,106,.17);
        transition: .25s ease;
    }

    .payment-show-more:hover {
        transform: translateY(-2px);
        background: linear-gradient(110deg, #965d6a, #80618b);
        box-shadow: 0 8px 18px rgba(150,93,106,.2);
    }

    .payment-show-more .show-more-arrow {
        display: inline-block;
        font-size: 17px;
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
        width: 78px;
        height: 78px;
        margin: 0 auto 18px;
        border-radius: 24px;
        background: linear-gradient(145deg, #f5dfe2, #e9ddef);
        color: #895b72;
        font-size: 35px;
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
        font-size: 11px;
        line-height: 1.8;
    }

    .payment-back-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        margin-top: 20px;
        padding: 12px 17px;
        border-radius: 11px;
        background: linear-gradient(110deg, #b87983, #94718f);
        color: white !important;
        font-size: 11px;
        font-weight: 850;
        text-decoration: none !important;
        box-shadow: 0 6px 15px rgba(150,93,106,.2);
        transition: .2s ease;
    }

    .payment-back-link:hover {
        transform: translateY(-3px);
        background: linear-gradient(110deg, #965d6a, #80618b);
    }

    /* RESPONSIVE */

    @media (max-width: 1150px) {
        .payment-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .payment-hero {
            min-height: 165px;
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
            gap: 12px;
        }

        .payment-summary-card {
            padding: 16px;
            border-radius: 16px;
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
            font-size: 11px;
        }

        .payment-hero-art {
            flex-basis: 58px;
            width: 58px;
            height: 58px;
            border-radius: 16px;
            font-size: 27px;
        }

        .payment-hero-label {
            font-size: 9px;
        }

        .payment-summary {
            grid-template-columns: 1fr;
        }

        .payment-summary-card {
            padding: 17px;
        }

        .payment-summary-info h3 {
            font-size: 19px;
        }

        .payment-toolbar {
            align-items: flex-start;
            gap: 12px;
        }

        .payment-intro h2 {
            font-size: 18px;
        }

        .payment-intro p {
            font-size: 11px;
        }

        .payment-total-badge {
            padding: 8px 10px;
            font-size: 10px;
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
            font-size: 10px;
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
    $daftarPesanan = collect($pesananPelanggan ?? []);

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

    $formatRupiah = function ($nominal) {
        return 'Rp ' . number_format((float) $nominal, 0, ',', '.');
    };

    $statusBerhasilFilter = function ($item) use ($statusBerhasil) {
        return in_array(
            strtolower(trim((string) ($item->status_pembayaran ?? ''))),
            $statusBerhasil,
            true
        );
    };

    // Ringkasan utama dari controller.
    $totalHargaPesanan = (float) ($totalHargaPesanan ?? 0);
    $totalDp = (float) ($totalDp ?? 0);
    $totalDibayar = (float) ($totalDibayar ?? 0);
    $sisaPembayaran = (float) ($sisaPembayaran ?? 0);

    $jumlahTransaksi = $jumlahTransaksi ?? $daftarPembayaran->count();

    $jumlahMenunggu = $jumlahMenunggu ?? $daftarPembayaran
        ->filter(function ($item) use ($statusMenunggu) {
            return in_array(
                strtolower(trim((string) ($item->status_pembayaran ?? ''))),
                $statusMenunggu,
                true
            );
        })
        ->count();

    $batasTampilan = 5;
@endphp

<div class="payment-page">

    {{-- HERO --}}
    <section class="payment-hero">
        <div class="payment-hero-content">
            <div class="payment-hero-label">
                <span class="material-symbols-rounded">verified_user</span>
                JAITIN PAYMENT CENTER
            </div>

            <h2>Pembayaran Saya</h2>

            <p>
                Pantau total biaya pesanan, pembayaran uang muka (DP),
                sisa tagihan, dan riwayat transaksi jahitan Anda
                dengan lebih mudah.
            </p>
        </div>

        <div class="payment-hero-art" aria-hidden="true">
            <span class="material-symbols-rounded">account_balance_wallet</span>
        </div>
    </section>

    {{-- ALERT --}}
    @if (session('success'))
        <div class="payment-alert success" role="status">
            <span class="material-symbols-rounded">check_circle</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="payment-alert error" role="alert">
            <span class="material-symbols-rounded">error</span>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if (session('warning'))
        <div class="payment-alert warning" role="status">
            <span class="material-symbols-rounded">warning</span>
            <div>{{ session('warning') }}</div>
        </div>
    @endif

    {{-- RINGKASAN PEMBAYARAN --}}
    <div class="payment-toolbar">
        <div class="payment-intro">
            <h2>Ringkasan Pembayaran</h2>
            <p>Informasi biaya dan pembayaran dari seluruh pesanan Anda.</p>
        </div>

        <div class="payment-total-badge">
            <span class="material-symbols-rounded">receipt_long</span>
            <span>{{ $jumlahTransaksi }} transaksi</span>
        </div>
    </div>

    <section class="payment-summary">

        {{-- TOTAL HARGA --}}
        <div class="payment-summary-card">
            <div class="payment-summary-icon" aria-hidden="true">
                <span class="material-symbols-rounded">receipt_long</span>
            </div>

            <div class="payment-summary-info">
                <p>Total harga pesanan</p>
                <h3>{{ $formatRupiah($totalHargaPesanan) }}</h3>
            </div>
        </div>

        {{-- TOTAL DP --}}
        <div class="payment-summary-card">
            <div class="payment-summary-icon" aria-hidden="true">
                <span class="material-symbols-rounded">price_check</span>
            </div>

            <div class="payment-summary-info">
                <p>Total DP ditetapkan</p>
                <h3>{{ $formatRupiah($totalDp) }}</h3>
            </div>
        </div>

        {{-- TOTAL DIBAYAR --}}
        <div class="payment-summary-card">
            <div class="payment-summary-icon" aria-hidden="true">
                <span class="material-symbols-rounded">payments</span>
            </div>

            <div class="payment-summary-info">
                <p>Total pembayaran berhasil</p>
                <h3>{{ $formatRupiah($totalDibayar) }}</h3>
            </div>
        </div>

        {{-- SISA PEMBAYARAN --}}
        <div class="payment-summary-card">
            <div class="payment-summary-icon" aria-hidden="true">
                <span class="material-symbols-rounded">account_balance_wallet</span>
            </div>

            <div class="payment-summary-info">
                <p>Total sisa pembayaran</p>
                <h3>{{ $formatRupiah($sisaPembayaran) }}</h3>
            </div>
        </div>

    </section>

    <div class="payment-note">
        <span class="material-symbols-rounded">info</span>
        <div>
            <strong>Informasi pembayaran:</strong>
            DP dibayarkan ketika pesanan mulai dikerjakan.
            Setelah pakaian selesai dan berstatus <strong>Siap Diambil</strong>,
            pelanggan dapat melakukan pelunasan. Pesanan harus lunas
            sebelum dapat diambil.
        </div>
    </div>

    {{-- RINGKASAN SETIAP PESANAN --}}
    <section class="payment-section" aria-labelledby="order-payment-heading">

        <div class="payment-section-header">
            <div class="payment-section-icon" aria-hidden="true">
                <span class="material-symbols-rounded">receipt</span>
            </div>

            <div>
                <h3 id="order-payment-heading">Rincian Pembayaran Pesanan</h3>
                <p>Periksa harga, DP, pembayaran berhasil, dan sisa tagihan setiap pesanan.</p>
            </div>
        </div>

        @if ($daftarPesanan->isEmpty())

            <div class="payment-empty">
                <div class="payment-empty-icon" aria-hidden="true">
                    <span class="material-symbols-rounded">inventory_2</span>
                </div>

                <strong>Belum Ada Pesanan</strong>

                <p>
                    Rincian pembayaran akan muncul setelah Anda memiliki
                    pesanan jasa jahit di JAITIN.
                </p>

                <a href="{{ route('pelanggan.pesanan.index') }}" class="payment-back-link">
                    Lihat Pesanan Saya
                    <span class="material-symbols-rounded">arrow_forward</span>
                </a>
            </div>

        @else

            <div
                class="payment-table-wrap"
                role="region"
                tabindex="0"
                aria-label="Rincian pembayaran pesanan"
            >
                <table class="payment-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Pesanan</th>
                            <th>Total Harga</th>
                            <th>DP</th>
                            <th>Sudah Dibayar</th>
                            <th>Sisa Tagihan</th>
                            <th>Status Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($daftarPesanan as $pesanan)
                            @php
                                $riwayatPesanan = $pesanan->pembayaran ?? collect();

                                $dibayarPesanan = collect($riwayatPesanan)
                                    ->filter($statusBerhasilFilter)
                                    ->sum(function ($item) {
                                        return (float) ($item->jumlah ?? 0);
                                    });

                                $hargaPesanan = (float) ($pesanan->total_harga ?? 0);
                                $dpPesanan = (float) ($pesanan->besaran_dp ?? 0);

                                $sisaPesanan = max(0, $hargaPesanan - $dibayarPesanan);

                                $persentaseBayar = $hargaPesanan > 0
                                    ? min(100, ($dibayarPesanan / $hargaPesanan) * 100)
                                    : 0;

                                $statusPesanan = $pesanan->status_pembayaran ?? 'Belum Dibayar';

                                if ($hargaPesanan > 0 && $sisaPesanan <= 0) {
                                    $statusPesanan = 'Lunas';
                                } elseif ($dibayarPesanan > 0) {
                                    $statusPesanan = 'DP Dibayar';
                                } elseif ($hargaPesanan <= 0) {
                                    $statusPesanan = 'Menunggu Harga';
                                } else {
                                    $statusPesanan = 'Belum Dibayar';
                                }

                                $kelasStatusPesanan = $statusPesanan === 'Lunas'
                                    ? 'success'
                                    : ($statusPesanan === 'DP Dibayar' ? 'pending' : 'neutral');
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <span class="transaction-order">
                                        #{{ $pesanan->id_pesanan }}
                                    </span>

                                    <span class="transaction-name">
                                        {{ $pesanan->jenis_pakaian ?? 'Pesanan jahit' }}
                                    </span>
                                </td>

                                <td class="payment-amount">
                                    {{ $formatRupiah($hargaPesanan) }}
                                </td>

                                <td class="payment-amount">
                                    {{ $formatRupiah($dpPesanan) }}
                                </td>

                                <td>
                                    <div class="order-payment-info">
                                        <strong>{{ $formatRupiah($dibayarPesanan) }}</strong>

                                        <div class="order-payment-progress">
                                            <span style="width: {{ $persentaseBayar }}%"></span>
                                        </div>

                                        <small>{{ number_format($persentaseBayar, 0) }}% dibayar</small>
                                    </div>
                                </td>

                                <td class="payment-amount">
                                    {{ $formatRupiah($sisaPesanan) }}
                                </td>

                                <td>
                                    <span class="payment-status {{ $kelasStatusPesanan }}">
                                        {{ $statusPesanan }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="payment-table-hint">
                <span class="material-symbols-rounded">swipe</span>
                Geser tabel ke samping untuk melihat seluruh rincian pembayaran.
            </div>

        @endif

    </section>

    {{-- RIWAYAT TRANSAKSI --}}
    <section class="payment-section" aria-labelledby="payment-history-heading">

        <div class="payment-section-header">
            <div class="payment-section-icon" aria-hidden="true">
                <span class="material-symbols-rounded">account_balance_wallet</span>
            </div>

            <div>
                <h3 id="payment-history-heading">Riwayat Transaksi</h3>
                <p>Daftar seluruh transaksi pembayaran yang tercatat untuk pesanan Anda.</p>
            </div>
        </div>

        @if ($daftarPembayaran->isEmpty())

            <div class="payment-empty">
                <div class="payment-empty-icon" aria-hidden="true">
                    <span class="material-symbols-rounded">receipt_long</span>
                </div>

                <strong>Belum Ada Riwayat Pembayaran</strong>

                <p>
                    Transaksi pembayaran akan muncul di halaman ini
                    setelah Anda memulai pembayaran pesanan.
                </p>

                <a href="{{ route('pelanggan.pesanan.index') }}" class="payment-back-link">
                    Lihat Pesanan Saya
                    <span class="material-symbols-rounded">arrow_forward</span>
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
                            <th>No.</th>
                            <th>ID Transaksi</th>
                            <th>Pesanan</th>
                            <th>Jenis Pembayaran</th>
                            <th>Tanggal</th>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th>Status</th>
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
                                    {{ $formatRupiah($item->jumlah ?? 0) }}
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

            <div class="payment-table-hint">
                <span class="material-symbols-rounded">swipe</span>
                Geser tabel ke samping untuk melihat seluruh kolom transaksi.
            </div>

            @if ($jumlahTransaksi > $batasTampilan)
                <div class="payment-show-more-wrap">
                    <button
                        type="button"
                        class="payment-show-more"
                        id="paymentShowMore"
                        aria-expanded="false"
                    >
                        <span id="paymentShowMoreText">Lihat Semua Riwayat</span>

                        <span class="material-symbols-rounded show-more-arrow" aria-hidden="true">
                            keyboard_arrow_down
                        </span>
                    </button>
                </div>
            @endif

        @endif

    </section>

</div>
@endsection

@section('scripts')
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
        button.setAttribute('aria-expanded', String(isExpanded));

        buttonText.textContent = isExpanded
            ? 'Tampilkan Lebih Sedikit'
            : 'Lihat Semua Riwayat';
    });
});
</script>
@endsection
