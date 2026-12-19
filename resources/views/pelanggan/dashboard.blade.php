
@extends('layouts.pelanggan')

@section('title', 'Dashboard Pelanggan - JAITIN')
@section('page-title', 'Dashboard Pelanggan')
@section('page-description', 'Selamat datang di ruang personal JAITIN.')

@section('styles')
<style>
    .dashboard {
        --pink: #b87983;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e6e4;
        --pink-pale: #fcf4f2;
        --cream: #fffdfb;
        --ink: #493936;
        --muted: #95817c;
        --border: #eee3dd;
        --green: #63896b;
        --gold: #a1814c;
        --shadow: 0 8px 28px rgba(80, 54, 48, .045);
        --shadow-hover: 0 18px 38px rgba(80, 54, 48, .09);

        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
        padding: 0 0 35px;
        color: var(--ink);
        font-family: 'DM Sans', sans-serif;
    }

    .dashboard *,
    .dashboard *::before,
    .dashboard *::after {
        box-sizing: border-box;
    }

    .dashboard a {
        -webkit-tap-highlight-color: transparent;
    }

    .dashboard .material-symbols-rounded {
        font-family: 'Material Symbols Rounded';
        font-weight: normal;
        font-style: normal;
        font-size: 24px;
        line-height: 1;
        letter-spacing: normal;
        text-transform: none;
        display: inline-block;
        white-space: nowrap;
        word-wrap: normal;
        direction: ltr;
        font-feature-settings: 'liga';
        -webkit-font-feature-settings: 'liga';
        -webkit-font-smoothing: antialiased;
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }

    /* =========================================
       ANIMATION
    ========================================= */

    @keyframes jaitinFadeUp {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes jaitinFloat {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    @keyframes jaitinPulse {
        0%, 100% {
            opacity: .4;
            transform: scale(1);
        }
        50% {
            opacity: .8;
            transform: scale(1.08);
        }
    }

    @keyframes jaitinShimmer {
        from {
            background-position: 100% 0;
        }
        to {
            background-position: -100% 0;
        }
    }

    .dashboard .animate-in {
        animation: jaitinFadeUp .65s cubic-bezier(.2,.7,.2,1) both;
    }

    .dashboard .stats-section {
        animation-delay: .08s;
    }

    .dashboard .progress-section {
        animation-delay: .15s;
    }

    .dashboard .services-section {
        animation-delay: .22s;
    }

    .dashboard .information-card {
        animation-delay: .29s;
    }

    /* =========================================
       WELCOME BANNER
    ========================================= */

    .welcome-banner {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
        min-height: 265px;
        padding: clamp(27px, 4vw, 46px);
        margin-bottom: 35px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 26px;
        background:
            radial-gradient(
                circle at 90% 10%,
                rgba(255,255,255,.22),
                transparent 27%
            ),
            radial-gradient(
                circle at 65% 100%,
                rgba(255,221,209,.16),
                transparent 35%
            ),
            linear-gradient(
                118deg,
                #795258 0%,
                #95666d 34%,
                #b8898d 68%,
                #d4aaa1 100%
            );
        color: #fff;
        box-shadow: 0 17px 40px rgba(128, 87, 93, .19);
    }

    .welcome-banner::before,
    .welcome-banner::after {
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .welcome-banner::before {
        width: 350px;
        height: 350px;
        top: -210px;
        right: -65px;
        background: rgba(255,255,255,.075);
        animation: jaitinFloat 9s ease-in-out infinite;
    }

    .welcome-banner::after {
        width: 235px;
        height: 235px;
        right: 18%;
        bottom: -170px;
        background: rgba(255,255,255,.065);
        animation: jaitinPulse 7s ease-in-out infinite;
    }

    .welcome-decoration {
        position: absolute;
        z-index: -1;
        right: 31%;
        top: 25px;
        color: rgba(255,255,255,.075);
        font-size: 175px;
        transform: rotate(-15deg);
        pointer-events: none;
    }

    .welcome-text {
        position: relative;
        z-index: 1;
        flex: 1;
        min-width: 0;
        max-width: 720px;
    }

    .welcome-label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 9px 14px;
        margin-bottom: 18px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .welcome-label .material-symbols-rounded {
        font-size: 17px;
    }

    .welcome-banner h2 {
        margin: 0 0 13px;
        color: #fffaf7;
        font-family: 'Playfair Display', serif;
        font-size: clamp(29px, 3.2vw, 42px);
        font-weight: 700;
        letter-spacing: -.9px;
        line-height: 1.32;
        overflow-wrap: anywhere;
    }

    .welcome-banner h2 .customer-name {
        color: #ffe8d8;
    }

    .welcome-banner p {
        max-width: 570px;
        margin: 0;
        color: rgba(255,250,247,.88);
        font-size: 13px;
        line-height: 1.95;
    }

    .welcome-action {
        position: relative;
        z-index: 2;
        flex-shrink: 0;
        margin-top: 85px;
    }

    .btn-order {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        min-height: 53px;
        padding: 15px 24px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 14px;
        background: linear-gradient(135deg, #fffdfb, #f8eae5);
        color: #80575d !important;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .2px;
        box-shadow: 0 9px 25px rgba(65,35,39,.18);
        transition: transform .3s ease, box-shadow .3s ease, background .3s ease;
    }

    .btn-order::before {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            110deg,
            transparent 25%,
            rgba(255,255,255,.65) 48%,
            transparent 70%
        );
        background-size: 200% 100%;
        content: "";
        opacity: 0;
        transition: opacity .3s ease;
    }

    .btn-order:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 30px rgba(65,35,39,.24);
        background: #fff;
    }

    .btn-order:hover::before {
        opacity: 1;
        animation: jaitinShimmer 1s ease;
    }

    .btn-order .material-symbols-rounded {
        position: relative;
        z-index: 1;
        font-size: 21px;
        color: #96696e;
    }

    .btn-order span {
        position: relative;
        z-index: 1;
    }

    .btn-order .material-symbols-rounded:last-child {
        transition: transform .3s ease;
    }

    .btn-order:hover .material-symbols-rounded:last-child {
        transform: translateX(5px);
    }

    /* =========================================
       SECTION HEADINGS
    ========================================= */

    .section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 19px;
    }

    .section-heading h2 {
        margin: 0;
        color: #59433d;
        font-family: 'Playfair Display', serif;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -.35px;
        line-height: 1.4;
    }

    .section-heading p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .section-kicker {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 7px;
        color: var(--pink-dark);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .section-kicker::before {
        width: 19px;
        height: 2px;
        border-radius: 5px;
        background: var(--pink);
        content: "";
    }

    /* =========================================
       STATISTICS
    ========================================= */

    .stats-section {
        margin-bottom: 38px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 17px;
    }

    .stat-card {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 18px;
        min-width: 0;
        min-height: 112px;
        padding: 23px;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: linear-gradient(145deg, #fffdfb, #fffaf7);
        box-shadow: var(--shadow);
        transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
    }

    .stat-card::before {
        position: absolute;
        z-index: -1;
        right: -30px;
        bottom: -48px;
        width: 125px;
        height: 125px;
        border-radius: 50%;
        background: var(--stat-bg, #f5e7e5);
        opacity: .55;
        content: "";
        transition: transform .4s ease;
    }

    .stat-card::after {
        position: absolute;
        top: 0;
        left: 23px;
        width: 38px;
        height: 3px;
        border-radius: 0 0 5px 5px;
        background: var(--stat-color, var(--pink));
        opacity: .7;
        content: "";
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #dfc0bd;
        box-shadow: var(--shadow-hover);
    }

    .stat-card:hover::before {
        transform: scale(1.25);
    }

    .stat-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 56px;
        width: 56px;
        height: 56px;
        border: 1px solid rgba(255,255,255,.8);
        border-radius: 18px;
        background: var(--stat-bg, #f5e7e5);
        color: var(--stat-color, var(--pink-dark));
        box-shadow: 0 5px 14px rgba(80,54,48,.045);
        transition: transform .3s ease;
    }

    .stat-icon .material-symbols-rounded {
        font-size: 28px;
        font-variation-settings: 'FILL' 1, 'wght' 450, 'GRAD' 0, 'opsz' 24;
    }

    .stat-card:hover .stat-icon {
        transform: rotate(-7deg) scale(1.08);
    }

    .stat-icon.pink {
        --stat-bg: #f5e4e5;
        --stat-color: #a66e76;
    }

    .stat-icon.cream {
        --stat-bg: #f5eddd;
        --stat-color: #a1814c;
    }

    .stat-icon.green {
        --stat-bg: #e4eee5;
        --stat-color: #63896b;
    }

    .stat-info {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .stat-info p {
        margin: 0 0 7px;
        color: #89766f;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.5;
    }

    .stat-info h3 {
        margin: 0;
        color: #59433d;
        font-size: clamp(26px, 2.5vw, 34px);
        font-weight: 800;
        letter-spacing: -1.2px;
        line-height: 1.2;
        font-variant-numeric: tabular-nums;
    }

    /* =========================================
       ORDER PROGRESS
    ========================================= */

    .progress-section {
        margin-bottom: 39px;
    }

    .progress-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .progress-card {
        position: relative;
        overflow: hidden;
        padding: 24px 26px;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: linear-gradient(145deg, #fffdfb, #fffaf7);
        box-shadow: var(--shadow);
        transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
    }

    .progress-card::before {
        position: absolute;
        top: 0;
        left: 0;
        width: 3px;
        height: 100%;
        background: linear-gradient(180deg, #b87983, #d7aaa2);
        opacity: .65;
        content: "";
    }

    .progress-card:hover {
        transform: translateY(-3px);
        border-color: #dfc2c0;
        box-shadow: 0 14px 30px rgba(90,62,49,.075);
    }

    .progress-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
    }

    .progress-order-info {
        min-width: 0;
    }

    .progress-order-info h3 {
        margin: 0 0 8px;
        color: #59433d;
        font-size: 15px;
        font-weight: 800;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .order-code {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--muted);
        font-size: 11px;
    }

    .order-code .material-symbols-rounded {
        font-size: 16px;
        color: var(--pink-dark);
    }

    .progress-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        flex-shrink: 0;
        max-width: 190px;
        padding: 8px 13px;
        border: 1px solid #ead5d3;
        border-radius: 30px;
        background: #f8e9e7;
        color: #986b71;
        font-size: 10px;
        font-weight: 800;
        text-align: center;
    }

    .progress-status::before {
        width: 6px;
        height: 6px;
        flex: 0 0 6px;
        border-radius: 50%;
        background: currentColor;
        content: "";
        box-shadow: 0 0 0 3px rgba(152,107,113,.1);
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
        height: 10px;
        overflow: hidden;
        border-radius: 20px;
        background: #f0e6e1;
        box-shadow: inset 0 1px 3px rgba(80,54,48,.06);
    }

    .progress-fill {
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #a96f78, #d9aaa5);
        box-shadow: 0 1px 5px rgba(184,121,131,.2);
        transition: width .9s cubic-bezier(.2,.7,.2,1);
    }

    .progress-fill.progress-complete {
        background: linear-gradient(90deg, #729879, #a7c9a9);
        box-shadow: 0 1px 5px rgba(99,137,107,.2);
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
        font-size: 10px;
        font-weight: 500;
    }

    .progress-footer strong {
        color: var(--pink-dark);
        font-size: 12px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .progress-dates {
        display: flex;
        flex-wrap: wrap;
        gap: 12px 30px;
        margin-top: 20px;
        padding-top: 17px;
        border-top: 1px solid #f0e5df;
    }

    .progress-date-item {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #8c7770;
        font-size: 11px;
    }

    .progress-date-item > .material-symbols-rounded {
        color: var(--pink-dark);
        font-size: 19px;
    }

    .progress-date-item strong {
        color: #69534c;
        font-weight: 700;
    }

    /* =========================================
       EMPTY STATE
    ========================================= */

    .progress-empty {
        padding: 48px 22px;
        border: 1px dashed #dfc8c0;
        border-radius: 21px;
        background:
            radial-gradient(circle at 50% 0, rgba(245,229,226,.65), transparent 55%),
            #fffdfb;
        text-align: center;
    }

    .progress-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 70px;
        height: 70px;
        margin: 0 auto 18px;
        border: 1px solid #ead8d3;
        border-radius: 21px;
        background: #f5e5e2;
        color: var(--pink-dark);
        box-shadow: 0 7px 18px rgba(128,87,93,.08);
    }

    .progress-empty-icon .material-symbols-rounded {
        font-size: 33px;
    }

    .progress-empty h3 {
        margin: 0 0 9px;
        color: #59433d;
        font-family: 'Playfair Display', serif;
        font-size: 21px;
        font-weight: 700;
    }

    .progress-empty p {
        max-width: 420px;
        margin: 0 auto 22px;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.9;
    }

    .progress-empty a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 45px;
        padding: 12px 19px;
        border: 1px solid transparent;
        border-radius: 13px;
        background: linear-gradient(135deg, #b87983, #96696e);
        color: #fff;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 7px 17px rgba(150,105,110,.17);
        transition: .25s ease;
    }

    .progress-empty a:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 22px rgba(150,105,110,.25);
    }

    .progress-empty a .material-symbols-rounded {
        font-size: 19px;
    }

    /* =========================================
       SERVICES
    ========================================= */

    .services-section {
        margin-bottom: 39px;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 17px;
    }

    .service-card {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-width: 0;
        min-height: 235px;
        padding: 24px;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: linear-gradient(145deg, #fffdfb, #fffaf7);
        color: var(--ink);
        text-decoration: none;
        box-shadow: var(--shadow);
        transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
    }

    .service-card::before {
        position: absolute;
        z-index: -1;
        right: -65px;
        bottom: -80px;
        width: 175px;
        height: 175px;
        border-radius: 50%;
        background: #f5e8e4;
        opacity: 0;
        content: "";
        transition: .4s ease;
    }

    .service-card::after {
        position: absolute;
        top: 0;
        left: 24px;
        width: 35px;
        height: 3px;
        border-radius: 0 0 5px 5px;
        background: #c58c91;
        opacity: .6;
        content: "";
        transition: width .3s ease;
    }

    .service-card:hover {
        transform: translateY(-5px);
        border-color: #d6a9a4;
        box-shadow: var(--shadow-hover);
    }

    .service-card:hover::before {
        opacity: .75;
        transform: scale(1.2);
    }

    .service-card:hover::after {
        width: 65px;
    }

    .service-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 53px;
        width: 53px;
        height: 53px;
        margin-bottom: 19px;
        border: 1px solid #f0dfdb;
        border-radius: 17px;
        background: #f5e8e5;
        color: var(--pink-dark);
        box-shadow: 0 5px 12px rgba(128,87,93,.045);
        transition: transform .3s ease, background .3s ease;
    }

    .service-icon .material-symbols-rounded {
        font-size: 27px;
        font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }

    .service-card:hover .service-icon {
        transform: translateY(-3px) rotate(-5deg);
        background: #f0dcda;
    }

    .service-card h3 {
        margin: 0 0 8px;
        color: #59433d;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.5;
    }

    .service-card p {
        margin: 0;
        color: #8c7770;
        font-size: 11px;
        line-height: 1.9;
    }

    .service-arrow {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: auto;
        padding-top: 19px;
        color: #a46f76;
        font-size: 11px;
        font-weight: 800;
    }

    .service-arrow .arrow-circle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 33px;
        height: 33px;
        border: 1px solid #f0dfdb;
        border-radius: 11px;
        background: #f7e9e6;
        transition: transform .3s ease, background .3s ease;
    }

    .service-arrow .arrow-circle .material-symbols-rounded {
        font-size: 19px;
    }

    .service-card:hover .arrow-circle {
        transform: translateX(5px);
        background: #f0dcda;
    }

    .service-card:active {
        transform: scale(.985);
    }

    /* =========================================
       INFORMATION
    ========================================= */

    .information-card {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: flex-start;
        gap: 18px;
        padding: 26px;
        border: 1px solid #ead8cc;
        border-radius: 21px;
        background:
            radial-gradient(circle at 100% 0, rgba(255,255,255,.75), transparent 36%),
            linear-gradient(120deg, #f3e5da, #fff8f0);
        box-shadow: 0 5px 18px rgba(90,62,49,.025);
    }

    .information-card::after {
        position: absolute;
        right: -40px;
        bottom: -90px;
        width: 180px;
        height: 180px;
        border: 1px solid rgba(193,158,126,.17);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .information-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 51px;
        width: 51px;
        height: 51px;
        border: 1px solid rgba(234,216,204,.8);
        border-radius: 16px;
        background: #fffaf5;
        color: #a1814c;
        box-shadow: 0 5px 12px rgba(90,62,49,.05);
    }

    .information-icon .material-symbols-rounded {
        font-size: 27px;
        font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }

    .information-content {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .information-card h3 {
        margin: 1px 0 8px;
        color: #59433d;
        font-size: 14px;
        font-weight: 800;
    }

    .information-card p {
        margin: 0;
        color: #806e69;
        font-size: 11px;
        line-height: 2;
    }

    .information-card strong {
        color: #71504f;
        font-weight: 800;
    }

    /* =========================================
       ACCESSIBILITY
    ========================================= */

    .dashboard a:focus-visible {
        outline: 3px solid rgba(164,111,118,.55);
        outline-offset: 4px;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 1100px) {
        .services-grid {
            grid-template-columns: repeat(2, minmax(0,1fr));
        }

        .welcome-banner {
            align-items: flex-start;
            flex-direction: column;
            gap: 23px;
        }

        .welcome-action {
            width: 100%;
            margin-top: 0;
        }

        .btn-order {
            width: fit-content;
        }
    }

    @media (max-width: 800px) {
        .welcome-banner {
            margin-bottom: 29px;
        }

        .stats-grid {
            gap: 12px;
        }

        .stat-card {
            padding: 18px;
        }

        .services-grid {
            gap: 13px;
        }

        .service-card {
            min-height: 215px;
            padding: 20px;
        }

        .progress-card {
            padding: 21px;
        }
    }

    @media (max-width: 560px) {
        .welcome-banner {
            gap: 20px;
            min-height: auto;
            padding: 25px 20px;
            border-radius: 21px;
        }

        .welcome-decoration {
            right: 3%;
            top: 35px;
            font-size: 115px;
        }

        .welcome-label {
            margin-bottom: 14px;
            padding: 8px 11px;
            font-size: 9px;
        }

        .welcome-banner h2 {
            font-size: 28px;
            line-height: 1.36;
        }

        .welcome-banner p {
            font-size: 11px;
            line-height: 1.9;
        }

        .welcome-action,
        .btn-order {
            width: 100%;
        }

        .btn-order {
            min-height: 49px;
            padding: 12px;
            font-size: 11px;
        }

        .section-heading {
            margin-bottom: 15px;
        }

        .section-heading h2 {
            font-size: 20px;
        }

        .section-heading p {
            font-size: 11px;
        }

        .stats-section,
        .progress-section,
        .services-section {
            margin-bottom: 30px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .stat-card {
            min-height: 91px;
            padding: 15px;
            border-radius: 17px;
        }

        .stat-icon {
            flex-basis: 49px;
            width: 49px;
            height: 49px;
            border-radius: 15px;
        }

        .stat-info h3 {
            font-size: 26px;
        }

        .services-grid {
            grid-template-columns: 1fr;
            gap: 11px;
        }

        .service-card {
            display: grid;
            grid-template-columns: 49px minmax(0,1fr);
            column-gap: 14px;
            min-height: 0;
            padding: 17px;
            border-radius: 17px;
        }

        .service-icon {
            grid-column: 1;
            grid-row: 1 / span 2;
            width: 49px;
            height: 49px;
            margin: 0;
            border-radius: 15px;
        }

        .service-card h3 {
            grid-column: 2;
            margin: 1px 0 5px;
            font-size: 13px;
        }

        .service-card p {
            grid-column: 2;
            font-size: 11px;
            line-height: 1.8;
        }

        .service-arrow {
            grid-column: 2;
            padding-top: 12px;
        }

        .progress-card {
            padding: 17px;
            border-radius: 17px;
        }

        .progress-card-top {
            gap: 10px;
            margin-bottom: 17px;
        }

        .progress-order-info h3 {
            font-size: 13px;
        }

        .progress-status {
            max-width: 135px;
            padding: 7px 9px;
            font-size: 9px;
        }

        .progress-dates {
            flex-direction: column;
            gap: 12px;
            margin-top: 17px;
        }

        .progress-date-item {
            font-size: 10px;
        }

        .progress-empty {
            padding: 37px 17px;
        }

        .progress-empty h3 {
            font-size: 19px;
        }

        .information-card {
            gap: 13px;
            padding: 19px;
            border-radius: 17px;
        }

        .information-icon {
            flex-basis: 43px;
            width: 43px;
            height: 43px;
            border-radius: 13px;
        }

        .information-card h3 {
            font-size: 13px;
        }

        .information-card p {
            font-size: 10px;
            line-height: 1.95;
        }
    }

    @media (max-width: 380px) {
        .welcome-banner {
            padding: 21px 16px;
        }

        .welcome-banner h2 {
            font-size: 25px;
        }

        .welcome-banner p {
            font-size: 10px;
        }

        .progress-card-top {
            flex-direction: column;
            align-items: flex-start;
        }

        .progress-status {
            max-width: 100%;
        }

        .progress-footer span {
            font-size: 9px;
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
    <section class="welcome-banner animate-in">
        <span class="material-symbols-rounded welcome-decoration" aria-hidden="true">
            content_cut
        </span>

        <div class="welcome-text">
            <span class="welcome-label">
                <span class="material-symbols-rounded" aria-hidden="true">auto_awesome</span>
                RUANG PERSONAL JAITIN
            </span>

            <h2>
                Halo,
                <span class="customer-name">{{ Auth::user()->nama ?? 'Pelanggan' }}!</span>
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
                <span class="material-symbols-rounded" aria-hidden="true">content_cut</span>
                <span>Pesan Jahitan Sekarang</span>
                <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="stats-section animate-in" aria-labelledby="summary-heading">
        <div class="section-heading">
            <div>
                <div class="section-kicker">Ringkasan aktivitas</div>
                <h2 id="summary-heading">Ringkasan Pesanan</h2>
                <p>Pantau aktivitas dan status pesanan jahitmu.</p>
            </div>
        </div>

        <div class="stats-grid">
            <article class="stat-card">
                <div class="stat-icon pink" aria-hidden="true">
                    <span class="material-symbols-rounded">apparel</span>
                </div>
                <div class="stat-info">
                    <p>Pesanan Aktif</p>
                    <h3>{{ $pesananAktif ?? 0 }}</h3>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon cream" aria-hidden="true">
                    <span class="material-symbols-rounded">account_balance_wallet</span>
                </div>
                <div class="stat-info">
                    <p>Menunggu Pembayaran</p>
                    <h3>{{ $menungguPembayaran ?? 0 }}</h3>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon green" aria-hidden="true">
                    <span class="material-symbols-rounded">inventory_2</span>
                </div>
                <div class="stat-info">
                    <p>Siap Diambil</p>
                    <h3>{{ $siapDiambil ?? 0 }}</h3>
                </div>
            </article>
        </div>
    </section>

    {{-- PROGRES PESANAN --}}
    <section class="progress-section animate-in" aria-labelledby="progress-heading">
        <div class="section-heading">
            <div>
                <div class="section-kicker">Pantau pengerjaan</div>
                <h2 id="progress-heading">Progres Pesanan Terbaru</h2>
                <p>Lihat perkembangan pesanan jahitmu secara ringkas.</p>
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

                                <span class="order-code">
                                    <span class="material-symbols-rounded" aria-hidden="true">tag</span>
                                    Kode Pesanan: #{{ $pesanan->id_pesanan }}
                                </span>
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
                                <span class="material-symbols-rounded" aria-hidden="true">calendar_month</span>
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
                                <span class="material-symbols-rounded" aria-hidden="true">event_available</span>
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
                <div class="progress-empty-icon">
                    <span class="material-symbols-rounded" aria-hidden="true">apparel</span>
                </div>

                <h3>Belum Ada Pesanan</h3>

                <p>
                    Kamu belum memiliki pesanan jahit.
                    Yuk, mulai buat pesanan pertamamu dan pantau prosesnya di sini.
                </p>

                <a href="{{ route('pelanggan.pesanan.create') }}">
                    <span class="material-symbols-rounded" aria-hidden="true">add_circle</span>
                    Buat Pesanan
                </a>
            </div>
        @endif
    </section>

    {{-- LAYANAN --}}
    <section class="services-section animate-in" aria-labelledby="services-heading">
        <div class="section-heading">
            <div>
                <div class="section-kicker">Jelajahi layanan</div>
                <h2 id="services-heading">Layanan untukmu</h2>
                <p>Semua kebutuhan jahitmu, praktis dalam satu tempat.</p>
            </div>
        </div>

        <div class="services-grid">

            {{-- PESAN JASA JAHIT --}}
            <a href="{{ route('pelanggan.pesanan.create') }}" class="service-card">
                <div class="service-icon" aria-hidden="true">
                    <span class="material-symbols-rounded">content_cut</span>
                </div>
                <h3>Pesan Jasa Jahit</h3>
                <p>Mulai pesanan baru dan pilih model pakaian sesuai keinginanmu.</p>
                <div class="service-arrow">
                    <span>Buat pesanan</span>
                    <span class="arrow-circle">
                        <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span>
                    </span>
                </div>
            </a>

            {{-- PESANAN SAYA --}}
            <a href="{{ route('pelanggan.pesanan.index') }}" class="service-card">
                <div class="service-icon" aria-hidden="true">
                    <span class="material-symbols-rounded">receipt_long</span>
                </div>
                <h3>Pesanan Saya</h3>
                <p>Lihat daftar pesanan dan pantau perkembangan pengerjaannya.</p>
                <div class="service-arrow">
                    <span>Lihat pesanan</span>
                    <span class="arrow-circle">
                        <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span>
                    </span>
                </div>
            </a>

            {{-- UKURAN SAYA --}}
            <a href="{{ route('pelanggan.ukuran.index') }}" class="service-card">
                <div class="service-icon" aria-hidden="true">
                    <span class="material-symbols-rounded">straighten</span>
                </div>
                <h3>Ukuran Saya</h3>
                <p>Kelola informasi ukuran tubuh untuk kebutuhan jahitan.</p>
                <div class="service-arrow">
                    <span>Kelola ukuran</span>
                    <span class="arrow-circle">
                        <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span>
                    </span>
                </div>
            </a>

            {{-- PEMBAYARAN --}}
            <a href="{{ route('pelanggan.pembayaran.index') }}" class="service-card">
                <div class="service-icon" aria-hidden="true">
                    <span class="material-symbols-rounded">payments</span>
                </div>
                <h3>Pembayaran</h3>
                <p>Periksa informasi pembayaran dan status transaksi pesanan.</p>
                <div class="service-arrow">
                    <span>Lihat pembayaran</span>
                    <span class="arrow-circle">
                        <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span>
                    </span>
                </div>
            </a>

            {{-- RIWAYAT REVISI --}}
            <a href="{{ route('pelanggan.revisi.index') }}" class="service-card">
                <div class="service-icon" aria-hidden="true">
                    <span class="material-symbols-rounded">design_services</span>
                </div>
                <h3>Riwayat Revisi</h3>
                <p>Lihat catatan perubahan atau revisi pada pesanan jahitmu.</p>
                <div class="service-arrow">
                    <span>Lihat revisi</span>
                    <span class="arrow-circle">
                        <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span>
                    </span>
                </div>
            </a>

            {{-- PENGAMBILAN --}}
            <a href="{{ route('pelanggan.pengambilan.index') }}" class="service-card">
                <div class="service-icon" aria-hidden="true">
                    <span class="material-symbols-rounded">local_mall</span>
                </div>
                <h3>Pengambilan</h3>
                <p>Periksa informasi penyelesaian dan pengambilan pakaian.</p>
                <div class="service-arrow">
                    <span>Info pengambilan</span>
                    <span class="arrow-circle">
                        <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span>
                    </span>
                </div>
            </a>

        </div>
    </section>

    {{-- INFORMASI --}}
    <section class="information-card animate-in" aria-labelledby="tips-heading">
        <div class="information-icon" aria-hidden="true">
            <span class="material-symbols-rounded">lightbulb</span>
        </div>

        <div class="information-content">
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
