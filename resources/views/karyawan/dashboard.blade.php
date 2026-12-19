
@extends('layouts.karyawan')

@section('title', 'Dashboard Karyawan - JAITIN')
@section('page-title', 'Dashboard Karyawan')
@section('page-description', 'Pantau pesanan dan kelola proses pengerjaan jahitan.')

@section('content')

<style>
.dashboard-karyawan {
    --rose: #b8898d;
    --rose-dark: #96696e;
    --rose-deep: #80575d;
    --rose-soft: #f8eeeb;
    --rose-pale: #fcf7f5;
    --ink: #493936;
    --muted: #95817d;
    --border: #eee3df;

    width: 100%;
    min-width: 0;
    color: var(--ink);
    animation: jaitinDashboardEnter .45s ease both;
}

.dashboard-karyawan *,
.dashboard-karyawan *::before,
.dashboard-karyawan *::after {
    box-sizing: border-box;
}

.dashboard-karyawan a {
    -webkit-tap-highlight-color: transparent;
}

@keyframes jaitinDashboardEnter {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* =========================================
   WELCOME BANNER
========================================= */

.dashboard-karyawan .welcome {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    min-height: 225px;
    padding: 36px 42px;
    margin-bottom: 32px;
    overflow: hidden;
    isolation: isolate;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 23px;
    background:
        radial-gradient(circle at 85% 15%, rgba(255,255,255,.22), transparent 27%),
        linear-gradient(115deg, #986b70 0%, #b8898d 52%, #d2aaa8 100%);
    box-shadow: 0 14px 35px rgba(145,94,99,.15);
}

.dashboard-karyawan .welcome::before {
    content: "";
    position: absolute;
    z-index: -1;
    width: 310px;
    height: 310px;
    top: -190px;
    right: 170px;
    border: 1px solid rgba(255,255,255,.17);
    border-radius: 50%;
    box-shadow:
        0 0 0 25px rgba(255,255,255,.035),
        0 0 0 55px rgba(255,255,255,.025);
}

.dashboard-karyawan .welcome::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 240px;
    height: 240px;
    right: 110px;
    bottom: -180px;
    border-radius: 50%;
    background: rgba(255,255,255,.11);
}

.dashboard-karyawan .welcome-content {
    position: relative;
    z-index: 2;
    max-width: 690px;
}

.dashboard-karyawan .welcome-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 13px;
    margin-bottom: 16px;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 30px;
    background: rgba(255,255,255,.14);
    color: #fff;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.3px;
    text-transform: uppercase;
    backdrop-filter: blur(8px);
}

.dashboard-karyawan .welcome-label .material-symbols-rounded {
    font-size: 16px;
}

.dashboard-karyawan .welcome h2 {
    margin: 0 0 12px;
    color: #fff;
    font-size: clamp(23px, 2.5vw, 32px);
    font-weight: 850;
    letter-spacing: -1px;
    line-height: 1.3;
}

.dashboard-karyawan .welcome p {
    max-width: 610px;
    margin: 0;
    color: rgba(255,255,255,.93);
    font-size: 12px;
    line-height: 1.95;
}

.dashboard-karyawan .welcome-illustration {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 145px;
    height: 145px;
    flex: 0 0 145px;
    margin-right: 30px;
    border: 1px solid rgba(255,255,255,.35);
    border-radius: 38px;
    background: rgba(255,255,255,.15);
    box-shadow: 0 15px 35px rgba(89,53,57,.1);
    backdrop-filter: blur(10px);
    transform: rotate(5deg);
    transition: transform .35s ease, background .35s ease;
}

.dashboard-karyawan .welcome:hover .welcome-illustration {
    transform: rotate(0) scale(1.04);
    background: rgba(255,255,255,.22);
}

.dashboard-karyawan .welcome-illustration .material-symbols-rounded {
    color: #fff;
    font-size: 79px;
    font-variation-settings: 'FILL' 1;
}

.dashboard-karyawan .welcome-decoration {
    position: absolute;
    top: 25px;
    right: 30px;
    color: rgba(255,255,255,.45);
    font-size: 25px;
}

/* =========================================
   SECTION HEADING
========================================= */

.dashboard-karyawan .section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 19px;
}

.dashboard-karyawan .section-heading-main {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}

.dashboard-karyawan .section-heading h2 {
    margin: 0;
    color: var(--ink);
    font-size: 15px;
    font-weight: 850;
    letter-spacing: -.35px;
}

.dashboard-karyawan .section-heading p {
    margin: 5px 0 0;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.6;
}

.dashboard-karyawan .section-heading-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    flex: 0 0 43px;
    border: 1px solid #d9e8fb;
    border-radius: 14px;
    background: linear-gradient(145deg, #edf5ff, #dceaff);
    color: #3976bd;
    transition: .25s ease;
}

.dashboard-karyawan .section-heading-icon .material-symbols-rounded {
    font-size: 22px;
}

.dashboard-karyawan .section-heading-main:hover .section-heading-icon {
    transform: translateY(-2px) rotate(-5deg);
}

.dashboard-karyawan .section-tag {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 32px;
    padding: 7px 11px;
    border: 1px solid #efdfdb;
    border-radius: 9px;
    background: var(--rose-pale);
    color: var(--rose-deep);
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.dashboard-karyawan .section-tag .material-symbols-rounded {
    font-size: 15px;
}

/* =========================================
   SUMMARY CARDS
========================================= */

.dashboard-karyawan .summary-heading {
    margin-bottom: 17px;
}

.dashboard-karyawan .summary-cards {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
    margin-bottom: 32px;
}

.dashboard-karyawan .summary-card {
    --card-color: #3976bd;
    --card-bg: #edf5ff;
    --card-border: #d9e8fb;

    position: relative;
    min-width: 0;
    padding: 22px;
    overflow: hidden;
    border: 1px solid var(--border);
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 5px 20px rgba(99,65,65,.035);
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
}

.dashboard-karyawan .summary-card:nth-child(1) {
    --card-color: #3976bd;
    --card-bg: #edf5ff;
    --card-border: #d9e8fb;
}

.dashboard-karyawan .summary-card:nth-child(2) {
    --card-color: #c17b32;
    --card-bg: #fff5e8;
    --card-border: #f6e3c9;
}

.dashboard-karyawan .summary-card:nth-child(3) {
    --card-color: #39845d;
    --card-bg: #eaf8ef;
    --card-border: #d5eadb;
}

.dashboard-karyawan .summary-card:nth-child(4) {
    --card-color: #8662b5;
    --card-bg: #f4efff;
    --card-border: #e7ddf5;
}

.dashboard-karyawan .summary-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 45px;
    height: 3px;
    border-radius: 0 0 5px 0;
    background: var(--card-color);
    transition: width .3s ease;
}

.dashboard-karyawan .summary-card::after {
    content: "";
    position: absolute;
    right: -42px;
    bottom: -55px;
    width: 130px;
    height: 130px;
    border-radius: 50%;
    background: var(--card-bg);
    opacity: .75;
    transition: transform .35s ease;
}

.dashboard-karyawan .summary-card:hover {
    transform: translateY(-5px);
    border-color: var(--card-border);
    box-shadow: 0 13px 30px rgba(99,65,65,.09);
}

.dashboard-karyawan .summary-card:hover::before {
    width: 85px;
}

.dashboard-karyawan .summary-card:hover::after {
    transform: scale(1.25);
}

.dashboard-karyawan .summary-card-top {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
}

.dashboard-karyawan .summary-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    flex: 0 0 46px;
    border: 1px solid var(--card-border);
    border-radius: 15px;
    background: var(--card-bg);
    color: var(--card-color);
    transition: transform .25s ease;
}

.dashboard-karyawan .summary-card:hover .summary-icon {
    transform: rotate(-7deg) scale(1.07);
}

.dashboard-karyawan .summary-icon .material-symbols-rounded {
    font-size: 24px;
}

.dashboard-karyawan .summary-number {
    position: relative;
    z-index: 1;
    color: var(--card-color);
    font-size: clamp(25px, 2.4vw, 33px);
    font-weight: 900;
    line-height: 1.2;
    overflow-wrap: anywhere;
    font-variant-numeric: tabular-nums;
}

.dashboard-karyawan .summary-card h3 {
    position: relative;
    z-index: 1;
    margin: 0 0 7px;
    color: var(--ink);
    font-size: 13px;
    font-weight: 850;
}

.dashboard-karyawan .summary-card p {
    position: relative;
    z-index: 1;
    max-width: 230px;
    margin: 0;
    color: var(--muted);
    font-size: 10px;
    line-height: 1.8;
}

/* =========================================
   CONTENT SECTION
========================================= */

.dashboard-karyawan .content-section {
    min-width: 0;
    padding: 25px;
    margin-bottom: 25px;
    border: 1px solid var(--border);
    border-radius: 20px;
    background: #fff;
    box-shadow: 0 6px 23px rgba(99,65,65,.035);
    transition: box-shadow .25s ease;
}

.dashboard-karyawan .content-section:hover {
    box-shadow: 0 10px 28px rgba(99,65,65,.055);
}

/* Warna ikon judul menu */
.dashboard-karyawan .content-section:has(.quick-menu) .section-heading-icon {
    color: #268b83;
    background: linear-gradient(145deg, #e9f8f5, #d5efea);
    border-color: #d5ebe6;
}

/* Warna ikon judul pesanan terbaru */
.dashboard-karyawan .content-section:has(.table-responsive) .section-heading-icon {
    color: #c17b32;
    background: linear-gradient(145deg, #fff5e8, #ffebd1);
    border-color: #f6e3c9;
}

/* =========================================
   QUICK MENU
========================================= */

.dashboard-karyawan .quick-menu {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
}

.dashboard-karyawan .quick-menu a {
    --quick-color: #268b83;
    --quick-bg: #e9f8f5;
    --quick-border: #d5ebe6;

    position: relative;
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
    min-height: 105px;
    padding: 17px;
    overflow: hidden;
    border: 1px solid var(--border);
    border-radius: 16px;
    background: linear-gradient(135deg, #fffdfb, #fff9f6);
    color: var(--ink);
    text-decoration: none;
    transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
}

.dashboard-karyawan .quick-menu a:nth-child(1) {
    --quick-color: #268b83;
    --quick-bg: #e9f8f5;
    --quick-border: #d5ebe6;
}

.dashboard-karyawan .quick-menu a:nth-child(2) {
    --quick-color: #8962b5;
    --quick-bg: #f4efff;
    --quick-border: #e7ddf5;
}

.dashboard-karyawan .quick-menu a:nth-child(3) {
    --quick-color: #b66e86;
    --quick-bg: #fff0f4;
    --quick-border: #f0dce3;
}

.dashboard-karyawan .quick-menu a::after {
    content: "";
    position: absolute;
    right: -38px;
    bottom: -55px;
    width: 115px;
    height: 115px;
    border-radius: 50%;
    background: var(--quick-bg);
    opacity: .75;
    transition: transform .35s ease;
}

.dashboard-karyawan .quick-menu a:hover {
    transform: translateY(-4px);
    border-color: var(--quick-border);
    box-shadow: 0 10px 24px rgba(99,65,65,.07);
}

.dashboard-karyawan .quick-menu a:hover::after {
    transform: scale(1.35);
}

.dashboard-karyawan .quick-menu a:focus-visible {
    outline: 3px solid rgba(184,137,141,.35);
    outline-offset: 3px;
}

.dashboard-karyawan .quick-icon {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 49px;
    height: 49px;
    flex: 0 0 49px;
    border: 1px solid var(--quick-border);
    border-radius: 15px;
    background: var(--quick-bg);
    color: var(--quick-color);
    transition: .25s ease;
}

.dashboard-karyawan .quick-menu a:hover .quick-icon {
    transform: rotate(-6deg) scale(1.06);
    border-color: transparent;
    background: var(--quick-color);
    color: #fff;
}

.dashboard-karyawan .quick-icon .material-symbols-rounded {
    font-size: 25px;
}

.dashboard-karyawan .quick-text {
    position: relative;
    z-index: 1;
    min-width: 0;
    flex: 1;
}

.dashboard-karyawan .quick-text strong {
    display: block;
    margin-bottom: 6px;
    color: var(--ink);
    font-size: 12px;
    font-weight: 850;
    line-height: 1.4;
}

.dashboard-karyawan .quick-text span {
    display: block;
    color: var(--muted);
    font-size: 10px;
    line-height: 1.7;
}

.dashboard-karyawan .quick-arrow {
    position: relative;
    z-index: 1;
    flex-shrink: 0;
    color: var(--quick-color);
    font-size: 21px;
    transition: transform .25s ease;
}

.dashboard-karyawan .quick-menu a:hover .quick-arrow {
    transform: translateX(4px);
}

/* =========================================
   TABLE
========================================= */

.dashboard-karyawan .table-responsive {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 14px;
    scrollbar-width: thin;
    scrollbar-color: #d8b7b7 #faf4f2;
}

.dashboard-karyawan .table-responsive:focus-visible {
    outline: 3px solid rgba(184,137,141,.35);
    outline-offset: 3px;
}

.dashboard-karyawan table {
    width: 100%;
    min-width: 740px;
    border-collapse: separate;
    border-spacing: 0;
    text-align: left;
}

.dashboard-karyawan thead th {
    padding: 16px 15px;
    border-bottom: 1px solid #ecded9;
    background: #faf4f1;
    color: var(--rose-deep);
    font-size: 10px;
    font-weight: 850;
    letter-spacing: .45px;
    white-space: nowrap;
}

.dashboard-karyawan tbody td {
    padding: 15px;
    border-bottom: 1px solid #f2e9e5;
    color: #675656;
    font-size: 11px;
    vertical-align: middle;
}

.dashboard-karyawan tbody tr:last-child td {
    border-bottom: none;
}

.dashboard-karyawan tbody tr {
    transition: background .2s ease;
}

.dashboard-karyawan tbody tr:hover {
    background: #fffbf9;
}

.dashboard-karyawan .table-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border: 1px solid #d9e8fb;
    border-radius: 10px;
    background: #edf5ff;
    color: #3976bd;
    font-size: 11px;
    font-weight: 850;
}

.dashboard-karyawan .customer-cell {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 150px;
}

.dashboard-karyawan .customer-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 35px;
    height: 35px;
    flex: 0 0 35px;
    border: 1px solid #ead8d5;
    border-radius: 11px;
    background: linear-gradient(145deg, #f9eeeb, #eedbd9);
    color: var(--rose-dark);
    font-size: 12px;
    font-weight: 900;
    text-transform: uppercase;
}

.dashboard-karyawan .customer-name {
    color: var(--ink);
    font-weight: 800;
    line-height: 1.5;
}

.dashboard-karyawan .clothing-name {
    color: #725c5b;
    font-weight: 700;
}

.dashboard-karyawan .quantity {
    display: inline-flex;
    align-items: center;
    padding: 6px 10px;
    border: 1px solid #f0e2dd;
    border-radius: 8px;
    background: #faf3f0;
    color: #866b65;
    font-size: 10px;
    font-weight: 850;
    white-space: nowrap;
}

/* STATUS BADGES */

.dashboard-karyawan .status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 11px;
    border: 1px solid #ead5d5;
    border-radius: 30px;
    background: #fbefef;
    color: #8b5d63;
    font-size: 10px;
    font-weight: 850;
    white-space: nowrap;
}

.dashboard-karyawan .status::before {
    content: "";
    width: 6px;
    height: 6px;
    flex: 0 0 6px;
    border-radius: 50%;
    background: currentColor;
}

.dashboard-karyawan .status.status-selesai {
    border-color: #d5e9dc;
    background: #edf7f0;
    color: #39845d;
}

.dashboard-karyawan .status.status-proses {
    border-color: #f0e0c9;
    background: #fff6e9;
    color: #a66b24;
}

.dashboard-karyawan .status.status-menunggu {
    border-color: #ead5d5;
    background: #fbefef;
    color: #8b5d63;
}

.dashboard-karyawan .estimate {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #806e69;
    font-size: 10px;
    white-space: nowrap;
}

.dashboard-karyawan .estimate .material-symbols-rounded {
    color: #c17b32;
    font-size: 17px;
}

/* =========================================
   EMPTY STATE
========================================= */

.dashboard-karyawan .empty {
    padding: 48px 20px !important;
    color: var(--muted);
    text-align: center;
}

.dashboard-karyawan .empty .material-symbols-rounded {
    display: block;
    margin: 0 auto 13px;
    color: #c6a3a5;
    font-size: 43px;
}

.dashboard-karyawan .empty strong {
    display: block;
    margin-bottom: 7px;
    color: var(--ink);
    font-size: 13px;
    font-weight: 850;
}

.dashboard-karyawan .empty span:last-child {
    font-size: 11px;
    line-height: 1.7;
}

/* =========================================
   TABLET
========================================= */

@media (max-width: 1200px) {
    .dashboard-karyawan .summary-cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .dashboard-karyawan .quick-menu {
        grid-template-columns: 1fr;
    }

    .dashboard-karyawan .quick-menu a {
        min-height: 88px;
    }
}

/* =========================================
   MOBILE
========================================= */

@media (max-width: 650px) {
    .dashboard-karyawan .welcome {
        min-height: 205px;
        padding: 25px 22px;
        margin-bottom: 26px;
        border-radius: 19px;
    }

    .dashboard-karyawan .welcome-content {
        max-width: 100%;
    }

    .dashboard-karyawan .welcome-label {
        padding: 7px 10px;
        margin-bottom: 13px;
        font-size: 9px;
    }

    .dashboard-karyawan .welcome h2 {
        max-width: 95%;
        font-size: 22px;
    }

    .dashboard-karyawan .welcome p {
        max-width: 100%;
        font-size: 10px;
        line-height: 1.85;
    }

    .dashboard-karyawan .welcome-illustration {
        position: absolute;
        right: -15px;
        bottom: -28px;
        width: 110px;
        height: 110px;
        margin: 0;
        opacity: .24;
    }

    .dashboard-karyawan .welcome-illustration .material-symbols-rounded {
        font-size: 62px;
    }

    .dashboard-karyawan .welcome-decoration {
        top: 15px;
        right: 17px;
        font-size: 19px;
    }

    .dashboard-karyawan .section-heading {
        gap: 9px;
        margin-bottom: 15px;
    }

    .dashboard-karyawan .section-heading-main {
        gap: 10px;
    }

    .dashboard-karyawan .section-heading-icon {
        width: 38px;
        height: 38px;
        flex-basis: 38px;
        border-radius: 11px;
    }

    .dashboard-karyawan .section-heading-icon .material-symbols-rounded {
        font-size: 19px;
    }

    .dashboard-karyawan .section-heading h2 {
        font-size: 13px;
    }

    .dashboard-karyawan .section-heading p {
        font-size: 9px;
    }

    .dashboard-karyawan .section-tag {
        min-height: 29px;
        padding: 6px 8px;
        font-size: 9px;
    }

    .dashboard-karyawan .summary-cards {
        gap: 11px;
        margin-bottom: 25px;
    }

    .dashboard-karyawan .summary-card {
        padding: 16px;
        border-radius: 15px;
    }

    .dashboard-karyawan .summary-card-top {
        margin-bottom: 15px;
    }

    .dashboard-karyawan .summary-icon {
        width: 37px;
        height: 37px;
        flex-basis: 37px;
        border-radius: 11px;
    }

    .dashboard-karyawan .summary-icon .material-symbols-rounded {
        font-size: 20px;
    }

    .dashboard-karyawan .summary-number {
        font-size: 25px;
    }

    .dashboard-karyawan .summary-card h3 {
        font-size: 11px;
    }

    .dashboard-karyawan .summary-card p {
        font-size: 9px;
        line-height: 1.65;
    }

    .dashboard-karyawan .content-section {
        padding: 18px 14px;
        margin-bottom: 18px;
        border-radius: 16px;
    }

    .dashboard-karyawan .quick-menu {
        gap: 11px;
    }

    .dashboard-karyawan .quick-menu a {
        min-height: 80px;
        padding: 13px;
        border-radius: 13px;
    }

    .dashboard-karyawan .quick-icon {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
        border-radius: 12px;
    }

    .dashboard-karyawan .quick-icon .material-symbols-rounded {
        font-size: 22px;
    }

    .dashboard-karyawan .quick-text strong {
        font-size: 11px;
    }

    .dashboard-karyawan .quick-text span {
        font-size: 9px;
    }

    .dashboard-karyawan .quick-arrow {
        font-size: 18px;
    }

    .dashboard-karyawan .table-responsive {
        border-radius: 11px;
    }
}

@media (max-width: 380px) {
    .dashboard-karyawan .summary-card {
        padding: 13px;
    }

    .dashboard-karyawan .summary-number {
        font-size: 22px;
    }

    .dashboard-karyawan .summary-card h3 {
        font-size: 10px;
    }

    .dashboard-karyawan .section-tag {
        font-size: 8px;
    }
}

@media (max-width: 320px) {
    .dashboard-karyawan .summary-cards {
        grid-template-columns: 1fr;
    }

    .dashboard-karyawan .summary-card {
        padding: 18px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .dashboard-karyawan,
    .dashboard-karyawan *,
    .dashboard-karyawan *::before,
    .dashboard-karyawan *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
    }
}
</style>

<div class="dashboard-karyawan">

    {{-- WELCOME BANNER --}}
    <section class="welcome">
        <div class="welcome-content">
            <span class="welcome-label">
                <span class="material-symbols-rounded">workspace_premium</span>
                RUANG KERJA JAITIN
            </span>

            <h2>
                Selamat datang, {{ Auth::user()->nama ?? 'Karyawan' }}!
            </h2>

            <p>
                Selamat bekerja! Kelola ukuran pelanggan, pantau riwayat revisi,
                dan perbarui status pengerjaan jahitan melalui dashboard ini.
                Pastikan setiap pesanan ditangani dengan baik agar pelanggan
                mendapatkan hasil jahitan terbaik.
            </p>
        </div>

        <div class="welcome-illustration">
            <span class="material-symbols-rounded">design_services</span>
        </div>

        <span class="material-symbols-rounded welcome-decoration">
            auto_awesome
        </span>
    </section>

    {{-- RINGKASAN DATA --}}
    <div class="section-heading summary-heading">
        <div class="section-heading-main">
            <div class="section-heading-icon">
                <span class="material-symbols-rounded">analytics</span>
            </div>

            <div>
                <h2>Ringkasan Aktivitas</h2>
                <p>Gambaran umum aktivitas pesanan dan revisi.</p>
            </div>
        </div>

        <span class="section-tag">
            <span class="material-symbols-rounded">monitoring</span>
            Statistik
        </span>
    </div>

    <section class="summary-cards">

        <article class="summary-card">
            <div class="summary-card-top">
                <div class="summary-icon">
                    <span class="material-symbols-rounded">receipt_long</span>
                </div>
                <div class="summary-number">{{ $totalPesanan ?? 0 }}</div>
            </div>
            <h3>Total Pesanan</h3>
            <p>Jumlah seluruh pesanan yang tercatat dalam sistem.</p>
        </article>

        <article class="summary-card">
            <div class="summary-card-top">
                <div class="summary-icon">
                    <span class="material-symbols-rounded">apparel</span>
                </div>
                <div class="summary-number">{{ $pesananDiproses ?? 0 }}</div>
            </div>
            <h3>Sedang Dikerjakan</h3>
            <p>Pesanan yang masih berada dalam proses pengerjaan.</p>
        </article>

        <article class="summary-card">
            <div class="summary-card-top">
                <div class="summary-icon">
                    <span class="material-symbols-rounded">task_alt</span>
                </div>
                <div class="summary-number">{{ $pesananSelesai ?? 0 }}</div>
            </div>
            <h3>Pesanan Selesai</h3>
            <p>Pesanan yang sudah selesai dikerjakan.</p>
        </article>

        <article class="summary-card">
            <div class="summary-card-top">
                <div class="summary-icon">
                    <span class="material-symbols-rounded">history</span>
                </div>
                <div class="summary-number">{{ $totalRevisi ?? 0 }}</div>
            </div>
            <h3>Riwayat Revisi</h3>
            <p>Jumlah data revisi yang tercatat di sistem.</p>
        </article>

    </section>

    {{-- MENU KARYAWAN --}}
    <section class="content-section">
        <div class="section-heading">
            <div class="section-heading-main">
                <div class="section-heading-icon">
                    <span class="material-symbols-rounded">grid_view</span>
                </div>
                <div>
                    <h2>Akses Menu Karyawan</h2>
                    <p>Pilih menu untuk melanjutkan pekerjaan Anda.</p>
                </div>
            </div>

            <span class="section-tag">Menu Utama</span>
        </div>

        <div class="quick-menu">

            <a href="{{ route('karyawan.ukuran.index') }}">
                <div class="quick-icon">
                    <span class="material-symbols-rounded">straighten</span>
                </div>
                <div class="quick-text">
                    <strong>Ukuran Pelanggan</strong>
                    <span>Lihat dan kelola data ukuran pelanggan.</span>
                </div>
                <span class="material-symbols-rounded quick-arrow">chevron_right</span>
            </a>

            <a href="{{ route('karyawan.revisi.index') }}">
                <div class="quick-icon">
                    <span class="material-symbols-rounded">history</span>
                </div>
                <div class="quick-text">
                    <strong>Riwayat Revisi</strong>
                    <span>Pantau catatan revisi pesanan jahitan.</span>
                </div>
                <span class="material-symbols-rounded quick-arrow">chevron_right</span>
            </a>

            <a href="{{ route('karyawan.pengerjaan.index') }}">
                <div class="quick-icon">
                    <span class="material-symbols-rounded">content_cut</span>
                </div>
                <div class="quick-text">
                    <strong>Status Pengerjaan</strong>
                    <span>Periksa status dan estimasi penyelesaian.</span>
                </div>
                <span class="material-symbols-rounded quick-arrow">chevron_right</span>
            </a>

        </div>
    </section>

    {{-- PESANAN TERBARU --}}
    <section class="content-section">
        <div class="section-heading">
            <div class="section-heading-main">
                <div class="section-heading-icon">
                    <span class="material-symbols-rounded">inventory_2</span>
                </div>
                <div>
                    <h2>Pesanan Terbaru</h2>
                    <p>Ringkasan pesanan yang tercatat di sistem JAITIN.</p>
                </div>
            </div>

            <span class="section-tag">
                <span class="material-symbols-rounded">list_alt</span>
                {{ isset($pesananTerbaru) ? $pesananTerbaru->count() : 0 }} Data
            </span>
        </div>

        <div class="table-responsive" tabindex="0" role="region" aria-label="Daftar pesanan terbaru">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pelanggan</th>
                        <th>Jenis Pakaian</th>
                        <th>Jumlah</th>
                        <th>Status Pengerjaan</th>
                        <th>Estimasi Selesai</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse(($pesananTerbaru ?? []) as $item)

                        @php
                            $status = $item->status_pengerjaan ?? $item->status ?? '-';

                            $statusClass = match(strtolower(trim($status))) {
                                'selesai', 'diambil' => 'status-selesai',
                                'sedang dikerjakan', 'proses', 'diproses' => 'status-proses',
                                'menunggu' => 'status-menunggu',
                                default => '',
                            };

                            $namaPelanggan = $item->user->nama ?? '-';

                            $inisial = $namaPelanggan !== '-'
                                ? mb_strtoupper(mb_substr($namaPelanggan, 0, 1))
                                : '?';
                        @endphp

                        <tr>
                            <td>
                                <span class="table-number">{{ $loop->iteration }}</span>
                            </td>

                            <td>
                                <div class="customer-cell">
                                    <span class="customer-avatar">{{ $inisial }}</span>
                                    <span class="customer-name">{{ $namaPelanggan }}</span>
                                </div>
                            </td>

                            <td>
                                <span class="clothing-name">
                                    {{ $item->jenis_pakaian ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="quantity">
                                    {{ $item->jumlah ?? 0 }} pcs
                                </span>
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ $status }}
                                </span>
                            </td>

                            <td>
                                <span class="estimate">
                                    <span class="material-symbols-rounded">calendar_month</span>

                                    @if(!empty($item->estimasi_selesai))
                                        {{ $item->estimasi_selesai instanceof \Carbon\Carbon
                                            ? $item->estimasi_selesai->format('d M Y')
                                            : $item->estimasi_selesai }}
                                    @else
                                        Belum ditentukan
                                    @endif
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                <span class="material-symbols-rounded">inventory_2</span>
                                <strong>Belum Ada Pesanan</strong>
                                <span>
                                    Pesanan pelanggan yang masuk akan ditampilkan di sini.
                                </span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

@endsection
