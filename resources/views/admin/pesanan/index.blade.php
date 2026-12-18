
@extends('layouts.admin')

@section('title', 'Data Pesanan - JAITIN')
@section('page-title', 'Data Pesanan')
@section('page-description', 'Kelola data pesanan pelanggan JAITIN.')

@section('styles')
<style>
    :root {
        --order-primary: #b8898d;
        --order-dark: #96696e;
        --order-deep: #80575d;
        --order-pink: #f5e7e7;
        --order-cream: #fffaf5;
        --order-text: #493936;
        --order-muted: #927f7b;
        --order-border: #eadbd2;
        --order-shadow: 0 10px 30px rgba(103,72,65,.055);
    }

    .order-page,
    .order-page *,
    .order-page *::before,
    .order-page *::after {
        box-sizing: border-box;
    }

    .order-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        color: var(--order-text);
        animation: orderPageEnter .65s ease both;
    }

    @keyframes orderPageEnter {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* =========================
       BANNER
    ========================= */

    .order-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        min-height: 185px;
        padding: 30px;
        border-radius: 22px;
        background: linear-gradient(
            115deg,
            #a9747b 0%,
            #b8898d 52%,
            #d6a9a4 100%
        );
        color: #fffaf5;
        box-shadow: 0 12px 28px rgba(153,103,109,.16);
        isolation: isolate;
    }

    .order-hero::before,
    .order-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 50%;
        pointer-events: none;
        animation: heroCircleFloat 8s ease-in-out infinite;
    }

    .order-hero::before {
        width: 270px;
        height: 270px;
        right: 100px;
        top: -185px;
    }

    .order-hero::after {
        width: 200px;
        height: 200px;
        right: -45px;
        bottom: -130px;
        animation-delay: -3s;
    }

    @keyframes heroCircleFloat {
        0%, 100% { transform: translateY(0) rotate(0); }
        50% { transform: translateY(12px) rotate(8deg); }
    }

    .hero-content {
        position: relative;
        z-index: 1;
        min-width: 0;
        animation: heroTextEnter .75s ease both;
    }

    @keyframes heroTextEnter {
        from { opacity: 0; transform: translateX(-15px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 13px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        color: #fffaf5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
    }

    .hero-content h2 {
        margin: 0 0 9px;
        color: #fffaf5;
        font-family: inherit;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.3;
    }

    .hero-content p {
        max-width: 510px;
        margin: 0;
        color: rgba(255,250,245,.91);
        font-family: inherit;
        font-size: .87rem;
        line-height: 1.8;
    }

    .hero-decoration {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 94px;
        height: 94px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 27px;
        background: rgba(255,255,255,.13);
        transform: rotate(-7deg);
        animation: decorationFloat 4s ease-in-out infinite;
    }

    .hero-decoration i {
        color: #fffaf5;
        font-size: 39px;
        transform: rotate(7deg);
    }

    @keyframes decorationFloat {
        0%, 100% { transform: translateY(0) rotate(-7deg); }
        50% { transform: translateY(-8px) rotate(-3deg); }
    }

    /* =========================
       STATISTIK
    ========================= */

    .order-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0,1fr));
        gap: 17px;
        width: 100%;
        min-width: 0;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        padding: 21px 19px;
        border: 1px solid var(--order-border);
        border-radius: 18px;
        background: var(--order-cream);
        box-shadow: var(--order-shadow);
        animation: statEnter .65s ease both;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .stat-card:nth-child(1) { animation-delay: .08s; }
    .stat-card:nth-child(2) { animation-delay: .15s; }
    .stat-card:nth-child(3) { animation-delay: .22s; }
    .stat-card:nth-child(4) { animation-delay: .29s; }

    @keyframes statEnter {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #d9b8b2;
        box-shadow: 0 15px 32px rgba(103,72,65,.10);
    }

    .stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 47px;
        height: 47px;
        border-radius: 14px;
        background: #f5e7e7;
        color: #96696e;
        font-size: 18px;
        transition: transform .25s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.08) rotate(-5deg);
    }

    .stat-icon.orange {
        background: #f9eadb;
        color: #a7784e;
    }

    .stat-icon.blue {
        background: #e6edf5;
        color: #5c7695;
    }

    .stat-icon.green {
        background: #e6f1e5;
        color: #5c805e;
    }

    .stat-info {
        min-width: 0;
    }

    .stat-info span {
        display: block;
        margin-bottom: 7px;
        color: var(--order-muted);
        font-size: 11px;
        font-weight: 650;
        line-height: 1.5;
    }

    .stat-info strong {
        display: block;
        color: var(--order-text);
        font-size: 25px;
        font-weight: 850;
        line-height: 1.1;
    }

    /* =========================
       ALERT
    ========================= */

    .alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        border-radius: 14px;
        font-size: 12px;
        line-height: 1.7;
        animation: alertEnter .4s ease both;
    }

    @keyframes alertEnter {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .alert > i {
        margin-top: 2px;
        font-size: 16px;
        flex-shrink: 0;
    }

    .alert-success {
        background: #edf6ed;
        color: #426b47;
        border: 1px solid #d5e8d4;
    }

    .alert-error {
        background: #fff0ef;
        color: #985052;
        border: 1px solid #f0d3d1;
    }

    .alert-error ul {
        margin-top: 7px;
        padding-left: 19px;
    }

    /* =========================
       FILTER TANGGAL
    ========================= */

    .date-filter {
        width: 100%;
        padding: 23px 25px;
        border: 1px solid var(--order-border);
        border-radius: 19px;
        background: linear-gradient(110deg,#fffaf6,#fffdfb);
        box-shadow: var(--order-shadow);
        animation: sectionEnter .65s ease .2s both;
    }

    @keyframes sectionEnter {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .date-filter-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .date-filter-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 13px;
        background: #f5e7e7;
        color: #96696e;
        font-size: 17px;
    }

    .date-filter-heading strong {
        display: block;
        color: var(--order-text);
        font-size: 14px;
        font-weight: 800;
    }

    .date-filter-heading small {
        display: block;
        margin-top: 5px;
        color: var(--order-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .date-filter-form {
        display: flex;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 14px;
    }

    .date-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex: 0 1 230px;
        min-width: 0;
    }

    .date-field label {
        color: #806761;
        font-size: 11px;
        font-weight: 750;
    }

    .date-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .date-input-wrap > i {
        position: absolute;
        left: 13px;
        z-index: 1;
        color: #b8898d;
        font-size: 13px;
        pointer-events: none;
    }

    .date-field input {
        width: 100%;
        min-width: 0;
        height: 45px;
        padding: 0 12px 0 37px;
        border: 1px solid #eaded8;
        border-radius: 11px;
        outline: none;
        background: #fff;
        color: var(--order-text);
        font-family: inherit;
        font-size: 12px;
        cursor: pointer;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .date-field input:focus {
        border-color: var(--order-primary);
        box-shadow: 0 0 0 3px rgba(184,137,141,.13);
    }

    .date-filter-actions {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .btn-filter,
    .btn-reset-filter {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 45px;
        padding: 0 18px;
        border: 0;
        border-radius: 11px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
        transition: .22s ease;
        white-space: nowrap;
    }

    .btn-filter {
        background: linear-gradient(120deg,#b8898d,#a7747a);
        color: #fff;
        box-shadow: 0 4px 10px rgba(184,137,141,.18);
    }

    .btn-filter:hover {
        background: #96696e;
        transform: translateY(-2px);
        box-shadow: 0 7px 15px rgba(150,105,110,.2);
    }

    .btn-reset-filter {
        border: 1px solid #eaded8;
        background: #fff;
        color: #927f7b;
    }

    .btn-reset-filter:hover {
        border-color: #d9b8b2;
        background: #fff4ef;
        color: #96696e;
        transform: translateY(-2px);
    }

    /* =========================
       INFORMASI FILTER
    ========================= */

    .filter-result {
        display: none;
        padding: 12px 17px;
        border-bottom: 1px solid var(--order-border);
        background: #fffaf6;
        color: #927f7b;
        font-size: 11px;
        line-height: 1.6;
    }

    .filter-result strong {
        color: #96696e;
    }

    /* =========================
       PANEL TABEL
    ========================= */

    .table-box {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--order-border);
        border-radius: 20px;
        background: var(--order-cream);
        box-shadow: var(--order-shadow);
        animation: sectionEnter .7s ease .28s both;
    }

    .table-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 23px 25px;
        border-bottom: 1px solid var(--order-border);
    }

    .table-title {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .table-title-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 45px;
        height: 45px;
        border-radius: 14px;
        background: var(--order-pink);
        color: var(--order-dark);
        font-size: 18px;
    }

    .table-title h3 {
        margin: 0 0 5px;
        color: var(--order-text);
        font-size: 15px;
        font-weight: 800;
    }

    .table-title p {
        margin: 0;
        color: var(--order-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .table-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        flex-shrink: 0;
        border: 1px solid #ead5d6;
        border-radius: 30px;
        background: #f8ebeb;
        color: #8d5f65;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .table-tools {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 18px 25px;
    }

    .table-description {
        margin: 0;
        color: var(--order-muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .table-description i {
        margin-right: 5px;
        color: #b8898d;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 10px;
        width: min(100%,320px);
        min-width: 0;
        padding: 12px 14px;
        border: 1px solid #eaded8;
        border-radius: 11px;
        background: #fff;
        color: #a17d7c;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .search-box:focus-within {
        border-color: var(--order-primary);
        box-shadow: 0 0 0 3px rgba(184,137,141,.13);
    }

    .search-box input {
        width: 100%;
        min-width: 0;
        border: 0;
        outline: none;
        background: transparent;
        color: var(--order-text);
        font-family: inherit;
        font-size: 12px;
    }

    .search-box input::placeholder {
        color: #b4a09a;
    }

    /* =========================
       TABEL RESPONSIF
    ========================= */

    .table-responsive {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        border-top: 1px solid var(--order-border);
        scrollbar-width: thin;
        scrollbar-color: #c9a5a5 #f7eeea;
    }

    .table-responsive::-webkit-scrollbar {
        height: 7px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #f7eeea;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #c9a5a5;
        border-radius: 10px;
    }

    .order-table {
        width: 100%;
        min-width: 1250px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .order-table thead th {
        padding: 15px;
        background: #f8efea;
        color: #806761;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .55px;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid var(--order-border);
    }

    .order-table tbody td {
        padding: 16px 15px;
        color: #705b55;
        font-size: 12px;
        line-height: 1.6;
        vertical-align: middle;
        border-bottom: 1px solid #f1e8e3;
    }

    .order-table tbody tr {
        transition: background .2s ease;
    }

    .order-table tbody tr:hover {
        background: #fff4ef;
    }

    .order-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .number-cell {
        color: #b1948e !important;
        font-weight: 750;
    }

    .order-id {
        display: inline-block;
        padding: 6px 10px;
        border: 1px solid #eadcda;
        border-radius: 8px;
        background: #fff;
        color: #8c6768;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .customer-profile {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 160px;
    }

    .customer-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 39px;
        height: 39px;
        border: 1px solid #ead5d6;
        border-radius: 12px;
        background: linear-gradient(145deg,#f7e8e8,#f0dada);
        color: #94656b;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .customer-profile strong {
        display: block;
        max-width: 170px;
        color: var(--order-text);
        font-size: 12px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .customer-profile small {
        display: block;
        margin-top: 3px;
        color: #aa9690;
        font-size: 10px;
    }

    .clothing-cell {
        color: var(--order-text);
        font-weight: 650;
    }

    .quantity-badge {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-width: 31px;
        padding: 5px 8px;
        border-radius: 9px;
        background: #f4e9e3;
        color: #8e6d60;
        font-size: 11px;
        font-weight: 750;
    }

    .date-cell {
        min-width: 110px;
        white-space: nowrap;
    }

    .date-cell i {
        margin-right: 5px;
        color: #b38b88;
        font-size: 11px;
    }

    .price-cell {
        color: #79575a !important;
        font-weight: 800;
        white-space: nowrap;
    }

    /* STATUS */

    .status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-menunggu {
        background: #fbefd9;
        color: #98713e;
    }

    .status-proses {
        background: #f1e2e7;
        color: #936070;
    }

    .status-selesai {
        background: #e6f2e5;
        color: #547a56;
    }

    .status-diambil {
        background: #e6edf5;
        color: #597594;
    }

    .status-lain {
        background: #eee8f5;
        color: #78638e;
    }

    /* =========================
       AKSI
    ========================= */

    .action-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        white-space: nowrap;
    }

    .action-group form {
        display: flex;
        margin: 0;
    }

    .btn-action {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 37px;
        height: 37px;
        padding: 0;
        border: 0;
        border-radius: 10px;
        color: #fff;
        text-decoration: none;
        font-family: inherit;
        font-size: 0;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: transform .22s ease, box-shadow .22s ease, filter .22s ease;
        flex-shrink: 0;
    }

    .btn-action i {
        font-size: 13px;
        line-height: 1;
    }

    .btn-action:hover {
        transform: translateY(-3px);
        filter: brightness(.96);
        box-shadow: 0 5px 12px rgba(103,72,65,.15);
    }

    .btn-edit {
        background: #c49a9b;
    }

    .btn-revisi {
        background: #b89b7d;
    }

    .btn-hapus {
        background: #986c72;
    }

    /* =========================
       DATA KOSONG
    ========================= */

    .empty {
        padding: 58px 20px !important;
        text-align: center;
    }

    .empty-illustration {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 70px;
        height: 70px;
        margin: 0 auto 16px;
        border-radius: 22px;
        background: #f6e8e6;
        color: #b8898d;
        font-size: 28px;
    }

    .empty strong {
        display: block;
        margin-bottom: 7px;
        color: var(--order-text);
        font-size: 14px;
    }

    .empty p {
        margin: 0;
        color: var(--order-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .no-search-results {
        display: none;
        padding: 32px 15px;
        color: var(--order-muted);
        text-align: center;
        font-size: 12px;
    }

    .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 15px 25px;
        border-top: 1px solid var(--order-border);
        background: #fffaf6;
        color: var(--order-muted);
        font-size: 11px;
    }

    .table-footer i {
        margin-right: 5px;
        color: #b8898d;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width:1200px) {
        .order-stats {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }
    }

    @media (max-width:700px) {
        .order-page {
            gap: 17px;
        }

        .order-hero {
            align-items: flex-start;
            flex-direction: column;
            min-height: 0;
            padding: 24px 22px;
            border-radius: 18px;
        }

        .hero-content {
            padding-right: 35px;
        }

        .hero-content h2 {
            font-size: 1.45rem;
        }

        .hero-content p {
            font-size: .8rem;
        }

        .hero-decoration {
            position: absolute;
            top: 19px;
            right: 17px;
            width: 55px;
            height: 55px;
            border-radius: 16px;
            opacity: .65;
        }

        .hero-decoration i {
            font-size: 24px;
        }

        .order-stats {
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 11px;
        }

        .stat-card {
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
            padding: 15px;
            border-radius: 15px;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            border-radius: 11px;
            font-size: 15px;
        }

        .stat-info span {
            font-size: 10px;
        }

        .stat-info strong {
            font-size: 21px;
        }

        .date-filter {
            padding: 19px 17px;
        }

        .date-filter-heading {
            margin-bottom: 16px;
        }

        .date-filter-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .date-field {
            max-width: none;
            flex: 1 1 auto;
            width: 100%;
        }

        .date-filter-actions {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .btn-filter,
        .btn-reset-filter {
            width: 100%;
            padding: 0 10px;
        }

        .table-top {
            align-items: flex-start;
            padding: 17px;
        }

        .table-title {
            gap: 9px;
        }

        .table-title-icon {
            width: 38px;
            height: 38px;
            font-size: 15px;
        }

        .table-title h3 {
            font-size: 13px;
        }

        .table-title p {
            font-size: 10px;
        }

        .table-count {
            padding: 7px 9px;
            font-size: 10px;
        }

        .table-tools {
            align-items: stretch;
            flex-direction: column;
            gap: 13px;
            padding: 16px 17px;
        }

        .table-description {
            font-size: 10px;
        }

        .search-box {
            width: 100%;
            padding: 12px;
        }

        .table-footer {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
            padding: 14px 17px;
        }
    }

    @media (max-width:380px) {
        .order-hero {
            padding: 19px;
        }

        .hero-content h2 {
            font-size: 1.3rem;
        }

        .order-stats {
            gap: 8px;
        }

        .stat-card {
            padding: 11px;
        }

        .stat-info span {
            font-size: 9px;
        }

        .stat-info strong {
            font-size: 19px;
        }

        .table-top {
            flex-wrap: wrap;
        }

        .table-count {
            margin-left: 46px;
        }

        .date-filter-form {
            grid-template-columns: 1fr;
        }

        .date-filter-actions {
            grid-column: auto;
        }
    }

    @media (prefers-reduced-motion:reduce) {
        .order-page *,
        .order-page *::before,
        .order-page *::after {
            transition: none !important;
            animation: none !important;
            scroll-behavior: auto !important;
        }
    }


/* =====================================================
   PENYEMPURNAAN TAMPILAN HALAMAN DATA PESANAN JAITIN
===================================================== */

/* Jarak keseluruhan halaman */
.order-page {
    padding-top: 35px;
    padding-bottom: 35px;
    gap: 30px;
}

/* Banner utama */
.order-hero {
    min-height: 195px;
    padding: 34px 38px;
    border: 1px solid rgba(255,255,255,.25);
    box-shadow: 0 15px 35px rgba(153,103,109,.17);
}

.hero-label {
    font-size: 10px;
    letter-spacing: 1.4px;
}

.hero-content h2 {
    font-size: clamp(1.6rem, 3vw, 2.15rem);
    letter-spacing: -.6px;
}

.hero-content p {
    font-size: .9rem;
    line-height: 1.9;
}

/* Kartu statistik */
.order-stats {
    gap: 20px;
}

.stat-card {
    position: relative;
    overflow: hidden;
    min-height: 112px;
    padding: 23px;
    border-radius: 20px;
    background: linear-gradient(145deg, #fffdfb, #fff8f4);
    box-shadow: 0 8px 25px rgba(103,72,65,.055);
}

.stat-card::after {
    content: "";
    position: absolute;
    width: 95px;
    height: 95px;
    right: -42px;
    bottom: -53px;
    border-radius: 50%;
    background: rgba(184,137,141,.07);
    pointer-events: none;
}

.stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 16px;
    font-size: 19px;
}

.stat-info span {
    font-size: 12px;
    margin-bottom: 8px;
}

.stat-info strong {
    font-size: 27px;
}

/* Notifikasi */
.alert {
    padding: 17px 20px;
    border-radius: 16px;
    box-shadow: 0 5px 16px rgba(103,72,65,.035);
}

/* Filter tanggal */
.date-filter {
    padding: 27px 29px;
    border-radius: 21px;
    background: linear-gradient(135deg, #fffaf6, #fffdfb);
    box-shadow: 0 10px 28px rgba(103,72,65,.055);
}

.date-filter-heading {
    margin-bottom: 23px;
}

.date-filter-icon {
    width: 48px;
    height: 48px;
    border-radius: 15px;
    font-size: 19px;
}

.date-filter-heading strong {
    font-size: 15px;
}

.date-filter-heading small {
    font-size: 12px;
}

.date-filter-form {
    gap: 17px;
}

.date-field {
    flex-basis: 245px;
}

.date-field label {
    font-size: 12px;
}

.date-field input {
    height: 47px;
    border-radius: 12px;
    font-size: 13px;
}

.btn-filter,
.btn-reset-filter {
    height: 47px;
    padding: 0 20px;
    border-radius: 12px;
    font-size: 12px;
}

/* Panel tabel */
.table-box {
    border-radius: 21px;
    box-shadow: 0 10px 30px rgba(103,72,65,.06);
}

.table-top {
    padding: 25px 28px;
    background: linear-gradient(110deg, #fffaf6, #fffdfb);
}

.table-title-icon {
    width: 49px;
    height: 49px;
    border-radius: 15px;
}

.table-title h3 {
    font-size: 16px;
}

.table-title p {
    font-size: 12px;
}

.table-count {
    padding: 9px 14px;
    font-size: 12px;
}

.table-tools {
    padding: 20px 28px;
}

.table-description {
    font-size: 12px;
}

.search-box {
    width: min(100%, 350px);
    padding: 13px 15px;
    border-radius: 12px;
}

.search-box input {
    font-size: 13px;
}

/* Header tabel */
.order-table thead th {
    padding: 17px 16px;
    font-size: 10px;
    letter-spacing: .7px;
    background: #f7ece8;
}

.order-table tbody td {
    padding: 18px 16px;
    font-size: 12px;
}

.order-table tbody tr:hover {
    background: #fff5f1;
}

/* Profil pelanggan */
.customer-avatar {
    width: 42px;
    height: 42px;
    border-radius: 13px;
}

.customer-profile strong {
    font-size: 12px;
}

/* Badge status */
.status {
    padding: 8px 12px;
    font-size: 10px;
}

/* Tombol aksi */
.btn-action {
    width: 39px;
    height: 39px;
    border-radius: 11px;
}

/* Footer tabel */
.table-footer {
    padding: 17px 28px;
    background: #fffaf6;
    font-size: 11px;
}

/* Hover lebih halus */
.stat-card,
.date-filter,
.table-box {
    transition: box-shadow .25s ease, border-color .25s ease;
}

.date-filter:hover,
.table-box:hover {
    border-color: #e2c9c4;
}

/* Tablet */
@media (max-width: 1200px) {
    .order-page {
        padding-top: 28px;
        gap: 25px;
    }
}

/* Mobile */
@media (max-width: 700px) {
    .order-page {
        padding-top: 22px;
        padding-bottom: 24px;
        gap: 21px;
    }

    .order-hero {
        min-height: 170px;
        padding: 25px 22px;
    }

    .order-stats {
        gap: 12px;
    }

    .stat-card {
        min-height: 105px;
        padding: 15px;
    }

    .date-filter {
        padding: 20px 17px;
    }

    .table-top {
        padding: 18px 17px;
    }

    .table-tools {
        padding: 17px;
    }

    .table-footer {
        padding: 15px 17px;
    }
}

/* Mobile kecil */
@media (max-width: 380px) {
    .order-page {
        padding-top: 17px;
        gap: 18px;
    }

    .order-hero {
        padding: 20px 17px;
    }

    .stat-card {
        min-height: 100px;
        padding: 12px;
    }
}

/* Pusatkan seluruh menu filter tanggal */
.date-filter-heading {
    justify-content: center;
    text-align: center;
}



.date-filter-form {
    justify-content: center;
}

.date-field {
    flex: 0 1 245px;
}

.date-filter-actions {
    justify-content: center;
}

/* Tampilan mobile */
@media (max-width: 700px) {
    .date-filter-heading {
        justify-content: center;
        text-align: left;
    }

    .date-filter-form {
        justify-content: center;
    }

    .date-filter-actions {
        justify-content: center;
    }
}
</style>
@endsection

@section('content')
<div class="order-page">

    {{-- HEADER --}}
    <section class="order-hero">
        <div class="hero-content">
            <div class="hero-label">
                <i class="fa-solid fa-scissors"></i>
                MANAJEMEN PESANAN
            </div>

            <h2>Data Pesanan</h2>

            <p>
                Pantau pesanan jahitan, status pengerjaan, tenggat waktu,
                dan total biaya pelanggan dalam satu tempat.
            </p>
        </div>

        <div class="hero-decoration" aria-hidden="true">
            <i class="fa-solid fa-clipboard-check"></i>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error" role="alert">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <div>
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @php
        $semuaPesanan = $pesanan;

        $jumlahMenunggu = $semuaPesanan->filter(function ($item) {
            $status = strtolower(trim($item->status_pengerjaan ?? 'menunggu produksi'));

            return in_array($status, [
                'menunggu',
                'menunggu produksi',
                'menunggu diproses',
                'pending',
                'baru',
            ]);
        })->count();

        $jumlahProses = $semuaPesanan->filter(function ($item) {
            $status = strtolower(trim($item->status_pengerjaan ?? ''));

            return in_array($status, [
                'sedang dipotong',
                'sedang menjahit',
                'finishing',
                'quality check',
                'sedang dikerjakan',
                'dalam pengerjaan',
                'diproses',
            ]);
        })->count();

        $jumlahSelesai = $semuaPesanan->filter(function ($item) {
            $status = strtolower(trim($item->status_pengerjaan ?? ''));

            return in_array($status, [
                'siap diambil',
                'sudah diambil',
                'selesai',
                'diambil',
            ]);
        })->count();
    @endphp

    {{-- STATISTIK --}}
    <section class="order-stats">

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div class="stat-info">
                <span>Total Pesanan</span>
                <strong>{{ $semuaPesanan->count() }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div class="stat-info">
                <span>Menunggu</span>
                <strong>{{ $jumlahMenunggu }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fa-solid fa-person-digging"></i>
            </div>
            <div class="stat-info">
                <span>Sedang Diproses</span>
                <strong>{{ $jumlahProses }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="stat-info">
                <span>Selesai / Diambil</span>
                <strong>{{ $jumlahSelesai }}</strong>
            </div>
        </div>

    </section>

    {{-- FILTER TANGGAL PESANAN --}}
    <section class="date-filter">

        <div class="date-filter-heading">
            <div class="date-filter-icon">
                <i class="fa-regular fa-calendar-days"></i>
            </div>

            <div>
                <strong>Filter Tanggal Pesanan</strong>
                <small>
                    Pilih rentang tanggal untuk melihat pesanan berdasarkan tanggal masuk.
                </small>
            </div>
        </div>

        <div class="date-filter-form">

            <div class="date-field">
                <label for="startDate">Tanggal Mulai</label>

                <div class="date-input-wrap">
                    <i class="fa-regular fa-calendar"></i>
                    <input type="date" id="startDate" aria-label="Tanggal mulai">
                </div>
            </div>

            <div class="date-field">
                <label for="endDate">Tanggal Akhir</label>

                <div class="date-input-wrap">
                    <i class="fa-regular fa-calendar-check"></i>
                    <input type="date" id="endDate" aria-label="Tanggal akhir">
                </div>
            </div>

            <div class="date-filter-actions">
                <button type="button" class="btn-filter" id="applyDateFilter">
                    <i class="fa-solid fa-filter"></i>
                    Terapkan Filter
                </button>

                <button type="button" class="btn-reset-filter" id="resetDateFilter">
                    <i class="fa-solid fa-rotate-left"></i>
                    Reset
                </button>
            </div>

        </div>
    </section>

    {{-- TABEL PESANAN --}}
    <section class="table-box">

        <div class="table-top">
            <div class="table-title">
                <div class="table-title-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>

                <div>
                    <h3>Daftar Pesanan Pelanggan</h3>
                    <p>Informasi pesanan dan progres pengerjaan jahitan.</p>
                </div>
            </div>

            <span class="table-count">
                <i class="fa-solid fa-database"></i>
                {{ $semuaPesanan->count() }} pesanan
            </span>
        </div>

        {{-- INFORMASI FILTER AKTIF --}}
        <div class="filter-result" id="dateFilterResult"></div>

        {{-- PENCARIAN --}}
        <div class="table-tools">
            <p class="table-description">
                <i class="fa-solid fa-circle-info"></i>
                Cari berdasarkan pelanggan, pakaian, tanggal, atau status.
            </p>

            <label class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="search"
                    id="orderSearch"
                    placeholder="Cari data pesanan..."
                    aria-label="Cari data pesanan"
                    autocomplete="off"
                >
            </label>
        </div>

        {{-- TABEL --}}
        <div class="table-responsive">
            <table class="order-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Jenis Pakaian</th>
                        <th>Jumlah</th>
                        <th>Tanggal Pesan</th>
                        <th>Tanggal Harapan</th>
                        <th>Estimasi Selesai</th>
                        <th>Status</th>
                        <th>Total Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="orderTableBody">

                    @forelse ($semuaPesanan as $item)

                        @php
                            $statusPengerjaan = trim(
                                $item->status_pengerjaan ?? 'Menunggu Produksi'
                            );

                            $statusLower = strtolower($statusPengerjaan);

                            if (in_array($statusLower, ['sudah diambil', 'diambil'])) {
                                $statusClass = 'status-diambil';
                            } elseif (in_array($statusLower, ['siap diambil', 'selesai'])) {
                                $statusClass = 'status-selesai';
                            } elseif (in_array($statusLower, [
                                'sedang dipotong',
                                'sedang menjahit',
                                'finishing',
                                'quality check',
                                'sedang dikerjakan',
                                'dalam pengerjaan',
                                'diproses',
                            ])) {
                                $statusClass = 'status-proses';
                            } elseif (in_array($statusLower, [
                                'menunggu',
                                'menunggu produksi',
                                'menunggu diproses',
                                'pending',
                                'baru',
                            ])) {
                                $statusClass = 'status-menunggu';
                            } else {
                                $statusClass = 'status-lain';
                            }

                            $namaPelanggan = $item->user->nama
                                ?? $item->user->name
                                ?? 'Pelanggan';

                            $inisial = \Illuminate\Support\Str::substr(
                                trim($namaPelanggan),
                                0,
                                1
                            );

                            $tanggalPesanFilter = $item->tanggal_pesan
                                ? \Carbon\Carbon::parse($item->tanggal_pesan)->format('Y-m-d')
                                : '';
                        @endphp

                        <tr
                            class="order-row"
                            data-order-date="{{ $tanggalPesanFilter }}"
                        >
                            <td class="number-cell">{{ $loop->iteration }}</td>

                            <td>
                                <span class="order-id">
                                    #{{ $item->id_pesanan }}
                                </span>
                            </td>

                            <td>
                                <div class="customer-profile">
                                    <div class="customer-avatar">
                                        {{ $inisial }}
                                    </div>

                                    <div>
                                        <strong>{{ $namaPelanggan }}</strong>
                                        <small>Pelanggan JAITIN</small>
                                    </div>
                                </div>
                            </td>

                            <td class="clothing-cell">
                                {{ $item->jenis_pakaian ?? '-' }}
                            </td>

                            <td>
                                <span class="quantity-badge">
                                    {{ $item->jumlah ?? 0 }} pcs
                                </span>
                            </td>

                            <td class="date-cell">
                                @if ($item->tanggal_pesan)
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ \Carbon\Carbon::parse($item->tanggal_pesan)->format('d-m-Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="date-cell">
                                @if ($item->tanggal_harapan)
                                    <i class="fa-regular fa-calendar-check"></i>
                                    {{ \Carbon\Carbon::parse($item->tanggal_harapan)->format('d-m-Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="date-cell">
                                @if ($item->estimasi_selesai)
                                    <i class="fa-regular fa-clock"></i>
                                    {{ \Carbon\Carbon::parse($item->estimasi_selesai)->format('d-m-Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ $statusPengerjaan }}
                                </span>
                            </td>

                            <td class="price-cell">
                                Rp {{ number_format($item->total_harga ?? 0, 0, ',', '.') }}
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="action-group">

                                    <a
                                        href="{{ route('admin.pesanan.edit', $item->id_pesanan) }}"
                                        class="btn-action btn-edit"
                                        title="Edit Harga"
                                        aria-label="Edit Harga"
                                    >
                                        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                    </a>

                                    <a
                                        href="{{ route('admin.revisi.index', $item->id_pesanan) }}"
                                        class="btn-action btn-revisi"
                                        title="Revisi Pesanan"
                                        aria-label="Revisi Pesanan"
                                    >
                                        <i class="fa-solid fa-rotate" aria-hidden="true"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.pesanan.destroy', $item->id_pesanan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus pesanan ini? Tindakan ini tidak dapat dibatalkan.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-action btn-hapus"
                                            title="Hapus Pesanan"
                                            aria-label="Hapus Pesanan"
                                        >
                                            <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="11" class="empty">
                                <div class="empty-illustration">
                                    <i class="fa-solid fa-box-open"></i>
                                </div>

                                <strong>Belum ada data pesanan</strong>
                                <p>Pesanan pelanggan yang masuk akan ditampilkan di sini.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

            <div class="no-search-results" id="noOrderResults">
                <i class="fa-solid fa-magnifying-glass" style="margin-right:6px;"></i>
                Pesanan yang kamu cari tidak ditemukan.
            </div>
        </div>

        <div class="table-footer">
            <span>
                <i class="fa-solid fa-scissors"></i>
                Sistem Manajemen Pesanan JAITIN
            </span>

            <span id="visibleOrderCount">
                Menampilkan {{ $semuaPesanan->count() }} dari {{ $semuaPesanan->count() }} pesanan
            </span>
        </div>

    </section>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('orderSearch');
    const startDateInput = document.getElementById('startDate');
    const endDateInput = document.getElementById('endDate');

    const applyDateButton = document.getElementById('applyDateFilter');
    const resetDateButton = document.getElementById('resetDateFilter');

    const rows = Array.from(document.querySelectorAll('.order-row'));

    const noResults = document.getElementById('noOrderResults');
    const visibleCount = document.getElementById('visibleOrderCount');
    const filterResult = document.getElementById('dateFilterResult');

    if (!searchInput) return;

    let appliedStartDate = '';
    let appliedEndDate = '';

    /*
    |--------------------------------------------------------------------------
    | FORMAT TANGGAL INDONESIA
    |--------------------------------------------------------------------------
    */

    function formatDate(dateString) {
        if (!dateString) return '';

        const parts = dateString.split('-');

        return parts[2] + '-' + parts[1] + '-' + parts[0];
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER PENCARIAN DAN TANGGAL
    |--------------------------------------------------------------------------
    */

    function filterOrders() {

        const keyword = searchInput.value
            .trim()
            .toLocaleLowerCase('id-ID');

        let visible = 0;

        rows.forEach(function (row) {

            const rowText = row.textContent.toLocaleLowerCase('id-ID');
            const orderDate = row.dataset.orderDate || '';

            const matchesSearch = rowText.includes(keyword);

            const matchesStartDate =
                !appliedStartDate ||
                (orderDate && orderDate >= appliedStartDate);

            const matchesEndDate =
                !appliedEndDate ||
                (orderDate && orderDate <= appliedEndDate);

            const matchesDate = matchesStartDate && matchesEndDate;

            const shouldShow = matchesSearch && matchesDate;

            row.style.display = shouldShow ? '' : 'none';

            if (shouldShow) {
                visible++;
            }
        });

        /*
        |--------------------------------------------------------------------------
        | PESAN JIKA TIDAK ADA HASIL
        |--------------------------------------------------------------------------
        */

        if (noResults) {

            const noVisibleRows = rows.length > 0 && visible === 0;

            noResults.style.display = noVisibleRows ? 'block' : 'none';

            if (noVisibleRows) {

                if (appliedStartDate || appliedEndDate) {
                    noResults.innerHTML = `
                        <i class="fa-regular fa-calendar-xmark"
                           style="margin-right:6px;"></i>
                        Tidak ada pesanan pada rentang tanggal atau pencarian tersebut.
                    `;
                } else {
                    noResults.innerHTML = `
                        <i class="fa-solid fa-magnifying-glass"
                           style="margin-right:6px;"></i>
                        Pesanan yang kamu cari tidak ditemukan.
                    `;
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | JUMLAH DATA YANG DITAMPILKAN
        |--------------------------------------------------------------------------
        */

        if (visibleCount) {
            visibleCount.textContent =
                'Menampilkan ' + visible + ' dari ' + rows.length + ' pesanan';
        }

        /*
        |--------------------------------------------------------------------------
        | INFORMASI FILTER AKTIF
        |--------------------------------------------------------------------------
        */

        if (filterResult) {

            if (appliedStartDate || appliedEndDate) {

                let dateDescription = '';

                if (appliedStartDate && appliedEndDate) {
                    dateDescription =
                        formatDate(appliedStartDate) +
                        ' sampai ' +
                        formatDate(appliedEndDate);
                } else if (appliedStartDate) {
                    dateDescription =
                        'Mulai ' + formatDate(appliedStartDate);
                } else {
                    dateDescription =
                        'Sampai ' + formatDate(appliedEndDate);
                }

                filterResult.textContent =
                    'Filter aktif: ' + dateDescription +
                    ' — ' + visible + ' pesanan ditemukan.';

                filterResult.style.display = 'block';

            } else {
                filterResult.style.display = 'none';
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TERAPKAN FILTER TANGGAL
    |--------------------------------------------------------------------------
    */

    if (applyDateButton) {

        applyDateButton.addEventListener('click', function () {

            const startDate = startDateInput.value;
            const endDate = endDateInput.value;

            if (startDate && endDate && startDate > endDate) {
                alert('Tanggal mulai tidak boleh melebihi tanggal akhir.');
                return;
            }

            appliedStartDate = startDate;
            appliedEndDate = endDate;

            filterOrders();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RESET FILTER
    |--------------------------------------------------------------------------
    */

    if (resetDateButton) {

        resetDateButton.addEventListener('click', function () {

            startDateInput.value = '';
            endDateInput.value = '';

            startDateInput.removeAttribute('max');
            endDateInput.removeAttribute('min');

            appliedStartDate = '';
            appliedEndDate = '';

            filterOrders();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | PENCARIAN OTOMATIS
    |--------------------------------------------------------------------------
    */

    searchInput.addEventListener('input', filterOrders);

    /*
    |--------------------------------------------------------------------------
    | VALIDASI TANGGAL MULAI DAN AKHIR
    |--------------------------------------------------------------------------
    */

    if (startDateInput && endDateInput) {

        startDateInput.addEventListener('change', function () {

            if (startDateInput.value) {
                endDateInput.min = startDateInput.value;
            } else {
                endDateInput.removeAttribute('min');
            }
        });

        endDateInput.addEventListener('change', function () {

            if (endDateInput.value) {
                startDateInput.max = endDateInput.value;
            } else {
                startDateInput.removeAttribute('max');
            }
        });
    }

});
</script>
@endsection
