
@extends('layouts.admin')

@section('title', 'Dashboard Admin - JAITIN')
@section('page-title', 'Dashboard')
@section('page-description', 'Ringkasan aktivitas dan pengelolaan sistem JAITIN.')

@section('styles')
<style>
    .dashboard {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e5e3;
        --cream: #fffaf5;
        --text: #493936;
        --muted: #927f7b;
        --border: #eadbd2;

        display: flex;
        flex-direction: column;
        gap: 25px;
        width: 100%;
        min-width: 0;
        padding-bottom: 30px;
        color: var(--text);
        font-family: inherit;
        animation: dashboardEnter .45s ease both;
    }

    .dashboard *,
    .dashboard *::before,
    .dashboard *::after {
        box-sizing: border-box;
    }

    @keyframes dashboardEnter {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* =========================================
       WELCOME BANNER
    ========================================= */

    .dashboard-welcome {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 175px;
        padding: 28px 34px;
        overflow: hidden;
        isolation: isolate;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 21px;
        background: linear-gradient(115deg, #96696e 0%, #b8898d 55%, #d3aaa5 100%);
        color: #fff;
        box-shadow: 0 12px 28px rgba(142,98,104,.12);
    }

    .dashboard-welcome::before,
    .dashboard-welcome::after {
        position: absolute;
        z-index: -1;
        content: "";
        pointer-events: none;
        border-radius: 50%;
    }

    .dashboard-welcome::before {
        width: 290px;
        height: 290px;
        top: -190px;
        right: 100px;
        border: 1px solid rgba(255,255,255,.2);
        box-shadow:
            0 0 0 25px rgba(255,255,255,.035),
            0 0 0 52px rgba(255,255,255,.025);
    }

    .dashboard-welcome::after {
        width: 220px;
        height: 220px;
        right: -70px;
        bottom: -150px;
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
        gap: 8px;
        padding: 7px 13px;
        margin-bottom: 13px;
        border: 1px solid rgba(255,255,255,.28);
        border-radius: 30px;
        background: rgba(255,255,255,.14);
        color: #fff;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.2px;
    }

    .welcome-label i {
        color: #ffead8;
    }

    .welcome-text h2 {
        margin: 0 0 9px;
        color: #fff;
        font-family: inherit;
        font-size: clamp(23px, 2.5vw, 31px);
        font-weight: 900;
        letter-spacing: -.7px;
        line-height: 1.3;
    }

    .welcome-text h2 span {
        color: #ffead8;
    }

    .welcome-text p {
        max-width: 570px;
        margin: 0;
        color: rgba(255,255,255,.92);
        font-size: 12px;
        line-height: 1.9;
    }

    .welcome-decoration {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 108px;
        height: 108px;
        flex-shrink: 0;
        margin-right: 25px;
        border: 1px solid rgba(255,255,255,.32);
        border-radius: 27px;
        background: rgba(255,255,255,.15);
        transform: rotate(-5deg);
        transition: transform .3s ease;
    }

    .dashboard-welcome:hover .welcome-decoration {
        transform: rotate(0) scale(1.04);
    }

    .welcome-decoration > i:first-child {
        color: #fff;
        font-size: 43px;
    }

    .welcome-decoration .decoration-sparkle {
        position: absolute;
        top: 11px;
        right: 13px;
        color: #ffead8;
        font-size: 16px;
    }

    /* =========================================
       SECTION HEADER
    ========================================= */

    .dashboard-section {
        width: 100%;
        min-width: 0;
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 17px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .section-heading-icon,
    .panel-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border: 1px solid #eddbd6;
        border-radius: 13px;
        background: #f7e9e6;
        color: #98676d;
        font-size: 17px;
        transition: transform .25s ease, background .25s ease;
    }

    .section-heading-icon:hover,
    .panel-heading-icon:hover {
        transform: translateY(-3px) rotate(-5deg);
        background: #f2dfdf;
    }

    .section-heading h2 {
        margin: 0;
        color: var(--text);
        font-family: inherit;
        font-size: 15px;
        font-weight: 850;
        line-height: 1.5;
    }

    .section-heading p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .section-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 13px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--cream);
        color: #8b726d;
        font-size: 10px;
        white-space: nowrap;
    }

    /* =========================================
       STATISTICS
    ========================================= */

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .stat-card {
        position: relative;
        min-width: 0;
        padding: 21px;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(103,75,66,.04);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        border-color: #dfc3bd;
        box-shadow: 0 12px 25px rgba(103,75,66,.09);
    }

    .stat-card::after {
        position: absolute;
        right: -32px;
        bottom: -45px;
        width: 115px;
        height: 115px;
        border-radius: 50%;
        background: var(--stat-soft);
        content: "";
        opacity: .65;
        transition: transform .3s ease;
    }

    .stat-card:hover::after {
        transform: scale(1.2);
    }

    .stat-card-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 13px;
        background: var(--stat-soft);
        color: var(--stat-color);
        font-size: 18px;
        transition: transform .25s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.08) rotate(-5deg);
    }

    .stat-tag {
        padding: 6px 9px;
        border-radius: 8px;
        background: var(--stat-soft);
        color: var(--stat-color);
        font-size: 8px;
        font-weight: 850;
        letter-spacing: .4px;
    }

    .stat-label {
        position: relative;
        z-index: 1;
        margin-top: 21px;
        color: #927d77;
        font-size: 11px;
        line-height: 1.7;
    }

    .stat-number {
        position: relative;
        z-index: 1;
        margin-top: 5px;
        color: var(--text);
        font-size: clamp(25px, 2.2vw, 32px);
        font-weight: 850;
        line-height: 1.3;
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere;
    }

    .stat-footer {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 12px;
        color: #a18b84;
        font-size: 9px;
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

    /* =========================================
       NOTIFICATIONS
    ========================================= */

    .notification-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .notification-card {
        display: flex;
        align-items: center;
        gap: 17px;
        min-width: 0;
        min-height: 112px;
        padding: 21px 23px;
        border: 1px solid var(--border);
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(103,75,66,.04);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .notification-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(103,75,66,.07);
    }

    .notification-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 49px;
        height: 49px;
        flex-shrink: 0;
        border-radius: 14px;
        background: var(--notice-soft);
        color: var(--notice-color);
        font-size: 19px;
        transition: transform .25s ease;
    }

    .notification-card:hover .notification-icon {
        transform: scale(1.08);
    }

    .notification-info {
        min-width: 0;
    }

    .notification-info span {
        display: block;
        color: #927d77;
        font-size: 11px;
        line-height: 1.6;
    }

    .notification-info strong {
        display: block;
        margin-top: 4px;
        color: var(--text);
        font-size: 27px;
        line-height: 1.3;
    }

    .notification-info small {
        display: block;
        margin-top: 5px;
        color: #a18b84;
        font-size: 9px;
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

    /* =========================================
       PANELS AND GRIDS
    ========================================= */

    .overview-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.12fr) minmax(0, .88fr);
        gap: 18px;
        align-items: stretch;
    }

    .panel {
        min-width: 0;
        padding: 22px;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(103,75,66,.04);
        transition: box-shadow .25s ease, border-color .25s ease;
    }

    .panel:hover {
        border-color: #e3cfc7;
        box-shadow: 0 9px 23px rgba(103,75,66,.06);
    }

    .panel-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .panel-heading-icon {
        width: 41px;
        height: 41px;
        border-radius: 12px;
        font-size: 15px;
    }

    .panel-heading h3 {
        margin: 0;
        color: var(--text);
        font-size: 13px;
        font-weight: 850;
        line-height: 1.5;
    }

    .panel-heading p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 9px;
        line-height: 1.7;
    }

    /* =========================================
       REMINDER LIST
    ========================================= */

    .alert-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .alert-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-height: 72px;
        padding: 14px 15px;
        border: 1px solid #f0e6e0;
        border-radius: 13px;
        background: #fffaf7;
        transition: background .2s ease, border-color .2s ease, transform .2s ease;
    }

    .alert-item:hover {
        transform: translateX(3px);
        border-color: #e5cbc4;
        background: #fff5f0;
    }

    .alert-main {
        min-width: 0;
    }

    .alert-main strong {
        display: block;
        color: #604b46;
        font-size: 11px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .alert-main span {
        display: block;
        margin-top: 5px;
        color: #99847e;
        font-size: 9px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .alert-date {
        flex-shrink: 0;
        color: #a36e77;
        font-size: 9px;
        font-weight: 800;
        line-height: 1.6;
        text-align: right;
    }

    .alert-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 90px;
        padding: 18px;
        border: 1px dashed #e8d8d0;
        border-radius: 13px;
        background: #fffaf7;
        color: #99847e;
        font-size: 10px;
        line-height: 1.8;
        text-align: center;
    }

    .alert-empty i {
        color: #79a38a;
        font-size: 15px;
    }

    /* =========================================
       PROGRESS CHART
    ========================================= */

    .progress-visual-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 17px;
        align-items: center;
    }

    .donut-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
        min-width: 0;
        padding: 10px 0 15px;
    }

    .donut-chart {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 140px;
        height: 140px;
        min-width: 140px;
        flex-shrink: 0;
        border-radius: 50%;
        background: conic-gradient(
            #b8898d 0 var(--selesai-end),
            #a88a9e var(--selesai-end) var(--proses-end),
            #eee5df var(--proses-end) 100%
        );
        animation: donutAppear .8s ease both;
    }

    .donut-chart::before {
        position: absolute;
        width: 98px;
        height: 98px;
        border-radius: 50%;
        background: #fff;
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
        font-size: 25px;
        font-weight: 850;
        line-height: 1.3;
    }

    .donut-center span {
        display: block;
        margin-top: 4px;
        color: var(--muted);
        font-size: 8px;
    }

    @keyframes donutAppear {
        from { opacity: 0; transform: scale(.82) rotate(-25deg); }
        to { opacity: 1; transform: scale(1) rotate(0); }
    }

    .donut-legend {
        display: flex;
        flex: 1;
        flex-direction: column;
        gap: 13px;
        min-width: 0;
    }

    .donut-legend-item {
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    .donut-legend-color {
        width: 9px;
        height: 9px;
        min-width: 9px;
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
        border: 1px solid #dfd1ca;
        background: #eee5df;
    }

    .donut-legend-info {
        min-width: 0;
    }

    .donut-legend-info span {
        display: block;
        color: #927d77;
        font-size: 9px;
        line-height: 1.5;
    }

    .donut-legend-info strong {
        display: block;
        margin-top: 3px;
        color: var(--text);
        font-size: 16px;
    }

    .donut-legend-info small {
        display: block;
        margin-top: 2px;
        color: #a18b84;
        font-size: 8px;
    }

    /* =========================================
       SALES CHART
    ========================================= */

    .sales-chart-panel {
        min-width: 0;
        padding: 15px;
        border: 1px solid #f0e6e0;
        border-radius: 14px;
        background: #fffaf7;
    }

    .sales-chart-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 13px;
    }

    .sales-chart-heading {
        min-width: 0;
    }

    .sales-chart-heading strong {
        display: block;
        color: #604b46;
        font-size: 11px;
        font-weight: 850;
        line-height: 1.5;
    }

    .sales-chart-heading span {
        display: block;
        margin-top: 4px;
        color: #a18b84;
        font-size: 8px;
        line-height: 1.5;
    }

    .sales-year-form {
        flex-shrink: 0;
    }

    .sales-year-select {
        max-width: 85px;
        padding: 7px 8px;
        border: 1px solid #eadbd2;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #80575d;
        font-family: inherit;
        font-size: 9px;
        font-weight: 750;
        cursor: pointer;
    }

    .sales-year-select:focus {
        border-color: var(--pink);
        box-shadow: 0 0 0 3px rgba(184,137,141,.12);
    }

    .sales-total-label {
        color: #a18b84;
        font-size: 8px;
    }

    .sales-total-value {
        display: block;
        margin-top: 4px;
        color: #80575d;
        font-size: 16px;
        font-weight: 850;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .sales-chart {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        align-items: end;
        gap: 4px;
        height: 145px;
        padding: 12px 0 0;
        border-bottom: 1px solid #eadbd2;
    }

    .sales-bar-column {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        min-width: 0;
        height: 100%;
        gap: 5px;
    }

    .sales-bar-value {
        width: 100%;
        min-height: 2px;
        border-radius: 5px 5px 2px 2px;
        background: linear-gradient(180deg, #d5a9a9, #a9747b);
        transition: filter .2s ease;
        animation: barGrow .7s ease both;
        transform-origin: bottom;
    }

    .sales-bar-column:hover .sales-bar-value {
        filter: brightness(.88);
    }

    @keyframes barGrow {
        from { transform: scaleY(.15); opacity: .4; }
        to { transform: scaleY(1); opacity: 1; }
    }

    .sales-month-label {
        color: #9a8580;
        font-size: 7px;
        line-height: 1.3;
        text-align: center;
    }

    .sales-chart-note {
        margin: 9px 0 0;
        color: #a18b84;
        font-size: 8px;
        line-height: 1.6;
    }

    .sales-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 120px;
        padding: 15px;
        color: #a18b84;
        font-size: 10px;
        line-height: 1.7;
        text-align: center;
    }

    .progress-divider {
        height: 1px;
        margin: 17px 0 20px;
        background: #f0e6e0;
    }

    .mini-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .mini-stat {
        padding: 15px;
        border: 1px solid #f0e6e0;
        border-radius: 13px;
        background: #fffaf7;
        transition: background .2s ease, transform .2s ease;
    }

    .mini-stat:hover {
        transform: translateY(-2px);
        background: #fff5f0;
    }

    .mini-stat span {
        display: block;
        color: #927d77;
        font-size: 10px;
        line-height: 1.6;
    }

    .mini-stat strong {
        display: block;
        margin-top: 6px;
        color: var(--text);
        font-size: 22px;
    }

    /* =========================================
       QUICK ACTIONS
    ========================================= */

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .quick-action {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        min-width: 0;
        min-height: 130px;
        padding: 16px;
        border: 1px solid var(--border);
        border-radius: 14px;
        background: #fffaf7;
        text-decoration: none;
        transition: transform .25s ease, border-color .25s ease, background .25s ease, box-shadow .25s ease;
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
        width: 39px;
        height: 39px;
        margin-bottom: 12px;
        border-radius: 11px;
        background: #f3e2e2;
        color: #98676d;
        font-size: 16px;
        transition: transform .25s ease;
    }

    .quick-action:hover .quick-action-icon {
        transform: scale(1.08) rotate(-5deg);
    }

    .quick-action strong {
        color: #604b46;
        font-size: 11px;
        line-height: 1.6;
    }

    .quick-action span {
        margin-top: 5px;
        color: #99847e;
        font-size: 9px;
        line-height: 1.7;
    }

    /* =========================================
       LATEST ORDERS TABLE
    ========================================= */

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #f0e6e0;
        border-radius: 12px;
        scrollbar-width: thin;
        scrollbar-color: #d7b9b7 #faf3ef;
    }

    .dashboard-table {
        width: 100%;
        min-width: 650px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .dashboard-table thead th {
        padding: 14px 16px;
        border-bottom: 1px solid var(--border);
        background: #fff5f0;
        color: #927d77;
        font-size: 9px;
        font-weight: 850;
        text-align: left;
        white-space: nowrap;
    }

    .dashboard-table tbody td {
        padding: 15px 16px;
        border-bottom: 1px solid #f3ebe6;
        color: #604b46;
        font-size: 10px;
        line-height: 1.7;
        vertical-align: middle;
    }

    .dashboard-table tbody tr {
        transition: background .2s ease;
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
        font-size: 10px;
        font-weight: 800;
    }

    .customer-cell small {
        display: block;
        margin-top: 4px;
        color: #a18b84;
        font-size: 9px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 850;
        white-space: nowrap;
    }

    .status-badge::before {
        width: 6px;
        height: 6px;
        flex-shrink: 0;
        border-radius: 50%;
        background: currentColor;
        content: "";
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
        padding-top: 16px;
        margin-top: 8px;
        border-top: 1px solid #f0e6e0;
    }

    .table-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #98676d;
        font-size: 10px;
        font-weight: 850;
        text-decoration: none;
        transition: gap .2s ease, color .2s ease;
    }

    .table-link:hover {
        gap: 12px;
        color: var(--pink-deep);
    }

    /* =========================================
       ACCESSIBILITY
    ========================================= */

    .dashboard a:focus-visible,
    .dashboard button:focus-visible,
    .dashboard select:focus-visible {
        outline: 3px solid rgba(184,137,141,.4);
        outline-offset: 3px;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .overview-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }

    @media (max-width: 950px) {
        .progress-visual-grid {
            grid-template-columns: 1fr;
        }

        .donut-content {
            justify-content: space-around;
        }
    }

    @media (max-width: 800px) {
        .dashboard {
            gap: 22px;
        }

        .dashboard-welcome {
            min-height: 150px;
            padding: 24px 25px;
        }

        .welcome-decoration {
            width: 85px;
            height: 85px;
            margin-right: 5px;
        }

        .welcome-decoration > i:first-child {
            font-size: 34px;
        }

        .panel {
            padding: 19px;
        }
    }

    @media (max-width: 600px) {
        .dashboard {
            gap: 20px;
        }

        .dashboard-welcome {
            min-height: auto;
            padding: 24px 20px;
            border-radius: 17px;
        }

        .welcome-text h2 {
            font-size: 23px;
        }

        .welcome-text p {
            font-size: 10px;
            line-height: 1.8;
        }

        .welcome-decoration {
            position: absolute;
            right: -15px;
            bottom: -20px;
            width: 100px;
            height: 100px;
            margin: 0;
            opacity: .2;
        }

        .section-header {
            align-items: flex-start;
            margin-bottom: 14px;
        }

        .section-heading {
            gap: 10px;
        }

        .section-heading-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            font-size: 14px;
        }

        .section-heading h2 {
            font-size: 13px;
        }

        .section-heading p {
            font-size: 9px;
        }

        .section-date {
            display: none;
        }

        .stats-grid {
            gap: 11px;
        }

        .stat-card {
            padding: 16px 14px;
            border-radius: 14px;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            font-size: 15px;
        }

        .stat-tag {
            padding: 5px 7px;
            font-size: 7px;
        }

        .stat-label {
            margin-top: 15px;
            font-size: 9px;
        }

        .stat-number {
            font-size: 24px;
        }

        .stat-footer {
            margin-top: 9px;
            font-size: 8px;
        }

        .notification-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .notification-card {
            min-height: 95px;
            padding: 16px;
        }

        .notification-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
        }

        .notification-info strong {
            font-size: 24px;
        }

        .panel {
            padding: 16px;
            border-radius: 15px;
        }

        .panel-heading {
            gap: 10px;
            margin-bottom: 16px;
        }

        .panel-heading-icon {
            width: 36px;
            height: 36px;
        }

        .panel-heading h3 {
            font-size: 11px;
        }

        .panel-heading p {
            font-size: 8px;
        }

        .alert-item {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
            padding: 13px;
        }

        .alert-date {
            text-align: left;
        }

        .donut-content {
            flex-direction: column;
            gap: 20px;
        }

        .donut-chart {
            width: 160px;
            height: 160px;
            min-width: 160px;
        }

        .donut-chart::before {
            width: 112px;
            height: 112px;
        }

        .donut-legend {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .sales-chart-panel {
            padding: 13px 10px;
        }

        .sales-chart {
            height: 130px;
            gap: 3px;
        }

        .sales-month-label {
            font-size: 6px;
        }

        .sales-total-value {
            font-size: 14px;
        }

        .mini-stats {
            gap: 9px;
        }

        .mini-stat {
            padding: 12px;
        }

        .mini-stat strong {
            font-size: 19px;
        }

        .quick-actions {
            gap: 9px;
        }

        .quick-action {
            min-height: 118px;
            padding: 12px;
        }

        .quick-action-icon {
            width: 35px;
            height: 35px;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .quick-action strong {
            font-size: 10px;
        }

        .quick-action span {
            font-size: 8px;
        }

        .table-link {
            font-size: 9px;
        }
    }

    @media (max-width: 370px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .stat-card {
            padding: 18px;
        }

        .stat-card-top {
            align-items: center;
        }

        .stat-label {
            margin-top: 12px;
        }

        .donut-legend {
            grid-template-columns: 1fr;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .dashboard *,
        .dashboard *::before,
        .dashboard *::after {
            animation: none !important;
            transition: none !important;
            scroll-behavior: auto !important;
        }
    }


/* =========================================
   PERBAIKAN JARAK DAN RESPONSIVITAS DASHBOARD
========================================= */

/* Jarak utama antarbagian */
.dashboard {
    gap: 34px !important;
    padding-bottom: 35px;
}

/* Jarak judul bagian dengan kontennya */
.dashboard-section {
    width: 100%;
    min-width: 0;
}

.section-header {
    margin-bottom: 21px;
}

/* Jarak antarjudul dan ikon */
.section-heading {
    gap: 14px;
}

/* Kartu ringkasan */
.stats-grid {
    gap: 18px;
}

.stat-card {
    padding: 23px;
    min-height: 220px;
}

.stat-label {
    margin-top: 23px;
}

.stat-footer {
    margin-top: 14px;
}

/* Kartu notifikasi */
.notification-grid {
    gap: 18px;
}

.notification-card {
    min-height: 120px;
    padding: 23px;
}

/* Detail pengingat dan panel */
.overview-grid {
    gap: 20px;
}

.panel {
    padding: 24px;
}

.panel-heading {
    margin-bottom: 22px;
}

/* Jarak daftar pengingat */
.alert-list {
    gap: 13px;
}

.alert-item {
    min-height: 78px;
    padding: 16px;
}

/* Jarak bagian operasional */
.progress-visual-grid {
    gap: 22px;
}

/* Jarak akses cepat */
.quick-actions {
    gap: 14px;
}

/* Jarak tabel pesanan */
.table-wrapper {
    margin-top: 5px;
}

/* =========================================
   TABLET
========================================= */
@media (max-width: 950px) {
    .dashboard {
        gap: 29px !important;
    }

    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .overview-grid {
        grid-template-columns: 1fr;
        gap: 17px;
    }
}

/* =========================================
   MOBILE
========================================= */
@media (max-width: 600px) {
    .dashboard {
        gap: 27px !important;
        padding-bottom: 25px;
        overflow-x: clip;
    }

    .dashboard-section {
        margin: 0;
    }

    .section-header {
        margin-bottom: 17px;
    }

    .section-heading {
        gap: 11px;
    }

    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .stat-card {
        min-height: 190px;
        padding: 16px 14px;
    }

    .stat-label {
        margin-top: 17px;
    }

    .stat-footer {
        margin-top: 10px;
    }

    .notification-grid {
        gap: 12px;
    }

    .notification-card {
        min-height: 100px;
        padding: 17px;
        gap: 14px;
    }

    .panel {
        padding: 17px;
    }

    .panel-heading {
        margin-bottom: 18px;
    }

    .alert-list {
        gap: 11px;
    }

    .alert-item {
        min-height: 70px;
        padding: 13px;
    }

    .overview-grid {
        gap: 15px;
    }

    .progress-visual-grid {
        gap: 20px;
    }

    .quick-actions {
        gap: 10px;
    }
}

/* HP sangat kecil */
@media (max-width: 370px) {
    .dashboard {
        gap: 23px !important;
    }

    .stats-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .stat-card {
        min-height: 175px;
        padding: 18px;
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

    $nilaiMaksimumGrafik = max(
        (float) ($penjualanBulanan->max('total') ?? 0),
        1
    );

    $formatRupiahGrafik = function ($nilai) {
        if ($nilai >= 1000000000) {
            return 'Rp ' . number_format($nilai / 1000000000, 1, ',', '.') . ' M';
        }

        if ($nilai >= 1000000) {
            return 'Rp ' . number_format($nilai / 1000000, 1, ',', '.') . ' jt';
        }

        if ($nilai >= 1000) {
            return 'Rp ' . number_format($nilai / 1000, 0, ',', '.') . ' rb';
        }

        return 'Rp ' . number_format($nilai, 0, ',', '.');
    };
@endphp

<div class="dashboard">

    {{-- =====================================
         WELCOME BANNER
    ====================================== --}}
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

    {{-- =====================================
         RINGKASAN STATISTIK
    ====================================== --}}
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

    {{-- =====================================
         NOTIFIKASI
    ====================================== --}}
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

    {{-- =====================================
         DETAIL PENGINGAT
    ====================================== --}}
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

            {{-- PESANAN TERLAMBAT --}}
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
                                <strong>{{ $pesanan->nama ?? 'Pelanggan' }}</strong>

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

            {{-- MENDEKATI TENGGAT --}}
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
                                <strong>{{ $pesanan->nama ?? 'Pelanggan' }}</strong>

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

    {{-- =====================================
         IKHTISAR OPERASIONAL
    ====================================== --}}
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

            {{-- PROGRES DAN PENJUALAN --}}
            <div class="panel">

                <div class="panel-heading">
                    <div class="panel-heading-icon">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>

                    <div>
                        <h3>Progres Pesanan</h3>
                        <p>Perbandingan status pesanan dan penjualan JAITIN.</p>
                    </div>
                </div>

                <div class="progress-visual-grid">

                    {{-- DIAGRAM DONAT --}}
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
                                    <small>{{ $persentaseSelesai }}% dari total</small>
                                </div>
                            </div>

                            <div class="donut-legend-item">
                                <span class="donut-legend-color proses"></span>

                                <div class="donut-legend-info">
                                    <span>Sedang Dikerjakan</span>
                                    <strong>{{ number_format($totalDiproses, 0, ',', '.') }}</strong>
                                    <small>{{ $persentaseDiproses }}% dari total</small>
                                </div>
                            </div>

                            <div class="donut-legend-item">
                                <span class="donut-legend-color belum"></span>

                                <div class="donut-legend-info">
                                    <span>Belum Dikerjakan</span>
                                    <strong>{{ number_format($totalBelumDikerjakan, 0, ',', '.') }}</strong>
                                    <small>{{ $persentaseBelumDikerjakan }}% dari total</small>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- GRAFIK PENJUALAN --}}
                    <div class="sales-chart-panel">

                        <div class="sales-chart-header">
                            <div class="sales-chart-heading">
                                <strong>Penjualan Bulanan</strong>
                                <span>Ringkasan nilai pesanan</span>
                            </div>

                            <form
                                action="{{ url('/admin/dashboard') }}"
                                method="GET"
                                class="sales-year-form"
                            >
                                <select
                                    name="tahun"
                                    class="sales-year-select"
                                    aria-label="Pilih tahun grafik penjualan"
                                    onchange="this.form.submit()"
                                >
                                    @foreach($daftarTahun as $tahun)
                                        <option
                                            value="{{ $tahun }}"
                                            {{ (int) $tahunGrafik === (int) $tahun ? 'selected' : '' }}
                                        >
                                            {{ $tahun }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </div>

                        <div class="sales-total-label">
                            Total nilai pesanan tahun {{ $tahunGrafik }}
                        </div>

                        <strong class="sales-total-value">
                            {{ $formatRupiahGrafik($totalPenjualanTahun) }}
                        </strong>

                        @if($totalPenjualanTahun > 0)

                            <div class="sales-chart">
                                @foreach($penjualanBulanan as $bulan)

                                    @php
                                        $tinggiBar = $bulan->total > 0
                                            ? max(5, ($bulan->total / $nilaiMaksimumGrafik) * 100)
                                            : 2;
                                    @endphp

                                    <div class="sales-bar-column">

                                        <div
                                            class="sales-bar-value"
                                            style="height: {{ $tinggiBar }}%;"
                                            title="{{ $bulan->bulan }}: Rp {{ number_format($bulan->total, 0, ',', '.') }}"
                                        ></div>

                                        <span class="sales-month-label">
                                            {{ $bulan->bulan }}
                                        </span>

                                    </div>

                                @endforeach
                            </div>

                        @else

                            <div class="sales-empty">
                                Belum ada data penjualan pada tahun {{ $tahunGrafik }}.
                            </div>

                        @endif

                        <p class="sales-chart-note">
                            <i class="fa-solid fa-circle-info"></i>
                            Berdasarkan tanggal pemesanan.
                        </p>

                    </div>

                </div>

                <div class="progress-divider"></div>

                <div class="mini-stats">

                    <div class="mini-stat">
                        <span>Total Pelanggan</span>
                        <strong>
                            {{ number_format($totalPelanggan, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="mini-stat">
                        <span>Pesanan Aktif Dikerjakan</span>
                        <strong>
                            {{ number_format($totalDiproses, 0, ',', '.') }}
                        </strong>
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

    {{-- =====================================
         PESANAN TERBARU
    ====================================== --}}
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
                                        <strong>
                                            {{ $pesanan->nama ?? 'Pelanggan' }}
                                        </strong>

                                        <small>
                                            Pesanan #{{ $pesanan->id_pesanan }}
                                        </small>
                                    </div>
                                </td>

                                <td>
                                    {{ $pesanan->jenis_pakaian }}
                                </td>

                                <td>
                                    {{ $formatTanggal($pesanan->tanggal_pesan) }}
                                </td>

                                <td>
                                    {{ $formatTanggal($pesanan->estimasi_selesai) }}
                                </td>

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

</div>

@endsection
