
@extends('layouts.pelanggan')

@section('title', 'Pesanan Saya - JAITIN')
@section('page-title', 'Pesanan Saya')
@section('page-description', 'Pantau pesanan, progres jahitan, estimasi selesai, dan pembayaran Anda.')

@section('styles')
<style>
    .orders-page {
        --rose: #b8898d;
        --rose-dark: #96696e;
        --rose-deep: #80575d;
        --rose-light: #f5e5e3;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;
        --surface: #fffaf5;
        --white: #ffffff;

        width: 100%;
        min-width: 0;
        padding-bottom: 24px;
        color: var(--ink);
        font-family: inherit;
    }

    .orders-page *,
    .orders-page *::before,
    .orders-page *::after {
        box-sizing: border-box;
    }

    .orders-page a {
        -webkit-tap-highlight-color: transparent;
    }

    /* ==============================
       HERO BANNER
    ============================== */

    .orders-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        min-height: 190px;
        margin-bottom: 30px;
        padding: 30px 34px;
        border-radius: 20px;
        background: linear-gradient(
            115deg,
            #a9747b 0%,
            #b8898d 52%,
            #d6a9a4 100%
        );
        box-shadow: 0 12px 28px rgba(139, 91, 96, .14);
        animation: ordersHeroEnter .65s ease both;
    }

    .orders-hero::before,
    .orders-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        background: rgba(255, 255, 255, .09);
        pointer-events: none;
    }

    .orders-hero::before {
        width: 250px;
        height: 250px;
        right: 80px;
        top: -140px;
        animation: ordersFloat 8s ease-in-out infinite;
    }

    .orders-hero::after {
        width: 190px;
        height: 190px;
        right: -45px;
        bottom: -115px;
        animation: ordersFloat 9s ease-in-out infinite reverse;
    }

    .orders-hero-content {
        position: relative;
        z-index: 1;
        max-width: 650px;
        animation: ordersContentEnter .75s ease .12s both;
    }

    .orders-hero-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        padding: 7px 12px;
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 999px;
        background: rgba(255, 255, 255, .14);
        color: #fffaf5;
        font-size: .74rem;
        font-weight: 800;
        letter-spacing: .07em;
        text-transform: uppercase;
    }

    .orders-hero-label span {
        animation: ordersSparkle 2s ease-in-out infinite;
    }

    .orders-hero h2 {
        margin: 0;
        color: #fffaf5;
        font-family: inherit;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.3;
    }

    .orders-hero p {
        max-width: 520px;
        margin: 11px 0 0;
        color: rgba(255, 250, 245, .91);
        font-family: inherit;
        font-size: .87rem;
        line-height: 1.8;
    }

    .orders-hero-art {
        position: relative;
        z-index: 1;
        display: grid;
        place-items: center;
        flex: 0 0 112px;
        width: 112px;
        height: 112px;
        margin-right: 25px;
        border: 1px solid rgba(255, 255, 255, .3);
        border-radius: 30px;
        background: rgba(255, 255, 255, .16);
        color: #fff;
        font-size: 3.2rem;
        transform: rotate(-5deg);
        box-shadow: 0 10px 25px rgba(90, 50, 55, .08);
        animation: ordersArtEnter .8s ease .2s both,
                   ordersArtFloat 4s ease-in-out 1s infinite;
    }

    @keyframes ordersHeroEnter {
        from {
            opacity: 0;
            transform: translateY(14px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes ordersContentEnter {
        from {
            opacity: 0;
            transform: translateX(-15px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes ordersArtEnter {
        from {
            opacity: 0;
            transform: translateY(15px) rotate(-12deg) scale(.88);
        }
        to {
            opacity: 1;
            transform: translateY(0) rotate(-5deg) scale(1);
        }
    }

    @keyframes ordersArtFloat {
        0%, 100% {
            translate: 0 0;
        }
        50% {
            translate: 0 -7px;
        }
    }

    @keyframes ordersFloat {
        0%, 100% {
            transform: translate(0, 0);
        }
        50% {
            transform: translate(-12px, 12px);
        }
    }

    @keyframes ordersSparkle {
        0%, 100% {
            opacity: 1;
            transform: scale(1);
        }
        50% {
            opacity: .65;
            transform: scale(1.2);
        }
    }

    /* ==============================
       TOOLBAR
    ============================== */

    .orders-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 22px;
        animation: ordersHeroEnter .55s ease .1s both;
    }

    .orders-intro {
        min-width: 0;
    }

    .orders-intro h2 {
        margin: 0;
        color: var(--ink);
        font-size: clamp(1.25rem, 2vw, 1.5rem);
        font-weight: 900;
        letter-spacing: -.035em;
    }

    .orders-intro p {
        margin: 7px 0 0;
        color: var(--muted);
        font-size: .85rem;
        line-height: 1.7;
    }

    .orders-count {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 15px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--surface);
        color: var(--rose-dark);
        font-size: .84rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .count-icon {
        display: grid;
        place-items: center;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: var(--rose-light);
        font-size: 1rem;
    }

    /* ==============================
       ALERT
    ============================== */

    .orders-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        margin-bottom: 20px;
        border: 1px solid;
        border-radius: 14px;
        font-size: .86rem;
        line-height: 1.7;
        animation: ordersHeroEnter .4s ease both;
    }

    .orders-alert-icon {
        display: grid;
        place-items: center;
        flex: 0 0 27px;
        width: 27px;
        height: 27px;
        border-radius: 50%;
        font-weight: 850;
    }

    .orders-alert-success {
        color: #386a42;
        background: #edf7ed;
        border-color: #d3e9d2;
    }

    .orders-alert-success .orders-alert-icon {
        background: #d8edd7;
    }

    .orders-alert-error {
        color: #984b48;
        background: #fff0ef;
        border-color: #f0d2ce;
    }

    .orders-alert-error .orders-alert-icon {
        background: #f9dedd;
    }

    /* ==============================
       SUMMARY CARDS
    ============================== */

    .orders-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .summary-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
        padding: 22px;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 17px;
        background: var(--white);
        box-shadow: 0 5px 18px rgba(92, 61, 54, .045);
        transition: transform .25s ease, box-shadow .25s ease;
        animation: ordersCardEnter .55s ease both;
    }

    .summary-card:nth-child(2) {
        animation-delay: .08s;
    }

    .summary-card:nth-child(3) {
        animation-delay: .16s;
    }

    .summary-card::after {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        width: 65px;
        height: 65px;
        border-radius: 0 0 0 65px;
        background: rgba(184, 137, 141, .055);
        pointer-events: none;
    }

    .summary-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(92, 61, 54, .085);
    }

    @keyframes ordersCardEnter {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .summary-icon {
        display: grid;
        place-items: center;
        flex: 0 0 50px;
        width: 50px;
        height: 50px;
        border-radius: 15px;
        background: var(--rose-light);
        font-size: 1.4rem;
    }

    .summary-icon.green {
        background: #e4f1e2;
    }

    .summary-icon.gold {
        background: #fff0d0;
    }

    .summary-info {
        min-width: 0;
    }

    .summary-info span {
        display: block;
        margin-bottom: 7px;
        color: var(--muted);
        font-size: .8rem;
        line-height: 1.5;
    }

    .summary-info strong {
        display: block;
        color: var(--ink);
        font-size: 1.55rem;
        font-weight: 900;
        line-height: 1.2;
    }

    /* ==============================
       PANEL TABEL
    ============================== */

    .orders-panel {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: var(--white);
        box-shadow: 0 8px 28px rgba(92, 61, 54, .045);
        animation: ordersHeroEnter .6s ease .15s both;
    }

    .orders-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 23px 25px;
        background: var(--surface);
        border-bottom: 1px solid #f0e4dd;
    }

    .orders-panel-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .panel-icon {
        display: grid;
        place-items: center;
        flex: 0 0 44px;
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: var(--rose-light);
        font-size: 1.25rem;
    }

    .orders-panel-header h3 {
        margin: 0;
        color: #5d4843;
        font-size: 1rem;
        font-weight: 900;
    }

    .orders-panel-header p {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: .82rem;
        line-height: 1.6;
    }

    /* ==============================
       TABLE
    ============================== */

    .orders-table-wrap {
        width: 100%;
        overflow-x: auto;
        overscroll-behavior-x: contain;
        scrollbar-width: thin;
        scrollbar-color: #d6b7b3 #fbf2ed;
    }

    .orders-table {
        width: 100%;
        min-width: 1060px;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
    }

    .orders-table th {
        padding: 16px;
        background: #f8eee8;
        color: #775e56;
        font-size: .72rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .045em;
        white-space: nowrap;
    }

    .orders-table td {
        padding: 18px 16px;
        border-bottom: 1px solid #f3e9e3;
        color: #604e48;
        font-size: .84rem;
        vertical-align: middle;
        white-space: nowrap;
    }

    .orders-table tbody tr {
        transition: background .2s ease;
    }

    .orders-table tbody tr:hover {
        background: #fffaf7;
    }

    .orders-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .order-number {
        display: inline-grid;
        place-items: center;
        min-width: 33px;
        height: 33px;
        padding: 0 8px;
        border-radius: 10px;
        background: #f4e7e1;
        color: var(--rose-dark);
        font-size: .82rem;
        font-weight: 900;
    }

    .order-item-name {
        color: var(--ink);
        font-weight: 800;
    }

    .order-price {
        color: #5b403b !important;
        font-weight: 900;
    }

    /* ==============================
       STATUS
    ============================== */

    .order-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        max-width: 190px;
        padding: 8px 11px;
        border-radius: 9px;
        background: #f1e9e4;
        color: #765c53;
        font-size: .74rem;
        font-weight: 800;
        line-height: 1.4;
        white-space: normal;
    }

    .order-status::before {
        content: '';
        flex: 0 0 6px;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-lunas {
        background: #e4f2e2;
        color: #427448;
    }

    .status-pending {
        background: #fff1d0;
        color: #896927;
    }

    .status-progress {
        background: #e9eafe;
        color: #575ca0;
    }

    .status-rejected {
        background: #fce8e5;
        color: #a34e49;
    }

    .status-neutral {
        background: #eee9e6;
        color: #786761;
    }

    /* ==============================
       KOLOM PEMBAYARAN STICKY
    ============================== */

    .orders-table th:last-child,
    .orders-table td.order-payment-cell {
        position: sticky;
        right: 0;
        min-width: 150px;
        text-align: center;
        background: #fffaf6;
        box-shadow: -5px 0 10px rgba(75, 56, 50, .06);
    }

    .orders-table th:last-child {
        z-index: 5;
        background: #f0dcd8;
        color: #603b42;
    }

    .orders-table td.order-payment-cell {
        z-index: 2;
        padding: 14px 12px;
    }

    /* ==============================
       TOMBOL BAYAR
    ============================== */

    .orders-table .btn-order-pay {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        min-width: 110px;
        min-height: 43px;
        padding: 10px 15px;
        border: 1px solid transparent;
        border-radius: 10px;
        background: #b8898d;
        color: #fff !important;
        font-family: inherit;
        font-size: .84rem;
        font-weight: 800;
        line-height: 1.4;
        text-align: center;
        text-decoration: none !important;
        white-space: nowrap;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(169, 79, 103, .15);
        transition: background .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .orders-table .btn-order-pay:hover {
        background: #96696e;
        color: #fff !important;
        box-shadow: 0 6px 14px rgba(132, 57, 79, .2);
        transform: translateY(-2px);
    }

    .orders-table .btn-order-pay:focus-visible {
        outline: 3px solid #d6a9ae;
        outline-offset: 3px;
    }

    .orders-table .btn-order-pay:active {
        transform: translateY(0);
    }

    .orders-table .payment-complete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 12px;
        border-radius: 9px;
        background: #e4f2e2;
        color: #286337;
        font-size: .82rem;
        font-weight: 850;
        white-space: nowrap;
    }

    .orders-table .payment-disabled {
        display: inline-block;
        padding: 9px 10px;
        border-radius: 9px;
        background: #fce8e5;
        color: #963d37;
        font-size: .78rem;
        font-weight: 850;
        white-space: nowrap;
    }

    /* ==============================
       EMPTY STATE
    ============================== */

    .orders-empty {
        padding: 58px 20px !important;
        text-align: center;
        white-space: normal !important;
    }

    .empty-icon {
        display: grid;
        place-items: center;
        width: 68px;
        height: 68px;
        margin: 0 auto 17px;
        border-radius: 21px;
        background: #f7e9e3;
        font-size: 1.9rem;
    }

    .orders-empty strong {
        display: block;
        margin-bottom: 9px;
        color: #5d4843;
        font-size: 1.05rem;
        font-weight: 900;
    }

    .orders-empty span {
        display: block;
        max-width: 380px;
        margin: 0 auto;
        color: var(--muted);
        font-size: .87rem;
        line-height: 1.8;
    }

    .orders-empty a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
        padding: 11px 17px;
        border-radius: 10px;
        background: var(--rose);
        color: #fff;
        font-size: .84rem;
        font-weight: 850;
        text-decoration: none;
        transition: background .2s ease, transform .2s ease;
    }

    .orders-empty a:hover {
        background: var(--rose-dark);
        transform: translateY(-2px);
    }

    .orders-table-hint {
        display: none;
        padding: 12px 17px;
        border-top: 1px solid #f0e4dd;
        background: #fff8f3;
        color: var(--muted);
        font-size: .77rem;
        line-height: 1.6;
    }

    /* ==============================
       INFORMASI PENGAMBILAN
    ============================== */

    .pickup-panel {
        margin-top: 27px;
        padding: 26px;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: var(--surface);
        box-shadow: 0 8px 28px rgba(92, 61, 54, .045);
        animation: ordersHeroEnter .65s ease .2s both;
    }

    .pickup-header {
        margin-bottom: 22px;
    }

    .pickup-header h3 {
        margin: 0;
        color: var(--ink);
        font-size: 1.12rem;
        font-weight: 900;
        letter-spacing: -.02em;
    }

    .pickup-header p {
        margin: 7px 0 0;
        color: var(--muted);
        font-size: .84rem;
        line-height: 1.8;
    }

    .pickup-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .pickup-card {
        min-width: 0;
        padding: 21px;
        border: 1px solid var(--border);
        border-radius: 15px;
        background: #fffdfb;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .pickup-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 9px 20px rgba(92, 61, 54, .07);
    }

    .pickup-card h4 {
        margin: 0 0 10px;
        color: #5d4843;
        font-size: .96rem;
        font-weight: 900;
    }

    .pickup-card p {
        margin: 0;
        color: var(--muted);
        font-size: .83rem;
        line-height: 1.85;
    }

    .pickup-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 15px;
    }

    .pickup-badge {
        display: inline-flex;
        align-items: center;
        padding: 7px 11px;
        border-radius: 999px;
        font-size: .73rem;
        font-weight: 800;
        line-height: 1.4;
    }

    .pickup-badge-progress {
        background: #ecd9ca;
        color: #795d50;
    }

    .pickup-badge-ready {
        background: #dceaf8;
        color: #41688e;
    }

    .pickup-badge-done {
        background: #dcebd9;
        color: #477149;
    }

    /* ==============================
       RESPONSIVE
    ============================== */

    @media (max-width: 1024px) {
        .orders-summary {
            gap: 13px;
        }

        .summary-card {
            padding: 18px;
            gap: 12px;
        }

        .orders-hero-art {
            margin-right: 5px;
        }
    }

    @media (max-width: 768px) {
        .orders-hero {
            min-height: 165px;
            padding: 25px;
            border-radius: 17px;
        }

        .orders-hero-art {
            flex-basis: 85px;
            width: 85px;
            height: 85px;
            margin-right: 0;
            border-radius: 24px;
            font-size: 2.5rem;
        }

        .orders-toolbar {
            align-items: flex-start;
        }

        .orders-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .summary-card:last-child {
            grid-column: 1 / -1;
        }

        .orders-panel {
            border-radius: 15px;
        }

        .orders-panel-header {
            padding: 19px;
        }

        .orders-table-hint {
            display: block;
        }

        .pickup-panel {
            padding: 21px;
            border-radius: 16px;
        }

        .pickup-grid {
            gap: 12px;
        }

        .pickup-card {
            padding: 17px;
        }
    }

    @media (max-width: 540px) {
        .orders-hero {
            min-height: auto;
            padding: 23px 20px;
        }

        .orders-hero-art {
            flex-basis: 65px;
            width: 65px;
            height: 65px;
            border-radius: 19px;
            font-size: 2rem;
        }

        .orders-hero-label {
            margin-bottom: 10px;
            font-size: .67rem;
        }

        .orders-hero h2 {
            font-size: 1.4rem;
        }

        .orders-hero p {
            font-size: .8rem;
        }

        .orders-count {
            padding: 8px 11px;
            font-size: .78rem;
        }

        .orders-intro p {
            font-size: .82rem;
        }

        .orders-summary {
            gap: 10px;
        }

        .summary-card {
            align-items: flex-start;
            flex-direction: column;
            gap: 11px;
            padding: 15px;
            border-radius: 14px;
        }

        .summary-icon {
            flex-basis: 40px;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            font-size: 1.15rem;
        }

        .summary-info span {
            font-size: .75rem;
        }

        .summary-info strong {
            font-size: 1.3rem;
        }

        .orders-panel-header {
            padding: 16px;
        }

        .orders-panel-heading {
            align-items: flex-start;
            gap: 10px;
        }

        .panel-icon {
            flex-basis: 37px;
            width: 37px;
            height: 37px;
            border-radius: 11px;
            font-size: 1rem;
        }

        .orders-panel-header h3 {
            font-size: .92rem;
        }

        .orders-panel-header p {
            font-size: .76rem;
        }

        .pickup-panel {
            padding: 18px;
        }

        .pickup-grid {
            grid-template-columns: 1fr;
        }

        .pickup-header h3 {
            font-size: 1.03rem;
        }

        .pickup-header p {
            font-size: .8rem;
        }

        .pickup-card {
            padding: 16px;
        }
    }

    @media (max-width: 360px) {
        .orders-hero-art {
            display: none;
        }

        .orders-summary {
            grid-template-columns: 1fr;
        }

        .summary-card:last-child {
            grid-column: auto;
        }

        .summary-card {
            align-items: center;
            flex-direction: row;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .orders-page *,
        .orders-page *::before,
        .orders-page *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
        }
    }
</style>
@endsection

@section('content')
@php
    $daftarPesanan = collect($pesanan);

    $jumlahPesanan = $daftarPesanan->count();

    $jumlahSelesai = $daftarPesanan->filter(function ($item) {
        return in_array(
            strtolower(trim((string) ($item->status ?? ''))),
            ['selesai', 'diambil', 'selesai dijahit'],
            true
        );
    })->count();

    $jumlahLunas = $daftarPesanan->filter(function ($item) {
        return strtolower(trim((string) ($item->status_pembayaran ?? ''))) === 'lunas';
    })->count();
@endphp

<div class="orders-page">

    {{-- HERO BANNER --}}
    <section class="orders-hero">
        <div class="orders-hero-content">
            <span class="orders-hero-label">
                <span aria-hidden="true">✦</span>
                Ruang Pelanggan JAITIN
            </span>

            <h2>Pesanan Saya</h2>

            <p>
                Pantau perjalanan setiap jahitan Anda, mulai dari proses pengerjaan
                hingga pakaian siap untuk diambil.
            </p>
        </div>

        <div class="orders-hero-art" aria-hidden="true">
            🧵
        </div>
    </section>

    {{-- TOOLBAR --}}
    <div class="orders-toolbar">
        <div class="orders-intro">
            <h2>Daftar Pesanan</h2>
            <p>Pantau perkembangan jahitan dan periksa status pembayaran Anda.</p>
        </div>

        <div class="orders-count">
            <span class="count-icon" aria-hidden="true">📋</span>
            <span>{{ $jumlahPesanan }} pesanan</span>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="orders-alert orders-alert-success" role="status">
            <span class="orders-alert-icon" aria-hidden="true">✓</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="orders-alert orders-alert-error" role="alert">
            <span class="orders-alert-icon" aria-hidden="true">!</span>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    {{-- RINGKASAN PESANAN --}}
    <div class="orders-summary">
        <div class="summary-card">
            <div class="summary-icon" aria-hidden="true">🧵</div>
            <div class="summary-info">
                <span>Total pesanan</span>
                <strong>{{ $jumlahPesanan }}</strong>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon green" aria-hidden="true">✓</div>
            <div class="summary-info">
                <span>Pesanan selesai</span>
                <strong>{{ $jumlahSelesai }}</strong>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon gold" aria-hidden="true">💳</div>
            <div class="summary-info">
                <span>Pembayaran lunas</span>
                <strong>{{ $jumlahLunas }}</strong>
            </div>
        </div>
    </div>

    {{-- RIWAYAT PESANAN --}}
    <section class="orders-panel" aria-labelledby="orders-heading">
        <div class="orders-panel-header">
            <div class="orders-panel-heading">
                <div class="panel-icon" aria-hidden="true">🪡</div>

                <div>
                    <h3 id="orders-heading">Riwayat Pesanan Anda</h3>
                    <p>Informasi pesanan yang Anda ajukan melalui JAITIN.</p>
                </div>
            </div>
        </div>

        <div
            class="orders-table-wrap"
            tabindex="0"
            role="region"
            aria-label="Tabel pesanan. Geser secara horizontal untuk melihat semua kolom."
        >
            <table class="orders-table">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Jenis Pakaian</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">Tanggal Pesan</th>
                        <th scope="col">Tanggal Harapan</th>
                        <th scope="col">Estimasi Selesai</th>
                        <th scope="col">Status Pengerjaan</th>
                        <th scope="col">Total Harga</th>
                        <th scope="col">Pembayaran</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($daftarPesanan as $item)
                        @php
                            /*
                            |--------------------------------------------------------------------------
                            | STATUS PENGERJAAN
                            |--------------------------------------------------------------------------
                            */
                            $statusPengerjaan = trim(
                                (string) ($item->status_pengerjaan ?? '')
                            );

                            $statusLower = strtolower($statusPengerjaan);

                            $statusTampil = $statusPengerjaan !== ''
                                ? $statusPengerjaan
                                : 'Menunggu Produksi';

                            $statusClass = 'status-progress';

                            if (in_array($statusLower, [
                                'sudah diambil',
                                'diambil',
                            ], true)) {
                                $statusClass = 'status-lunas';
                                $statusTampil = 'Sudah Diambil';

                            } elseif (in_array($statusLower, [
                                'siap diambil',
                                'selesai',
                                'selesai dijahit',
                            ], true)) {
                                $statusClass = 'status-lunas';

                            } elseif (in_array($statusLower, [
                                'menunggu',
                                'menunggu produksi',
                                'menunggu diproses',
                                'pending',
                                'baru',
                            ], true)) {
                                $statusClass = 'status-pending';

                            } elseif (in_array($statusLower, [
                                'dibatalkan',
                                'ditolak',
                                'cancelled',
                                'canceled',
                            ], true)) {
                                $statusClass = 'status-rejected';

                            } elseif ($statusLower === '') {
                                $statusClass = 'status-neutral';
                            }

                            /*
                            |--------------------------------------------------------------------------
                            | STATUS PEMBAYARAN
                            |--------------------------------------------------------------------------
                            */
                            $statusPembayaran = strtolower(trim(
                                (string) ($item->status_pembayaran ?? '')
                            ));

                            $isLunas = in_array($statusPembayaran, [
                                'lunas',
                                'paid',
                                'success',
                                'berhasil',
                                'sukses',
                            ], true);

                            $pesananDibatalkan = in_array($statusLower, [
                                'ditolak',
                                'dibatalkan',
                                'cancelled',
                                'canceled',
                            ], true);

                            /*
                            |--------------------------------------------------------------------------
                            | FORMAT TANGGAL
                            |--------------------------------------------------------------------------
                            */
                            $formatTanggal = function ($tanggal) {
                                if (empty($tanggal)) {
                                    return '-';
                                }

                                try {
                                    return \Illuminate\Support\Carbon::parse($tanggal)
                                        ->format('d M Y');
                                } catch (\Throwable $e) {
                                    return '-';
                                }
                            };
                        @endphp

                        <tr>
                            <td>
                                <span class="order-number">
                                    {{ $loop->iteration }}
                                </span>
                            </td>

                            <td>
                                <span class="order-item-name">
                                    {{ $item->jenis_pakaian ?? '-' }}
                                </span>
                            </td>

                            <td>{{ $item->jumlah ?? 0 }} pcs</td>

                            <td>
                                {{ $formatTanggal($item->tanggal_pesan ?? null) }}
                            </td>

                            <td>
                                {{ $formatTanggal($item->tanggal_harapan ?? null) }}
                            </td>

                            <td>
                                {{ $formatTanggal($item->estimasi_selesai ?? null) }}
                            </td>

                            <td>
                                <span class="order-status {{ $statusClass }}">
                                    {{ $statusTampil }}
                                </span>
                            </td>

                            <td class="order-price">
                                Rp {{ number_format(
                                    (float) ($item->total_harga ?? 0),
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </td>

                            <td class="order-payment-cell">
                                @if ($isLunas)
                                    <span class="payment-complete">
                                        ✓ Lunas
                                    </span>
                                @elseif ($pesananDibatalkan)
                                    <span class="payment-disabled">
                                        Tidak tersedia
                                    </span>
                                @else
                                    <a
                                        href="{{ route('pelanggan.pembayaran.pay', ['id' => $item->id_pesanan]) }}"
                                        class="btn-order-pay"
                                        aria-label="Bayar pesanan {{ $item->jenis_pakaian ?? $item->id_pesanan }}"
                                    >
                                        Bayar <span aria-hidden="true">→</span>
                                    </a>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="orders-empty">
                                <div class="empty-icon" aria-hidden="true">✂️</div>

                                <strong>Belum ada pesanan</strong>

                                <span>
                                    Pesanan jasa jahit yang Anda buat akan tampil di sini.
                                    Mulai buat pesanan untuk menggunakan layanan JAITIN.
                                </span>

                                <a href="{{ route('pelanggan.pesanan.create') }}">
                                    + Buat Pesanan
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="orders-table-hint">
            Tip: geser tabel ke samping untuk melihat seluruh informasi pesanan.
        </div>
    </section>

    {{-- INFORMASI PENGAMBILAN --}}
    <section class="pickup-panel" aria-labelledby="pickup-heading">

        <div class="pickup-header">
            <h3 id="pickup-heading">Informasi Pengambilan</h3>

            <p>
                Informasi berikut mengikuti status pengerjaan pesanan yang
                diperbarui oleh karyawan.
            </p>
        </div>

        <div class="pickup-grid">

            {{-- MENUNGGU JAHITAN SELESAI --}}
            <div class="pickup-card">
                <h4>Menunggu Jahitan Selesai</h4>

                <p>
                    Pesanan yang masih dalam proses belum dapat diambil.
                    Periksa status pengerjaan pada tabel pesanan secara berkala.
                </p>

                <div class="pickup-badges">
                    <span class="pickup-badge pickup-badge-progress">
                        Dalam Pengerjaan
                    </span>
                </div>
            </div>

            {{-- PENGAMBILAN PAKAIAN --}}
            <div class="pickup-card">
                <h4>Pengambilan Pakaian</h4>

                <p>
                    Status pengambilan akan mengikuti pembaruan karyawan.
                    Silakan mengambil pakaian ketika status pesanan sudah
                    Siap Diambil.
                </p>

                <div class="pickup-badges">
                    @php
                        $pesananSiapDiambil = $daftarPesanan->contains(function ($pesanan) {
                            return in_array(
                                strtolower(trim((string) ($pesanan->status_pengerjaan ?? ''))),
                                ['siap diambil', 'selesai'],
                                true
                            );
                        });

                        $pesananSudahDiambil = $daftarPesanan->contains(function ($pesanan) {
                            return in_array(
                                strtolower(trim((string) ($pesanan->status_pengerjaan ?? ''))),
                                ['sudah diambil', 'diambil'],
                                true
                            );
                        });
                    @endphp

                    <span class="pickup-badge {{ $pesananSiapDiambil ? 'pickup-badge-ready' : 'pickup-badge-progress' }}">
                        {{ $pesananSiapDiambil ? '✓ Ada Pesanan Siap Diambil' : 'Belum Siap Diambil' }}
                    </span>

                    <span class="pickup-badge {{ $pesananSudahDiambil ? 'pickup-badge-done' : 'pickup-badge-progress' }}">
                        {{ $pesananSudahDiambil ? '✓ Sudah Diambil' : 'Belum Diambil' }}
                    </span>
                </div>
            </div>

        </div>
    </section>

</div>
@endsection
