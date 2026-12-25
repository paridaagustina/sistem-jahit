 @extends('layouts.pelanggan')

@section('title', 'Pesanan Saya - JAITIN')
@section('page-title', 'Pesanan Saya')
@section('page-description', 'Pantau pesanan, progres jahitan, estimasi selesai, dan pembayaran Anda.')

@section('styles')
<style>
    .orders-page {
        --rose: #b87983;
        --rose-dark: #96696e;
        --rose-deep: #80575d;
        --rose-light: #f6e9e7;
        --rose-soft: #fcf5f2;
        --ink: #493936;
        --muted: #95817c;
        --border: #eee2dc;
        --surface: #fffdfb;
        --green: #4d8058;
        --gold: #a47b39;

        width: 100%;
        min-width: 0;
        padding-bottom: 34px;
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

    .orders-page .material-symbols-rounded {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-family: 'Material Symbols Rounded';
        font-weight: normal;
        font-style: normal;
        font-size: 22px;
        line-height: 1;
        letter-spacing: normal;
        text-transform: none;
        white-space: nowrap;
        direction: ltr;
        font-feature-settings: 'liga';
        -webkit-font-feature-settings: 'liga';
        -webkit-font-smoothing: antialiased;
        font-variation-settings: 'FILL' 0, 'wght' 450, 'GRAD' 0, 'opsz' 24;
    }

    /* =========================================
       HERO
    ========================================= */

    .orders-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
        min-height: 225px;
        margin-bottom: 32px;
        padding: 39px 42px;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 25px;
        background:
            radial-gradient(circle at 85% 10%, rgba(255,255,255,.18), transparent 30%),
            linear-gradient(115deg, #78545b 0%, #966a71 43%, #c08c8d 100%);
        box-shadow:
            0 18px 40px rgba(128,87,93,.16),
            inset 0 1px 0 rgba(255,255,255,.14);
        animation: ordersEnter .6s ease both;
    }

    .orders-hero::before,
    .orders-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        pointer-events: none;
    }

    .orders-hero::before {
        width: 380px;
        height: 380px;
        right: 55px;
        top: -265px;
        background: rgba(255,255,255,.045);
    }

    .orders-hero::after {
        width: 280px;
        height: 280px;
        right: -85px;
        bottom: -200px;
        background: rgba(255,255,255,.075);
    }

    .orders-hero-content {
        position: relative;
        z-index: 1;
        max-width: 650px;
    }

    .orders-hero-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 17px;
        padding: 8px 14px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 999px;
        background: rgba(255,255,255,.12);
        color: #fffaf7;
        font-size: .69rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
        backdrop-filter: blur(8px);
    }

    .orders-hero-label .material-symbols-rounded {
        font-size: 17px;
        font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 20;
    }

    .orders-hero h2 {
        margin: 0;
        color: #fffaf7;
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(2rem, 4vw, 2.8rem);
        font-weight: 700;
        letter-spacing: -.045em;
        line-height: 1.18;
    }

    .orders-hero p {
        max-width: 520px;
        margin: 14px 0 0;
        color: rgba(255,250,247,.88);
        font-size: .88rem;
        line-height: 1.9;
    }

    .orders-hero-art {
        position: relative;
        z-index: 1;
        display: grid;
        place-items: center;
        flex: 0 0 118px;
        width: 118px;
        height: 118px;
        margin-right: 18px;
        border: 1px solid rgba(255,255,255,.32);
        border-radius: 35px;
        background: rgba(255,255,255,.13);
        color: #fff;
        box-shadow:
            0 14px 32px rgba(65,38,43,.13),
            inset 0 1px 0 rgba(255,255,255,.2);
        backdrop-filter: blur(8px);
        transform: rotate(-7deg);
        animation: ordersFloat 5s ease-in-out infinite;
    }

    .orders-hero-art .material-symbols-rounded {
        font-size: 59px;
        font-variation-settings: 'FILL' 1, 'wght' 350, 'GRAD' 0, 'opsz' 48;
    }

    @keyframes ordersEnter {
        from {
            opacity: 0;
            transform: translateY(14px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes ordersFloat {
        0%, 100% {
            transform: translateY(0) rotate(-7deg);
        }
        50% {
            transform: translateY(-8px) rotate(-3deg);
        }
    }

    /* =========================================
       TOOLBAR
    ========================================= */

    .orders-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 21px;
    }

    .orders-intro h2 {
        margin: 0;
        color: var(--ink);
        font-size: clamp(1.2rem, 2vw, 1.5rem);
        font-weight: 850;
        letter-spacing: -.04em;
    }

    .orders-intro p {
        margin: 7px 0 0;
        color: var(--muted);
        font-size: .84rem;
        line-height: 1.7;
    }

    .orders-count {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        padding: 9px 15px 9px 9px;
        border: 1px solid var(--border);
        border-radius: 14px;
        background: var(--surface);
        color: var(--rose-dark);
        font-size: .82rem;
        font-weight: 850;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(92,61,54,.025);
    }

    .count-icon {
        display: grid;
        place-items: center;
        width: 37px;
        height: 37px;
        border-radius: 11px;
        background: var(--rose-light);
    }

    .count-icon .material-symbols-rounded {
        font-size: 21px;
    }

    /* =========================================
       ALERT
    ========================================= */

    .orders-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 18px;
        margin-bottom: 19px;
        border: 1px solid;
        border-radius: 15px;
        font-size: .85rem;
        line-height: 1.75;
        animation: ordersEnter .4s ease both;
    }

    .orders-alert-icon {
        display: grid;
        place-items: center;
        flex: 0 0 31px;
        width: 31px;
        height: 31px;
        border-radius: 10px;
    }

    .orders-alert-success {
        color: #386a42;
        background: #eff7ed;
        border-color: #d8e9d3;
    }

    .orders-alert-success .orders-alert-icon {
        background: #dcefd8;
    }

    .orders-alert-error {
        color: #984b48;
        background: #fff1ef;
        border-color: #f0d6d1;
    }

    .orders-alert-error .orders-alert-icon {
        background: #f9dfdc;
    }

    /* =========================================
       SUMMARY CARDS
    ========================================= */

    .orders-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 29px;
    }

    .summary-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 17px;
        min-width: 0;
        overflow: hidden;
        padding: 24px;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: linear-gradient(145deg, #fff 0%, #fffdfb 100%);
        box-shadow: 0 6px 22px rgba(92,61,54,.035);
        transition:
            transform .25s ease,
            box-shadow .25s ease,
            border-color .25s ease;
        animation: ordersEnter .55s ease both;
    }

    .summary-card:nth-child(2) {
        animation-delay: .07s;
    }

    .summary-card:nth-child(3) {
        animation-delay: .14s;
    }

    .summary-card::after {
        content: "";
        position: absolute;
        top: -38px;
        right: -32px;
        width: 115px;
        height: 115px;
        border-radius: 50%;
        background: rgba(184,121,131,.065);
    }

    .summary-card:hover {
        transform: translateY(-4px);
        border-color: #dfc3c0;
        box-shadow: 0 14px 30px rgba(92,61,54,.075);
    }

    .summary-icon {
        position: relative;
        z-index: 1;
        display: grid;
        place-items: center;
        flex: 0 0 55px;
        width: 55px;
        height: 55px;
        border-radius: 17px;
        background: linear-gradient(145deg, #f8ecea, #f2e1df);
        color: var(--rose-dark);
    }

    .summary-icon .material-symbols-rounded {
        font-size: 28px;
    }

    .summary-icon.green {
        background: linear-gradient(145deg, #edf5e9, #e0eddf);
        color: #4d8058;
    }

    .summary-icon.gold {
        background: linear-gradient(145deg, #fff5e4, #f8ebd2);
        color: #a47b39;
    }

    .summary-info {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .summary-info span {
        display: block;
        margin-bottom: 7px;
        color: var(--muted);
        font-size: .79rem;
        font-weight: 600;
        line-height: 1.5;
    }

    .summary-info strong {
        display: block;
        color: var(--ink);
        font-size: 1.8rem;
        font-weight: 900;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
        letter-spacing: -.04em;
    }

    /* =========================================
       TABLE PANEL
    ========================================= */

    .orders-panel {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 21px;
        background: #fff;
        box-shadow: 0 9px 30px rgba(92,61,54,.045);
        animation: ordersEnter .6s ease .12s both;
    }

    .orders-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 24px 26px;
        border-bottom: 1px solid #f0e5df;
        background:
            radial-gradient(circle at 100% 0%, rgba(184,121,131,.07), transparent 32%),
            linear-gradient(110deg, #fffaf7, #fffdfb);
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
        flex: 0 0 47px;
        width: 47px;
        height: 47px;
        border: 1px solid #efdedb;
        border-radius: 15px;
        background: var(--rose-light);
        color: var(--rose-dark);
    }

    .panel-icon .material-symbols-rounded {
        font-size: 25px;
    }

    .orders-panel-header h3 {
        margin: 0;
        color: #5d4843;
        font-size: 1rem;
        font-weight: 850;
        letter-spacing: -.02em;
    }

    .orders-panel-header p {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: .81rem;
        line-height: 1.6;
    }

    /* =========================================
       TABLE
    ========================================= */

    .orders-table-wrap {
        width: 100%;
        overflow-x: auto;
        overscroll-behavior-x: contain;
        scrollbar-width: thin;
        scrollbar-color: #d6b7b3 #fbf2ed;
    }

    .orders-table-wrap:focus-visible {
        outline: 3px solid #d6a9ae;
        outline-offset: -3px;
    }

    .orders-table {
        width: 100%;
        min-width: 1240px;
        border-collapse: separate;
        border-spacing: 0;
        text-align: left;
    }

    .orders-table th {
        padding: 16px;
        background: #f8f0ec;
        color: #775e56;
        font-size: .69rem;
        font-weight: 850;
        text-transform: uppercase;
        letter-spacing: .065em;
        white-space: nowrap;
    }

    .orders-table td {
        padding: 18px 16px;
        border-bottom: 1px solid #f2eae5;
        color: #604e48;
        font-size: .82rem;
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
        min-width: 35px;
        height: 35px;
        padding: 0 8px;
        border: 1px solid #ead8d2;
        border-radius: 11px;
        background: #f8eeea;
        color: var(--rose-dark);
        font-size: .82rem;
        font-weight: 850;
    }

    .order-item-name {
        color: var(--ink);
        font-weight: 800;
    }

    .order-price {
        color: #5b403b !important;
        font-weight: 850;
        font-variant-numeric: tabular-nums;
    }

    /* =========================================
       STATUS BADGES
    ========================================= */

    .order-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        max-width: 190px;
        padding: 8px 11px;
        border: 1px solid transparent;
        border-radius: 10px;
        background: #f1e9e4;
        color: #765c53;
        font-size: .73rem;
        font-weight: 800;
        line-height: 1.4;
        white-space: normal;
    }

    .order-status .material-symbols-rounded {
        flex: 0 0 auto;
        font-size: 16px;
    }

    .status-lunas {
        background: #eaf4e8;
        border-color: #d9e9d5;
        color: #427448;
    }

    .status-pending {
        background: #fff4dc;
        border-color: #f2e4bf;
        color: #896927;
    }

    .status-progress {
        background: #eeefff;
        border-color: #dedfff;
        color: #575ca0;
    }

    .status-rejected {
        background: #fcecea;
        border-color: #f2d7d3;
        color: #a34e49;
    }

    .status-neutral {
        background: #f1eeec;
        border-color: #e6ded9;
        color: #786761;
    }

    /* =========================================
       RATING
    ========================================= */

    .rating-cell {
        min-width: 230px;
        max-width: 270px;
        white-space: normal !important;
    }

    .rating-form {
        display: flex;
        flex-direction: column;
        gap: 10px;
        min-width: 205px;
    }

    .rating-form p {
        margin: 0;
        color: #806c67;
        font-size: .76rem;
        font-weight: 700;
        line-height: 1.5;
    }

    .rating-options {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 4px;
    }

    .rating-options input {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
        pointer-events: none;
    }

    .rating-options label {
        color: #d8ccc5;
        font-size: 25px;
        line-height: 1;
        cursor: pointer;
        transition: color .2s ease, transform .2s ease;
    }

    .rating-options label:hover,
    .rating-options label:hover ~ label,
    .rating-options input:checked ~ label {
        color: #e5aa42;
    }

    .rating-options label:hover {
        transform: scale(1.12);
    }

    .rating-options input:focus-visible + label {
        outline: 2px solid #b87983;
        outline-offset: 3px;
        border-radius: 3px;
    }

    .rating-form textarea {
        width: 100%;
        min-height: 65px;
        padding: 9px 11px;
        border: 1px solid #ead8d2;
        border-radius: 9px;
        outline: none;
        resize: vertical;
        color: #493936;
        background: #fffdfb;
        font: inherit;
        font-size: .76rem;
        line-height: 1.6;
    }

    .rating-form textarea:focus {
        border-color: #b87983;
        box-shadow: 0 0 0 3px rgba(184,121,131,.12);
    }

    .rating-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        padding: 9px 12px;
        border: 0;
        border-radius: 9px;
        background: linear-gradient(135deg, #b87983, #96696e);
        color: #fff;
        font-family: inherit;
        font-size: .76rem;
        font-weight: 800;
        cursor: pointer;
        transition: .2s ease;
    }

    .rating-submit:hover {
        background: #80575d;
        transform: translateY(-1px);
    }

    .rating-submit:focus-visible {
        outline: 3px solid #d6a9ae;
        outline-offset: 3px;
    }

    .rating-submit .material-symbols-rounded {
        font-size: 17px;
    }

    .rating-submitted {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 190px;
        white-space: normal;
    }

    .rating-submitted-stars {
        color: #e5aa42;
        font-size: 19px;
        letter-spacing: 2px;
    }

    .rating-submitted-label {
        color: #4d8058;
        font-size: .75rem;
        font-weight: 800;
    }

    .rating-submitted-review {
        color: #806c67;
        font-size: .74rem;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .rating-waiting {
        display: block;
        max-width: 210px;
        color: #95817c;
        font-size: .75rem;
        line-height: 1.6;
        white-space: normal;
    }

    /* =========================================
       STICKY PAYMENT COLUMN
    ========================================= */

    .orders-table th:last-child,
    .orders-table td.order-payment-cell {
        position: sticky;
        right: 0;
        min-width: 150px;
        text-align: center;
        background: #fffaf6;
        box-shadow: -6px 0 13px rgba(75,56,50,.055);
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

    /* =========================================
       PAYMENT BUTTON
    ========================================= */

    .orders-table .btn-order-pay {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        min-width: 110px;
        min-height: 42px;
        padding: 10px 14px;
        border: 1px solid transparent;
        border-radius: 11px;
        background: linear-gradient(135deg, #b87983, #a8757b);
        color: #fff !important;
        font-family: inherit;
        font-size: .81rem;
        font-weight: 850;
        text-decoration: none !important;
        white-space: nowrap;
        cursor: pointer;
        box-shadow: 0 5px 13px rgba(169,79,103,.16);
        transition:
            background .2s ease,
            box-shadow .2s ease,
            transform .2s ease;
    }

    .orders-table .btn-order-pay:hover {
        background: linear-gradient(135deg, #96696e, #80575d);
        color: #fff !important;
        box-shadow: 0 8px 18px rgba(132,57,79,.2);
        transform: translateY(-2px);
    }

    .orders-table .btn-order-pay:focus-visible,
    .orders-empty a:focus-visible {
        outline: 3px solid #d6a9ae;
        outline-offset: 3px;
    }

    .orders-table .btn-order-pay .material-symbols-rounded {
        font-size: 17px;
    }

    .orders-table .payment-complete,
    .orders-table .payment-disabled {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 12px;
        border-radius: 10px;
        font-size: .78rem;
        font-weight: 850;
        white-space: nowrap;
    }

    .orders-table .payment-complete {
        background: #eaf4e8;
        color: #286337;
    }

    .orders-table .payment-disabled {
        background: #fce8e5;
        color: #963d37;
    }

    .payment-complete .material-symbols-rounded,
    .payment-disabled .material-symbols-rounded {
        font-size: 17px;
    }

    /* =========================================
       EMPTY STATE
    ========================================= */

    .orders-empty {
        padding: 68px 20px !important;
        text-align: center;
        white-space: normal !important;
    }

    .empty-icon {
        display: grid;
        place-items: center;
        width: 80px;
        height: 80px;
        margin: 0 auto 19px;
        border: 1px solid #ead8d2;
        border-radius: 25px;
        background: linear-gradient(145deg, #f9eeea, #f4e4e0);
        color: var(--rose-dark);
        box-shadow: 0 7px 17px rgba(128,87,93,.07);
    }

    .empty-icon .material-symbols-rounded {
        font-size: 39px;
    }

    .orders-empty strong {
        display: block;
        margin-bottom: 9px;
        color: #5d4843;
        font-size: 1.1rem;
        font-weight: 850;
    }

    .orders-empty span.empty-description {
        display: block;
        max-width: 390px;
        margin: 0 auto;
        color: var(--muted);
        font-size: .85rem;
        line-height: 1.85;
    }

    .orders-empty a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 22px;
        padding: 12px 19px;
        border-radius: 12px;
        background: linear-gradient(135deg, #b87983, #96696e);
        color: #fff;
        font-size: .83rem;
        font-weight: 850;
        text-decoration: none;
        box-shadow: 0 6px 15px rgba(169,79,103,.17);
        transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
    }

    .orders-empty a:hover {
        background: linear-gradient(135deg, #96696e, #80575d);
        box-shadow: 0 9px 19px rgba(132,57,79,.2);
        transform: translateY(-2px);
    }

    .orders-empty a .material-symbols-rounded {
        font-size: 19px;
    }

    .orders-table-hint {
        display: none;
        align-items: center;
        gap: 8px;
        padding: 12px 17px;
        border-top: 1px solid #f0e4dd;
        background: #fff8f3;
        color: var(--muted);
        font-size: .76rem;
        line-height: 1.6;
    }

    .orders-table-hint .material-symbols-rounded {
        flex: 0 0 auto;
        font-size: 18px;
    }

    /* =========================================
       PICKUP INFORMATION
    ========================================= */

    .pickup-panel {
        margin-top: 28px;
        padding: 28px;
        border: 1px solid var(--border);
        border-radius: 21px;
        background:
            radial-gradient(circle at 100% 0%, rgba(184,121,131,.055), transparent 34%),
            linear-gradient(135deg, #fffaf7, #fffdfb);
        box-shadow: 0 8px 28px rgba(92,61,54,.04);
        animation: ordersEnter .65s ease .18s both;
    }

    .pickup-header {
        margin-bottom: 23px;
    }

    .pickup-header h3 {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        color: var(--ink);
        font-size: 1.14rem;
        font-weight: 850;
        letter-spacing: -.03em;
    }

    .pickup-header h3 .material-symbols-rounded {
        color: var(--rose-dark);
        font-size: 25px;
    }

    .pickup-header p {
        margin: 8px 0 0;
        color: var(--muted);
        font-size: .83rem;
        line-height: 1.8;
    }

    .pickup-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .pickup-card {
        position: relative;
        min-width: 0;
        padding: 23px;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 17px;
        background: rgba(255,255,255,.92);
        box-shadow: 0 4px 15px rgba(92,61,54,.025);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .pickup-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 11px 25px rgba(92,61,54,.065);
    }

    .pickup-card-top {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .pickup-card-icon {
        display: grid;
        place-items: center;
        flex: 0 0 43px;
        width: 43px;
        height: 43px;
        border: 1px solid #efdedb;
        border-radius: 13px;
        background: var(--rose-light);
        color: var(--rose-dark);
    }

    .pickup-card-icon .material-symbols-rounded {
        font-size: 23px;
    }

    .pickup-card h4 {
        margin: 0;
        color: #5d4843;
        font-size: .94rem;
        font-weight: 850;
    }

    .pickup-card p {
        margin: 0;
        color: var(--muted);
        font-size: .82rem;
        line-height: 1.85;
    }

    .pickup-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 18px;
    }

    .pickup-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 11px;
        border-radius: 9px;
        font-size: .71rem;
        font-weight: 800;
        line-height: 1.4;
    }

    .pickup-badge .material-symbols-rounded {
        font-size: 16px;
    }

    .pickup-badge-progress {
        background: #f1e9e4;
        color: #795d50;
    }

    .pickup-badge-ready {
        background: #e8f0fa;
        color: #41688e;
    }

    .pickup-badge-done {
        background: #e5f1e3;
        color: #477149;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 1100px) {
        .orders-summary {
            gap: 13px;
        }

        .summary-card {
            padding: 20px;
            gap: 13px;
        }

        .orders-hero-art {
            margin-right: 5px;
        }
    }

    @media (max-width: 768px) {
        .orders-hero {
            min-height: 180px;
            padding: 28px;
            border-radius: 20px;
        }

        .orders-hero-art {
            flex-basis: 86px;
            width: 86px;
            height: 86px;
            margin-right: 0;
            border-radius: 25px;
        }

        .orders-hero-art .material-symbols-rounded {
            font-size: 44px;
        }

        .orders-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .summary-card:last-child {
            grid-column: 1 / -1;
        }

        .orders-panel {
            border-radius: 17px;
        }

        .orders-panel-header {
            padding: 20px;
        }

        .orders-table-hint {
            display: flex;
        }

        .pickup-panel {
            padding: 22px;
            border-radius: 18px;
        }

        .pickup-grid {
            gap: 13px;
        }

        .pickup-card {
            padding: 19px;
        }
    }

    @media (max-width: 540px) {
        .orders-hero {
            min-height: auto;
            padding: 25px 21px;
        }

        .orders-hero-art {
            flex-basis: 66px;
            width: 66px;
            height: 66px;
            border-radius: 19px;
        }

        .orders-hero-art .material-symbols-rounded {
            font-size: 35px;
        }

        .orders-hero-label {
            margin-bottom: 12px;
            font-size: .63rem;
        }

        .orders-hero h2 {
            font-size: 1.7rem;
        }

        .orders-hero p {
            font-size: .79rem;
            line-height: 1.75;
        }

        .orders-toolbar {
            gap: 12px;
        }

        .orders-count {
            padding: 7px 11px 7px 7px;
            font-size: .76rem;
        }

        .orders-intro p {
            font-size: .79rem;
        }

        .orders-summary {
            gap: 10px;
        }

        .summary-card {
            align-items: flex-start;
            flex-direction: column;
            gap: 11px;
            padding: 16px;
            border-radius: 15px;
        }

        .summary-icon {
            flex-basis: 42px;
            width: 42px;
            height: 42px;
            border-radius: 12px;
        }

        .summary-icon .material-symbols-rounded {
            font-size: 22px;
        }

        .summary-info span {
            font-size: .73rem;
        }

        .summary-info strong {
            font-size: 1.4rem;
        }

        .orders-panel-header {
            padding: 17px;
        }

        .orders-panel-heading {
            align-items: flex-start;
            gap: 11px;
        }

        .panel-icon {
            flex-basis: 40px;
            width: 40px;
            height: 40px;
            border-radius: 12px;
        }

        .orders-panel-header h3 {
            font-size: .91rem;
        }

        .orders-panel-header p {
            font-size: .74rem;
        }

        .pickup-panel {
            padding: 18px;
        }

        .pickup-grid {
            grid-template-columns: 1fr;
        }

        .pickup-header h3 {
            font-size: 1rem;
        }

        .pickup-header p {
            font-size: .78rem;
        }

        .pickup-card {
            padding: 18px;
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

<div class="orders-page">

    {{-- HERO --}}
    <section class="orders-hero">
        <div class="orders-hero-content">
            <span class="orders-hero-label">
                <span class="material-symbols-rounded" aria-hidden="true">verified</span>
                Ruang Pelanggan JAITIN
            </span>

            <h2>Pesanan Saya</h2>

            <p>
                Pantau perjalanan setiap jahitan Anda, mulai dari proses pengerjaan
                hingga pakaian siap untuk diambil.
            </p>
        </div>

        <div class="orders-hero-art" aria-hidden="true">
            <span class="material-symbols-rounded">design_services</span>
        </div>
    </section>

    {{-- TOOLBAR --}}
    <div class="orders-toolbar">
        <div class="orders-intro">
            <h2>Daftar Pesanan</h2>
            <p>Pantau perkembangan jahitan dan periksa status pembayaran Anda.</p>
        </div>

        <div class="orders-count">
            <span class="count-icon" aria-hidden="true">
                <span class="material-symbols-rounded">receipt_long</span>
            </span>
            <span>{{ $jumlahPesanan }} pesanan</span>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="orders-alert orders-alert-success" role="status">
            <span class="orders-alert-icon" aria-hidden="true">
                <span class="material-symbols-rounded">check_circle</span>
            </span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="orders-alert orders-alert-error" role="alert">
            <span class="orders-alert-icon" aria-hidden="true">
                <span class="material-symbols-rounded">error</span>
            </span>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="orders-summary">
        <div class="summary-card">
            <div class="summary-icon" aria-hidden="true">
                <span class="material-symbols-rounded">apparel</span>
            </div>
            <div class="summary-info">
                <span>Total pesanan</span>
                <strong>{{ $jumlahPesanan }}</strong>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon green" aria-hidden="true">
                <span class="material-symbols-rounded">task_alt</span>
            </div>
            <div class="summary-info">
                <span>Pesanan selesai</span>
                <strong>{{ $jumlahSelesai }}</strong>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon gold" aria-hidden="true">
                <span class="material-symbols-rounded">payments</span>
            </div>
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
                <div class="panel-icon" aria-hidden="true">
                    <span class="material-symbols-rounded">content_cut</span>
                </div>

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
                        <th scope="col">Rating</th>
                        <th scope="col">Total Harga</th>
                        <th scope="col">Pembayaran</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($daftarPesanan as $item)
                        @php
                            $statusPengerjaan = trim(
                                (string) ($item->status_pengerjaan ?? '')
                            );

                            $statusLower = strtolower($statusPengerjaan);

                            $statusTampil = $statusPengerjaan !== ''
                                ? $statusPengerjaan
                                : 'Menunggu Produksi';

                            $statusClass = 'status-progress';
                            $statusIcon = 'autorenew';

                            if (in_array($statusLower, [
                                'sudah diambil',
                                'diambil',
                            ], true)) {
                                $statusClass = 'status-lunas';
                                $statusTampil = 'Sudah Diambil';
                                $statusIcon = 'check_circle';

                            } elseif (in_array($statusLower, [
                                'siap diambil',
                                'selesai',
                                'selesai dijahit',
                            ], true)) {
                                $statusClass = 'status-lunas';
                                $statusIcon = 'task_alt';

                            } elseif (in_array($statusLower, [
                                'menunggu',
                                'menunggu produksi',
                                'menunggu diproses',
                                'pending',
                                'baru',
                            ], true)) {
                                $statusClass = 'status-pending';
                                $statusIcon = 'schedule';

                            } elseif (in_array($statusLower, [
                                'dibatalkan',
                                'ditolak',
                                'cancelled',
                                'canceled',
                            ], true)) {
                                $statusClass = 'status-rejected';
                                $statusIcon = 'cancel';

                            } elseif ($statusLower === '') {
                                $statusClass = 'status-neutral';
                                $statusIcon = 'info';
                            }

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

                            $sudahDiambil = in_array($statusLower, [
                                'sudah diambil',
                                'diambil',
                            ], true);

                            $ratingPesanan = $item->rating;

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
                                    <span class="material-symbols-rounded" aria-hidden="true">
                                        {{ $statusIcon }}
                                    </span>
                                    {{ $statusTampil }}
                                </span>
                            </td>

                            {{-- RATING PESANAN --}}
                            <td class="rating-cell">
                                @if ($ratingPesanan)
                                    <div class="rating-submitted">
                                        <div
                                            class="rating-submitted-stars"
                                            aria-label="{{ $ratingPesanan->rating }} dari 5 bintang"
                                        >
                                            @for ($bintang = 1; $bintang <= 5; $bintang++)
                                                {{ $bintang <= $ratingPesanan->rating ? '★' : '☆' }}
                                            @endfor
                                        </div>

                                        <span class="rating-submitted-label">
                                            Rating sudah diberikan
                                        </span>

                                        @if ($ratingPesanan->ulasan)
                                            <span class="rating-submitted-review">
                                                "{{ $ratingPesanan->ulasan }}"
                                            </span>
                                        @endif
                                    </div>

                                @elseif ($sudahDiambil)
                                    <form
                                        action="{{ route('pelanggan.rating.store', ['id' => $item->id_pesanan]) }}"
                                        method="POST"
                                        class="rating-form"
                                    >
                                        @csrf

                                        <p>Bagaimana pengalaman jahitan Anda?</p>

                                        <div class="rating-options" role="radiogroup" aria-label="Pilih rating bintang">
                                            @for ($bintang = 5; $bintang >= 1; $bintang--)
                                                <input
                                                    type="radio"
                                                    id="rating-{{ $item->id_pesanan }}-{{ $bintang }}"
                                                    name="rating"
                                                    value="{{ $bintang }}"
                                                    required
                                                >
                                                <label
                                                    for="rating-{{ $item->id_pesanan }}-{{ $bintang }}"
                                                    title="{{ $bintang }} bintang"
                                                >★</label>
                                            @endfor
                                        </div>

                                        <textarea
                                            name="ulasan"
                                            maxlength="2000"
                                            placeholder="Tuliskan pengalaman Anda (opsional)..."
                                            aria-label="Ulasan pesanan (opsional)"
                                        ></textarea>

                                        <button type="submit" class="rating-submit">
                                            <span class="material-symbols-rounded" aria-hidden="true">star</span>
                                            Kirim Rating
                                        </button>
                                    </form>

                                @else
                                    <span class="rating-waiting">
                                        Rating tersedia setelah pesanan diambil.
                                    </span>
                                @endif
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
                                        <span class="material-symbols-rounded" aria-hidden="true">verified</span>
                                        Lunas
                                    </span>
                                @elseif ($pesananDibatalkan)
                                    <span class="payment-disabled">
                                        <span class="material-symbols-rounded" aria-hidden="true">block</span>
                                        Tidak tersedia
                                    </span>
                                @else
                                    <a
                                        href="{{ route('pelanggan.pembayaran.pay', ['id' => $item->id_pesanan]) }}"
                                        class="btn-order-pay"
                                        aria-label="Bayar pesanan {{ $item->jenis_pakaian ?? $item->id_pesanan }}"
                                    >
                                        <span class="material-symbols-rounded" aria-hidden="true">payments</span>
                                        Bayar
                                    </a>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="10" class="orders-empty">
                                <div class="empty-icon" aria-hidden="true">
                                    <span class="material-symbols-rounded">content_cut</span>
                                </div>

                                <strong>Belum ada pesanan</strong>

                                <span class="empty-description">
                                    Pesanan jasa jahit yang Anda buat akan tampil di sini.
                                    Mulai buat pesanan untuk menggunakan layanan JAITIN.
                                </span>

                                <a href="{{ route('pelanggan.pesanan.create') }}">
                                    <span class="material-symbols-rounded" aria-hidden="true">add</span>
                                    Buat Pesanan
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="orders-table-hint">
            <span class="material-symbols-rounded" aria-hidden="true">swipe</span>
            Geser tabel ke samping untuk melihat seluruh informasi pesanan.
        </div>
    </section>

    {{-- INFORMASI PENGAMBILAN --}}
    <section class="pickup-panel" aria-labelledby="pickup-heading">

        <div class="pickup-header">
            <h3 id="pickup-heading">
                <span class="material-symbols-rounded" aria-hidden="true">local_mall</span>
                Informasi Pengambilan
            </h3>

            <p>
                Informasi berikut mengikuti status pengerjaan pesanan yang
                diperbarui oleh karyawan.
            </p>
        </div>

        <div class="pickup-grid">

            <div class="pickup-card">
                <div class="pickup-card-top">
                    <div class="pickup-card-icon" aria-hidden="true">
                        <span class="material-symbols-rounded">design_services</span>
                    </div>
                    <h4>Menunggu Jahitan Selesai</h4>
                </div>

                <p>
                    Pesanan yang masih dalam proses belum dapat diambil.
                    Periksa status pengerjaan pada tabel pesanan secara berkala.
                </p>

                <div class="pickup-badges">
                    <span class="pickup-badge pickup-badge-progress">
                        <span class="material-symbols-rounded" aria-hidden="true">pending_actions</span>
                        Dalam Pengerjaan
                    </span>
                </div>
            </div>

            <div class="pickup-card">
                <div class="pickup-card-top">
                    <div class="pickup-card-icon" aria-hidden="true">
                        <span class="material-symbols-rounded">shopping_bag</span>
                    </div>
                    <h4>Pengambilan Pakaian</h4>
                </div>

                <p>
                    Status pengambilan akan mengikuti pembaruan karyawan.
                    Silakan mengambil pakaian ketika status pesanan sudah
                    Siap Diambil.
                </p>

                <div class="pickup-badges">
                    <span class="pickup-badge {{ $pesananSiapDiambil ? 'pickup-badge-ready' : 'pickup-badge-progress' }}">
                        <span class="material-symbols-rounded" aria-hidden="true">
                            {{ $pesananSiapDiambil ? 'check_circle' : 'schedule' }}
                        </span>
                        {{ $pesananSiapDiambil ? 'Ada Pesanan Siap Diambil' : 'Belum Siap Diambil' }}
                    </span>

                    <span class="pickup-badge {{ $pesananSudahDiambil ? 'pickup-badge-done' : 'pickup-badge-progress' }}">
                        <span class="material-symbols-rounded" aria-hidden="true">
                            {{ $pesananSudahDiambil ? 'task_alt' : 'inventory_2' }}
                        </span>
                        {{ $pesananSudahDiambil ? 'Sudah Diambil' : 'Belum Diambil' }}
                    </span>
                </div>
            </div>

        </div>
    </section>

</div>
@endsection