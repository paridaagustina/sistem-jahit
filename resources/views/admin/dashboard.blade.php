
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
        gap: 30px;
        padding-bottom: 30px;
        color: var(--text);
        font-family: inherit;
    }

    .dashboard *,
    .dashboard *::before,
    .dashboard *::after {
        box-sizing: border-box;
    }

    .dashboard-section {
        width: 100%;
        min-width: 0;
        animation: sectionEnter .65s ease both;
    }

    .dashboard-section:nth-of-type(2) { animation-delay: .08s; }
    .dashboard-section:nth-of-type(3) { animation-delay: .14s; }
    .dashboard-section:nth-of-type(4) { animation-delay: .20s; }
    .dashboard-section:nth-of-type(5) { animation-delay: .26s; }
    .dashboard-section:nth-of-type(6) { animation-delay: .32s; }

    @keyframes sectionEnter {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* WELCOME BANNER */
    .dashboard-welcome {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 175px;
        padding: 27px 34px;
        overflow: hidden;
        isolation: isolate;
        border-radius: 20px;
        background: linear-gradient(115deg, #a9747b 0%, #b8898d 52%, #d6a9a4 100%);
        color: #fffaf5;
        box-shadow: 0 12px 28px rgba(142, 98, 104, .12);
        animation: heroEnter .8s ease both;
    }

    @keyframes heroEnter {
        from { opacity: 0; transform: translateY(18px) scale(.99); }
        to { opacity: 1; transform: translateY(0) scale(1); }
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
        width: 280px;
        height: 280px;
        right: 105px;
        top: -190px;
        border: 1px solid rgba(255,255,255,.2);
        box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                    0 0 0 52px rgba(255,255,255,.025);
        animation: circleFloat 9s ease-in-out infinite alternate;
    }

    .dashboard-welcome::after {
        width: 210px;
        height: 210px;
        right: -65px;
        bottom: -145px;
        background: rgba(255,255,255,.09);
        animation: circleFloat 7s ease-in-out infinite alternate-reverse;
    }

    @keyframes circleFloat {
        from { transform: translate3d(0, 0, 0); }
        to { transform: translate3d(-12px, 15px, 0); }
    }

    .welcome-text {
        position: relative;
        z-index: 1;
        max-width: 680px;
        animation: textEnter .8s .12s ease both;
    }

    @keyframes textEnter {
        from { opacity: 0; transform: translateX(-15px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .welcome-label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 7px 13px;
        margin-bottom: 12px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        color: #fffaf5;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.3px;
    }

    .welcome-label i { color: #ffead8; }

    .welcome-text h2 {
        margin: 0 0 8px;
        color: #fffaf5;
        font-family: inherit;
        font-size: clamp(1.4rem, 2.5vw, 1.8rem);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.3;
    }

    .welcome-text h2 span { color: #ffead8; }

    .welcome-text p {
        max-width: 560px;
        margin: 0;
        color: rgba(255,250,245,.91);
        font-family: inherit;
        font-size: .82rem;
        line-height: 1.7;
    }

    .welcome-decoration {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100px;
        height: 100px;
        flex-shrink: 0;
        margin-right: 20px;
        border: 1px solid rgba(255,255,255,.32);
        border-radius: 26px;
        background: rgba(255,255,255,.14);
        transform: rotate(-5deg);
        animation: decorationEnter .9s .2s ease both,
                   decorationFloat 4s 1.2s ease-in-out infinite;
    }

    @keyframes decorationEnter {
        from { opacity: 0; transform: rotate(-15deg) scale(.75); }
        to { opacity: 1; transform: rotate(-5deg) scale(1); }
    }

    @keyframes decorationFloat {
        0%, 100% { translate: 0 0; }
        50% { translate: 0 -7px; }
    }

    .welcome-decoration i {
        font-size: 42px;
        color: #fffaf5;
    }

    .welcome-decoration .decoration-sparkle {
        position: absolute;
        top: 11px;
        right: 13px;
        font-size: 16px;
        color: #ffead8;
    }

    /* SECTION HEADER */
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 23px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .section-heading-icon,
    .panel-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border: 1px solid #eddbd6;
        border-radius: 14px;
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
        font-size: 17px;
        font-weight: 800;
        line-height: 1.5;
    }

    .section-heading p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .section-date {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 15px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--cream);
        color: #8b726d;
        font-size: 11px;
        white-space: nowrap;
    }

    /* STATISTICS */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .stat-card {
        position: relative;
        min-width: 0;
        padding: 25px 23px 22px;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: var(--cream);
        box-shadow: 0 6px 20px rgba(103,75,66,.04);
        transition: transform .28s ease, box-shadow .28s ease, border-color .28s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #dfc3bd;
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
        transition: transform .35s ease;
    }

    .stat-card:hover::after { transform: scale(1.2); }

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
        width: 50px;
        height: 50px;
        flex-shrink: 0;
        border-radius: 15px;
        background: var(--stat-soft);
        color: var(--stat-color);
        font-size: 19px;
        transition: transform .25s ease;
    }

    .stat-card:hover .stat-icon { transform: scale(1.08) rotate(-5deg); }

    .stat-tag {
        padding: 7px 10px;
        border-radius: 8px;
        background: var(--stat-soft);
        color: var(--stat-color);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .stat-label {
        position: relative;
        z-index: 1;
        margin-top: 25px;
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
        font-weight: 800;
        line-height: 1.3;
        font-variant-numeric: tabular-nums;
    }

    .stat-footer {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 16px;
        color: #a18b84;
        font-size: 10px;
        line-height: 1.6;
    }

    .stat-footer i { color: var(--stat-color); }

    .stat-pelanggan { --stat-color: #a36e77; --stat-soft: #f5e5e7; }
    .stat-pesanan { --stat-color: #a9774b; --stat-soft: #f7ebdc; }
    .stat-proses { --stat-color: #8171ad; --stat-soft: #eee9f8; }
    .stat-selesai { --stat-color: #588873; --stat-soft: #e4f1e8; }

    /* NOTIFICATION */
    .notification-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .notification-card {
        display: flex;
        align-items: center;
        gap: 18px;
        min-width: 0;
        min-height: 130px;
        padding: 24px 26px;
        border: 1px solid var(--border);
        border-radius: 18px;
        background: var(--cream);
        box-shadow: 0 6px 20px rgba(103,75,66,.04);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .notification-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 22px rgba(103,75,66,.07);
    }

    .notification-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 51px;
        height: 51px;
        flex-shrink: 0;
        border-radius: 15px;
        background: var(--notice-soft);
        color: var(--notice-color);
        font-size: 19px;
        transition: transform .25s ease;
    }

    .notification-card:hover .notification-icon { transform: scale(1.08); }

    .notification-info { min-width: 0; }

    .notification-info span {
        display: block;
        color: #927d77;
        font-size: 12px;
        line-height: 1.6;
    }

    .notification-info strong {
        display: block;
        margin-top: 6px;
        color: var(--text);
        font-size: 29px;
        line-height: 1.3;
    }

    .notification-info small {
        display: block;
        margin-top: 6px;
        color: #a18b84;
        font-size: 10px;
        line-height: 1.7;
    }

    .notice-late { --notice-color: #b65f66; --notice-soft: #f9e6e6; }
    .notice-deadline { --notice-color: #b17c43; --notice-soft: #f8eddd; }

    /* PANELS */
    .overview-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(280px, .85fr);
        gap: 23px;
        align-items: stretch;
    }

    .panel {
        min-width: 0;
        padding: 27px;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: var(--cream);
        box-shadow: 0 6px 20px rgba(103,75,66,.04);
        transition: box-shadow .25s ease, border-color .25s ease;
    }

    .panel:hover {
        border-color: #e3cfc7;
        box-shadow: 0 10px 25px rgba(103,75,66,.06);
    }

    .panel-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 24px;
    }

    .panel-heading-icon {
        width: 45px;
        height: 45px;
        border-radius: 13px;
    }

    .panel-heading h3 {
        margin: 0;
        color: var(--text);
        font-size: 14px;
        font-weight: 800;
        line-height: 1.5;
    }

    .panel-heading p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
    }

    /* ALERT LIST */
    .alert-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .alert-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        min-height: 78px;
        padding: 17px 19px;
        border: 1px solid #f0e6e0;
        border-radius: 14px;
        background: #fffaf7;
        transition: background .2s ease, border-color .2s ease, transform .2s ease;
    }

    .alert-item:hover {
        transform: translateX(3px);
        border-color: #e5cbc4;
        background: #fff5f0;
    }

    .alert-main { min-width: 0; }

    .alert-main strong {
        display: block;
        color: #604b46;
        font-size: 12px;
        line-height: 1.6;
    }

    .alert-main span {
        display: block;
        margin-top: 6px;
        color: #99847e;
        font-size: 10px;
        line-height: 1.7;
    }

    .alert-date {
        flex-shrink: 0;
        color: #a36e77;
        font-size: 10px;
        font-weight: 800;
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

    .alert-empty i { color: #79a38a; font-size: 16px; }

    /* DONUT DAN GRAFIK PENJUALAN */
    .progress-visual-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 22px;
        align-items: center;
    }

    .donut-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 18px;
        min-width: 0;
        padding: 12px 0 18px;
    }

    .donut-chart {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 150px;
        height: 150px;
        min-width: 150px;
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
        width: 105px;
        height: 105px;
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
        font-size: 28px;
        font-weight: 800;
        line-height: 1.3;
    }

    .donut-center span {
        display: block;
        margin-top: 5px;
        color: var(--muted);
        font-size: 9px;
    }

    @keyframes donutAppear {
        from { opacity: 0; transform: scale(.82) rotate(-25deg); }
        to { opacity: 1; transform: scale(1) rotate(0); }
    }

    .donut-legend {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 15px;
        min-width: 0;
    }

    .donut-legend-item {
        display: flex;
        align-items: flex-start;
        gap: 9px;
    }

    .donut-legend-color {
        width: 10px;
        height: 10px;
        min-width: 10px;
        margin-top: 4px;
        border-radius: 4px;
    }

    .donut-legend-color.selesai { background: #b8898d; }
    .donut-legend-color.proses { background: #a88a9e; }

    .donut-legend-color.belum {
        background: #eee5df;
        border: 1px solid #dfd1ca;
    }

    .donut-legend-info span {
        display: block;
        color: #927d77;
        font-size: 10px;
        line-height: 1.5;
    }

    .donut-legend-info strong {
        display: block;
        margin-top: 4px;
        color: var(--text);
        font-size: 18px;
    }

    .donut-legend-info small {
        display: block;
        margin-top: 3px;
        color: #a18b84;
        font-size: 9px;
    }

    /* SALES CHART */
    .sales-chart-panel {
        min-width: 0;
        padding: 16px 15px;
        border: 1px solid #f0e6e0;
        border-radius: 15px;
        background: #fffaf7;
    }

    .sales-chart-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 14px;
    }

    .sales-chart-heading {
        min-width: 0;
    }

    .sales-chart-heading strong {
        display: block;
        color: #604b46;
        font-size: 12px;
        font-weight: 800;
        line-height: 1.5;
    }

    .sales-chart-heading span {
        display: block;
        margin-top: 4px;
        color: #a18b84;
        font-size: 9px;
        line-height: 1.5;
    }

    .sales-year-form { flex-shrink: 0; }

    .sales-year-select {
        max-width: 82px;
        padding: 7px 8px;
        border: 1px solid #eadbd2;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #80575d;
        font-family: inherit;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .sales-year-select:focus {
        border-color: var(--pink);
        box-shadow: 0 0 0 3px rgba(184,137,141,.12);
    }

    .sales-total-label {
        color: #a18b84;
        font-size: 9px;
    }

    .sales-total-value {
        display: block;
        margin-top: 4px;
        color: #80575d;
        font-size: 17px;
        font-weight: 800;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .sales-chart {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        align-items: end;
        gap: 5px;
        height: 155px;
        padding: 13px 0 0;
        border-bottom: 1px solid #eadbd2;
    }

    .sales-bar-column {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        min-width: 0;
        height: 100%;
        gap: 6px;
    }

    .sales-bar-value {
        width: 100%;
        min-height: 2px;
        border-radius: 5px 5px 2px 2px;
        background: linear-gradient(180deg, #d5a9a9, #a9747b);
        transition: height .5s ease, filter .2s ease;
        animation: barGrow .8s ease both;
        transform-origin: bottom;
    }

    .sales-bar-column:hover .sales-bar-value {
        filter: brightness(.92);
    }

    @keyframes barGrow {
        from { transform: scaleY(.15); opacity: .4; }
        to { transform: scaleY(1); opacity: 1; }
    }

    .sales-month-label {
        color: #9a8580;
        font-size: 8px;
        line-height: 1.3;
        text-align: center;
    }

    .sales-chart-note {
        margin-top: 10px;
        color: #a18b84;
        font-size: 9px;
        line-height: 1.6;
    }

    .sales-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 115px;
        padding: 15px;
        color: #a18b84;
        font-size: 10px;
        line-height: 1.7;
        text-align: center;
    }

    .progress-divider {
        height: 1px;
        margin: 18px 0 23px;
        background: #f0e6e0;
    }

    .mini-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .mini-stat {
        padding: 17px;
        border: 1px solid #f0e6e0;
        border-radius: 14px;
        background: #fffaf7;
        transition: background .2s ease, transform .2s ease;
    }

    .mini-stat:hover {
        transform: translateY(-3px);
        background: #fff5f0;
    }

    .mini-stat span {
        display: block;
        color: #927d77;
        font-size: 11px;
        line-height: 1.6;
    }

    .mini-stat strong {
        display: block;
        margin-top: 8px;
        color: var(--text);
        font-size: 24px;
    }

    /* QUICK ACTIONS */
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .quick-action {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        min-width: 0;
        min-height: 140px;
        padding: 18px;
        border: 1px solid var(--border);
        border-radius: 15px;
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
        width: 42px;
        height: 42px;
        margin-bottom: 15px;
        border-radius: 12px;
        background: #f3e2e2;
        color: #98676d;
        font-size: 17px;
        transition: transform .25s ease;
    }

    .quick-action:hover .quick-action-icon {
        transform: scale(1.08) rotate(-5deg);
    }

    .quick-action strong {
        color: #604b46;
        font-size: 12px;
        line-height: 1.6;
    }

    .quick-action span {
        margin-top: 6px;
        color: #99847e;
        font-size: 10px;
        line-height: 1.7;
    }

    /* TABLE */
    .table-wrapper {
        width: 100%;
        overflow-x: auto;
        border-radius: 12px;
    }

    .dashboard-table {
        width: 100%;
        min-width: 650px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .dashboard-table thead th {
        padding: 16px 18px;
        border-bottom: 1px solid var(--border);
        background: #fff5f0;
        color: #927d77;
        font-size: 10px;
        font-weight: 800;
        text-align: left;
        white-space: nowrap;
    }

    .dashboard-table thead th:first-child { border-radius: 11px 0 0 0; }
    .dashboard-table thead th:last-child { border-radius: 0 11px 0 0; }

    .dashboard-table tbody td {
        padding: 17px 18px;
        border-bottom: 1px solid #f3ebe6;
        color: #604b46;
        font-size: 11px;
        line-height: 1.7;
        vertical-align: middle;
    }

    .dashboard-table tbody tr { transition: background .2s ease; }
    .dashboard-table tbody tr:last-child td { border-bottom: none; }
    .dashboard-table tbody tr:hover { background: #fffaf7; }

    .customer-cell strong {
        display: block;
        color: var(--text);
        font-size: 11px;
    }

    .customer-cell small {
        display: block;
        margin-top: 5px;
        color: #a18b84;
        font-size: 10px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-menunggu { color: #a9774b; background: #f7ebdc; }
    .status-proses { color: #8171ad; background: #eee9f8; }
    .status-selesai { color: #588873; background: #e4f1e8; }

    .empty-table {
        padding: 35px !important;
        color: #99847e !important;
        text-align: center;
    }

    .table-footer {
        display: flex;
        justify-content: flex-end;
        padding-top: 20px;
        margin-top: 8px;
        border-top: 1px solid #f0e6e0;
    }

    .table-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #98676d;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition: gap .2s ease, color .2s ease;
    }

    .table-link:hover {
        gap: 13px;
        color: var(--pink-deep);
    }

    /* RESPONSIVE */
    @media (max-width: 1200px) {
        .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .overview-grid { grid-template-columns: 1fr; gap: 20px; }
    }

    @media (max-width: 900px) {
        .progress-visual-grid {
            grid-template-columns: 1fr;
        }

        .donut-content {
            justify-content: space-around;
        }

        .sales-chart-panel {
            padding: 18px;
        }
    }

    @media (max-width: 800px) {
        .dashboard { gap: 27px; }

        .dashboard-welcome {
            min-height: 155px;
            padding: 25px 26px;
        }

        .welcome-decoration {
            width: 82px;
            height: 82px;
            margin-right: 5px;
        }

        .welcome-decoration i { font-size: 34px; }
        .panel { padding: 23px; }
    }

    @media (max-width: 600px) {
        .notification-grid {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .notification-card {
            min-height: 110px;
            padding: 19px;
        }

        .donut-content {
            flex-direction: column;
            gap: 25px;
        }

        .donut-chart {
            width: 175px;
            height: 175px;
            min-width: 175px;
        }

        .donut-chart::before {
            width: 122px;
            height: 122px;
        }

        .donut-legend {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }
    }

    @media (max-width: 520px) {
        .dashboard { gap: 24px; }

        .dashboard-welcome {
            min-height: auto;
            padding: 24px 21px;
            border-radius: 18px;
        }

        .welcome-label {
            margin-bottom: 12px;
            font-size: 9px;
        }

        .welcome-text h2 { font-size: 1.4rem; }

        .welcome-text p {
            font-size: .8rem;
            line-height: 1.7;
        }

        .welcome-decoration { display: none; }

        .section-header { margin-bottom: 18px; }
        .section-heading { gap: 11px; }

        .section-heading-icon {
            width: 40px;
            height: 40px;
        }

        .section-heading h2 { font-size: 14px; }
        .section-heading p { font-size: 10px; }
        .section-date { display: none; }

        .stats-grid { gap: 12px; }

        .stat-card {
            padding: 18px 15px;
            border-radius: 15px;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            font-size: 16px;
        }

        .stat-tag {
            padding: 6px 8px;
            font-size: 8px;
        }

        .stat-label {
            margin-top: 18px;
            font-size: 10px;
        }

        .stat-number { font-size: 25px; }
        .stat-footer { margin-top: 11px; font-size: 9px; }

        .panel {
            padding: 18px;
            border-radius: 16px;
        }

        .panel-heading {
            gap: 11px;
            margin-bottom: 19px;
        }

        .panel-heading-icon {
            width: 39px;
            height: 39px;
        }

        .quick-actions { gap: 11px; }

        .quick-action {
            min-height: 128px;
            padding: 14px;
        }

        .quick-action strong { font-size: 11px; }

        .mini-stats { gap: 10px; }
        .mini-stat { padding: 13px; }
        .mini-stat strong { font-size: 21px; }

        .alert-item {
            align-items: flex-start;
            flex-direction: column;
            gap: 9px;
            padding: 15px;
        }

        .alert-date { text-align: left; }

        .sales-chart { gap: 3px; height: 135px; }
        .sales-month-label { font-size: 7px; }
        .sales-chart-panel { padding: 14px 10px; }
        .sales-chart-heading strong { font-size: 11px; }
        .sales-total-value { font-size: 15px; }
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

            {{-- PROGRES PESANAN DAN GRAFIK PENJUALAN --}}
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

                    {{-- GRAFIK PENJUALAN BULANAN --}}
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
                                        <strong>{{ $pesanan->nama ?? 'Pelanggan' }}</strong>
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

</div>

@endsection
