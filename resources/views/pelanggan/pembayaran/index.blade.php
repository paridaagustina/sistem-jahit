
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
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;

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
        font-variation-settings:
            'FILL' 0,
            'wght' 500,
            'GRAD' 0,
            'opsz' 24;
    }

    @keyframes paymentEnter {
        from { opacity: 0; transform: translateY(14px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes paymentFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-7px); }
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
        background: linear-gradient(120deg, #96696e, #b8898d 55%, #d6a9a4);
        color: white;
        box-shadow: 0 12px 30px rgba(184,137,141,.17);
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
        width: 290px;
        height: 290px;
        top: -155px;
        right: -50px;
        border: 1px solid rgba(255,255,255,.2);
        box-shadow: 0 0 0 35px rgba(255,255,255,.045),
                    0 0 0 75px rgba(255,255,255,.035);
    }

    .payment-hero::after {
        width: 180px;
        height: 180px;
        right: 28%;
        bottom: -130px;
        background: rgba(255,255,255,.08);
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
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        background: rgba(255,255,255,.14);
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
        background: rgba(255,255,255,.15);
        color: white;
        font-size: 49px;
        box-shadow: 0 12px 25px rgba(72,43,45,.09);
        animation: paymentFloat 4s ease-in-out infinite;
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
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--cream);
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
        background: var(--pink-soft);
        font-size: 18px;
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
        color: #76535a;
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
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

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
        font-size: 24px;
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
        font-size: 11px;
        line-height: 1.5;
    }

    .payment-summary-info h3 {
        margin: 0;
        color: #59433d;
        font-size: clamp(17px, 2vw, 22px);
        font-weight: 850;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    /* TABLE SECTION */

    .payment-section {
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
        color: var(--pink-dark);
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
        font-size: 10px;
        font-weight: 850;
        text-transform: uppercase;
        letter-spacing: .6px;
        white-space: nowrap;
    }

    .payment-table td {
        padding: 17px 16px;
        border-bottom: 1px solid #f2e8e2;
        color: #604e48;
        font-size: 11px;
        vertical-align: middle;
    }

    .payment-table tbody tr {
        transition: background .2s ease;
    }

    .payment-table tbody tr:hover {
        background: #fff7f4;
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
        border: 1px solid #eadbd2;
        border-radius: 9px;
        background: #f7e9e6;
        color: #895f65;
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
        border: 1px solid #d9b9b9;
        border-radius: 11px;
        background: #f8eae8;
        color: #895f65;
        font-size: 11px;
        font-weight: 850;
        cursor: pointer;
        transition: .25s ease;
    }

    .payment-show-more:hover {
        transform: translateY(-2px);
        border-color: var(--pink);
        background: var(--pink);
        color: white;
        box-shadow: 0 7px 16px rgba(184,137,141,.2);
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
        background: #f5e2e3;
        color: var(--pink-dark);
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
        color: white !important;
        font-size: 11px;
        font-weight: 850;
        text-decoration: none !important;
        box-shadow: 0 5px 13px rgba(184,137,141,.2);
        transition: .2s ease;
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
        font-size: 10px;
        line-height: 1.6;
    }

    .payment-table-hint .material-symbols-rounded {
        margin-right: 5px;
        font-size: 16px;
    }

    /* RESPONSIVE */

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

/* =========================================
   JAITIN COLORFUL PREMIUM PAYMENT THEME
========================================= */

.payment-page {
    --pink: #b87983;
    --pink-dark: #965d6a;
    --pink-deep: #794956;
    --pink-soft: #f8e3e5;
    --pink-pale: #fff1f0;
    --cream: #fffaf5;
    --ink: #493936;
    --muted: #927f7b;
    --border: #eadbd2;

    --mauve: #94718f;
    --peach: #e8b49f;
    --gold: #d6b779;
    --sage: #7b9b83;
}

/* BANNER */

.payment-hero {
    background:
        radial-gradient(circle at 85% 20%, rgba(255,255,255,.23), transparent 25%),
        radial-gradient(circle at 65% 100%, rgba(232,180,159,.42), transparent 30%),
        linear-gradient(115deg, #895766 0%, #b87983 48%, #d39b98 100%);
    box-shadow: 0 14px 35px rgba(150,93,106,.22);
}

.payment-hero-label {
    background: rgba(255,255,255,.19);
    border-color: rgba(255,255,255,.38);
}

.payment-hero-art {
    background: linear-gradient(145deg, rgba(255,255,255,.25), rgba(255,255,255,.08));
    box-shadow: 0 12px 30px rgba(74,42,51,.16);
}

/* SUMMARY CARDS */

.payment-summary-card:nth-child(1) {
    background: linear-gradient(135deg, #fff9f6, #fce8e9);
    border-color: #efd4d5;
}

.payment-summary-card:nth-child(2) {
    background: linear-gradient(135deg, #fffaf5, #f0e8f4);
    border-color: #e3d6e9;
}

.payment-summary-card:nth-child(3) {
    background: linear-gradient(135deg, #fffaf4, #fff0dc);
    border-color: #efdfc2;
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
    background: #f5e3c5;
    color: #a47a3e;
}

.payment-summary-card:nth-child(1) h3 {
    color: #965d6a;
}

.payment-summary-card:nth-child(2) h3 {
    color: #80618b;
}

.payment-summary-card:nth-child(3) h3 {
    color: #a47a3e;
}

/* TABLE HEADER */

.payment-section-header {
    background: linear-gradient(110deg, #fff5f1, #f2e7f3);
}

.payment-section-icon {
    background: linear-gradient(145deg, #f3d8dc, #ead9ed);
    color: #895b72;
}

.payment-table th {
    background: linear-gradient(110deg, #f6e8e9, #eee6f1);
    color: #76536c;
}

.payment-table tbody tr:nth-child(even) {
    background: #fffcfa;
}

.payment-table tbody tr:hover {
    background: linear-gradient(90deg, #fff1ee, #faf1f8);
}

/* TRANSACTION BADGES */

.payment-type {
    background: #f4e8f2;
    border-color: #e6d5e5;
    color: #80618b;
}

/* PAYMENT STATUS */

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

/* TOTAL TRANSACTION BADGE */

.payment-total-badge {
    background: linear-gradient(120deg, #fff7f2, #f9eaf0);
    border-color: #ead4d8;
    color: #965d6a;
}

.payment-total-badge .material-symbols-rounded {
    background: #f1dce1;
    color: #965d6a;
}

/* SHOW MORE BUTTON */

.payment-show-more {
    background: linear-gradient(110deg, #b87983, #94718f);
    border-color: transparent;
    color: white;
    box-shadow: 0 6px 15px rgba(150,93,106,.17);
}

.payment-show-more:hover {
    background: linear-gradient(110deg, #965d6a, #80618b);
    color: white;
}

/* EMPTY STATE */

.payment-empty-icon {
    background: linear-gradient(145deg, #f5dfe2, #e9ddef);
    color: #895b72;
}

.payment-back-link {
    background: linear-gradient(110deg, #b87983, #94718f);
    box-shadow: 0 6px 15px rgba(150,93,106,.2);
}

.payment-back-link:hover {
    background: linear-gradient(110deg, #965d6a, #80618b);
}

/* ALERTS */

.payment-alert.success {
    background: #edf6ed;
    border-color: #d3e7d5;
    color: #487c55;
}

.payment-alert.warning {
    background: #fff5e5;
    border-color: #f0dfbd;
    color: #98713a;
}

.payment-alert.error {
    background: #fff0f0;
    border-color: #efd0d3;
    color: #a34e58;
}

/* MOBILE */

@media (max-width: 760px) {
    .payment-summary-card {
        border-radius: 17px;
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

    {{-- HERO --}}
    <section class="payment-hero">
        <div class="payment-hero-content">
            <div class="payment-hero-label">
                <span class="material-symbols-rounded">verified_user</span>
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
            <span class="material-symbols-rounded">account_balance_wallet</span>
        </div>
    </section>

    {{-- RINGKASAN --}}
    <div class="payment-toolbar">
        <div class="payment-intro">
            <h2>Ringkasan Pembayaran</h2>
            <p>Lihat transaksi, pembayaran uang muka (DP), dan pelunasan pesanan Anda.</p>
        </div>

        <div class="payment-total-badge">
            <span class="material-symbols-rounded">receipt_long</span>
            <span>{{ $jumlahTransaksi }} transaksi</span>
        </div>
    </div>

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

    {{-- KARTU RINGKASAN --}}
    <section class="payment-summary">

        <div class="payment-summary-card">
            <div class="payment-summary-icon" aria-hidden="true">
                <span class="material-symbols-rounded">payments</span>
            </div>

            <div class="payment-summary-info">
                <p>Total pembayaran berhasil</p>
                <h3>Rp {{ number_format((float) $totalDibayar, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="payment-summary-card">
            <div class="payment-summary-icon" aria-hidden="true">
                <span class="material-symbols-rounded">receipt_long</span>
            </div>

            <div class="payment-summary-info">
                <p>Total transaksi</p>
                <h3>{{ $jumlahTransaksi }} transaksi</h3>
            </div>
        </div>

        <div class="payment-summary-card">
            <div class="payment-summary-icon" aria-hidden="true">
                <span class="material-symbols-rounded">schedule</span>
            </div>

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
                <span class="material-symbols-rounded">account_balance_wallet</span>
            </div>

            <div>
                <h3 id="payment-history-heading">Riwayat Transaksi</h3>
                <p>Daftar pembayaran yang tercatat untuk pesanan Anda.</p>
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
