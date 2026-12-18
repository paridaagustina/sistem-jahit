
@extends('layouts.admin')

@section('title', 'Laporan Pesanan - JAITIN')
@section('page-title', 'Laporan Pesanan')
@section('page-description', 'Melihat dan memfilter laporan pesanan JAITIN.')

@section('styles')
<style>
    .report-page {
        --report-primary: #b8898d;
        --report-dark: #96696e;
        --report-pink: #f5e7e7;
        --report-cream: #fffaf6;
        --report-text: #493936;
        --report-muted: #927f7b;
        --report-border: #eee3de;
        --report-shadow: 0 10px 30px rgba(103, 72, 65, .055);
        color: var(--report-text);
    }

    .report-page * {
        box-sizing: border-box;
    }

    @keyframes reportFadeUp {
        from { opacity: 0; transform: translateY(22px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes reportFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-9px); }
    }

    .report-animate {
        animation: reportFadeUp .65s ease both;
    }

    .report-delay-1 { animation-delay: .08s; }
    .report-delay-2 { animation-delay: .16s; }
    .report-delay-3 { animation-delay: .24s; }
    .report-delay-4 { animation-delay: .32s; }

    /* BANNER */
    .report-banner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 205px;
        padding: 32px 36px;
        margin-bottom: 25px;
        overflow: hidden;
        border-radius: 22px;
        background: linear-gradient(120deg, #b8898d 0%, #c99da0 52%, #e3c5bd 100%);
        box-shadow: 0 12px 28px rgba(158, 111, 115, .16);
        color: white;
        animation: reportFadeUp .65s ease both;
    }

    .report-banner::before,
    .report-banner::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 50%;
        pointer-events: none;
    }

    .report-banner::before {
        width: 260px;
        height: 260px;
        right: 110px;
        top: -150px;
    }

    .report-banner::after {
        width: 210px;
        height: 210px;
        right: -60px;
        bottom: -125px;
    }

    .report-banner-content {
        position: relative;
        z-index: 2;
        max-width: 650px;
    }

    .report-banner-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 13px;
        margin-bottom: 14px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        background: rgba(255,255,255,.15);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .report-banner h2 {
        margin: 0 0 10px;
        color: white;
        font-size: clamp(24px, 3vw, 32px);
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .report-banner p {
        max-width: 530px;
        margin: 0;
        color: rgba(255,255,255,.88);
        font-size: 13px;
        line-height: 1.8;
    }

    .report-banner-info {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 20px;
    }

    .report-banner-info span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        color: white;
        font-size: 11px;
    }

    .report-banner-icon {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 125px;
        height: 125px;
        margin-right: 30px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        background: rgba(255,255,255,.16);
        animation: reportFloat 4s ease-in-out infinite;
    }

    .report-banner-icon i {
        color: white;
        font-size: 58px;
    }

    /* RINGKASAN */
    .report-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .report-stat-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
        padding: 22px;
        overflow: hidden;
        border: 1px solid var(--report-border);
        border-radius: 18px;
        background: var(--report-cream);
        box-shadow: var(--report-shadow);
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .report-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 30px rgba(103,72,65,.1);
    }

    .report-stat-card::after {
        content: "";
        position: absolute;
        right: -28px;
        bottom: -35px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: var(--stat-soft, #f5e7e7);
        opacity: .65;
    }

    .report-stat-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 52px;
        height: 52px;
        border-radius: 15px;
        background: var(--stat-soft);
        color: var(--stat-color);
        font-size: 21px;
    }

    .report-stat-info {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .report-stat-info p {
        margin: 0 0 7px;
        color: var(--report-muted);
        font-size: 12px;
        font-weight: 600;
    }

    .report-stat-info h2 {
        margin: 0;
        color: var(--report-text);
        font-size: clamp(17px, 1.7vw, 22px);
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .report-stat-orders {
        --stat-soft: #f5e7e7;
        --stat-color: #a46f75;
    }

    .report-stat-price {
        --stat-soft: #f8eddf;
        --stat-color: #a67c4e;
    }

    .report-stat-dp {
        --stat-soft: #e9eaf5;
        --stat-color: #7779a7;
    }

    .report-stat-sisa {
        --stat-soft: #e5efe6;
        --stat-color: #638367;
    }

    /* PANEL UMUM */
    .report-panel {
        padding: 25px;
        margin-bottom: 25px;
        border: 1px solid var(--report-border);
        border-radius: 18px;
        background: var(--report-cream);
        box-shadow: var(--report-shadow);
        animation: reportFadeUp .7s ease .2s both;
    }

    .report-section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 21px;
    }

    .report-heading-icon,
    .report-table-title-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 13px;
        background: var(--report-pink);
        color: var(--report-dark);
        font-size: 17px;
    }

    .report-section-heading h2,
    .report-table-title h2 {
        margin: 0 0 4px;
        color: var(--report-text);
        font-size: 17px;
        font-weight: 750;
    }

    .report-section-heading p,
    .report-table-title p {
        margin: 0;
        color: var(--report-muted);
        font-size: 12px;
    }

    /* FILTER */
    .report-filter-form {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr auto auto;
        gap: 13px;
        align-items: end;
    }

    .report-form-group label {
        display: block;
        margin-bottom: 8px;
        color: #806e69;
        font-size: 12px;
        font-weight: 650;
    }

    .report-form-group input,
    .report-form-group select {
        width: 100%;
        min-height: 44px;
        padding: 10px 12px;
        border: 1px solid #e5d5cc;
        border-radius: 10px;
        outline: none;
        background: white;
        color: var(--report-text);
        font-family: inherit;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s;
    }

    .report-form-group input:focus,
    .report-form-group select:focus {
        border-color: var(--report-primary);
        box-shadow: 0 0 0 3px rgba(184,137,141,.13);
    }

    .report-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 10px 16px;
        border: none;
        border-radius: 10px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: all .25s ease;
    }

    .report-btn:hover {
        transform: translateY(-2px);
    }

    .report-btn-filter,
    .report-btn-pdf {
        background: var(--report-primary);
        color: white;
    }

    .report-btn-filter:hover,
    .report-btn-pdf:hover {
        background: var(--report-dark);
        color: white;
        box-shadow: 0 7px 15px rgba(150,105,110,.2);
    }

    .report-btn-reset {
        border: 1px solid #ead6ca;
        background: #f5e9e1;
        color: #5d4843;
    }

    .report-btn-reset:hover {
        background: #ead6ca;
        color: #5d4843;
    }

    .report-btn-excel {
        background: #e5efe6;
        color: #55775a;
        border: 1px solid #d4e4d5;
    }

    .report-btn-excel:hover {
        background: #d5e6d7;
        color: #426849;
    }

    /* GRAFIK */
    .report-chart-layout {
        display: grid;
        grid-template-columns: minmax(220px, 1fr) minmax(0, 1.5fr);
        align-items: center;
        gap: 35px;
    }

    .report-chart-container {
        position: relative;
        width: 100%;
        max-width: 280px;
        height: 260px;
        margin: 0 auto;
    }

    .report-chart-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .report-chart-center strong {
        color: var(--report-text);
        font-size: 30px;
        font-weight: 800;
    }

    .report-chart-center span {
        margin-top: 4px;
        color: var(--report-muted);
        font-size: 11px;
    }

    .report-chart-legend {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .report-legend-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px;
        border: 1px solid #eee3de;
        border-radius: 12px;
        background: #fff;
    }

    .report-legend-dot {
        width: 11px;
        height: 11px;
        flex-shrink: 0;
        border-radius: 50%;
    }

    .report-legend-info {
        min-width: 0;
    }

    .report-legend-info span {
        display: block;
        color: var(--report-muted);
        font-size: 11px;
    }

    .report-legend-info strong {
        display: block;
        margin-top: 3px;
        color: var(--report-text);
        font-size: 16px;
        font-weight: 800;
    }

    .report-chart-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 220px;
        color: var(--report-muted);
        font-size: 13px;
        text-align: center;
    }

    /* TABEL */
    .report-table-box {
        padding: 25px;
        overflow: hidden;
        border: 1px solid var(--report-border);
        border-radius: 18px;
        background: var(--report-cream);
        box-shadow: var(--report-shadow);
        animation: reportFadeUp .7s ease .3s both;
    }

    .report-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
    }

    .report-table-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .report-table-title-icon {
        background: #f5e7e7;
        color: #96696e;
    }

    .report-export-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .report-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #eee3de;
        border-radius: 12px;
    }

    .report-table {
        width: 100%;
        min-width: 1150px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .report-table th {
        padding: 15px 13px;
        background: #f1e1d9;
        color: #634d47;
        text-align: left;
        font-size: 11px;
        font-weight: 750;
        letter-spacing: .3px;
        white-space: nowrap;
    }

    .report-table td {
        padding: 14px 13px;
        border-bottom: 1px solid #eee6e1;
        color: #5d4843;
        font-size: 12px;
        vertical-align: middle;
    }

    .report-table tbody tr {
        transition: background .2s ease;
    }

    .report-table tbody tr:hover {
        background: #fcf0ec;
    }

    .report-table tbody tr:last-child td {
        border-bottom: none;
    }

    .report-number {
        color: #a88a81;
        font-weight: 700;
    }

    .report-customer {
        color: #493936;
        font-weight: 700;
    }

    .report-money {
        color: #72524c;
        font-weight: 700;
        white-space: nowrap;
    }

    .report-date {
        white-space: nowrap;
        color: #76635e;
    }

    /* STATUS */
    .report-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .report-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .report-status-menunggu {
        background: #f5e8d8;
        color: #8a6845;
    }

    .report-status-proses {
        background: #eee0e2;
        color: #8f5d64;
    }

    .report-status-selesai {
        background: #e5f1e5;
        color: #557558;
    }

    .report-status-diambil {
        background: #e1e9f1;
        color: #536b80;
    }

    .report-empty {
        padding: 45px 20px !important;
        color: #927477 !important;
        text-align: center;
    }

    .report-empty i {
        display: block;
        margin-bottom: 12px;
        color: #bd999b;
        font-size: 35px;
    }

    .report-empty p {
        margin: 0;
        font-size: 13px;
    }

    /* RESPONSIVE */
    @media (max-width: 1100px) {
        .report-filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .report-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .report-banner-icon {
            margin-right: 0;
        }
    }

    @media (max-width: 700px) {
        .report-banner {
            min-height: auto;
            padding: 25px;
        }

        .report-banner-icon {
            width: 85px;
            height: 85px;
        }

        .report-banner-icon i {
            font-size: 38px;
        }

        .report-filter-form {
            grid-template-columns: 1fr;
        }

        .report-filter-form .report-btn {
            width: 100%;
        }

        .report-table-box,
        .report-panel {
            padding: 17px;
        }

        .report-table-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .report-export-actions {
            width: 100%;
        }

        .report-export-actions .report-btn {
            flex: 1;
        }

        .report-chart-layout {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .report-chart-container {
            height: 230px;
        }
    }

    @media (max-width: 480px) {
        .report-banner {
            padding: 22px 19px;
        }

        .report-banner-icon {
            display: none;
        }

        .report-banner h2 {
            font-size: 24px;
        }

        .report-banner-info {
            gap: 7px;
        }

        .report-banner-info span {
            font-size: 10px;
        }

        .report-stats {
            grid-template-columns: 1fr;
        }

        .report-stat-card {
            padding: 18px;
        }

        .report-chart-legend {
            grid-template-columns: 1fr;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .report-page *,
        .report-page *::before,
        .report-page *::after {
            animation: none !important;
            transition: none !important;
        }
    }


/* =====================================================
   JAITIN - PENYEMPURNAAN HALAMAN LAPORAN PESANAN
===================================================== */

/* HALAMAN UTAMA */
.report-page {
    display: flex;
    flex-direction: column;
    width: 100%;
    min-width: 0;
    padding-top: 35px;
    padding-bottom: 35px;
    gap: 0;
}

/* BANNER */
.report-banner {
    min-height: 205px;
    padding: 35px 40px;
    margin-bottom: 30px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 23px;
    background: linear-gradient(
        115deg,
        #a9747b 0%,
        #b8898d 48%,
        #d6a9a4 100%
    );
    box-shadow: 0 14px 32px rgba(153,103,109,.15);
}

.report-banner-content {
    max-width: 680px;
}

.report-banner-label {
    padding: 8px 14px;
    font-size: 10px;
    letter-spacing: 1.2px;
}

.report-banner h2 {
    margin-bottom: 12px;
    font-size: clamp(25px, 3vw, 34px);
    line-height: 1.3;
}

.report-banner p {
    font-size: 13px;
    line-height: 1.9;
}

.report-banner-info {
    margin-top: 22px;
    gap: 10px;
}

.report-banner-info span {
    padding: 9px 13px;
    font-size: 11px;
    border-radius: 30px;
}

.report-banner-icon {
    width: 115px;
    height: 115px;
    margin-right: 15px;
    border-radius: 28px;
    background: rgba(255,255,255,.17);
    box-shadow: 0 8px 25px rgba(90,50,55,.08);
}

.report-banner-icon i {
    font-size: 52px;
}

/* KARTU RINGKASAN */
.report-stats {
    gap: 19px;
    margin-bottom: 30px;
}

.report-stat-card {
    min-height: 112px;
    padding: 23px;
    border-radius: 19px;
    background: linear-gradient(145deg, #fffdfb, #fff8f4);
    box-shadow: 0 8px 25px rgba(103,72,65,.055);
    transition: transform .25s ease, box-shadow .25s ease,
                border-color .25s ease;
}

.report-stat-card:hover {
    transform: translateY(-5px);
    border-color: #dfc2bd;
    box-shadow: 0 15px 30px rgba(103,72,65,.10);
}

.report-stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 16px;
    font-size: 20px;
}

.report-stat-info p {
    margin-bottom: 8px;
    font-size: 12px;
}

.report-stat-info h2 {
    font-size: clamp(18px, 1.7vw, 23px);
    line-height: 1.35;
}

/* PANEL FILTER DAN GRAFIK */
.report-panel {
    padding: 27px 29px;
    margin-bottom: 30px;
    border-radius: 21px;
    background: linear-gradient(145deg, #fffdfb, #fffaf6);
    box-shadow: 0 9px 28px rgba(103,72,65,.055);
    transition: border-color .25s ease, box-shadow .25s ease;
}

.report-panel:hover {
    border-color: #e2c9c4;
}

.report-section-heading {
    gap: 14px;
    margin-bottom: 25px;
}

.report-heading-icon,
.report-table-title-icon {
    width: 48px;
    height: 48px;
    border-radius: 15px;
    font-size: 19px;
}

.report-section-heading h2,
.report-table-title h2 {
    margin-bottom: 6px;
    font-size: 16px;
    font-weight: 800;
}

.report-section-heading p,
.report-table-title p {
    font-size: 12px;
    line-height: 1.6;
}

/* FILTER LAPORAN */
.report-filter-form {
    grid-template-columns:
        minmax(0, 1fr)
        minmax(0, 1fr)
        minmax(0, 1fr)
        auto
        auto;
    gap: 15px;
    align-items: end;
}

.report-form-group {
    min-width: 0;
}

.report-form-group label {
    margin-bottom: 9px;
    font-size: 12px;
    font-weight: 750;
}

.report-form-group label i {
    margin-right: 5px;
    color: #b8898d;
}

.report-form-group input,
.report-form-group select {
    min-height: 47px;
    padding: 11px 13px;
    border: 1px solid #eadbd2;
    border-radius: 12px;
    background: #fff;
    font-size: 12px;
}

.report-form-group input:hover,
.report-form-group select:hover {
    border-color: #d6b2ae;
}

.report-form-group input:focus,
.report-form-group select:focus {
    border-color: #b8898d;
    box-shadow: 0 0 0 4px rgba(184,137,141,.11);
}

.report-btn {
    min-height: 47px;
    padding: 11px 18px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 750;
}

.report-btn-filter,
.report-btn-pdf {
    background: linear-gradient(120deg, #b8898d, #a7747a);
    box-shadow: 0 5px 12px rgba(184,137,141,.13);
}

.report-btn-filter:hover,
.report-btn-pdf:hover {
    background: #96696e;
}

.report-btn-reset {
    border: 1px solid #eadbd2;
    background: #fff7f1;
}

.report-btn-excel {
    border: 1px solid #d4e4d5;
    background: #edf5ed;
}

/* GRAFIK */
.report-chart-layout {
    grid-template-columns: minmax(230px, .85fr) minmax(0, 1.5fr);
    gap: 40px;
    padding: 8px 5px;
}

.report-chart-container {
    max-width: 290px;
    height: 270px;
}

.report-chart-center strong {
    font-size: 32px;
}

.report-chart-center span {
    font-size: 12px;
}

.report-chart-legend {
    gap: 14px;
}

.report-legend-item {
    min-height: 72px;
    padding: 15px;
    border-color: #eee3de;
    border-radius: 14px;
    background: #fff;
    transition: transform .2s ease, border-color .2s ease,
                box-shadow .2s ease;
}

.report-legend-item:hover {
    transform: translateY(-3px);
    border-color: #dfc2bd;
    box-shadow: 0 6px 15px rgba(103,72,65,.05);
}

.report-legend-dot {
    width: 13px;
    height: 13px;
}

.report-legend-info span {
    font-size: 11px;
    line-height: 1.5;
}

.report-legend-info strong {
    font-size: 16px;
}

/* TABEL LAPORAN */
.report-table-box {
    padding: 27px 29px;
    border-radius: 21px;
    background: linear-gradient(145deg, #fffdfb, #fffaf6);
    box-shadow: 0 10px 30px rgba(103,72,65,.06);
}

.report-table-header {
    gap: 18px;
    margin-bottom: 24px;
}

.report-table-title {
    gap: 14px;
}

.report-table-title-icon {
    width: 49px;
    height: 49px;
}

.report-export-actions {
    gap: 10px;
}

.report-export-actions .report-btn {
    min-height: 43px;
    padding: 10px 16px;
}

/* AREA SCROLL TABEL */
.report-table-wrapper {
    border: 1px solid #eadfd9;
    border-radius: 14px;
    scrollbar-width: thin;
    scrollbar-color: #c9a5a5 #f7eeea;
}

.report-table-wrapper::-webkit-scrollbar {
    height: 7px;
}

.report-table-wrapper::-webkit-scrollbar-track {
    background: #f7eeea;
}

.report-table-wrapper::-webkit-scrollbar-thumb {
    background: #c9a5a5;
    border-radius: 10px;
}

.report-table {
    min-width: 1150px;
}

.report-table th {
    padding: 17px 15px;
    background: #f7ece8;
    color: #806761;
    font-size: 10px;
    letter-spacing: .55px;
    text-transform: uppercase;
}

.report-table td {
    padding: 17px 15px;
    font-size: 12px;
    line-height: 1.6;
}

.report-table tbody tr:hover {
    background: #fff4ef;
}

.report-customer {
    color: #493936;
    font-weight: 750;
}

.report-money {
    color: #79575a;
    font-weight: 800;
}

.report-status {
    padding: 8px 12px;
    font-size: 10px;
}

/* DATA KOSONG */
.report-empty {
    padding: 60px 20px !important;
    background: #fffdfb;
}

.report-empty i {
    margin-bottom: 15px;
    font-size: 39px;
}

.report-empty p {
    font-size: 13px;
    line-height: 1.7;
}

/* TABLET */
@media (max-width: 1100px) {
    .report-page {
        padding-top: 28px;
    }

    .report-filter-form {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .report-filter-form .report-btn {
        width: 100%;
    }

    .report-stats {
        gap: 15px;
    }

    .report-chart-layout {
        gap: 25px;
    }
}

/* MOBILE */
@media (max-width: 700px) {
    .report-page {
        padding-top: 22px;
        padding-bottom: 25px;
    }

    .report-banner {
        min-height: auto;
        padding: 25px 22px;
        margin-bottom: 22px;
        border-radius: 19px;
    }

    .report-banner h2 {
        font-size: 25px;
    }

    .report-banner p {
        font-size: 12px;
        line-height: 1.8;
    }

    .report-banner-icon {
        width: 75px;
        height: 75px;
        margin-right: 0;
        border-radius: 19px;
    }

    .report-banner-icon i {
        font-size: 33px;
    }

    .report-banner-info {
        gap: 8px;
    }

    .report-banner-info span {
        padding: 7px 10px;
        font-size: 10px;
    }

    .report-stats {
        gap: 12px;
        margin-bottom: 22px;
    }

    .report-stat-card {
        min-height: 100px;
        padding: 16px;
        border-radius: 16px;
    }

    .report-stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 13px;
        font-size: 17px;
    }

    .report-stat-info p {
        font-size: 11px;
    }

    .report-stat-info h2 {
        font-size: 18px;
    }

    .report-panel {
        padding: 20px 17px;
        margin-bottom: 22px;
        border-radius: 18px;
    }

    .report-section-heading {
        margin-bottom: 20px;
    }

    .report-heading-icon {
        width: 42px;
        height: 42px;
        border-radius: 13px;
        font-size: 16px;
    }

    .report-section-heading h2 {
        font-size: 14px;
    }

    .report-section-heading p {
        font-size: 11px;
        line-height: 1.6;
    }

    .report-filter-form {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .report-form-group input,
    .report-form-group select {
        min-height: 46px;
    }

    .report-filter-form .report-btn {
        width: 100%;
    }

    .report-chart-layout {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .report-chart-container {
        height: 230px;
        max-width: 260px;
    }

    .report-chart-legend {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .report-legend-item {
        padding: 12px 10px;
    }

    .report-legend-info strong {
        font-size: 14px;
    }

    .report-table-box {
        padding: 19px 16px;
        border-radius: 18px;
    }

    .report-table-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 17px;
        margin-bottom: 18px;
    }

    .report-table-title {
        gap: 10px;
    }

    .report-table-title-icon {
        width: 42px;
        height: 42px;
        border-radius: 13px;
        font-size: 16px;
    }

    .report-table-title h2 {
        font-size: 14px;
    }

    .report-table-title p {
        font-size: 10px;
        line-height: 1.6;
    }

    .report-export-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        width: 100%;
    }

    .report-export-actions .report-btn {
        width: 100%;
        padding: 10px 8px;
        font-size: 10px;
    }
}

/* MOBILE KECIL */
@media (max-width: 400px) {
    .report-page {
        padding-top: 17px;
    }

    .report-banner {
        padding: 21px 17px;
    }

    .report-banner-icon {
        display: none;
    }

    .report-stats {
        grid-template-columns: 1fr;
    }

    .report-stat-card {
        min-height: 90px;
    }

    .report-chart-legend {
        grid-template-columns: 1fr;
    }

    .report-export-actions {
        grid-template-columns: 1fr;
    }
}

/* AKSESIBILITAS ANIMASI */
@media (prefers-reduced-motion: reduce) {
    .report-page *,
    .report-page *::before,
    .report-page *::after {
        animation: none !important;
        transition: none !important;
    }
}

</style>
@endsection


@section('content')

<div class="report-page">

    {{-- BANNER --}}
    <section class="report-banner">
        <div class="report-banner-content">

            <div class="report-banner-label">
                <i class="fa-solid fa-chart-line"></i>
                PUSAT INFORMASI LAPORAN
            </div>

            <h2>Laporan Pesanan</h2>

            <p>
                Pantau dan kelola informasi seluruh pesanan pelanggan JAITIN.
                Gunakan filter untuk melihat laporan berdasarkan periode dan
                status pesanan, serta unduh laporan dalam format PDF atau Excel.
            </p>

            <div class="report-banner-info">
                <span>
                    <i class="fa-solid fa-file-invoice"></i>
                    Rekap Pesanan
                </span>

                <span>
                    <i class="fa-solid fa-calendar-days"></i>
                    Filter Periode
                </span>

                <span>
                    <i class="fa-solid fa-chart-pie"></i>
                    Grafik Status
                </span>
            </div>

        </div>

        <div class="report-banner-icon">
            <i class="fa-solid fa-chart-pie"></i>
        </div>
    </section>


    {{-- RINGKASAN LAPORAN --}}
    <section class="report-stats">

        <div class="report-stat-card report-stat-orders report-animate report-delay-1">
            <div class="report-stat-icon">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>

            <div class="report-stat-info">
                <p>Jumlah Pesanan</p>
                <h2>{{ number_format($jumlahPesanan ?? 0, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="report-stat-card report-stat-price report-animate report-delay-2">
            <div class="report-stat-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>

            <div class="report-stat-info">
                <p>Total Harga</p>
                <h2>Rp {{ number_format($totalHarga ?? 0, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="report-stat-card report-stat-dp report-animate report-delay-3">
            <div class="report-stat-icon">
                <i class="fa-solid fa-money-bill-transfer"></i>
            </div>

            <div class="report-stat-info">
                <p>Total DP</p>
                <h2>Rp {{ number_format($totalDp ?? 0, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="report-stat-card report-stat-sisa report-animate report-delay-4">
            <div class="report-stat-icon">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>

            <div class="report-stat-info">
                <p>Sisa Pembayaran</p>
                <h2>Rp {{ number_format($totalSisaPembayaran ?? 0, 0, ',', '.') }}</h2>
            </div>
        </div>

    </section>


    {{-- FILTER LAPORAN --}}
    <section class="report-panel">

        <div class="report-section-heading">
            <div class="report-heading-icon">
                <i class="fa-solid fa-sliders"></i>
            </div>

            <div>
                <h2>Filter Laporan</h2>
                <p>Atur periode dan status untuk menemukan data pesanan.</p>
            </div>
        </div>

        <form
            action="{{ route('admin.laporan.index') }}"
            method="GET"
            class="report-filter-form"
        >

            <div class="report-form-group">
                <label for="tanggal_mulai">
                    <i class="fa-regular fa-calendar"></i>
                    Tanggal Mulai
                </label>

                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    value="{{ $tanggalMulai ?? '' }}"
                >
            </div>

            <div class="report-form-group">
                <label for="tanggal_selesai">
                    <i class="fa-regular fa-calendar-check"></i>
                    Tanggal Selesai
                </label>

                <input
                    type="date"
                    id="tanggal_selesai"
                    name="tanggal_selesai"
                    value="{{ $tanggalSelesai ?? '' }}"
                >
            </div>

            <div class="report-form-group">
                <label for="status">
                    <i class="fa-solid fa-list-check"></i>
                    Status Pesanan
                </label>

                <select name="status" id="status">
                    <option value="">Semua Status</option>

                    <option value="Menunggu"
                        {{ ($status ?? '') == 'Menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="Diproses"
                        {{ ($status ?? '') == 'Diproses' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option value="Selesai"
                        {{ ($status ?? '') == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>

                    <option value="Diambil"
                        {{ ($status ?? '') == 'Diambil' ? 'selected' : '' }}>
                        Diambil
                    </option>
                </select>
            </div>

            <button type="submit" class="report-btn report-btn-filter">
                <i class="fa-solid fa-filter"></i>
                Filter
            </button>

            <a
                href="{{ route('admin.laporan.index') }}"
                class="report-btn report-btn-reset"
            >
                <i class="fa-solid fa-rotate-left"></i>
                Reset
            </a>

        </form>

    </section>


    {{-- GRAFIK STATUS PESANAN --}}
    <section class="report-panel">

        <div class="report-section-heading">
            <div class="report-heading-icon">
                <i class="fa-solid fa-chart-pie"></i>
            </div>

            <div>
                <h2>Statistik Status Pesanan</h2>
                <p>Perbandingan jumlah pesanan berdasarkan status saat ini.</p>
            </div>
        </div>

        @php
            $chartColors = [
                '#c69a9e',
                '#d9b58e',
                '#91ad94',
                '#8da5bd',
            ];

            $chartTotal = array_sum($statusValues ?? []);
        @endphp

        @if(($chartTotal ?? 0) > 0)

            <div class="report-chart-layout">

                <div class="report-chart-container">
                    <canvas id="statusDoughnutChart"></canvas>

                    <div class="report-chart-center">
                        <strong>{{ number_format($chartTotal, 0, ',', '.') }}</strong>
                        <span>Total Pesanan</span>
                    </div>
                </div>

                <div class="report-chart-legend">

                    @foreach(($statusLabels ?? []) as $index => $label)

                        @php
                            $jumlahStatus = $statusValues[$index] ?? 0;
                            $persentase = $chartTotal > 0
                                ? round(($jumlahStatus / $chartTotal) * 100, 1)
                                : 0;
                        @endphp

                        <div class="report-legend-item">

                            <span
                                class="report-legend-dot"
                                style="background: {{ $chartColors[$index % count($chartColors)] }};"
                            ></span>

                            <div class="report-legend-info">
                                <span>{{ $label }} · {{ $persentase }}%</span>
                                <strong>
                                    {{ number_format($jumlahStatus, 0, ',', '.') }}
                                    Pesanan
                                </strong>
                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        @else

            <div class="report-chart-empty">
                <div>
                    <i class="fa-solid fa-chart-pie" style="font-size: 35px; display:block; margin-bottom:12px;"></i>
                    Belum ada data pesanan untuk ditampilkan pada grafik.
                </div>
            </div>

        @endif

    </section>


    {{-- TABEL LAPORAN --}}
    <section class="report-table-box">

        <div class="report-table-header">

            <div class="report-table-title">
                <div class="report-table-title-icon">
                    <i class="fa-solid fa-file-lines"></i>
                </div>

                <div>
                    <h2>Laporan Pesanan</h2>
                    <p>Daftar transaksi dan informasi pesanan pelanggan.</p>
                </div>
            </div>

            <div class="report-export-actions">

                {{-- EXPORT EXCEL / CSV --}}
                <a
                    href="{{ route('admin.laporan.excel', request()->query()) }}"
                    class="report-btn report-btn-excel"
                >
                    <i class="fa-solid fa-file-excel"></i>
                    Export Excel
                </a>

                {{-- EXPORT PDF --}}
                <a
                    href="{{ route('admin.laporan.pdf', request()->query()) }}"
                    class="report-btn report-btn-pdf"
                >
                    <i class="fa-solid fa-file-pdf"></i>
                    Unduh PDF
                </a>

            </div>

        </div>


        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Jenis Pakaian</th>
                        <th>Jumlah</th>
                        <th>Tanggal Pesan</th>
                        <th>Estimasi Selesai</th>
                        <th>Status</th>
                        <th>Total Harga</th>
                        <th>DP</th>
                        <th>Sisa Pembayaran</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pesanan as $item)

                        @php
                            $statusItem = strtolower(trim($item->status ?? ''));

                            $totalHargaItem = (float) ($item->total_harga ?? 0);
                            $dpItem = (float) ($item->besaran_dp ?? 0);

                            $sisaItem = max(0, $totalHargaItem - $dpItem);
                        @endphp

                        <tr>

                            <td class="report-number">
                                {{ $loop->iteration }}
                            </td>

                            <td class="report-customer">
                                {{ $item->user->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $item->jenis_pakaian ?? '-' }}
                            </td>

                            <td>
                                {{ $item->jumlah ?? 0 }}
                            </td>

                            <td class="report-date">
                                {{ $item->tanggal_pesan
                                    ? \Carbon\Carbon::parse($item->tanggal_pesan)->format('d-m-Y H:i')
                                    : '-'
                                }}
                            </td>

                            <td class="report-date">
                                {{ $item->estimasi_selesai
                                    ? \Carbon\Carbon::parse($item->estimasi_selesai)->format('d-m-Y')
                                    : '-'
                                }}
                            </td>

                            <td>

                                @if($statusItem == 'selesai')

                                    <span class="report-status report-status-selesai">
                                        Selesai
                                    </span>

                                @elseif($statusItem == 'diambil')

                                    <span class="report-status report-status-diambil">
                                        Diambil
                                    </span>

                                @elseif(
                                    $statusItem == 'diproses' ||
                                    $statusItem == 'sedang dikerjakan' ||
                                    $statusItem == 'menunggu diproses'
                                )

                                    <span class="report-status report-status-proses">
                                        {{ $item->status }}
                                    </span>

                                @else

                                    <span class="report-status report-status-menunggu">
                                        {{ $item->status ?? 'Menunggu' }}
                                    </span>

                                @endif

                            </td>

                            <td class="report-money">
                                Rp {{ number_format($totalHargaItem, 0, ',', '.') }}
                            </td>

                            <td class="report-money">
                                Rp {{ number_format($dpItem, 0, ',', '.') }}
                            </td>

                            <td class="report-money">
                                Rp {{ number_format($sisaItem, 0, ',', '.') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="report-empty">
                                <i class="fa-solid fa-folder-open"></i>
                                <p>Belum ada data laporan pesanan.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>


{{-- CHART JS --}}
@if(($chartTotal ?? 0) > 0)

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const chartElement = document.getElementById('statusDoughnutChart');

            if (!chartElement || typeof Chart === 'undefined') {
                return;
            }

            const statusLabels = @json($statusLabels ?? []);
            const statusValues = @json($statusValues ?? []);

            const chartColors = [
                '#c69a9e',
                '#d9b58e',
                '#91ad94',
                '#8da5bd'
            ];

            new Chart(chartElement, {
                type: 'doughnut',

                data: {
                    labels: statusLabels,

                    datasets: [{
                        data: statusValues,
                        backgroundColor: chartColors,
                        borderColor: '#fffaf6',
                        borderWidth: 5,
                        hoverOffset: 9,
                        borderRadius: 5,
                        spacing: 2
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            backgroundColor: '#493936',
                            padding: 12,
                            cornerRadius: 8,

                            callbacks: {
                                label: function(context) {
                                    return ' ' + context.label + ': ' +
                                        context.parsed + ' pesanan';
                                }
                            }
                        }
                    },

                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 1200
                    }
                }
            });

        });
    </script>

@endif

@endsection
