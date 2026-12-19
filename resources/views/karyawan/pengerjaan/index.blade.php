
@extends('layouts.karyawan')

@section('title', 'Status Pengerjaan - JAITIN')
@section('page-title', 'Status Pengerjaan')
@section('page-description', 'Kelola proses pengerjaan dan estimasi penyelesaian pesanan pelanggan.')

@push('styles')
<style>
.pengerjaan-page {
    --pink: #b8898d;
    --pink-dark: #96696e;
    --pink-deep: #80575d;
    --pink-soft: #f5e7e7;
    --pink-pale: #fbf3f1;
    --cream: #fffaf5;
    --brown: #493936;
    --muted: #927f7b;
    --border: #eadbd2;
    color: var(--brown);
    padding-bottom: 25px;
    font-family: inherit;
}

.pengerjaan-page * {
    box-sizing: border-box;
}

/* =========================
   HERO BANNER
========================= */
.pengerjaan-page .progress-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    padding: 30px 32px;
    margin-bottom: 25px;
    border-radius: 22px;
    background: linear-gradient(115deg, #a9747b 0%, #b8898d 52%, #d6a9a4 100%);
    color: #fffaf5;
    box-shadow: 0 12px 28px rgba(150, 105, 110, .17);
    animation: pengerjaanFadeUp .65s ease both;
}

.pengerjaan-page .progress-hero::before,
.pengerjaan-page .progress-hero::after {
    content: "";
    position: absolute;
    border: 1px solid rgba(255, 255, 255, .15);
    border-radius: 50%;
    pointer-events: none;
    animation: pengerjaanFloat 8s ease-in-out infinite;
}

.pengerjaan-page .progress-hero::before {
    width: 220px;
    height: 220px;
    right: 100px;
    top: -145px;
}

.pengerjaan-page .progress-hero::after {
    width: 160px;
    height: 160px;
    right: -40px;
    bottom: -110px;
    animation-delay: 1.5s;
}

.pengerjaan-page .hero-content {
    position: relative;
    z-index: 1;
}

.pengerjaan-page .hero-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    margin-bottom: 13px;
    border-radius: 30px;
    background: rgba(255, 255, 255, .18);
    border: 1px solid rgba(255, 255, 255, .15);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.2px;
}

.pengerjaan-page .progress-hero h2 {
    margin: 0 0 8px;
    color: #fffaf5;
    font-family: inherit;
    font-size: clamp(1.45rem, 3vw, 2rem);
    font-weight: 900;
    letter-spacing: -.04em;
    line-height: 1.3;
}

.pengerjaan-page .progress-hero p {
    max-width: 540px;
    margin: 0;
    color: rgba(255, 250, 245, .91);
    font-family: inherit;
    font-size: .87rem;
    line-height: 1.8;
}

.pengerjaan-page .hero-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 90px;
    height: 90px;
    flex-shrink: 0;
    border: 1px solid rgba(255, 255, 255, .35);
    border-radius: 25px;
    background: rgba(255, 255, 255, .16);
    position: relative;
    z-index: 1;
    animation: pengerjaanFloat 5s ease-in-out infinite;
}

.pengerjaan-page .hero-icon span {
    font-size: 45px;
    color: #fffaf5;
}

/* =========================
   ANIMASI
========================= */
@keyframes pengerjaanFadeUp {
    from {
        opacity: 0;
        transform: translateY(18px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes pengerjaanFloat {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-9px);
    }
}

/* =========================
   SUMMARY
========================= */
.pengerjaan-page .summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 25px;
}

.pengerjaan-page .summary-card {
    display: flex;
    align-items: center;
    gap: 14px;
    min-height: 105px;
    padding: 19px;
    border: 1px solid var(--border);
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 5px 17px rgba(99, 65, 65, .05);
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    animation: pengerjaanFadeUp .65s ease both;
}

.pengerjaan-page .summary-card:nth-child(1) { animation-delay: .05s; }
.pengerjaan-page .summary-card:nth-child(2) { animation-delay: .10s; }
.pengerjaan-page .summary-card:nth-child(3) { animation-delay: .15s; }
.pengerjaan-page .summary-card:nth-child(4) { animation-delay: .20s; }
.pengerjaan-page .summary-card:nth-child(5) { animation-delay: .25s; }
.pengerjaan-page .summary-card:nth-child(6) { animation-delay: .30s; }

.pengerjaan-page .summary-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 13px 26px rgba(150, 105, 110, .12);
    border-color: #d9b9b8;
}

.pengerjaan-page .summary-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 47px;
    height: 47px;
    flex-shrink: 0;
    border-radius: 14px;
}

.pengerjaan-page .summary-icon span {
    font-size: 24px;
}

.pengerjaan-page .icon-total {
    background: #f5e7e7;
    color: #96696e;
}

.pengerjaan-page .icon-waiting {
    background: #f8eee8;
    color: #a77b62;
}

.pengerjaan-page .icon-process {
    background: #f0e9ef;
    color: #8b7086;
}

.pengerjaan-page .icon-ready {
    background: #f1e9e8;
    color: #80575d;
}

.pengerjaan-page .icon-late {
    background: #faeaea;
    color: #a45f65;
}

.pengerjaan-page .icon-tomorrow {
    background: #f7ece9;
    color: #a87572;
}

.pengerjaan-page .summary-info small {
    display: block;
    margin-bottom: 5px;
    color: var(--muted);
    font-size: 11px;
    font-weight: 600;
}

.pengerjaan-page .summary-info strong {
    display: block;
    color: var(--brown);
    font-size: 25px;
    font-weight: 800;
}

/* =========================
   CONTENT CARD
========================= */
.pengerjaan-page .content-card {
    padding: 25px;
    border: 1px solid var(--border);
    border-radius: 19px;
    background: #fff;
    box-shadow: 0 8px 24px rgba(99, 65, 65, .06);
    animation: pengerjaanFadeUp .7s ease .15s both;
}

.pengerjaan-page .section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 21px;
    flex-wrap: wrap;
}

.pengerjaan-page .heading-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.pengerjaan-page .heading-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    border-radius: 13px;
    background: var(--pink-soft);
    color: var(--pink-dark);
}

.pengerjaan-page .heading-icon span {
    font-size: 23px;
}

.pengerjaan-page .section-heading h2 {
    margin: 0;
    color: var(--brown);
    font-size: 17px;
    font-weight: 800;
}

.pengerjaan-page .section-heading p {
    margin: 5px 0 0;
    color: var(--muted);
    font-size: 12px;
}

.pengerjaan-page .data-count {
    padding: 8px 12px;
    border-radius: 30px;
    background: var(--pink-soft);
    color: var(--pink-dark);
    font-size: 11px;
    font-weight: 700;
}

/* =========================
   NOTIFICATION
========================= */
.pengerjaan-page .notice {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 14px 16px;
    margin-bottom: 18px;
    border: 1px solid;
    border-radius: 12px;
    font-size: 13px;
    line-height: 1.6;
}

.pengerjaan-page .notice-success {
    background: #f4eceb;
    color: #80575d;
    border-color: #e7d5d3;
}

.pengerjaan-page .notice-error {
    background: #faeeee;
    color: #a45f65;
    border-color: #efd3d3;
}

.pengerjaan-page .notice span {
    font-size: 20px;
}

.pengerjaan-page .notice ul {
    margin: 6px 0 0 17px;
    padding: 0;
}

/* =========================
   ESTIMATE ALERT
========================= */
.pengerjaan-page .estimate-alert {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 16px 18px;
    margin-bottom: 19px;
    border: 1px solid #e8d3cf;
    border-radius: 13px;
    background: #fbf2ef;
    color: #80575d;
}

.pengerjaan-page .estimate-alert-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    border-radius: 12px;
    background: #f2dfdc;
    color: #96696e;
}

.pengerjaan-page .estimate-alert-icon span {
    font-size: 23px;
}

.pengerjaan-page .estimate-alert-content {
    flex: 1;
    min-width: 0;
}

.pengerjaan-page .estimate-alert-content strong {
    display: block;
    font-size: 13px;
    font-weight: 800;
}

.pengerjaan-page .estimate-alert-content p {
    margin: 4px 0 0;
    color: #92716f;
    font-size: 11px;
    line-height: 1.6;
}

.pengerjaan-page .estimate-alert-list {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 10px;
}

.pengerjaan-page .estimate-alert-item {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 9px;
    border: 1px solid #eadbd5;
    border-radius: 8px;
    background: #fffaf6;
    color: #80575d;
    font-size: 10px;
    font-weight: 700;
}

.pengerjaan-page .estimate-alert-item span {
    font-size: 13px;
}

.pengerjaan-page .estimate-alert-empty {
    font-size: 11px;
    color: #9b7976;
}

/* =========================
   FILTER
========================= */
.pengerjaan-page .filter-panel {
    display: grid;
    grid-template-columns: minmax(220px, 1.5fr) repeat(3, minmax(145px, 1fr));
    gap: 11px;
    margin-bottom: 12px;
}

.pengerjaan-page .search-box {
    position: relative;
    min-width: 0;
}

.pengerjaan-page .search-box span {
    position: absolute;
    top: 50%;
    left: 13px;
    transform: translateY(-50%);
    color: #a58d89;
    font-size: 19px;
}

.pengerjaan-page .filter-control {
    width: 100%;
    min-height: 42px;
    padding: 10px 12px;
    border: 1px solid #e8dcd7;
    border-radius: 10px;
    outline: none;
    background: #fff;
    color: var(--brown);
    font-family: inherit;
    font-size: 12px;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.pengerjaan-page .search-box .filter-control {
    padding-left: 41px;
}

.pengerjaan-page .filter-control:focus,
.pengerjaan-page .form-control:focus {
    border-color: var(--pink);
    box-shadow: 0 0 0 3px rgba(184, 137, 141, .13);
}

/* =========================
   DATE FILTER
========================= */
.pengerjaan-page .date-filter-panel {
    display: grid;
    grid-template-columns: 1fr 1fr auto auto;
    gap: 11px;
    align-items: end;
    margin-bottom: 18px;
    padding: 14px;
    border: 1px solid var(--border);
    border-radius: 12px;
    background: #fffaf8;
}

.pengerjaan-page .filter-field label {
    display: block;
    margin-bottom: 6px;
    color: #806966;
    font-size: 10px;
    font-weight: 700;
}

.pengerjaan-page .btn-reset,
.pengerjaan-page .btn-export {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 42px;
    padding: 9px 13px;
    border: 1px solid #e8dcd7;
    border-radius: 10px;
    background: #fff;
    color: #8c7472;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
    white-space: nowrap;
}

.pengerjaan-page .btn-reset:hover {
    background: var(--pink-soft);
    color: var(--pink-dark);
    border-color: #d9b9b8;
    transform: translateY(-2px);
}

.pengerjaan-page .btn-export {
    background: var(--pink-dark);
    border-color: var(--pink-dark);
    color: #fffaf5;
}

.pengerjaan-page .btn-export:hover {
    background: var(--pink-deep);
    border-color: var(--pink-deep);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 5px 13px rgba(150, 105, 110, .2);
}

.pengerjaan-page .filter-info {
    display: flex;
    align-items: center;
    gap: 7px;
    margin: 0 0 15px;
    color: #927f7b;
    font-size: 11px;
}

/* =========================
   TABLE
========================= */
.pengerjaan-page .table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 13px;
    scrollbar-width: thin;
    scrollbar-color: #c99fa0 #f8eeeb;
}

.pengerjaan-page table {
    width: 100%;
    min-width: 1100px;
    border-collapse: separate;
    border-spacing: 0;
}

.pengerjaan-page thead th {
    padding: 15px 13px;
    background: #faf2ef;
    color: #76585b;
    border-bottom: 1px solid var(--border);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .45px;
    text-align: left;
    white-space: nowrap;
}

.pengerjaan-page tbody td {
    padding: 15px 13px;
    border-bottom: 1px solid #f2eae6;
    color: #594846;
    font-size: 12px;
    vertical-align: middle;
}

.pengerjaan-page tbody tr:hover {
    background: #fdf9f7;
}

.pengerjaan-page .number-cell {
    width: 42px;
    color: #ad9995;
    font-weight: 600;
}

.pengerjaan-page .customer-name {
    display: block;
    color: var(--brown);
    font-size: 12px;
    font-weight: 750;
}

.pengerjaan-page .customer-caption {
    display: block;
    margin-top: 4px;
    color: #a18e89;
    font-size: 10px;
}

.pengerjaan-page .clothes-name {
    font-weight: 600;
    color: #654f50;
}

.pengerjaan-page .quantity {
    display: inline-flex;
    padding: 6px 9px;
    border-radius: 8px;
    background: var(--pink-soft);
    color: var(--pink-dark);
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* =========================
   STATUS BADGE
========================= */
.pengerjaan-page .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 10px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

.pengerjaan-page .status-badge:before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.pengerjaan-page .status-menunggu {
    background: #f8eee8;
    color: #a77b62;
}

.pengerjaan-page .status-proses {
    background: #f0e9ef;
    color: #8b7086;
}

.pengerjaan-page .status-selesai {
    background: #f1e9e8;
    color: #80575d;
}

.pengerjaan-page .status-diambil {
    background: #f3edf1;
    color: #8b7180;
}

/* =========================
   PROGRESS
========================= */
.pengerjaan-page .progress-track {
    display: flex;
    align-items: center;
    gap: 4px;
    min-width: 105px;
    margin-top: 8px;
}

.pengerjaan-page .progress-track span {
    display: block;
    width: 13px;
    height: 4px;
    border-radius: 5px;
    background: #eee6e2;
}

.pengerjaan-page .progress-track span.active {
    background: var(--pink);
}

.pengerjaan-page .progress-label {
    display: block;
    margin-top: 5px;
    color: #a18e89;
    font-size: 9px;
}

/* =========================
   ESTIMATE
========================= */
.pengerjaan-page .estimate-date {
    display: block;
    color: #604d4a;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.pengerjaan-page .estimate-note {
    display: block;
    margin-top: 5px;
    color: #9a8984;
    font-size: 10px;
}

.pengerjaan-page .estimate-late .estimate-date,
.pengerjaan-page .estimate-late .estimate-note {
    color: #a45f65;
    font-weight: 700;
}

.pengerjaan-page .estimate-tomorrow .estimate-date,
.pengerjaan-page .estimate-tomorrow .estimate-note {
    color: #a87572;
    font-weight: 800;
}

.pengerjaan-page .estimate-today .estimate-date,
.pengerjaan-page .estimate-today .estimate-note {
    color: #a45f65;
    font-weight: 800;
}

.pengerjaan-page .priority-label {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-top: 6px;
    padding: 5px 8px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
}

.pengerjaan-page .priority-urgent {
    background: #faeaea;
    color: #a45f65;
}

.pengerjaan-page .priority-near {
    background: #f8eee8;
    color: #a77b62;
}

.pengerjaan-page .priority-none {
    background: #f0e9ef;
    color: #8b7086;
}

.pengerjaan-page .priority-tomorrow {
    background: #f5e7e7;
    color: #96696e;
    border: 1px solid #e8d1d0;
}

/* =========================
   FORM STATUS
========================= */
.pengerjaan-page .status-form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 7px;
    min-width: 230px;
    align-items: center;
}

.pengerjaan-page .form-control {
    width: 100%;
    min-height: 38px;
    padding: 8px 9px;
    border: 1px solid #e6d7d2;
    border-radius: 9px;
    background: #fff;
    color: var(--brown);
    font-family: inherit;
    font-size: 11px;
    outline: none;
    transition: .2s ease;
}

.pengerjaan-page .status-form select,
.pengerjaan-page .status-form input {
    min-width: 0;
    width: 100%;
    height: 37px;
    padding: 7px 9px;
    font-size: 10px;
}

.pengerjaan-page .status-form textarea {
    grid-column: 1 / -1;
    width: 100%;
    min-height: 48px;
    height: 48px;
    padding: 8px 10px;
    font-size: 10px;
    resize: vertical;
}

.pengerjaan-page .btn-save {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    grid-column: 1 / -1;
    width: 100%;
    min-height: 36px;
    padding: 8px 12px;
    border: 0;
    border-radius: 9px;
    background: var(--pink);
    color: #fff;
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.pengerjaan-page .btn-save:hover {
    background: var(--pink-dark);
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(150, 105, 110, .2);
}

.pengerjaan-page .muted {
    color: #a18e89;
    font-size: 11px;
}

.pengerjaan-page .btn-detail {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    min-height: 33px;
    padding: 7px 10px;
    margin-top: 7px;
    border: 1px solid #e8dcd7;
    border-radius: 8px;
    background: #fffaf6;
    color: var(--pink-dark);
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.pengerjaan-page .btn-detail:hover {
    background: var(--pink-soft);
    border-color: #d9b9b8;
    transform: translateY(-1px);
}

/* =========================
   DETAIL & HISTORY
========================= */
.pengerjaan-page .detail-row {
    display: none;
    background: #fffaf8;
}

.pengerjaan-page .detail-row.show {
    display: table-row;
}

.pengerjaan-page .detail-row td {
    padding: 22px !important;
}

.pengerjaan-page .detail-container {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 22px;
}

.pengerjaan-page .detail-box {
    padding: 19px;
    border: 1px solid #eee2dd;
    border-radius: 14px;
    background: #fff;
}

.pengerjaan-page .detail-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 17px;
    color: #604b49;
    font-size: 13px;
    font-weight: 750;
}

.pengerjaan-page .detail-title span {
    color: var(--pink);
    font-size: 20px;
}

.pengerjaan-page .timeline {
    position: relative;
    display: flex;
    flex-direction: column;
}

.pengerjaan-page .timeline-item {
    position: relative;
    display: flex;
    gap: 12px;
    min-height: 48px;
}

.pengerjaan-page .timeline-item:not(:last-child):before {
    content: "";
    position: absolute;
    left: 10px;
    top: 22px;
    width: 2px;
    height: 27px;
    background: #eee2dd;
}

.pengerjaan-page .timeline-item.completed:not(:last-child):before {
    background: var(--pink);
}

.pengerjaan-page .timeline-dot {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    flex-shrink: 0;
    border: 2px solid #e8dcd7;
    border-radius: 50%;
    background: #fff;
    color: transparent;
    font-size: 12px;
}

.pengerjaan-page .timeline-item.completed .timeline-dot {
    border-color: var(--pink);
    background: var(--pink);
    color: #fff;
}

.pengerjaan-page .timeline-item.current .timeline-dot {
    border-color: var(--pink-dark);
    background: var(--pink-soft);
    color: var(--pink-dark);
    box-shadow: 0 0 0 4px rgba(184, 137, 141, .12);
}

.pengerjaan-page .timeline-text {
    padding-bottom: 13px;
}

.pengerjaan-page .timeline-text strong {
    display: block;
    color: #705856;
    font-size: 11px;
}

.pengerjaan-page .timeline-item.current .timeline-text strong {
    color: var(--pink-dark);
}

.pengerjaan-page .timeline-text small {
    display: block;
    margin-top: 3px;
    color: #a18e89;
    font-size: 10px;
}

.pengerjaan-page .history-list {
    display: flex;
    flex-direction: column;
    gap: 13px;
}

.pengerjaan-page .history-item {
    padding: 12px;
    border: 1px solid #f0e6e1;
    border-radius: 10px;
    background: #fffaf8;
}

.pengerjaan-page .history-status {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    color: #654f50;
    font-size: 11px;
    font-weight: 700;
}

.pengerjaan-page .history-status .arrow {
    color: var(--pink);
}

.pengerjaan-page .history-meta {
    margin-top: 7px;
    color: #a18e89;
    font-size: 10px;
    line-height: 1.7;
}

.pengerjaan-page .history-note {
    margin-top: 8px;
    padding: 9px;
    border-radius: 8px;
    background: var(--pink-soft);
    color: #76585b;
    font-size: 10px;
    line-height: 1.6;
}

.pengerjaan-page .history-empty {
    padding: 18px;
    border: 1px dashed #e8dcd7;
    border-radius: 10px;
    color: #a18e89;
    text-align: center;
    font-size: 11px;
}

/* =========================
   EMPTY STATE & FOOTER
========================= */
.pengerjaan-page .empty-state {
    padding: 55px 20px;
    text-align: center;
    color: #9a8984;
}

.pengerjaan-page .empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 65px;
    height: 65px;
    margin: 0 auto 15px;
    border-radius: 20px;
    background: var(--pink-soft);
    color: var(--pink);
}

.pengerjaan-page .empty-icon span {
    font-size: 32px;
}

.pengerjaan-page .empty-state strong {
    display: block;
    margin-bottom: 7px;
    color: #654f50;
    font-size: 14px;
}

.pengerjaan-page .empty-state p {
    margin: 0;
    font-size: 12px;
}

.pengerjaan-page .no-filter-result {
    display: none;
    padding: 30px 15px;
    color: #927f7b;
    text-align: center;
    font-size: 12px;
}

.pengerjaan-page .table-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-top: 17px;
    color: #9a8984;
    font-size: 11px;
    flex-wrap: wrap;
}

.pengerjaan-page .table-footer strong {
    color: var(--pink-dark);
}

/* =========================
   RESPONSIVE
========================= */
@media(max-width: 1100px) {
    .pengerjaan-page .summary-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .pengerjaan-page .filter-panel {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 768px) {
    .pengerjaan-page .progress-hero {
        padding: 24px 21px;
        border-radius: 17px;
    }

    .pengerjaan-page .progress-hero h2 {
        font-size: 1.45rem;
    }

    .pengerjaan-page .hero-icon {
        width: 65px;
        height: 65px;
        border-radius: 18px;
    }

    .pengerjaan-page .hero-icon span {
        font-size: 32px;
    }

    .pengerjaan-page .content-card {
        padding: 17px;
        border-radius: 15px;
    }

    .pengerjaan-page .summary-grid {
        gap: 10px;
    }

    .pengerjaan-page .summary-card {
        min-height: 90px;
        padding: 13px;
        gap: 10px;
    }

    .pengerjaan-page .summary-icon {
        width: 39px;
        height: 39px;
    }

    .pengerjaan-page .summary-info strong {
        font-size: 21px;
    }

    .pengerjaan-page .filter-panel {
        grid-template-columns: 1fr;
    }

    .pengerjaan-page .date-filter-panel {
        grid-template-columns: 1fr 1fr;
    }

    .pengerjaan-page .date-filter-panel .btn-reset,
    .pengerjaan-page .date-filter-panel .btn-export {
        width: 100%;
    }

    .pengerjaan-page .detail-container {
        grid-template-columns: 1fr;
    }

    .pengerjaan-page .detail-row td {
        padding: 12px !important;
    }

    .pengerjaan-page .detail-box {
        padding: 14px;
    }

    .pengerjaan-page .section-heading {
        align-items: flex-start;
    }

    .pengerjaan-page .table-footer {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media(max-width: 420px) {
    .pengerjaan-page .hero-icon {
        display: none;
    }

    .pengerjaan-page .summary-grid {
        grid-template-columns: 1fr 1fr;
    }

    .pengerjaan-page .summary-card {
        align-items: flex-start;
        flex-direction: column;
    }

    .pengerjaan-page .date-filter-panel {
        grid-template-columns: 1fr;
    }

    .pengerjaan-page .estimate-alert {
        padding: 13px;
    }
}

@media(prefers-reduced-motion: reduce) {
    .pengerjaan-page *,
    .pengerjaan-page *::before,
    .pengerjaan-page *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
    }
}

/* =========================================
   MULTICOLOR ICON SYSTEM — JAITIN
========================================= */

/* SUMMARY ICON */
.pengerjaan-page .icon-total {
    background: #eaf2ff;
    color: #3976bd;
}

.pengerjaan-page .icon-waiting {
    background: #fff2e5;
    color: #c17b32;
}

.pengerjaan-page .icon-process {
    background: #f1eaff;
    color: #8962bd;
}

.pengerjaan-page .icon-ready {
    background: #e8f6ee;
    color: #39845d;
}

.pengerjaan-page .icon-late {
    background: #ffeded;
    color: #d05252;
}

.pengerjaan-page .icon-tomorrow {
    background: #e5f5f3;
    color: #268b83;
}

/* SUMMARY ICON HOVER */
.pengerjaan-page .summary-card:nth-child(1):hover {
    border-color: #b9d3f5;
}

.pengerjaan-page .summary-card:nth-child(2):hover {
    border-color: #f1d0aa;
}

.pengerjaan-page .summary-card:nth-child(3):hover {
    border-color: #d4c1f2;
}

.pengerjaan-page .summary-card:nth-child(4):hover {
    border-color: #b8e2c9;
}

.pengerjaan-page .summary-card:nth-child(5):hover {
    border-color: #f1bcbc;
}

.pengerjaan-page .summary-card:nth-child(6):hover {
    border-color: #b4e2dc;
}

/* HERO ICON */
.pengerjaan-page .hero-icon {
    background: rgba(255,255,255,.17);
    box-shadow: inset 0 0 20px rgba(255,255,255,.08);
}

/* SECTION HEADING */
.pengerjaan-page .heading-icon {
    background: #eaf2ff;
    color: #3976bd;
}

/* SEARCH ICON */
.pengerjaan-page .search-box > span {
    color: #3976bd;
}

/* FILTER INFO ICON */
.pengerjaan-page .filter-info > span {
    color: #268b83;
}

/* RESET ICON */
.pengerjaan-page .btn-reset .material-symbols-rounded {
    color: #8962bd;
}

/* EXPORT ICON */
.pengerjaan-page .btn-export .material-symbols-rounded {
    color: #fff;
}

/* STATUS BADGES */
.pengerjaan-page .status-menunggu {
    background: #fff2e5;
    color: #b8752d;
}

.pengerjaan-page .status-proses {
    background: #f1eaff;
    color: #8962bd;
}

.pengerjaan-page .status-selesai {
    background: #e8f6ee;
    color: #39845d;
}

.pengerjaan-page .status-diambil {
    background: #eaf2ff;
    color: #3976bd;
}

/* PROGRESS BAR */
.pengerjaan-page .progress-track span.active {
    background: #39845d;
}

.pengerjaan-page .progress-track span.active:nth-child(2) {
    background: #4d9b83;
}

.pengerjaan-page .progress-track span.active:nth-child(3) {
    background: #5595bb;
}

.pengerjaan-page .progress-track span.active:nth-child(4) {
    background: #8962bd;
}

.pengerjaan-page .progress-track span.active:nth-child(5) {
    background: #b8898d;
}

.pengerjaan-page .progress-track span.active:nth-child(6) {
    background: #39845d;
}

.pengerjaan-page .progress-track span.active:nth-child(7) {
    background: #268b83;
}

/* PRIORITY ICONS */
.pengerjaan-page .priority-urgent {
    background: #ffeded;
    color: #d05252;
}

.pengerjaan-page .priority-near {
    background: #fff2e5;
    color: #b8752d;
}

.pengerjaan-page .priority-none {
    background: #f1eaff;
    color: #8962bd;
}

.pengerjaan-page .priority-tomorrow {
    background: #e5f5f3;
    color: #268b83;
    border-color: #b8e2dc;
}

/* ESTIMATE ALERT */
.pengerjaan-page .estimate-alert-icon {
    background: #e5f5f3;
    color: #268b83;
}

.pengerjaan-page .estimate-alert-item .material-symbols-rounded {
    color: #3976bd;
}

/* DETAIL BUTTON */
.pengerjaan-page .btn-detail {
    color: #3976bd;
    border-color: #d5e4f6;
    background: #f3f7ff;
}

.pengerjaan-page .btn-detail:hover {
    color: #285d9a;
    border-color: #b9d3f5;
    background: #eaf2ff;
}

/* TIMELINE */
.pengerjaan-page .detail-title:first-child span {
    color: #8962bd;
}

.pengerjaan-page .timeline-item.completed .timeline-dot {
    border-color: #39845d;
    background: #39845d;
}

.pengerjaan-page .timeline-item.completed:not(:last-child):before {
    background: #39845d;
}

.pengerjaan-page .timeline-item.current .timeline-dot {
    border-color: #3976bd;
    background: #eaf2ff;
    color: #3976bd;
    box-shadow: 0 0 0 4px rgba(57,118,189,.12);
}

.pengerjaan-page .timeline-item.current .timeline-text strong {
    color: #3976bd;
}

/* HISTORY */
.pengerjaan-page .history-item {
    border-left: 3px solid #8962bd;
}

.pengerjaan-page .history-status .arrow {
    color: #268b83;
}

.pengerjaan-page .history-note {
    background: #f1eaff;
    color: #765a9e;
}

/* EMPTY STATE */
.pengerjaan-page .empty-icon {
    background: #eaf2ff;
    color: #3976bd;
}

/* TABLE QUANTITY */
.pengerjaan-page .quantity {
    background: #e5f5f3;
    color: #268b83;
}

/* SAVE BUTTON */
.pengerjaan-page .btn-save {
    background: linear-gradient(135deg, #b8898d, #96696e);
}

.pengerjaan-page .btn-save:hover {
    background: linear-gradient(135deg, #96696e, #80575d);
}

/* ACCESSIBILITY */
.pengerjaan-page button:focus-visible,
.pengerjaan-page a:focus-visible,
.pengerjaan-page input:focus-visible,
.pengerjaan-page select:focus-visible,
.pengerjaan-page textarea:focus-visible {
    outline: 3px solid rgba(57,118,189,.25);
    outline-offset: 2px;
}

</style>
@endpush

@section('content')
<div class="pengerjaan-page">

    @php
        $tahapan = [
            'Menunggu Produksi',
            'Sedang Dipotong',
            'Sedang Menjahit',
            'Finishing',
            'Quality Check',
            'Siap Diambil',
            'Sudah Diambil'
        ];

        $progressMap = [
            'Menunggu Produksi' => 0,
            'Sedang Dipotong' => 1,
            'Sedang Menjahit' => 2,
            'Finishing' => 3,
            'Quality Check' => 4,
            'Siap Diambil' => 5,
            'Sudah Diambil' => 6
        ];

        $statusSelesai = ['Siap Diambil', 'Sudah Diambil'];
        $hariIni = now()->startOfDay();
        $besok = now()->addDay()->startOfDay();

        $totalPesanan = $pesanan->count();

        $totalMenunggu = $pesanan->filter(fn($item) =>
            ($item->status_pengerjaan ?? 'Menunggu Produksi') === 'Menunggu Produksi'
        )->count();

        $totalProses = $pesanan->filter(fn($item) =>
            in_array($item->status_pengerjaan, [
                'Sedang Dipotong',
                'Sedang Menjahit',
                'Finishing',
                'Quality Check'
            ])
        )->count();

        $totalSiap = $pesanan->filter(fn($item) =>
            in_array($item->status_pengerjaan, $statusSelesai)
        )->count();

        $totalTerlambat = $pesanan->filter(function($item) use ($statusSelesai, $hariIni) {
            return $item->estimasi_selesai
                && \Carbon\Carbon::parse($item->estimasi_selesai)->startOfDay()->lt($hariIni)
                && !in_array($item->status_pengerjaan, $statusSelesai);
        })->count();

        // Pesanan yang estimasinya tepat besok (H-1).
        $pesananBesok = $pesanan->filter(function($item) use ($statusSelesai, $besok) {
            return $item->estimasi_selesai
                && \Carbon\Carbon::parse($item->estimasi_selesai)->startOfDay()->equalTo($besok)
                && !in_array($item->status_pengerjaan, $statusSelesai);
        });

        $totalBesok = $pesananBesok->count();

        // Pesanan yang estimasinya jatuh tempo hari ini.
        $totalHariIni = $pesanan->filter(function($item) use ($statusSelesai, $hariIni) {
            return $item->estimasi_selesai
                && \Carbon\Carbon::parse($item->estimasi_selesai)->startOfDay()->equalTo($hariIni)
                && !in_array($item->status_pengerjaan, $statusSelesai);
        })->count();
    @endphp

    {{-- HERO --}}
    <div class="progress-hero">
        <div class="hero-content">
            <div class="hero-label">
                <span class="material-symbols-rounded" style="font-size:15px;">content_cut</span>
                JAITIN · PRODUCTION CENTER
            </div>
            <h2>Pantau Proses Pengerjaan</h2>
            <p>Kelola setiap tahapan produksi pesanan pelanggan, perbarui status pengerjaan, dan pantau estimasi penyelesaian jahitan dengan lebih mudah.</p>
        </div>
        <div class="hero-icon">
            <span class="material-symbols-rounded">apparel</span>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="summary-grid">
        <div class="summary-card">
            <div class="summary-icon icon-total"><span class="material-symbols-rounded">receipt_long</span></div>
            <div class="summary-info"><small>Total Pesanan</small><strong>{{ $totalPesanan }}</strong></div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-waiting"><span class="material-symbols-rounded">hourglass_empty</span></div>
            <div class="summary-info"><small>Menunggu Produksi</small><strong>{{ $totalMenunggu }}</strong></div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-process"><span class="material-symbols-rounded">autorenew</span></div>
            <div class="summary-info"><small>Sedang Dikerjakan</small><strong>{{ $totalProses }}</strong></div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-ready"><span class="material-symbols-rounded">task_alt</span></div>
            <div class="summary-info"><small>Siap / Sudah Diambil</small><strong>{{ $totalSiap }}</strong></div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-late"><span class="material-symbols-rounded">warning</span></div>
            <div class="summary-info"><small>Pesanan Terlambat</small><strong>{{ $totalTerlambat }}</strong></div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-tomorrow"><span class="material-symbols-rounded">notifications_active</span></div>
            <div class="summary-info">
                <small>Estimasi Selesai Besok</small>
                <strong>{{ $totalBesok }}</strong>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="section-heading">
            <div class="heading-left">
                <div class="heading-icon"><span class="material-symbols-rounded">view_kanban</span></div>
                <div>
                    <h2>Data Pengerjaan Pesanan</h2>
                    <p>Pantau status produksi dan perbarui estimasi penyelesaian jahitan.</p>
                </div>
            </div>
            <span class="data-count">{{ $totalPesanan }} Pesanan</span>
        </div>

        @if(session('success'))
            <div class="notice notice-success">
                <span class="material-symbols-rounded">check_circle</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="notice notice-error">
                <span class="material-symbols-rounded">error</span>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="notice notice-error">
                <span class="material-symbols-rounded">error</span>
                <div>
                    <strong>Data belum berhasil disimpan.</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- PANEL PERINGATAN H-1 --}}
        @if($totalBesok > 0)
            <div class="estimate-alert">
                <div class="estimate-alert-icon">
                    <span class="material-symbols-rounded">notifications_active</span>
                </div>

                <div class="estimate-alert-content">
                    <strong>
                        Perhatian! Ada {{ $totalBesok }} pesanan dengan estimasi selesai besok.
                    </strong>
                    <p>
                        Segera periksa perkembangan pengerjaan agar pesanan dapat diselesaikan sesuai jadwal.
                    </p>

                    <div class="estimate-alert-list">
                        @foreach($pesananBesok as $itemBesok)
                            <span class="estimate-alert-item">
                                <span class="material-symbols-rounded">event</span>
                                #{{ $itemBesok->id_pesanan }}
                                ·
                                {{ $itemBesok->user->nama ?? $itemBesok->user->name ?? 'Pelanggan' }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        @elseif($totalHariIni > 0)
            <div class="estimate-alert" style="background:#faeeee;border-color:#efd3d3;color:#a45f65;">
                <div class="estimate-alert-icon" style="background:#f5dede;color:#a45f65;">
                    <span class="material-symbols-rounded">alarm</span>
                </div>
                <div class="estimate-alert-content">
                    <strong style="color:#a45f65;">
                        Ada {{ $totalHariIni }} pesanan dengan estimasi selesai hari ini.
                    </strong>
                    <p style="color:#a46f72;">
                        Pastikan pengerjaan pesanan tersebut segera diselesaikan sesuai target.
                    </p>
                </div>
            </div>
        @endif

        {{-- PENCARIAN DAN FILTER --}}
        <div class="filter-panel">
            <div class="search-box">
                <span class="material-symbols-rounded">search</span>
                <input type="text" id="searchPengerjaan" class="filter-control"
                    placeholder="Cari nama pelanggan atau jenis pakaian...">
            </div>

            <select id="filterStatus" class="filter-control">
                <option value="">Semua Status</option>
                @foreach($tahapan as $pilihanStatus)
                    <option value="{{ $pilihanStatus }}">{{ $pilihanStatus }}</option>
                @endforeach
            </select>

            <select id="filterPrioritas" class="filter-control">
                <option value="">Semua Prioritas</option>
                <option value="urgent">Mendesak / Terlambat</option>
                <option value="tomorrow">Estimasi Besok (H-1)</option>
                <option value="near">Mendekati Tenggat</option>
                <option value="none">Belum Ada Estimasi</option>
                <option value="normal">Normal</option>
            </select>

            <select id="filterKeterlambatan" class="filter-control">
                <option value="">Semua Pesanan</option>
                <option value="late">Hanya Pesanan Terlambat</option>
                <option value="ontime">Tidak Terlambat</option>
            </select>
        </div>

        {{-- FILTER TANGGAL DAN SORTING --}}
        <div class="date-filter-panel">
            <div class="filter-field">
                <label for="tanggalMulai">Tanggal Pesanan Mulai</label>
                <input type="date" id="tanggalMulai" class="filter-control">
            </div>

            <div class="filter-field">
                <label for="tanggalAkhir">Tanggal Pesanan Sampai</label>
                <input type="date" id="tanggalAkhir" class="filter-control">
            </div>

            <div class="filter-field">
                <label for="sortPengerjaan">Urutkan Pesanan</label>
                <select id="sortPengerjaan" class="filter-control">
                    <option value="newest">Terbaru</option>
                    <option value="oldest">Terlama</option>
                    <option value="nearest">Estimasi Terdekat</option>
                    <option value="progress-low">Progress Terendah</option>
                </select>
            </div>

            <button type="button" class="btn-reset" id="resetFilter">
                <span class="material-symbols-rounded" style="font-size:17px;">restart_alt</span>
                Reset Filter
            </button>

            <a href="{{ route('karyawan.pengerjaan.export.excel') }}"
               class="btn-export" id="btnExportExcel">
                <span class="material-symbols-rounded" style="font-size:17px;">file_download</span>
                Export Excel
            </a>
        </div>

        <div class="filter-info">
            <span class="material-symbols-rounded" style="font-size:16px;">info</span>
            Filter tanggal menggunakan tanggal pesanan dibuat. H-1 berarti estimasi selesai tepat besok.
        </div>

        {{-- TABEL PESANAN --}}
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pelanggan</th>
                        <th>Jenis Pakaian</th>
                        <th>Jumlah</th>
                        <th>Status Saat Ini</th>
                        <th>Progress</th>
                        <th>Estimasi Selesai</th>
                        <th>Perbarui Pengerjaan</th>
                    </tr>
                </thead>

                <tbody id="pengerjaanTable">
                    @forelse($pesanan as $item)
                        @php
                            $status = $item->status_pengerjaan ?? 'Menunggu Produksi';
                            $progress = $progressMap[$status] ?? 0;

                            $statusClass = match ($status) {
                                'Menunggu Produksi' => 'status-menunggu',
                                'Sedang Dipotong',
                                'Sedang Menjahit',
                                'Finishing',
                                'Quality Check' => 'status-proses',
                                'Siap Diambil' => 'status-selesai',
                                'Sudah Diambil' => 'status-diambil',
                                default => 'status-menunggu',
                            };

                            $tanggalPesan = $item->tanggal_pesan
                                ? \Carbon\Carbon::parse($item->tanggal_pesan)->format('Y-m-d')
                                : '';

                            $estimasi = $item->estimasi_selesai
                                ? \Carbon\Carbon::parse($item->estimasi_selesai)->format('Y-m-d')
                                : '';

                            $sudahSelesai = in_array($status, $statusSelesai);

                            $tanggalEstimasi = $estimasi
                                ? \Carbon\Carbon::parse($estimasi)->startOfDay()
                                : null;

                            $isLate = $tanggalEstimasi
                                && $tanggalEstimasi->lt($hariIni)
                                && !$sudahSelesai;

                            $isTomorrow = $tanggalEstimasi
                                && $tanggalEstimasi->equalTo($besok)
                                && !$sudahSelesai;

                            $isToday = $tanggalEstimasi
                                && $tanggalEstimasi->equalTo($hariIni)
                                && !$sudahSelesai;

                            $isNear = $tanggalEstimasi
                                && !$isLate
                                && !$sudahSelesai
                                && $tanggalEstimasi->gte($hariIni)
                                && $tanggalEstimasi->lte($hariIni->copy()->addDays(2));

                            $prioritas = $isLate ? 'urgent' : (
                                $isTomorrow ? 'tomorrow' : (
                                    $isNear ? 'near' : (
                                        !$estimasi && !$sudahSelesai ? 'none' : 'normal'
                                    )
                                )
                            );

                            $namaPelanggan = $item->user->nama ?? $item->user->name ?? '-';
                            $jenisPakaian = $item->jenis_pakaian ?? '-';
                            $riwayat = $item->riwayatStatus ?? collect();
                        @endphp

                        <tr class="pengerjaan-row"
                            data-search="{{ strtolower($namaPelanggan . ' ' . $jenisPakaian . ' ' . $item->id_pesanan) }}"
                            data-status="{{ $status }}"
                            data-date="{{ $tanggalPesan }}"
                            data-estimate="{{ $estimasi }}"
                            data-late="{{ $isLate ? '1' : '0' }}"
                            data-priority="{{ $prioritas }}"
                            data-progress="{{ $progress }}"
                            data-id="{{ $item->id_pesanan }}">

                            <td class="number-cell">{{ $loop->iteration }}</td>

                            <td>
                                <span class="customer-name">{{ $namaPelanggan }}</span>
                                <span class="customer-caption">Pesanan #{{ $item->id_pesanan }}</span>
                            </td>

                            <td><span class="clothes-name">{{ $jenisPakaian }}</span></td>

                            <td><span class="quantity">{{ $item->jumlah ?? 0 }} pcs</span></td>

                            <td>
                                <span class="status-badge {{ $statusClass }}">{{ $status }}</span>
                            </td>

                            <td>
                                <div class="progress-track">
                                    @for($i = 0; $i < 7; $i++)
                                        <span class="{{ $progress >= $i ? 'active' : '' }}"></span>
                                    @endfor
                                </div>
                                <span class="progress-label">Tahap {{ $progress + 1 }} dari 7</span>
                            </td>

                            <td>
                                @if($estimasi)
                                    <div class="
                                        {{ $isLate ? 'estimate-late' : '' }}
                                        {{ $isTomorrow ? 'estimate-tomorrow' : '' }}
                                        {{ $isToday ? 'estimate-today' : '' }}
                                    ">
                                        <span class="estimate-date">
                                            {{ \Carbon\Carbon::parse($estimasi)->format('d M Y') }}
                                        </span>

                                        @if($isLate)
                                            <span class="estimate-note">⚠ Terlambat</span>
                                        @elseif($isToday)
                                            <span class="estimate-note">⚠ Jatuh tempo hari ini</span>
                                        @elseif($isTomorrow)
                                            <span class="estimate-note">⏰ Besok adalah batas selesai</span>
                                        @elseif($isNear)
                                            <span class="estimate-note">Segera jatuh tempo</span>
                                        @else
                                            <span class="estimate-note">Target penyelesaian</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="muted">Belum ditentukan</span>
                                @endif

                                @if($isLate)
                                    <span class="priority-label priority-urgent">
                                        <span class="material-symbols-rounded" style="font-size:12px;">warning</span>
                                        Terlambat
                                    </span>
                                @elseif($isToday)
                                    <span class="priority-label priority-urgent">
                                        <span class="material-symbols-rounded" style="font-size:12px;">alarm</span>
                                        Hari Ini
                                    </span>
                                @elseif($isTomorrow)
                                    <span class="priority-label priority-tomorrow">
                                        <span class="material-symbols-rounded" style="font-size:12px;">notifications_active</span>
                                        H-1 · Besok Selesai
                                    </span>
                                @elseif($isNear)
                                    <span class="priority-label priority-near">Mendekati Tenggat</span>
                                @elseif($prioritas === 'none')
                                    <span class="priority-label priority-none">Belum Ada Estimasi</span>
                                @endif
                            </td>

                            <td>
                                <form action="{{ route('karyawan.pengerjaan.update', $item->id_pesanan) }}"
                                      method="POST" class="status-form">
                                    @csrf
                                    @method('PUT')

                                    <select name="status_pengerjaan" class="form-control" required>
                                        @foreach($tahapan as $pilihanStatus)
                                            <option value="{{ $pilihanStatus }}"
                                                {{ $status === $pilihanStatus ? 'selected' : '' }}>
                                                {{ $pilihanStatus }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <input type="date" name="estimasi_selesai" class="form-control"
                                        value="{{ $estimasi }}" aria-label="Estimasi selesai">

                                    <textarea name="keterangan" class="form-control"
                                        placeholder="Catatan atau kendala pengerjaan (opsional)"
                                        rows="2"></textarea>

                                    <button type="submit" class="btn-save">
                                        <span class="material-symbols-rounded" style="font-size:15px;">save</span>
                                        Simpan Perubahan
                                    </button>
                                </form>

                                <button type="button" class="btn-detail"
                                    onclick="toggleDetail('detail-{{ $item->id_pesanan }}', this)">
                                    <span class="material-symbols-rounded" style="font-size:15px;">visibility</span>
                                    Detail & Riwayat
                                </button>
                            </td>
                        </tr>

                        {{-- DETAIL DAN RIWAYAT --}}
                        <tr class="detail-row" id="detail-{{ $item->id_pesanan }}">
                            <td colspan="8">
                                <div class="detail-container">
                                    <div class="detail-box">
                                        <div class="detail-title">
                                            <span class="material-symbols-rounded">timeline</span>
                                            Timeline Pengerjaan
                                        </div>

                                        <div class="timeline">
                                            @foreach($tahapan as $index => $tahap)
                                                <div class="timeline-item
                                                    {{ $index < $progress ? 'completed' : '' }}
                                                    {{ $index === $progress ? 'current' : '' }}">
                                                    <div class="timeline-dot">
                                                        <span class="material-symbols-rounded" style="font-size:13px;">
                                                            {{ $index < $progress ? 'check' : ($index === $progress ? 'circle' : '') }}
                                                        </span>
                                                    </div>
                                                    <div class="timeline-text">
                                                        <strong>{{ $tahap }}</strong>
                                                        <small>
                                                            @if($index < $progress)
                                                                Tahap telah dilewati
                                                            @elseif($index === $progress)
                                                                Status pengerjaan saat ini
                                                            @else
                                                                Menunggu tahap sebelumnya selesai
                                                            @endif
                                                        </small>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="detail-box">
                                        <div class="detail-title">
                                            <span class="material-symbols-rounded">history</span>
                                            Riwayat Perubahan Status
                                        </div>

                                        @if($riwayat->count())
                                            <div class="history-list">
                                                @foreach($riwayat as $history)
                                                    <div class="history-item">
                                                        <div class="history-status">
                                                            <span>{{ $history->status_sebelumnya ?: 'Status awal' }}</span>
                                                            <span class="material-symbols-rounded arrow">arrow_forward</span>
                                                            <span>{{ $history->status }}</span>
                                                        </div>

                                                        <div class="history-meta">
                                                            <div>
                                                                <span class="material-symbols-rounded" style="font-size:13px;vertical-align:middle;">person</span>
                                                                {{ $history->user->nama ?? $history->user->name ?? 'Karyawan' }}
                                                            </div>
                                                            <div>
                                                                <span class="material-symbols-rounded" style="font-size:13px;vertical-align:middle;">schedule</span>
                                                                {{ $history->tanggal_status?->format('d M Y, H:i') ?? '-' }}
                                                            </div>
                                                        </div>

                                                        @if($history->keterangan)
                                                            <div class="history-note">
                                                                <strong>Catatan:</strong> {{ $history->keterangan }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="history-empty">
                                                Belum ada riwayat perubahan status untuk pesanan ini.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-icon"><span class="material-symbols-rounded">content_cut</span></div>
                                    <strong>Belum Ada Pesanan</strong>
                                    <p>Pesanan yang perlu dikelola akan ditampilkan di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="no-filter-result" id="noFilterResult">
            <span class="material-symbols-rounded" style="display:block;font-size:30px;margin-bottom:8px;">search_off</span>
            Tidak ada pesanan yang sesuai dengan pencarian atau filter.
        </div>

        <div class="table-footer">
            <span>
                Menampilkan <strong id="visibleCount">{{ $totalPesanan }}</strong>
                dari <strong>{{ $totalPesanan }}</strong> data pengerjaan
            </span>
            <span>JAITIN · Manajemen Produksi</span>
        </div>
    </div>
</div>

<script>
function toggleDetail(id, button) {
    const detail = document.getElementById(id);
    if (!detail) return;

    const isOpen = detail.classList.toggle('show');

    button.innerHTML = isOpen
        ? '<span class="material-symbols-rounded" style="font-size:15px;">visibility_off</span> Tutup Detail'
        : '<span class="material-symbols-rounded" style="font-size:15px;">visibility</span> Detail & Riwayat';
}

document.addEventListener('DOMContentLoaded', function () {
    const tbody = document.getElementById('pengerjaanTable');
    const searchInput = document.getElementById('searchPengerjaan');
    const statusFilter = document.getElementById('filterStatus');
    const priorityFilter = document.getElementById('filterPrioritas');
    const lateFilter = document.getElementById('filterKeterlambatan');
    const startDate = document.getElementById('tanggalMulai');
    const endDate = document.getElementById('tanggalAkhir');
    const sortSelect = document.getElementById('sortPengerjaan');
    const resetButton = document.getElementById('resetFilter');
    const visibleCount = document.getElementById('visibleCount');
    const noResult = document.getElementById('noFilterResult');
    const exportButton = document.getElementById('btnExportExcel');
    const tableWrapper = document.querySelector('.table-wrapper');

    const rows = Array.from(tbody.querySelectorAll('.pengerjaan-row'));

    if (tableWrapper) tableWrapper.scrollLeft = 0;

    function getDetailRow(row) {
        const next = row.nextElementSibling;
        return next && next.classList.contains('detail-row') ? next : null;
    }

    function applyFilters() {
        const keyword = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusFilter.value;
        const selectedPriority = priorityFilter.value;
        const selectedLate = lateFilter.value;
        const fromDate = startDate.value;
        const toDate = endDate.value;

        let visible = 0;

        rows.forEach(function (row) {
            const searchText = row.dataset.search || '';
            const status = row.dataset.status || '';
            const date = row.dataset.date || '';
            const priority = row.dataset.priority || '';
            const isLate = row.dataset.late === '1';

            const matchSearch = searchText.includes(keyword);
            const matchStatus = !selectedStatus || status === selectedStatus;
            const matchPriority = !selectedPriority || priority === selectedPriority;

            const matchLate = !selectedLate ||
                (selectedLate === 'late' && isLate) ||
                (selectedLate === 'ontime' && !isLate);

            const matchFrom = !fromDate || (date && date >= fromDate);
            const matchTo = !toDate || (date && date <= toDate);

            const show = matchSearch && matchStatus && matchPriority &&
                matchLate && matchFrom && matchTo;

            row.style.display = show ? '' : 'none';

            const detail = getDetailRow(row);

            if (detail && !show) {
                detail.classList.remove('show');
                detail.style.display = 'none';
            } else if (detail && show) {
                detail.style.display = detail.classList.contains('show')
                    ? 'table-row'
                    : 'none';
            }

            if (show) visible++;
        });

        visibleCount.textContent = visible;
        noResult.style.display = rows.length > 0 && visible === 0 ? 'block' : 'none';
    }

    function sortRows() {
        const mode = sortSelect.value;

        const sorted = [...rows].sort(function (a, b) {
            const dateA = a.dataset.date || '';
            const dateB = b.dataset.date || '';
            const estimateA = a.dataset.estimate || '9999-12-31';
            const estimateB = b.dataset.estimate || '9999-12-31';
            const progressA = Number(a.dataset.progress || 0);
            const progressB = Number(b.dataset.progress || 0);

            if (mode === 'oldest') return dateA.localeCompare(dateB);
            if (mode === 'nearest') return estimateA.localeCompare(estimateB);
            if (mode === 'progress-low') return progressA - progressB;

            return dateB.localeCompare(dateA);
        });

        sorted.forEach(function (row, index) {
            const detail = getDetailRow(row);

            row.querySelector('.number-cell').textContent = index + 1;

            tbody.appendChild(row);

            if (detail) tbody.appendChild(detail);
        });

        applyFilters();
    }

    function updateExportLink() {
        const params = new URLSearchParams();

        if (startDate.value) {
            params.set('tanggal_mulai', startDate.value);
        }

        if (endDate.value) {
            params.set('tanggal_akhir', endDate.value);
        }

        exportButton.href = '{{ route("karyawan.pengerjaan.export.excel") }}' +
            (params.toString() ? '?' + params.toString() : '');
    }

    [searchInput, statusFilter, priorityFilter, lateFilter, startDate, endDate]
        .forEach(function (element) {
            element.addEventListener(
                element.tagName === 'INPUT' ? 'input' : 'change',
                function () {
                    applyFilters();
                    updateExportLink();
                }
            );
        });

    sortSelect.addEventListener('change', sortRows);

    resetButton.addEventListener('click', function () {
        searchInput.value = '';
        statusFilter.value = '';
        priorityFilter.value = '';
        lateFilter.value = '';
        startDate.value = '';
        endDate.value = '';
        sortSelect.value = 'newest';

        sortRows();
        updateExportLink();

        if (tableWrapper) tableWrapper.scrollLeft = 0;
    });

    updateExportLink();
    applyFilters();
});
</script>
@endsection
