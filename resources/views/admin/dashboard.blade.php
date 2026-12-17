
@extends('layouts.admin')

@section('title', 'Dashboard Admin - JAITIN')
@section('page-title', 'Dashboard')
@section('page-description', 'Ringkasan aktivitas dan pengelolaan sistem JAITIN.')

@section('styles')
<style>
    .dashboard {
        --pink: #b8898d;
        --pink-dark: #98676d;
        --pink-soft: #f7e9e6;
        --cream: #fffdfb;
        --border: #eee1da;
        --text: #493936;
        --muted: #99847e;

        display: flex;
        flex-direction: column;
        gap: 42px;
        padding-bottom: 30px;
    }

    .dashboard *,
    .dashboard *::before,
    .dashboard *::after {
        box-sizing: border-box;
    }

    .dashboard-section {
        display: block;
        width: 100%;
        min-width: 0;
        margin: 0;
    }

    /* WELCOME */
    .dashboard-welcome {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 35px;
        min-height: 230px;
        padding: 42px 46px;
        overflow: hidden;
        border-radius: 24px;
        background: linear-gradient(115deg, #95666e, #bd8c8d 55%, #d6a89a);
        color: #fffaf5;
        box-shadow: 0 15px 35px rgba(142, 98, 104, .13);
    }

    .dashboard-welcome::before,
    .dashboard-welcome::after {
        position: absolute;
        content: "";
        pointer-events: none;
        border-radius: 50%;
    }

    .dashboard-welcome::before {
        width: 330px;
        height: 330px;
        right: 105px;
        top: -210px;
        border: 1px solid rgba(255,255,255,.2);
        box-shadow: 0 0 0 28px rgba(255,255,255,.035),
                    0 0 0 58px rgba(255,255,255,.025);
    }

    .dashboard-welcome::after {
        width: 250px;
        height: 250px;
        right: -75px;
        bottom: -165px;
        background: rgba(255,255,255,.09);
    }

    .welcome-text {
        position: relative;
        z-index: 1;
        max-width: 680px;
    }

    .welcome-label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 9px 15px;
        margin-bottom: 22px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.5px;
    }

    .welcome-text h2 {
        margin: 0 0 15px;
        font-family: 'Playfair Display', serif;
        font-size: clamp(27px, 3vw, 37px);
        font-weight: 700;
        line-height: 1.4;
    }

    .welcome-text h2 span {
        color: #ffead8;
    }

    .welcome-text p {
        max-width: 560px;
        margin: 0;
        color: rgba(255,250,245,.9);
        font-size: 13px;
        line-height: 2;
    }

    .welcome-decoration {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 125px;
        height: 125px;
        flex-shrink: 0;
        margin-right: 30px;
        border: 1px solid rgba(255,255,255,.32);
        border-radius: 32px;
        background: rgba(255,255,255,.14);
        transform: rotate(-5deg);
    }

    .welcome-decoration i {
        font-size: 52px;
        color: #fffaf5;
    }

    .welcome-decoration .decoration-sparkle {
        position: absolute;
        top: 13px;
        right: 15px;
        font-size: 18px;
        color: #ffead8;
    }

    /* SECTION HEADER */
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 25px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .section-heading-icon,
    .panel-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border: 1px solid #eddbd6;
        border-radius: 15px;
        background: #f7e9e6;
        color: #98676d;
        font-size: 18px;
    }

    .section-heading h2 {
        margin: 0;
        color: var(--text);
        font-size: 18px;
        font-weight: 700;
        line-height: 1.5;
    }

    .section-heading p {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .section-date {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 12px 16px;
        border: 1px solid var(--border);
        border-radius: 13px;
        background: var(--cream);
        color: #8b726d;
        font-size: 11px;
        white-space: nowrap;
    }

    /* STATISTICS */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    .stat-card {
        position: relative;
        min-width: 0;
        padding: 26px 24px 23px;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: var(--cream);
        box-shadow: 0 6px 20px rgba(103,75,66,.04);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 28px rgba(103,75,66,.09);
    }

    .stat-card::after {
        position: absolute;
        right: -30px;
        bottom: -42px;
        width: 115px;
        height: 115px;
        border-radius: 50%;
        background: var(--stat-soft);
        content: "";
        opacity: .65;
    }

    .stat-card-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    .stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        border-radius: 16px;
        background: var(--stat-soft);
        color: var(--stat-color);
        font-size: 20px;
    }

    .stat-tag {
        padding: 7px 10px;
        border-radius: 8px;
        background: var(--stat-soft);
        color: var(--stat-color);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .stat-label {
        position: relative;
        z-index: 1;
        margin-top: 27px;
        color: #927d77;
        font-size: 12px;
        line-height: 1.7;
    }

    .stat-number {
        position: relative;
        z-index: 1;
        margin-top: 7px;
        color: var(--text);
        font-size: clamp(27px, 2.4vw, 35px);
        font-weight: 700;
        line-height: 1.3;
        font-variant-numeric: tabular-nums;
    }

    .stat-footer {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 17px;
        color: #a18b84;
        font-size: 10px;
        line-height: 1.6;
    }

    .stat-footer i {
        color: var(--stat-color);
    }

    .stat-pelanggan {
        --stat-color: #a36e77;
        --stat-soft: #f5e5e7;
    }

    .stat-pesanan {
        --stat-color: #a9774b;
        --stat-soft: #f7ebdc;
    }

    .stat-proses {
        --stat-color: #8171ad;
        --stat-soft: #eee9f8;
    }

    .stat-selesai {
        --stat-color: #588873;
        --stat-soft: #e4f1e8;
    }

    /* NOTIFICATION */
    .notification-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .notification-card {
        display: flex;
        align-items: center;
        gap: 18px;
        min-width: 0;
        min-height: 135px;
        padding: 25px 27px;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: var(--cream);
        box-shadow: 0 6px 20px rgba(103,75,66,.04);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .notification-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 22px rgba(103,75,66,.07);
    }

    .notification-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        border-radius: 15px;
        background: var(--notice-soft);
        color: var(--notice-color);
        font-size: 19px;
    }

    .notification-info {
        min-width: 0;
    }

    .notification-info span {
        display: block;
        color: #927d77;
        font-size: 12px;
        line-height: 1.6;
    }

    .notification-info strong {
        display: block;
        margin-top: 7px;
        color: var(--text);
        font-size: 30px;
        line-height: 1.3;
    }

    .notification-info small {
        display: block;
        margin-top: 7px;
        color: #a18b84;
        font-size: 10px;
        line-height: 1.7;
    }

    .notice-late {
        --notice-color: #b65f66;
        --notice-soft: #f9e6e6;
    }

    .notice-deadline {
        --notice-color: #b17c43;
        --notice-soft: #f8eddd;
    }

    /* PANELS */
    .overview-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(280px, .85fr);
        gap: 25px;
        align-items: stretch;
    }

    .panel {
        min-width: 0;
        padding: 30px;
        border: 1px solid var(--border);
        border-radius: 21px;
        background: var(--cream);
        box-shadow: 0 6px 20px rgba(103,75,66,.04);
    }

    .panel-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 27px;
    }

    .panel-heading-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
    }

    .panel-heading h3 {
        margin: 0;
        color: var(--text);
        font-size: 15px;
        font-weight: 700;
        line-height: 1.5;
    }

    .panel-heading p {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
    }

    /* ALERT LIST */
    .alert-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .alert-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        min-height: 82px;
        padding: 18px 20px;
        border: 1px solid #f0e6e0;
        border-radius: 15px;
        background: #fffaf7;
        transition: background .2s ease, border-color .2s ease;
    }

    .alert-item:hover {
        border-color: #e5cbc4;
        background: #fff5f0;
    }

    .alert-main {
        min-width: 0;
    }

    .alert-main strong {
        display: block;
        color: #604b46;
        font-size: 12px;
        line-height: 1.6;
    }

    .alert-main span {
        display: block;
        margin-top: 7px;
        color: #99847e;
        font-size: 10px;
        line-height: 1.7;
    }

    .alert-date {
        flex-shrink: 0;
        color: #a36e77;
        font-size: 10px;
        font-weight: 700;
        line-height: 1.6;
        text-align: right;
    }

    .alert-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 100px;
        padding: 22px;
        border: 1px dashed #e8d8d0;
        border-radius: 14px;
        color: #99847e;
        background: #fffaf7;
        font-size: 11px;
        line-height: 1.8;
        text-align: center;
    }

    .alert-empty i {
        color: #79a38a;
        font-size: 16px;
    }

    /* DONUT */
    .donut-content {
        display: flex;
        align-items: center;
        justify-content: space-around;
        gap: 35px;
        padding: 12px 0 25px;
    }

    .donut-chart {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 195px;
        height: 195px;
        min-width: 195px;
        border-radius: 50%;
        background: conic-gradient(
            #b8898d 0 var(--selesai-end),
            #a88a9e var(--selesai-end) var(--proses-end),
            #eee5df var(--proses-end) 100%
        );
        animation: donutAppear .85s ease both;
    }

    .donut-chart::before {
        position: absolute;
        width: 137px;
        height: 137px;
        border-radius: 50%;
        background: var(--cream);
        box-shadow: inset 0 0 0 1px #f3eae5;
        content: "";
    }

    .donut-center {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .donut-center strong {
        display: block;
        color: var(--text);
        font-size: 35px;
        font-weight: 800;
        line-height: 1.3;
    }

    .donut-center span {
        display: block;
        margin-top: 7px;
        color: var(--muted);
        font-size: 11px;
    }

    .donut-legend {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 23px;
        min-width: 0;
    }

    .donut-legend-item {
        display: flex;
        align-items: flex-start;
        gap: 13px;
    }

    .donut-legend-color {
        width: 13px;
        height: 13px;
        min-width: 13px;
        margin-top: 4px;
        border-radius: 4px;
    }

    .donut-legend-color.selesai {
        background: #b8898d;
    }

    .donut-legend-color.proses {
        background: #a88a9e;
    }

    .donut-legend-color.belum {
        background: #eee5df;
        border: 1px solid #dfd1ca;
    }

    .donut-legend-info span {
        display: block;
        color: #927d77;
        font-size: 11px;
        line-height: 1.6;
    }

    .donut-legend-info strong {
        display: block;
        margin-top: 7px;
        color: var(--text);
        font-size: 22px;
    }

    .donut-legend-info small {
        display: block;
        margin-top: 5px;
        color: #a18b84;
        font-size: 10px;
    }

    @keyframes donutAppear {
        from {
            opacity: 0;
            transform: scale(.82) rotate(-25deg);
        }
        to {
            opacity: 1;
            transform: scale(1) rotate(0);
        }
    }

    .progress-divider {
        height: 1px;
        margin: 20px 0 25px;
        background: #f0e6e0;
    }

    .mini-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .mini-stat {
        padding: 19px;
        border: 1px solid #f0e6e0;
        border-radius: 15px;
        background: #fffaf7;
    }

    .mini-stat span {
        display: block;
        color: #927d77;
        font-size: 11px;
        line-height: 1.6;
    }

    .mini-stat strong {
        display: block;
        margin-top: 9px;
        color: var(--text);
        font-size: 25px;
    }

    /* QUICK ACTIONS */
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .quick-action {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        min-width: 0;
        min-height: 145px;
        padding: 19px;
        border: 1px solid var(--border);
        border-radius: 16px;
        background: #fffaf7;
        text-decoration: none;
        transition: .2s ease;
    }

    .quick-action:hover {
        transform: translateY(-4px);
        border-color: #d9b8b2;
        background: #fff5f1;
        box-shadow: 0 8px 18px rgba(103,75,66,.06);
    }

    .quick-action-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        margin-bottom: 17px;
        border-radius: 13px;
        background: #f3e2e2;
        color: #98676d;
        font-size: 17px;
    }

    .quick-action strong {
        color: #604b46;
        font-size: 12px;
        line-height: 1.6;
    }

    .quick-action span {
        margin-top: 7px;
        color: #99847e;
        font-size: 10px;
        line-height: 1.7;
    }

    /* TABLE */
    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        min-width: 650px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .dashboard-table thead th {
        padding: 17px 18px;
        border-bottom: 1px solid var(--border);
        background: #fffaf7;
        color: #927d77;
        font-size: 10px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .dashboard-table thead th:first-child {
        border-radius: 11px 0 0 0;
    }

    .dashboard-table thead th:last-child {
        border-radius: 0 11px 0 0;
    }

    .dashboard-table tbody td {
        padding: 19px 18px;
        border-bottom: 1px solid #f3ebe6;
        color: #604b46;
        font-size: 11px;
        line-height: 1.7;
        vertical-align: middle;
    }

    .dashboard-table tbody tr:last-child td {
        border-bottom: none;
    }

    .dashboard-table tbody tr:hover {
        background: #fffaf7;
    }

    .customer-cell strong {
        display: block;
        color: var(--text);
        font-size: 11px;
    }

    .customer-cell small {
        display: block;
        margin-top: 6px;
        color: #a18b84;
        font-size: 10px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-menunggu {
        color: #a9774b;
        background: #f7ebdc;
    }

    .status-proses {
        color: #8171ad;
        background: #eee9f8;
    }

    .status-selesai {
        color: #588873;
        background: #e4f1e8;
    }

    .empty-table {
        padding: 35px !important;
        color: #99847e !important;
        text-align: center;
    }

    .table-footer {
        display: flex;
        justify-content: flex-end;
        padding-top: 22px;
        margin-top: 8px;
        border-top: 1px solid #f0e6e0;
    }

    .table-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #98676d;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: gap .2s ease;
    }

    .table-link:hover {
        gap: 14px;
    }

    /* INFORMATION */
    .information-banner {
        display: flex;
        align-items: flex-start;
        gap: 19px;
        padding: 25px 28px;
        border: 1px solid #ead9d1;
        border-radius: 19px;
        background: linear-gradient(110deg, #fbf0eb, #fffaf5);
    }

    .information-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 15px;
        background: #f1dfe0;
        color: #98676d;
        font-size: 19px;
    }

    .information-banner h3 {
        margin: 1px 0 9px;
        color: #604b46;
        font-size: 13px;
        line-height: 1.6;
    }

    .information-banner p {
        margin: 0;
        color: #8d7770;
        font-size: 12px;
        line-height: 1.9;
    }

    /* RESPONSIVE */
    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .overview-grid {
            grid-template-columns: 1fr;
            gap: 22px;
        }
    }

    @media (max-width: 800px) {
        .dashboard {
            gap: 34px;
        }

        .dashboard-welcome {
            min-height: auto;
            padding: 32px 28px;
        }

        .welcome-decoration {
            width: 90px;
            height: 90px;
            margin-right: 5px;
        }

        .welcome-decoration i {
            font-size: 38px;
        }

        .welcome-text h2 {
            font-size: 27px;
        }

        .panel {
            padding: 24px;
        }
    }

    @media (max-width: 600px) {
        .notification-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .notification-card {
            min-height: 115px;
            padding: 20px;
        }

        .donut-content {
            flex-direction: column;
            gap: 28px;
        }

        .donut-chart {
            width: 180px;
            height: 180px;
            min-width: 180px;
        }

        .donut-chart::before {
            width: 125px;
            height: 125px;
        }

        .donut-legend {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }
    }

    @media (max-width: 520px) {
        .dashboard {
            gap: 30px;
        }

        .dashboard-welcome {
            padding: 26px 22px;
            border-radius: 19px;
        }

        .welcome-label {
            margin-bottom: 16px;
            font-size: 9px;
        }

        .welcome-text h2 {
            font-size: 23px;
        }

        .welcome-text p {
            font-size: 12px;
            line-height: 1.9;
        }

        .welcome-decoration {
            display: none;
        }

        .section-header {
            margin-bottom: 20px;
        }

        .section-heading {
            gap: 12px;
        }

        .section-heading-icon {
            width: 41px;
            height: 41px;
        }

        .section-heading h2 {
            font-size: 15px;
        }

        .section-heading p {
            font-size: 10px;
        }

        .section-date {
            display: none;
        }

        .stats-grid {
            gap: 14px;
        }

        .stat-card {
            padding: 19px 16px;
            border-radius: 16px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            font-size: 17px;
        }

        .stat-tag {
            font-size: 8px;
        }

        .stat-label {
            margin-top: 20px;
            font-size: 11px;
        }

        .stat-number {
            font-size: 27px;
        }

        .stat-footer {
            margin-top: 12px;
            font-size: 9px;
        }

        .panel {
            padding: 20px;
            border-radius: 17px;
        }

        .panel-heading {
            gap: 12px;
            margin-bottom: 22px;
        }

        .panel-heading-icon {
            width: 41px;
            height: 41px;
        }

        .quick-actions {
            gap: 12px;
        }

        .quick-action {
            min-height: 132px;
            padding: 15px;
        }

        .quick-action strong {
            font-size: 11px;
        }

        .mini-stats {
            gap: 11px;
        }

        .mini-stat {
            padding: 14px;
        }

        .mini-stat strong {
            font-size: 22px;
        }

        .information-banner {
            gap: 13px;
            padding: 19px;
        }

        .information-icon {
            width: 40px;
            height: 40px;
        }

        .information-banner p {
            font-size: 11px;
        }

        .alert-item {
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
            padding: 16px;
        }

        .alert-date {
            text-align: left;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .stat-card,
        .quick-action,
        .donut-chart,
        .notification-card {
            transition: none;
            animation: none;
        }
    }
</style>
@endsection

@section('content')

@php
    $totalPelanggan = (int) ($jumlahPelanggan ?? 0);
    $totalPesanan = (int) ($jumlahPesanan ?? 0);
    $totalDiproses = (int) ($pesananDiproses ?? 0);
    $totalSelesai = (int) ($pesananSelesai ?? 0);

    $totalBelumDikerjakan = max(
        0,
        $totalPesanan - $totalDiproses - $totalSelesai
    );

    $persentaseSelesai = $totalPesanan > 0
        ? round(($totalSelesai / $totalPesanan) * 100)
        : 0;

    $persentaseDiproses = $totalPesanan > 0
        ? round(($totalDiproses / $totalPesanan) * 100)
        : 0;

    $persentaseBelumDikerjakan = $totalPesanan > 0
        ? max(0, 100 - $persentaseSelesai - $persentaseDiproses)
        : 0;

    $sudutSelesai = $totalPesanan > 0
        ? ($totalSelesai / $totalPesanan) * 100
        : 0;

    $sudutDiproses = $totalPesanan > 0
        ? (($totalSelesai + $totalDiproses) / $totalPesanan) * 100
        : 0;

    $formatTanggal = function ($tanggal) {
        return $tanggal
            ? \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('d M Y')
            : '-';
    };
@endphp

<div class="dashboard">

    {{-- WELCOME BANNER --}}
    <section class="dashboard-welcome">
        <div class="welcome-text">
            <div class="welcome-label">
                <i class="fa-solid fa-sparkles"></i>
                JAITIN ADMINISTRATION
            </div>

            <h2>
                Selamat datang,<br>
                <span>{{ Auth::user()->nama ?? 'Admin' }}!</span>
            </h2>

            <p>
                Semua kendali JAITIN ada dalam satu tempat.
                Pantau pesanan, kelola pelanggan, dan pastikan setiap
                proses jahit berjalan dengan baik.
            </p>
        </div>

        <div class="welcome-decoration" aria-hidden="true">
            <i class="fa-solid fa-shirt"></i>
            <i class="fa-solid fa-sparkles decoration-sparkle"></i>
        </div>
    </section>

    {{-- RINGKASAN STATISTIK --}}
    <section class="dashboard-section">
        <div class="section-header">
            <div class="section-heading">
                <div class="section-heading-icon">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>

                <div>
                    <h2>Ringkasan Dashboard</h2>
                    <p>Gambaran umum aktivitas JAITIN saat ini.</p>
                </div>
            </div>

            <div class="section-date">
                <i class="fa-regular fa-calendar"></i>
                {{ now()->locale('id')->translatedFormat('d F Y') }}
            </div>
        </div>

        <div class="stats-grid">
            <article class="stat-card stat-pelanggan">
                <div class="stat-card-top">
                    <div class="stat-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <span class="stat-tag">PELANGGAN</span>
                </div>

                <div class="stat-label">Total Pelanggan</div>
                <div class="stat-number">
                    {{ number_format($totalPelanggan, 0, ',', '.') }}
                </div>

                <div class="stat-footer">
                    <i class="fa-solid fa-user-check"></i>
                    Pelanggan terdaftar
                </div>
            </article>

            <article class="stat-card stat-pesanan">
                <div class="stat-card-top">
                    <div class="stat-icon">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <span class="stat-tag">PESANAN</span>
                </div>

                <div class="stat-label">Total Pesanan</div>
                <div class="stat-number">
                    {{ number_format($totalPesanan, 0, ',', '.') }}
                </div>

                <div class="stat-footer">
                    <i class="fa-solid fa-layer-group"></i>
                    Seluruh pesanan tercatat
                </div>
            </article>

            <article class="stat-card stat-proses">
                <div class="stat-card-top">
                    <div class="stat-icon">
                        <i class="fa-solid fa-scissors"></i>
                    </div>
                    <span class="stat-tag">BERPROSES</span>
                </div>

                <div class="stat-label">Sedang Dikerjakan</div>
                <div class="stat-number">
                    {{ number_format($totalDiproses, 0, ',', '.') }}
                </div>

                <div class="stat-footer">
                    <i class="fa-solid fa-spinner"></i>
                    Dalam proses pengerjaan
                </div>
            </article>

            <article class="stat-card stat-selesai">
                <div class="stat-card-top">
                    <div class="stat-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <span class="stat-tag">SELESAI</span>
                </div>

                <div class="stat-label">Pesanan Selesai</div>
                <div class="stat-number">
                    {{ number_format($totalSelesai, 0, ',', '.') }}
                </div>

                <div class="stat-footer">
                    <i class="fa-solid fa-check"></i>
                    Pengerjaan telah selesai
                </div>
            </article>
        </div>
    </section>

    {{-- NOTIFIKASI DAN PENGINGAT --}}
    <section class="dashboard-section">
        <div class="section-header">
            <div class="section-heading">
                <div class="section-heading-icon">
                    <i class="fa-solid fa-bell"></i>
                </div>

                <div>
                    <h2>Notifikasi dan Pengingat</h2>
                    <p>Hal-hal yang perlu diperhatikan oleh admin.</p>
                </div>
            </div>
        </div>

        <div class="notification-grid">
            <article class="notification-card notice-late">
                <div class="notification-icon">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <div class="notification-info">
                    <span>Pesanan Terlambat</span>
                    <strong>{{ $pesananTerlambat->count() }}</strong>
                    <small>Pesanan melewati estimasi selesai</small>
                </div>
            </article>

            <article class="notification-card notice-deadline">
                <div class="notification-icon">
                    <i class="fa-solid fa-calendar-day"></i>
                </div>

                <div class="notification-info">
                    <span>Mendekati Tenggat</span>
                    <strong>{{ $pesananMendekatiTenggat->count() }}</strong>
                    <small>Estimasi selesai dalam tiga hari</small>
                </div>
            </article>
        </div>
    </section>

    {{-- DETAIL PENGINGAT --}}
    <section class="dashboard-section">
        <div class="section-header">
            <div class="section-heading">
                <div class="section-heading-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>

                <div>
                    <h2>Detail Pengingat</h2>
                    <p>Periksa pesanan yang membutuhkan perhatian lebih lanjut.</p>
                </div>
            </div>
        </div>

        <div class="overview-grid">
            <div class="panel">
                <div class="panel-heading">
                    <div class="panel-heading-icon">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>

                    <div>
                        <h3>Pesanan Perlu Perhatian</h3>
                        <p>Daftar pesanan yang telah melewati estimasi selesai.</p>
                    </div>
                </div>

                <div class="alert-list">
                    @forelse($pesananTerlambat as $pesanan)
                        <div class="alert-item">
                            <div class="alert-main">
                                <strong>{{ $pesanan->user->nama ?? 'Pelanggan' }}</strong>
                                <span>
                                    {{ $pesanan->jenis_pakaian }}
                                    · #{{ $pesanan->id_pesanan }}
                                    · {{ $pesanan->status }}
                                </span>
                            </div>

                            <div class="alert-date">
                                Tenggat {{ $formatTanggal($pesanan->estimasi_selesai) }}
                            </div>
                        </div>
                    @empty
                        <div class="alert-empty">
                            <i class="fa-solid fa-circle-check"></i>
                            Tidak ada pesanan yang terlambat.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="panel">
                <div class="panel-heading">
                    <div class="panel-heading-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>

                    <div>
                        <h3>Mendekati Tenggat</h3>
                        <p>Pesanan dengan estimasi selesai tiga hari ke depan.</p>
                    </div>
                </div>

                <div class="alert-list">
                    @forelse($pesananMendekatiTenggat as $pesanan)
                        <div class="alert-item">
                            <div class="alert-main">
                                <strong>{{ $pesanan->user->nama ?? 'Pelanggan' }}</strong>
                                <span>
                                    {{ $pesanan->jenis_pakaian }}
                                    · #{{ $pesanan->id_pesanan }}
                                    · {{ $pesanan->status }}
                                </span>
                            </div>

                            <div class="alert-date">
                                {{ $formatTanggal($pesanan->estimasi_selesai) }}
                            </div>
                        </div>
                    @empty
                        <div class="alert-empty">
                            <i class="fa-solid fa-circle-check"></i>
                            Tidak ada pesanan yang mendekati tenggat.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- IKHTISAR OPERASIONAL --}}
    <section class="dashboard-section">
        <div class="section-header">
            <div class="section-heading">
                <div class="section-heading-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>

                <div>
                    <h2>Ikhtisar Operasional</h2>
                    <p>Pantau penyelesaian pesanan dan akses fitur penting.</p>
                </div>
            </div>
        </div>

        <div class="overview-grid">
            {{-- DIAGRAM DONAT --}}
            <div class="panel">
                <div class="panel-heading">
                    <div class="panel-heading-icon">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>

                    <div>
                        <h3>Progres Pesanan</h3>
                        <p>Perbandingan status seluruh pesanan JAITIN.</p>
                    </div>
                </div>

                <div class="donut-content">
                    <div
                        class="donut-chart"
                        style="
                            --selesai-end: {{ $sudutSelesai }}%;
                            --proses-end: {{ min(100, $sudutDiproses) }}%;
                        "
                        role="img"
                        aria-label="Diagram {{ $totalSelesai }} pesanan selesai, {{ $totalDiproses }} sedang dikerjakan, dan {{ $totalBelumDikerjakan }} belum dikerjakan."
                    >
                        <div class="donut-center">
                            <strong>{{ number_format($totalPesanan, 0, ',', '.') }}</strong>
                            <span>Total Pesanan</span>
                        </div>
                    </div>

                    <div class="donut-legend">
                        <div class="donut-legend-item">
                            <span class="donut-legend-color selesai"></span>
                            <div class="donut-legend-info">
                                <span>Pesanan Selesai</span>
                                <strong>{{ number_format($totalSelesai, 0, ',', '.') }}</strong>
                                <small>{{ $persentaseSelesai }}% dari total pesanan</small>
                            </div>
                        </div>

                        <div class="donut-legend-item">
                            <span class="donut-legend-color proses"></span>
                            <div class="donut-legend-info">
                                <span>Sedang Dikerjakan</span>
                                <strong>{{ number_format($totalDiproses, 0, ',', '.') }}</strong>
                                <small>{{ $persentaseDiproses }}% dari total pesanan</small>
                            </div>
                        </div>

                        <div class="donut-legend-item">
                            <span class="donut-legend-color belum"></span>
                            <div class="donut-legend-info">
                                <span>Belum Dikerjakan</span>
                                <strong>{{ number_format($totalBelumDikerjakan, 0, ',', '.') }}</strong>
                                <small>{{ $persentaseBelumDikerjakan }}% dari total pesanan</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="progress-divider"></div>

                <div class="mini-stats">
                    <div class="mini-stat">
                        <span>Total Pelanggan</span>
                        <strong>{{ number_format($totalPelanggan, 0, ',', '.') }}</strong>
                    </div>

                    <div class="mini-stat">
                        <span>Pesanan Aktif Dikerjakan</span>
                        <strong>{{ number_format($totalDiproses, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>

            {{-- AKSES CEPAT --}}
            <div class="panel">
                <div class="panel-heading">
                    <div class="panel-heading-icon">
                        <i class="fa-solid fa-bolt"></i>
                    </div>

                    <div>
                        <h3>Akses Cepat</h3>
                        <p>Langsung menuju fitur pengelolaan.</p>
                    </div>
                </div>

                <div class="quick-actions">
                    <a href="{{ route('admin.pelanggan.index') }}" class="quick-action">
                        <div class="quick-action-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <strong>Data Pelanggan</strong>
                        <span>Kelola data pelanggan</span>
                    </a>

                    <a href="{{ route('admin.pesanan.index') }}" class="quick-action">
                        <div class="quick-action-icon">
                            <i class="fa-solid fa-clipboard-list"></i>
                        </div>
                        <strong>Data Pesanan</strong>
                        <span>Periksa daftar pesanan</span>
                    </a>

                    <a href="{{ url('/admin/ukuran') }}" class="quick-action">
                        <div class="quick-action-icon">
                            <i class="fa-solid fa-ruler-combined"></i>
                        </div>
                        <strong>Data Ukuran</strong>
                        <span>Lihat data ukuran jahit</span>
                    </a>

                    <a href="{{ url('/admin/status-pengerjaan') }}" class="quick-action">
                        <div class="quick-action-icon">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                        <strong>Status Pengerjaan</strong>
                        <span>Pantau progres jahitan</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- PESANAN TERBARU --}}
    <section class="dashboard-section">
        <div class="section-header">
            <div class="section-heading">
                <div class="section-heading-icon">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>

                <div>
                    <h2>Pesanan Terbaru</h2>
                    <p>Lima pesanan terakhir yang masuk ke sistem JAITIN.</p>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="table-wrapper">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th>Jenis Pakaian</th>
                            <th>Tanggal Pesan</th>
                            <th>Estimasi Selesai</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pesananTerbaru as $pesanan)
                            @php
                                $statusClass = match($pesanan->status) {
                                    'Selesai' => 'status-selesai',
                                    'Diproses', 'Dikerjakan' => 'status-proses',
                                    default => 'status-menunggu',
                                };
                            @endphp

                            <tr>
                                <td>
                                    <div class="customer-cell">
                                        <strong>{{ $pesanan->user->nama ?? 'Pelanggan' }}</strong>
                                        <small>Pesanan #{{ $pesanan->id_pesanan }}</small>
                                    </div>
                                </td>

                                <td>{{ $pesanan->jenis_pakaian }}</td>
                                <td>{{ $formatTanggal($pesanan->tanggal_pesan) }}</td>
                                <td>{{ $formatTanggal($pesanan->estimasi_selesai) }}</td>

                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $pesanan->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-table">
                                    Belum ada data pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <a href="{{ route('admin.pesanan.index') }}" class="table-link">
                    Lihat Semua Pesanan
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- INFORMASI DASHBOARD --}}
    <section class="information-banner">
        <div class="information-icon">
            <i class="fa-solid fa-lightbulb"></i>
        </div>

        <div>
            <h3>Tips Pengelolaan JAITIN</h3>
            <p>
                Periksa data pesanan secara berkala, pastikan ukuran pelanggan
                tercatat dengan benar, perhatikan estimasi penyelesaian, dan
                pastikan setiap status pesanan diperbarui agar seluruh aktivitas
                JAITIN dapat dipantau dengan lebih mudah.
            </p>
        </div>
    </section>

</div>

@endsection
