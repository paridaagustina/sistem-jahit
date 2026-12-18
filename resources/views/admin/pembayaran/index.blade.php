
@extends('layouts.admin')

@section('title', 'Manajemen Pembayaran - JAITIN')
@section('page-title', 'Manajemen Pembayaran')
@section('page-description', 'Pantau dan kelola transaksi pembayaran pelanggan JAITIN.')

@section('styles')
<style>
    .payment-page {
        --pay-primary: #b8898d;
        --pay-primary-dark: #96696e;
        --pay-primary-deep: #80575d;
        --pay-primary-soft: #f5e5e3;
        --pay-cream: #fffaf5;
        --pay-bg: #fffdfb;
        --pay-text: #493936;
        --pay-muted: #927f7b;
        --pay-border: #eadbd2;
        --pay-shadow: 0 8px 26px rgba(103, 75, 66, .055);

        display: flex;
        flex-direction: column;
        gap: 25px;
        min-width: 0;
        padding-bottom: 12px;
        color: var(--pay-text);
        animation: paymentPageEnter .55s ease both;
    }

    .payment-page *,
    .payment-page *::before,
    .payment-page *::after {
        box-sizing: border-box;
    }

    @keyframes paymentPageEnter {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes paymentHeroEnter {
        from {
            opacity: 0;
            transform: translateY(16px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes paymentFloat {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    @keyframes paymentCardEnter {
        from {
            opacity: 0;
            transform: translateY(16px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* =========================
       HERO BANNER
    ========================= */
    .payment-hero {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
        overflow: hidden;
        padding: 30px 32px;
        margin-bottom: 0;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 22px;
        background: linear-gradient(
            115deg,
            #a9747b 0%,
            #b8898d 52%,
            #d6a9a4 100%
        );
        color: #fffaf5;
        box-shadow: 0 12px 30px rgba(145, 100, 107, .13);
        animation: paymentHeroEnter .65s ease both;
    }

    .payment-hero::before,
    .payment-hero::after {
        position: absolute;
        content: "";
        pointer-events: none;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
    }

    .payment-hero::before {
        width: 235px;
        height: 235px;
        right: 90px;
        top: -145px;
        box-shadow:
            0 0 0 22px rgba(255,255,255,.035),
            0 0 0 48px rgba(255,255,255,.025);
        animation: paymentFloat 7s ease-in-out infinite;
    }

    .payment-hero::after {
        width: 170px;
        height: 170px;
        right: -55px;
        bottom: -115px;
        background: rgba(255,255,255,.07);
        animation: paymentFloat 8s ease-in-out infinite reverse;
    }

    .payment-hero-content {
        position: relative;
        z-index: 1;
        max-width: 720px;
    }

    .payment-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        color: #fffaf5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.1px;
        text-transform: uppercase;
    }

    .payment-hero h2 {
        margin: 0 0 9px;
        color: #fffaf5;
        font-family: inherit;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.3;
    }

    .payment-hero p {
        max-width: 610px;
        margin: 0;
        color: rgba(255,250,245,.91);
        font-family: inherit;
        font-size: .87rem;
        line-height: 1.8;
    }

    .payment-hero-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 82px;
        height: 82px;
        margin-right: 10px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 23px;
        background: rgba(255,255,255,.13);
        color: #fffaf5;
        font-size: 34px;
        animation: paymentFloat 4s ease-in-out infinite;
    }

    /* =========================
       ALERT
    ========================= */
    .payment-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 17px;
        margin-bottom: 0;
        border: 1px solid transparent;
        border-radius: 13px;
        font-size: 13px;
        line-height: 1.7;
        animation: paymentCardEnter .45s ease both;
    }

    .payment-alert i {
        margin-top: 3px;
        font-size: 17px;
    }

    .payment-alert-success {
        color: #416b4a;
        background: #edf7ee;
        border-color: #d4ead6;
    }

    .payment-alert-error {
        color: #944f55;
        background: #fff0f0;
        border-color: #f0d2d3;
    }

    .payment-alert ul {
        padding-left: 18px;
        margin: 6px 0 0;
    }

    /* =========================
       SUMMARY CARDS
    ========================= */
    .payment-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 0;
    }

    .payment-summary-card {
        position: relative;
        min-width: 0;
        overflow: hidden;
        padding: 22px;
        border: 1px solid var(--pay-border);
        border-radius: 19px;
        background: #fffdfb;
        box-shadow: var(--pay-shadow);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        animation: paymentCardEnter .6s ease both;
    }

    .payment-summary-card:nth-child(1) {
        animation-delay: .08s;
    }

    .payment-summary-card:nth-child(2) {
        animation-delay: .15s;
    }

    .payment-summary-card:nth-child(3) {
        animation-delay: .22s;
    }

    .payment-summary-card:nth-child(4) {
        animation-delay: .29s;
    }

    .payment-summary-card::after {
        position: absolute;
        right: -35px;
        bottom: -48px;
        width: 115px;
        height: 115px;
        border-radius: 50%;
        background: var(--summary-soft, #f5e5e3);
        content: "";
        opacity: .5;
        pointer-events: none;
        transition: transform .3s ease;
    }

    .payment-summary-card:hover {
        transform: translateY(-5px);
        border-color: #d9b9b6;
        box-shadow: 0 13px 27px rgba(103,75,66,.09);
    }

    .payment-summary-card:hover::after {
        transform: scale(1.15);
    }

    .payment-summary-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 19px;
    }

    .payment-summary-label {
        margin: 0;
        color: var(--pay-muted);
        font-size: 12px;
        font-weight: 700;
        line-height: 1.6;
    }

    .payment-summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        border: 1px solid #eedcdd;
        border-radius: 14px;
        background: #f5e5e3;
        color: #96696e;
        font-size: 18px;
        transition: transform .25s ease;
    }

    .payment-summary-card:hover .payment-summary-icon {
        transform: rotate(-7deg) scale(1.06);
    }

    .payment-summary-card:nth-child(1) {
        --summary-soft: #f5e5e3;
    }

    .payment-summary-card:nth-child(2) {
        --summary-soft: #e9f3e9;
    }

    .payment-summary-card:nth-child(3) {
        --summary-soft: #f8eddb;
    }

    .payment-summary-card:nth-child(4) {
        --summary-soft: #eee8f4;
    }

    .payment-summary-card:nth-child(2) .payment-summary-icon {
        border-color: #d8e9d9;
        background: #edf6ed;
        color: #5d8863;
    }

    .payment-summary-card:nth-child(3) .payment-summary-icon {
        border-color: #f0dfc1;
        background: #fff5e3;
        color: #a37c43;
    }

    .payment-summary-card:nth-child(4) .payment-summary-icon {
        border-color: #e7dced;
        background: #f5eef8;
        color: #896c9c;
    }

    .payment-summary-value {
        position: relative;
        z-index: 1;
        margin: 0;
        color: var(--pay-text);
        font-size: clamp(23px, 2.2vw, 29px);
        font-weight: 900;
        letter-spacing: -.8px;
        overflow-wrap: anywhere;
    }

    .payment-summary-card:nth-child(2) .payment-summary-value {
        color: #56805d;
    }

    .payment-summary-card:nth-child(3) .payment-summary-value {
        color: #a37a40;
    }

    .payment-summary-card:nth-child(4) .payment-summary-value {
        color: var(--pay-primary-dark);
        font-size: clamp(18px, 1.8vw, 23px);
    }

    .payment-summary-foot {
        position: relative;
        z-index: 1;
        margin: 9px 0 0;
        color: #a18d87;
        font-size: 11px;
        line-height: 1.5;
    }

    /* =========================
       PAYMENT BOX
    ========================= */
    .payment-box {
        overflow: hidden;
        border: 1px solid var(--pay-border);
        border-radius: 20px;
        background: #fffdfb;
        box-shadow: var(--pay-shadow);
        animation: paymentCardEnter .65s ease .2s both;
    }

    .payment-box-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 25px 26px;
        border-bottom: 1px solid var(--pay-border);
        background: #fffdfb;
    }

    .payment-header-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .payment-header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border: 1px solid #eedcdd;
        border-radius: 14px;
        background: var(--pay-primary-soft);
        color: var(--pay-primary-dark);
        font-size: 19px;
    }

    .payment-box-header h3 {
        margin: 0 0 5px;
        color: var(--pay-text);
        font-size: 17px;
        font-weight: 850;
    }

    .payment-box-header p {
        margin: 0;
        color: var(--pay-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .payment-total-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 12px;
        border: 1px solid #ead6d5;
        border-radius: 10px;
        background: #f5e7e6;
        color: #94676c;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* =========================
       FILTER
    ========================= */
    .payment-filter-wrap {
        padding: 21px 26px;
        border-bottom: 1px solid var(--pay-border);
        background: #fffaf7;
    }

    .payment-filter-label {
        display: block;
        margin-bottom: 12px;
        color: #78635e;
        font-size: 11px;
        font-weight: 900;
        letter-spacing: .7px;
        text-transform: uppercase;
    }

    .payment-filter {
        display: grid;
        grid-template-columns: minmax(200px, 1.6fr) repeat(2, minmax(140px, .8fr)) auto auto;
        gap: 11px;
    }

    .payment-input-wrap {
        position: relative;
        min-width: 0;
    }

    .payment-input-wrap > i {
        position: absolute;
        top: 50%;
        left: 13px;
        color: #ad8588;
        font-size: 14px;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .payment-filter input,
    .payment-filter select {
        width: 100%;
        min-width: 0;
        height: 44px;
        padding: 10px 13px;
        border: 1px solid #e8d9d2;
        border-radius: 11px;
        outline: none;
        background: #fff;
        color: var(--pay-text);
        font-family: inherit;
        font-size: 12px;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .payment-filter input {
        padding-left: 38px;
    }

    .payment-filter input::placeholder {
        color: #b3a29b;
    }

    .payment-filter input:hover,
    .payment-filter select:hover {
        border-color: #d6b9b6;
    }

    .payment-filter input:focus,
    .payment-filter select:focus {
        border-color: var(--pay-primary);
        background: #fffdfd;
        box-shadow: 0 0 0 4px rgba(184,137,141,.12);
    }

    .payment-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 10px 16px;
        border: 1px solid transparent;
        border-radius: 11px;
        background: linear-gradient(135deg, #b8898d, #a7737a);
        color: #fff;
        text-decoration: none;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
        cursor: pointer;
        transition: background .22s, transform .22s, box-shadow .22s;
    }

    .payment-btn:hover {
        background: linear-gradient(135deg, #a8757c, #91636b);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 7px 16px rgba(145,100,107,.18);
    }

    .payment-btn-reset {
        border-color: #eadbd4;
        background: #fff;
        color: #7d6660;
    }

    .payment-btn-reset:hover {
        border-color: #dec6c0;
        background: #f8efeb;
        color: #6c514b;
        box-shadow: none;
    }

    /* =========================
       TABLE
    ========================= */
    .payment-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .payment-table {
        width: 100%;
        min-width: 1150px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .payment-table thead th {
        padding: 16px 14px;
        border-bottom: 1px solid #e9dbd5;
        background: #f5e9e7;
        color: #81666a;
        text-align: left;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: .55px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .payment-table thead th:first-child,
    .payment-table tbody td:first-child {
        padding-left: 26px;
    }

    .payment-table tbody td {
        padding: 17px 14px;
        border-bottom: 1px solid #f0e6e0;
        color: #67534e;
        font-size: 12px;
        vertical-align: middle;
    }

    .payment-table tbody tr {
        transition: background .2s ease;
    }

    .payment-table tbody tr:hover {
        background: #fff6f3;
    }

    .payment-table tbody tr:last-child td {
        border-bottom: none;
    }

    .payment-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 30px;
        padding: 0 7px;
        border: 1px solid #ead8d7;
        border-radius: 9px;
        background: #f5e7e6;
        color: #986f71;
        font-size: 11px;
        font-weight: 900;
    }

    .payment-id {
        color: #986a70;
        font-weight: 900;
        white-space: nowrap;
    }

    .payment-customer {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 135px;
    }

    .payment-customer-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        border: 1px solid #ead8d7;
        border-radius: 11px;
        background: #f5e5e3;
        color: #986a70;
        font-size: 12px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .payment-customer-name {
        max-width: 160px;
        overflow: hidden;
        color: #55413d;
        font-size: 12px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .payment-amount {
        color: #527b59;
        font-size: 12px;
        font-weight: 900;
        white-space: nowrap;
    }

    .payment-date {
        min-width: 105px;
        color: #6d5b55;
        line-height: 1.8;
        white-space: nowrap;
    }

    .payment-date i {
        margin-right: 5px;
        color: #b18c8b;
    }

    .payment-method,
    .payment-type {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border: 1px solid #eadbd4;
        border-radius: 8px;
        background: #f8efeb;
        color: #866c64;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .payment-method i,
    .payment-type i {
        font-size: 11px;
    }

    .payment-transaction {
        display: inline-block;
        max-width: 145px;
        overflow: hidden;
        color: #8b7771;
        font-family: monospace;
        font-size: 11px;
        text-overflow: ellipsis;
        white-space: nowrap;
        vertical-align: middle;
    }

    .payment-muted {
        color: #b3a39d;
    }

    /* =========================
       STATUS
    ========================= */
    .payment-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border: 1px solid transparent;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 900;
        white-space: nowrap;
    }

    .payment-status i {
        font-size: 10px;
    }

    .payment-status-success {
        border-color: #d8e9d9;
        background: #edf6ed;
        color: #4d7954;
    }

    .payment-status-pending {
        border-color: #f0dfc1;
        background: #fff5e3;
        color: #9b753b;
    }

    .payment-status-failed {
        border-color: #f0d5d5;
        background: #fff0f0;
        color: #a05459;
    }

    .payment-status-other {
        border-color: #e8d9e4;
        background: #f8eff6;
        color: #916783;
    }

    /* =========================
       EMPTY STATE
    ========================= */
    .payment-empty {
        padding: 58px 20px !important;
        color: #9a8580 !important;
        text-align: center;
    }

    .payment-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin: 0 auto 15px;
        border: 1px solid #ead8d7;
        border-radius: 20px;
        background: #f5e7e6;
        color: #a8757c;
        font-size: 25px;
    }

    .payment-empty strong {
        display: block;
        margin-bottom: 7px;
        color: #6f5752;
        font-size: 14px;
        font-weight: 850;
    }

    .payment-empty p {
        margin: 0;
        font-size: 12px;
        line-height: 1.8;
    }

    /* =========================
       PAGINATION
    ========================= */
    .payment-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        padding: 20px 26px;
        border-top: 1px solid var(--pay-border);
        color: var(--pay-muted);
        font-size: 12px;
    }

    .payment-pagination strong {
        color: #6c514b;
    }

    .payment-pagination-links {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .payment-pagination-links a,
    .payment-pagination-links span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 7px 12px;
        border: 1px solid #eadbd4;
        border-radius: 9px;
        background: #fff;
        color: #8f6268;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        transition: .2s ease;
    }

    .payment-pagination-links a:hover {
        border-color: #cba2a4;
        background: #fbf0ed;
        transform: translateY(-1px);
    }

    .payment-pagination-links .current {
        border-color: var(--pay-primary);
        background: var(--pay-primary);
        color: #fff;
    }

    /* =========================
       NOTE
    ========================= */
    .payment-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 17px 21px;
        margin: 0;
        border-top: 1px solid var(--pay-border);
        background: #fbf4ee;
        color: #806e69;
        font-size: 11px;
        line-height: 1.8;
    }

    .payment-note i {
        margin-top: 3px;
        color: var(--pay-primary-dark);
    }

    /* =========================
       RESPONSIVE
    ========================= */
    @media (max-width: 1200px) {
        .payment-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .payment-filter {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .payment-filter .payment-input-wrap:first-child {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 768px) {
        .payment-page {
            gap: 21px;
        }

        .payment-hero {
            padding: 24px 21px;
            border-radius: 18px;
        }

        .payment-hero-icon {
            width: 65px;
            height: 65px;
            margin-right: 0;
            border-radius: 18px;
            font-size: 27px;
        }

        .payment-summary {
            gap: 13px;
        }

        .payment-summary-card {
            padding: 18px;
            border-radius: 16px;
        }

        .payment-summary-top {
            margin-bottom: 13px;
        }

        .payment-summary-icon {
            width: 39px;
            height: 39px;
            border-radius: 12px;
        }

        .payment-box {
            border-radius: 17px;
        }

        .payment-box-header {
            align-items: flex-start;
            padding: 20px 17px;
        }

        .payment-header-icon {
            width: 41px;
            height: 41px;
        }

        .payment-box-header h3 {
            font-size: 16px;
        }

        .payment-total-badge {
            display: none;
        }

        .payment-filter-wrap {
            padding: 18px 17px;
        }

        .payment-filter {
            grid-template-columns: 1fr;
        }

        .payment-filter .payment-input-wrap:first-child {
            grid-column: auto;
        }

        .payment-filter .payment-btn {
            width: 100%;
        }

        .payment-table {
            min-width: 1050px;
        }

        .payment-table thead th:first-child,
        .payment-table tbody td:first-child {
            padding-left: 17px;
        }

        .payment-pagination {
            padding: 18px 17px;
        }

        .payment-note {
            padding: 15px 17px;
        }
    }

    @media (max-width: 560px) {
        .payment-hero {
            padding: 22px 19px;
        }

        .payment-hero-icon {
            display: none;
        }

        .payment-hero h2 {
            font-size: 1.5rem;
        }

        .payment-hero p {
            font-size: .8rem;
        }

        .payment-summary {
            grid-template-columns: 1fr;
        }

        .payment-summary-card {
            padding: 17px;
        }

        .payment-summary-value {
            font-size: 25px;
        }

        .payment-pagination {
            align-items: flex-start;
            flex-direction: column;
        }

        .payment-pagination-links {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .payment-page *,
        .payment-page *::before,
        .payment-page *::after {
            animation: none !important;
            transition: none !important;
            scroll-behavior: auto !important;
        }
    }
</style>
@endsection

@section('content')
<div class="payment-page">

    {{-- Hero --}}
    <section class="payment-hero">
        <div class="payment-hero-content">
            <div class="payment-eyebrow">
                <i class="fas fa-shield-halved"></i>
                Keuangan JAITIN
            </div>

            <h2>Manajemen Pembayaran</h2>

            <p>
                Pantau transaksi, periksa status pembayaran, dan lihat ringkasan
                dana yang diterima melalui satu halaman pengelolaan.
            </p>
        </div>

        <div class="payment-hero-icon">
            <i class="fas fa-wallet"></i>
        </div>
    </section>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="payment-alert payment-alert-success">
            <i class="fas fa-circle-check"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="payment-alert payment-alert-error">
            <i class="fas fa-circle-exclamation"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="payment-alert payment-alert-error">
            <i class="fas fa-triangle-exclamation"></i>
            <div>
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Ringkasan transaksi --}}
    <section class="payment-summary">
        <div class="payment-summary-card">
            <div class="payment-summary-top">
                <p class="payment-summary-label">Total Transaksi</p>
                <div class="payment-summary-icon">
                    <i class="fas fa-receipt"></i>
                </div>
            </div>

            <h3 class="payment-summary-value">
                {{ number_format($totalTransaksi ?? 0, 0, ',', '.') }}
            </h3>

            <p class="payment-summary-foot">Seluruh transaksi tercatat</p>
        </div>

        <div class="payment-summary-card">
            <div class="payment-summary-top">
                <p class="payment-summary-label">Pembayaran Berhasil</p>
                <div class="payment-summary-icon">
                    <i class="fas fa-circle-check"></i>
                </div>
            </div>

            <h3 class="payment-summary-value">
                {{ number_format($totalBerhasil ?? 0, 0, ',', '.') }}
            </h3>

            <p class="payment-summary-foot">Transaksi terkonfirmasi</p>
        </div>

        <div class="payment-summary-card">
            <div class="payment-summary-top">
                <p class="payment-summary-label">Menunggu Pembayaran</p>
                <div class="payment-summary-icon">
                    <i class="fas fa-clock"></i>
                </div>
            </div>

            <h3 class="payment-summary-value">
                {{ number_format($totalMenunggu ?? 0, 0, ',', '.') }}
            </h3>

            <p class="payment-summary-foot">Perlu pemantauan lebih lanjut</p>
        </div>

        <div class="payment-summary-card">
            <div class="payment-summary-top">
                <p class="payment-summary-label">Dana Berhasil Diterima</p>
                <div class="payment-summary-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>

            <h3 class="payment-summary-value">
                Rp {{ number_format((float) ($totalDanaDiterima ?? 0), 0, ',', '.') }}
            </h3>

            <p class="payment-summary-foot">Total nominal pembayaran berhasil</p>
        </div>
    </section>

    {{-- Daftar pembayaran --}}
    <section class="payment-box">
        <div class="payment-box-header">
            <div class="payment-header-title">
                <div class="payment-header-icon">
                    <i class="fas fa-list-check"></i>
                </div>

                <div>
                    <h3>Daftar Transaksi</h3>
                    <p>Informasi pembayaran pelanggan yang tersimpan di database.</p>
                </div>
            </div>

            <div class="payment-total-badge">
                <i class="fas fa-database"></i>
                {{ number_format($pembayaran->total(), 0, ',', '.') }} data
            </div>
        </div>

        {{-- Pencarian dan filter --}}
        <div class="payment-filter-wrap">
            <label class="payment-filter-label">
                <i class="fas fa-filter"></i>
                Pencarian dan Filter Transaksi
            </label>

            <form
                action="{{ route('admin.pembayaran.index') }}"
                method="GET"
                class="payment-filter"
            >
                <div class="payment-input-wrap">
                    <i class="fas fa-magnifying-glass"></i>
                    <input
                        type="text"
                        name="cari"
                        placeholder="Cari ID pesanan atau ID transaksi..."
                        value="{{ request('cari') }}"
                        aria-label="Cari ID pesanan atau ID transaksi"
                    >
                </div>

                <select name="status" aria-label="Filter status pembayaran">
                    <option value="">Semua Status</option>
                    @foreach ([
                        'berhasil' => 'Berhasil',
                        'lunas' => 'Lunas',
                        'success' => 'Success',
                        'settlement' => 'Settlement',
                        'capture' => 'Capture',
                        'pending' => 'Pending',
                        'menunggu' => 'Menunggu',
                        'gagal' => 'Gagal',
                        'failed' => 'Failed',
                        'expire' => 'Kedaluwarsa',
                        'expired' => 'Expired',
                        'cancel' => 'Dibatalkan',
                        'deny' => 'Ditolak',
                    ] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                <select name="jenis" aria-label="Filter jenis pembayaran">
                    <option value="">Semua Jenis</option>
                    <option value="DP" @selected(request('jenis') === 'DP')>DP</option>
                    <option value="Pelunasan" @selected(request('jenis') === 'Pelunasan')>
                        Pelunasan
                    </option>
                </select>

                <button type="submit" class="payment-btn">
                    <i class="fas fa-magnifying-glass"></i>
                    Terapkan
                </button>

                <a href="{{ route('admin.pembayaran.index') }}" class="payment-btn payment-btn-reset">
                    <i class="fas fa-rotate-left"></i>
                    Reset
                </a>
            </form>
        </div>

        {{-- Tabel pembayaran --}}
        <div class="payment-table-wrapper">
            <table class="payment-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Pembayaran</th>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Nominal</th>
                        <th>Jenis</th>
                        <th>Tanggal Pembayaran</th>
                        <th>Metode</th>
                        <th>ID Transaksi</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pembayaran as $item)
                        @php
                            $status = strtolower(trim((string) $item->status_pembayaran));

                            $statusBerhasil = in_array($status, [
                                'berhasil', 'lunas', 'success', 'settlement', 'capture',
                            ], true);

                            $statusGagal = in_array($status, [
                                'gagal', 'failed', 'deny', 'expire', 'expired', 'cancel',
                            ], true);

                            $statusPending = in_array($status, [
                                'pending', 'menunggu',
                            ], true);

                            $namaPelanggan = $item->pesanan?->user?->nama ?? '-';
                        @endphp

                        <tr>
                            <td>
                                <span class="payment-number">
                                    {{ ($pembayaran->firstItem() ?? 1) + $loop->index }}
                                </span>
                            </td>

                            <td>
                                <span class="payment-id">#{{ $item->id_pembayaran }}</span>
                            </td>

                            <td>
                                <span class="payment-id">#{{ $item->id_pesanan }}</span>
                            </td>

                            <td>
                                <div class="payment-customer">
                                    <div class="payment-customer-avatar">
                                        {{ $namaPelanggan !== '-' ? mb_substr($namaPelanggan, 0, 1) : '?' }}
                                    </div>
                                    <span class="payment-customer-name" title="{{ $namaPelanggan }}">
                                        {{ $namaPelanggan }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <span class="payment-amount">
                                    Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="payment-type">
                                    <i class="fas fa-tag"></i>
                                    {{ $item->jenis_pembayaran ?: '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="payment-date">
                                    @if ($item->tanggal_pembayaran)
                                        <div>
                                            <i class="far fa-calendar"></i>
                                            {{ \Carbon\Carbon::parse($item->tanggal_pembayaran)->format('d-m-Y') }}
                                        </div>
                                        <div>
                                            <i class="far fa-clock"></i>
                                            {{ \Carbon\Carbon::parse($item->tanggal_pembayaran)->format('H:i') }}
                                        </div>
                                    @else
                                        <span class="payment-muted">Belum tersedia</span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <span class="payment-method">
                                    <i class="fas fa-credit-card"></i>
                                    {{ $item->metode_pembayaran ?: '-' }}
                                </span>
                            </td>

                            <td>
                                @if ($item->transaksi_id)
                                    <span class="payment-transaction" title="{{ $item->transaksi_id }}">
                                        {{ $item->transaksi_id }}
                                    </span>
                                @else
                                    <span class="payment-muted">-</span>
                                @endif
                            </td>

                            <td>
                                @if ($statusBerhasil)
                                    <span class="payment-status payment-status-success">
                                        <i class="fas fa-circle-check"></i>
                                        {{ $item->status_pembayaran }}
                                    </span>
                                @elseif ($statusGagal)
                                    <span class="payment-status payment-status-failed">
                                        <i class="fas fa-circle-xmark"></i>
                                        {{ $item->status_pembayaran }}
                                    </span>
                                @elseif ($statusPending)
                                    <span class="payment-status payment-status-pending">
                                        <i class="fas fa-clock"></i>
                                        {{ $item->status_pembayaran }}
                                    </span>
                                @else
                                    <span class="payment-status payment-status-other">
                                        <i class="fas fa-circle-info"></i>
                                        {{ $item->status_pembayaran ?: 'Belum diketahui' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="payment-empty">
                                <div class="payment-empty-icon">
                                    <i class="fas fa-receipt"></i>
                                </div>
                                <strong>Belum Ada Transaksi</strong>
                                <p>
                                    Tidak ditemukan data pembayaran yang sesuai.<br>
                                    Coba ubah kata kunci atau gunakan filter lainnya.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($pembayaran->hasPages())
            <div class="payment-pagination">
                <div>
                    Menampilkan
                    <strong>{{ $pembayaran->firstItem() ?? 0 }}–{{ $pembayaran->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ number_format($pembayaran->total(), 0, ',', '.') }}</strong>
                    transaksi
                </div>

                <div class="payment-pagination-links">
                    @if ($pembayaran->onFirstPage())
                        <span>
                            <i class="fas fa-chevron-left"></i>
                            Sebelumnya
                        </span>
                    @else
                        <a href="{{ $pembayaran->previousPageUrl() }}">
                            <i class="fas fa-chevron-left"></i>
                            Sebelumnya
                        </a>
                    @endif

                    <span class="current">
                        {{ $pembayaran->currentPage() }} / {{ $pembayaran->lastPage() }}
                    </span>

                    @if ($pembayaran->hasMorePages())
                        <a href="{{ $pembayaran->nextPageUrl() }}">
                            Berikutnya
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    @else
                        <span>
                            Berikutnya
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    @endif
                </div>
            </div>
        @endif

        <div class="payment-note">
            <i class="fas fa-circle-info"></i>
            <span>
                Status transaksi ditampilkan berdasarkan data yang tersimpan di database.
                Pastikan pembayaran telah diverifikasi sebelum dinyatakan berhasil.
            </span>
        </div>
    </section>
</div>
@endsection
