@extends('layouts.karyawan')

@section('title', 'Riwayat Revisi - JAITIN')
@section('page-title', 'Riwayat Revisi')
@section('page-description', 'Kelola riwayat revisi dan batas waktu revisi pesanan pelanggan.')

@php
    $dataRevisi = $revisis ?? $revisi ?? $data ?? collect();

    $today = now()->startOfDay();
    $tomorrow = $today->copy()->addDay();

    $totalRevisi = $dataRevisi->count();

    $revisiTerlambat = $dataRevisi->filter(function ($item) use ($today) {
        return $item->batas_waktu_revisi &&
            \Carbon\Carbon::parse($item->batas_waktu_revisi)->startOfDay()->lt($today);
    })->count();

    $revisiDalamTenggat = $dataRevisi->filter(function ($item) use ($today) {
        return $item->batas_waktu_revisi &&
            \Carbon\Carbon::parse($item->batas_waktu_revisi)->startOfDay()->gte($today);
    })->count();

    $revisiTanpaTenggat = $dataRevisi->filter(function ($item) {
        return !$item->batas_waktu_revisi;
    })->count();

    $revisiBesok = $dataRevisi->filter(function ($item) use ($tomorrow) {
        return $item->batas_waktu_revisi &&
            \Carbon\Carbon::parse($item->batas_waktu_revisi)->startOfDay()->equalTo($tomorrow) &&
            ($item->status_revisi ?? 'Menunggu') !== 'Selesai';
    })->count();

    $totalBiaya = $dataRevisi->sum('biaya_revisi');
@endphp

@push('styles')
<style>
.revisi-page {
    --pink: #b8898d;
    --pink-dark: #96696e;
    --pink-soft: #f8eeeb;
    --pink-light: #fdf6f3;
    --cream: #fffaf6;
    --brown: #493936;
    --muted: #927f7b;
    --border: #f0e2df;
    --green: #47876a;
    --red: #bf6262;
    --blue: #6384b5;
    --orange: #bd8540;

    width: 100%;
    padding-bottom: 30px;
    color: var(--brown);
}

.revisi-page *,
.revisi-page *::before,
.revisi-page *::after {
    box-sizing: border-box;
}

@keyframes revisiFade {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}

.revisi-banner,
.revisi-stat,
.revisi-alert,
.revisi-filter-card,
.revisi-table-card {
    animation: revisiFade .45s ease both;
}

.revisi-stat:nth-child(2) { animation-delay: .04s; }
.revisi-stat:nth-child(3) { animation-delay: .08s; }
.revisi-stat:nth-child(4) { animation-delay: .12s; }
.revisi-stat:nth-child(5) { animation-delay: .16s; }
.revisi-stat:nth-child(6) { animation-delay: .20s; }

/* =====================================================
   BANNER
===================================================== */

.revisi-banner {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 190px;
    padding: 34px 40px;
    margin-bottom: 24px;
    border-radius: 23px;
    color: white;
    background: linear-gradient(115deg, #bd9295 0%, #a9787d 52%, #91666c 100%);
    box-shadow: 0 12px 30px rgba(150,105,110,.17);
}

.revisi-banner::before,
.revisi-banner::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}

.revisi-banner::before {
    width: 300px;
    height: 300px;
    right: 90px;
    top: -200px;
    border: 38px solid rgba(255,255,255,.09);
}

.revisi-banner::after {
    width: 230px;
    height: 230px;
    right: -60px;
    bottom: -145px;
    border: 32px solid rgba(255,255,255,.10);
}

.revisi-banner-content {
    position: relative;
    z-index: 2;
    max-width: 650px;
}

.revisi-banner-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 13px;
    margin-bottom: 14px;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 30px;
    background: rgba(255,255,255,.14);
    color: white;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

.revisi-banner h2 {
    margin: 0 0 9px;
    color: white;
    font-size: clamp(23px, 3vw, 30px);
    font-weight: 850;
    letter-spacing: -.7px;
}

.revisi-banner p {
    max-width: 550px;
    margin: 0;
    color: rgba(255,255,255,.9);
    font-size: 13px;
    line-height: 1.8;
}

.revisi-banner-art {
    position: relative;
    z-index: 2;
    width: 125px;
    height: 125px;
    min-width: 125px;
    margin-right: 45px;
    display: grid;
    place-items: center;
    border: 1px solid rgba(255,255,255,.23);
    border-radius: 35px;
    background: rgba(255,255,255,.14);
    transform: rotate(-7deg);
}

.revisi-banner-art i {
    color: rgba(255,255,255,.96);
    font-size: 58px;
    transform: rotate(7deg);
}

/* =====================================================
   ALERT
===================================================== */

.revisi-alert {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 15px 18px;
    margin-bottom: 17px;
    border-radius: 14px;
    font-size: 12px;
    line-height: 1.7;
}

.revisi-alert > i {
    margin-top: 1px;
    font-size: 18px;
}

.revisi-alert.success {
    color: #286b3b;
    background: #edf8f0;
    border: 1px solid #d6eadb;
}

.revisi-alert.error {
    color: #a33c3c;
    background: #fff0ef;
    border: 1px solid #f3d4d1;
}

.revisi-alert.warning {
    color: #8b5b18;
    background: #fff7e8;
    border: 1px solid #f1dfb9;
}

.revisi-alert.warning > i { color: #bd8540; }
.revisi-alert strong { font-weight: 850; }

/* =====================================================
   STATISTIK
===================================================== */

.revisi-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 28px;
}

.revisi-stat {
    position: relative;
    overflow: hidden;
    min-height: 116px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 18px;
    box-shadow: 0 5px 18px rgba(73,57,54,.035);
    transition: transform .25s ease, box-shadow .25s ease;
}

.revisi-stat::after {
    content: "";
    position: absolute;
    width: 100px;
    height: 100px;
    right: -40px;
    bottom: -55px;
    border-radius: 50%;
    background: var(--stat-bg, #f8eeeb);
    opacity: .7;
}

.revisi-stat:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(73,57,54,.09);
}

.revisi-stat-icon {
    position: relative;
    z-index: 1;
    width: 50px;
    height: 50px;
    min-width: 50px;
    display: grid;
    place-items: center;
    border-radius: 15px;
    background: var(--stat-bg, var(--pink-soft));
    color: var(--stat-color, var(--pink-dark));
    font-size: 21px;
}

.revisi-stat-info {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.revisi-stat-info small {
    display: block;
    margin-bottom: 7px;
    color: var(--muted);
    font-size: 11px;
    font-weight: 650;
}

.revisi-stat-info strong {
    display: block;
    color: var(--brown);
    font-size: 24px;
    font-weight: 850;
    line-height: 1.2;
    letter-spacing: -.5px;
}

.revisi-stat-info .stat-currency {
    font-size: 17px;
    white-space: nowrap;
}

.revisi-stat-info .stat-note {
    display: block;
    margin-top: 5px;
    color: var(--muted);
    font-size: 9px;
}

/* =====================================================
   TOOLBAR
===================================================== */

.revisi-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 17px;
}

.revisi-section-title {
    display: flex;
    align-items: center;
    gap: 12px;
}

.revisi-section-icon {
    width: 45px;
    height: 45px;
    display: grid;
    place-items: center;
    border-radius: 14px;
    background: var(--pink-soft);
    color: var(--pink-dark);
    font-size: 19px;
}

.revisi-section-title h3 {
    margin: 0 0 4px;
    color: var(--brown);
    font-size: 16px;
    font-weight: 850;
}

.revisi-section-title p {
    margin: 0;
    color: var(--muted);
    font-size: 11px;
}

.revisi-add-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 19px;
    border-radius: 12px;
    color: white !important;
    text-decoration: none !important;
    font-size: 12px;
    font-weight: 800;
    background: linear-gradient(120deg, #b8898d, #96696e);
    box-shadow: 0 6px 13px rgba(150,105,110,.18);
    transition: all .25s ease;
}

.revisi-add-btn:hover {
    color: white !important;
    transform: translateY(-3px);
    box-shadow: 0 10px 19px rgba(150,105,110,.25);
}

.revisi-add-btn i { font-size: 16px; }

/* =====================================================
   FILTER - DIPERBARUI
===================================================== */

.revisi-filter-card {
    padding: 21px;
    margin-bottom: 20px;
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 18px;
    box-shadow: 0 5px 18px rgba(73,57,54,.035);
}

.revisi-filter-heading {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 17px;
    color: var(--brown);
    font-size: 12px;
    font-weight: 850;
}

.revisi-filter-heading i {
    color: var(--pink-dark);
    font-size: 16px;
}

.revisi-filter-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.6fr) repeat(2, minmax(0, 1fr));
    gap: 12px 10px;
    align-items: end;
}

.revisi-input-wrap {
    position: relative;
    min-width: 0;
}

.revisi-input-wrap > i {
    position: absolute;
    top: 50%;
    left: 14px;
    transform: translateY(-50%);
    color: #ad9290;
    font-size: 14px;
    pointer-events: none;
}

.revisi-control {
    display: block;
    width: 100%;
    height: 44px;
    min-height: 44px;
    padding: 10px 13px;
    border: 1px solid #eadfdb;
    border-radius: 12px;
    outline: none;
    background: #fffdfc;
    color: var(--brown);
    font-family: inherit;
    font-size: 11px;
    transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
}

.revisi-input-wrap .revisi-control {
    padding-left: 39px;
}

.revisi-control:focus {
    border-color: var(--pink);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(184,137,141,.12);
}

.revisi-control::placeholder {
    color: #b4a4a0;
}

.revisi-filter-field {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.revisi-filter-label {
    display: block;
    min-height: 15px;
    margin: 0 0 6px 2px;
    color: #927f7b;
    font-size: 10px;
    font-weight: 750;
    line-height: 1.3;
}

.revisi-filter-field input[type="date"] {
    color: #6f5c57;
    cursor: pointer;
}

.revisi-filter-field input[type="date"]::-webkit-calendar-picker-indicator {
    cursor: pointer;
    opacity: .75;
}

.revisi-reset {
    display: inline-flex;
    width: 100%;
    min-height: 44px;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 15px;
    border: 1px solid #ead7d5;
    border-radius: 12px;
    background: linear-gradient(120deg, #fbf1ef, #f8eeeb);
    color: var(--pink-dark);
    font-family: inherit;
    font-size: 11px;
    font-weight: 850;
    cursor: pointer;
    transition: all .22s ease;
}

.revisi-reset i {
    font-size: 14px;
}

.revisi-reset:hover {
    border-color: #d8b9b8;
    background: #f2e2df;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(150,105,110,.10);
}

.revisi-reset:active {
    transform: translateY(0);
}

/* =====================================================
   TABEL
===================================================== */

.revisi-table-card {
    overflow: hidden;
    background: white;
    border: 1px solid var(--border);
    border-radius: 19px;
    box-shadow: 0 5px 20px rgba(73,57,54,.035);
}

.revisi-table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 18px 21px;
    border-bottom: 1px solid var(--border);
}

.revisi-table-heading-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.revisi-table-heading-left i {
    color: var(--pink-dark);
    font-size: 18px;
}

.revisi-table-heading h3 {
    margin: 0;
    color: var(--brown);
    font-size: 14px;
    font-weight: 850;
}

.revisi-table-count {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 11px;
    border-radius: 30px;
    background: var(--pink-soft);
    color: var(--pink-dark);
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.revisi-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.revisi-table {
    width: 100%;
    min-width: 1450px;
    border-collapse: separate;
    border-spacing: 0;
}

.revisi-table th {
    position: sticky;
    top: 0;
    z-index: 1;
    padding: 15px 14px;
    border-bottom: 1px solid #efdfdc;
    background: #fcf6f3;
    color: #8f6267;
    font-size: 10px;
    font-weight: 850;
    letter-spacing: .5px;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.revisi-table td {
    padding: 15px 14px;
    border-bottom: 1px solid #f4ebe8;
    color: var(--brown);
    font-size: 11px;
    line-height: 1.6;
    vertical-align: middle;
}

.revisi-table tbody tr {
    transition: background .2s ease;
}

.revisi-table tbody tr:hover {
    background: #fffaf8;
}

.revisi-table tbody tr:last-child td {
    border-bottom: 0;
}

.revisi-number {
    width: 32px;
    height: 32px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background: var(--pink-soft);
    color: var(--pink-dark);
    font-size: 11px;
    font-weight: 850;
}

.revisi-customer {
    max-width: 160px;
    color: var(--brown);
    font-size: 12px;
    font-weight: 800;
}

.revisi-subtext {
    margin-top: 3px;
    color: var(--muted);
    font-size: 10px;
}

.revisi-order-name {
    color: #654d49;
    font-weight: 800;
}

.revisi-description {
    max-width: 190px;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

/* BADGE */

.revisi-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 7px 10px;
    border-radius: 30px;
    font-size: 9px;
    font-weight: 850;
    white-space: nowrap;
}

.status-work.waiting {
    background: #fff3d9;
    color: #9b6a12;
}

.status-work.process {
    background: #e8f1ff;
    color: #3767a7;
}

.status-work.done {
    background: #e5f6e9;
    color: #287642;
}

.status-deadline.overdue {
    background: #ffebeb;
    color: #b43c3c;
}

.status-deadline.safe {
    background: #e5f6e9;
    color: #287642;
}

.status-deadline.tomorrow {
    background: #fff2d9;
    color: #9b691b;
}

.status-deadline.none {
    background: #f0eeee;
    color: #77706e;
}

.status-confirmation.waiting {
    background: #fff3d9;
    color: #9b6a12;
}

.status-confirmation.approved {
    background: #e5f6e9;
    color: #287642;
}

.status-confirmation.rejected {
    background: #ffebeb;
    color: #b43c3c;
}

.revisi-row.is-overdue {
    background: #fffafa;
}

.revisi-row.is-tomorrow {
    background: #fffdf7;
}

/* PROGRESS */

.revisi-progress {
    min-width: 115px;
}

.revisi-progress-label {
    display: flex;
    justify-content: space-between;
    gap: 7px;
    margin-bottom: 6px;
    color: var(--muted);
    font-size: 9px;
    font-weight: 700;
}

.revisi-progress-track {
    width: 100%;
    height: 6px;
    overflow: hidden;
    border-radius: 20px;
    background: #f0e8e5;
}

.revisi-progress-fill {
    height: 100%;
    border-radius: inherit;
    background: linear-gradient(90deg, #c99a9e, #96696e);
    transition: width .35s ease;
}

.revisi-progress-fill.done {
    background: linear-gradient(90deg, #76b88e, #47876a);
}

/* DETAIL */

.revisi-detail {
    min-width: 210px;
}

.revisi-detail summary {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 12px;
    border: 1px solid #f0dfdc;
    border-radius: 10px;
    background: var(--pink-soft);
    color: var(--pink-dark);
    font-size: 10px;
    font-weight: 850;
    cursor: pointer;
    list-style: none;
    white-space: nowrap;
    transition: .2s;
}

.revisi-detail summary::-webkit-details-marker {
    display: none;
}

.revisi-detail summary:hover {
    background: #f1dfdc;
}

.revisi-detail[open] summary {
    background: var(--pink-dark);
    color: white;
}

.revisi-detail-content {
    min-width: 245px;
    max-width: 320px;
    padding: 15px;
    margin-top: 10px;
    border: 1px solid var(--border);
    border-radius: 13px;
    background: #fffdfb;
    box-shadow: 0 5px 15px rgba(73,57,54,.05);
}

.revisi-detail-content p {
    margin: 0 0 11px;
    color: #6f5c57;
    font-size: 10px;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.revisi-detail-content p strong {
    color: var(--pink-dark);
    font-size: 10px;
}

.revisi-photo-group {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin: 12px 0;
}

.revisi-photo-item {
    width: 95px;
    color: var(--brown);
    text-decoration: none;
}

.revisi-photo-item img {
    width: 95px;
    height: 78px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid var(--border);
    transition: .2s;
}

.revisi-photo-item:hover img {
    transform: scale(1.04);
    box-shadow: 0 5px 12px rgba(73,57,54,.12);
}

.revisi-photo-item small {
    display: block;
    margin-top: 5px;
    color: var(--muted);
    font-size: 9px;
    font-weight: 700;
}

.revisi-history {
    padding-top: 13px;
    margin-top: 12px;
    border-top: 1px solid var(--border);
}

.revisi-history-title {
    margin-bottom: 9px;
    color: var(--pink-dark);
    font-size: 11px;
    font-weight: 850;
}

.revisi-history-item {
    position: relative;
    padding: 9px 0 9px 15px;
    border-bottom: 1px dashed var(--border);
}

.revisi-history-item::before {
    content: "";
    position: absolute;
    top: 14px;
    left: 1px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--pink);
}

.revisi-history-item:last-child {
    border-bottom: 0;
}

.revisi-history-item strong {
    color: var(--brown);
    font-size: 10px;
}

.revisi-history-item small {
    display: block;
    margin-top: 3px;
    color: var(--muted);
    font-size: 9px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

/* AKSI */

.revisi-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.revisi-actions form {
    margin: 0;
}

.revisi-action-btn {
    width: 35px;
    height: 35px;
    display: inline-grid;
    place-items: center;
    border: 0;
    border-radius: 10px;
    text-decoration: none !important;
    cursor: pointer;
    font-size: 13px;
    transition: all .2s ease;
}

.revisi-action-edit {
    color: #956b30;
    background: #fff3df;
}

.revisi-action-delete {
    color: #b43c3c;
    background: #ffebeb;
}

.revisi-action-btn:hover {
    transform: translateY(-3px);
    filter: brightness(.96);
    box-shadow: 0 4px 9px rgba(73,57,54,.09);
}

/* EMPTY STATE */

.revisi-empty {
    padding: 55px 20px !important;
    color: var(--muted) !important;
    text-align: center !important;
}

.revisi-empty-icon {
    width: 60px;
    height: 60px;
    display: grid;
    place-items: center;
    margin: 0 auto 13px;
    border-radius: 19px;
    background: var(--pink-soft);
    color: var(--pink-dark);
    font-size: 25px;
}

.revisi-empty strong {
    display: block;
    margin-bottom: 5px;
    color: var(--brown);
    font-size: 13px;
}

.revisi-empty span {
    font-size: 11px;
}

.revisi-pagination {
    padding: 16px 20px;
    border-top: 1px solid var(--border);
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1200px) {
    .revisi-filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 1000px) {
    .revisi-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .revisi-banner {
        min-height: auto;
        padding: 25px 22px;
    }

    .revisi-banner-art {
        display: none;
    }

    .revisi-banner h2 {
        font-size: 22px;
    }

    .revisi-banner p {
        font-size: 12px;
    }

    .revisi-stats {
        gap: 10px;
    }

    .revisi-stat {
        min-height: 95px;
        padding: 13px;
        gap: 10px;
        border-radius: 15px;
    }

    .revisi-stat-icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        border-radius: 12px;
        font-size: 17px;
    }

    .revisi-stat-info small {
        font-size: 10px;
    }

    .revisi-stat-info strong {
        font-size: 19px;
    }

    .revisi-stat-info .stat-currency {
        font-size: 13px;
    }

    .revisi-filter-card {
        padding: 16px;
    }

    .revisi-filter-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .revisi-toolbar {
        align-items: flex-start;
    }

    .revisi-add-btn {
        width: 100%;
    }

    .revisi-table-heading {
        padding: 15px;
    }
}

@media (max-width: 380px) {
    .revisi-stats {
        grid-template-columns: 1fr;
    }
}

@media (prefers-reduced-motion: reduce) {
    .revisi-page *,
    .revisi-page *::before,
    .revisi-page *::after {
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
    }
}
</style>
@endpush

@section('content')
<div class="revisi-page">

    {{-- HERO --}}
    <div class="revisi-banner">
        <div class="revisi-banner-content">
            <div class="revisi-banner-label">
                <i class="bi bi-stars"></i>
                JAITIN MANAGEMENT
            </div>

            <h2>Riwayat Revisi Pesanan</h2>

            <p>
                Kelola dan pantau seluruh proses revisi pesanan pelanggan.
                Pastikan setiap perubahan, proses pengerjaan, dan batas waktu
                tercatat dengan baik agar pelayanan tetap maksimal.
            </p>
        </div>

        <div class="revisi-banner-art">
            <i class="bi bi-journal-check"></i>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="revisi-alert success">
            <i class="bi bi-check-circle-fill"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="revisi-alert error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="revisi-alert error">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- PERINGATAN H-1 --}}
    @if($revisiBesok > 0)
        <div class="revisi-alert warning">
            <i class="bi bi-clock-history"></i>
            <div>
                <strong>Perhatian! Ada {{ $revisiBesok }} revisi dengan batas waktu besok.</strong>
                <div>
                    Pastikan proses pengerjaan revisi tersebut dipantau agar selesai tepat waktu.
                </div>
            </div>
        </div>
    @endif

    {{-- PERINGATAN TERLAMBAT --}}
    @if($revisiTerlambat > 0)
        <div class="revisi-alert error">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>{{ $revisiTerlambat }} revisi telah melewati batas waktu.</strong>
                <div>
                    Periksa kembali revisi yang terlambat dan tindak lanjuti proses pengerjaannya.
                </div>
            </div>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="revisi-stats">

        <div class="revisi-stat" style="--stat-bg:#f8eeeb;--stat-color:#96696e">
            <div class="revisi-stat-icon"><i class="bi bi-arrow-repeat"></i></div>
            <div class="revisi-stat-info">
                <small>Total Revisi</small>
                <strong>{{ $totalRevisi }}</strong>
                <span class="stat-note">Seluruh data revisi</span>
            </div>
        </div>

        <div class="revisi-stat" style="--stat-bg:#fff0ed;--stat-color:#bf6262">
            <div class="revisi-stat-icon"><i class="bi bi-calendar-x"></i></div>
            <div class="revisi-stat-info">
                <small>Revisi Terlambat</small>
                <strong>{{ $revisiTerlambat }}</strong>
                <span class="stat-note">Melewati batas waktu</span>
            </div>
        </div>

        <div class="revisi-stat" style="--stat-bg:#edf7ef;--stat-color:#47876a">
            <div class="revisi-stat-icon"><i class="bi bi-calendar-check"></i></div>
            <div class="revisi-stat-info">
                <small>Dalam Tenggat</small>
                <strong>{{ $revisiDalamTenggat }}</strong>
                <span class="stat-note">Belum melewati batas</span>
            </div>
        </div>

        <div class="revisi-stat" style="--stat-bg:#fff4df;--stat-color:#bd8540">
            <div class="revisi-stat-icon"><i class="bi bi-alarm"></i></div>
            <div class="revisi-stat-info">
                <small>Estimasi Besok (H-1)</small>
                <strong>{{ $revisiBesok }}</strong>
                <span class="stat-note">Perlu segera dipantau</span>
            </div>
        </div>

        <div class="revisi-stat" style="--stat-bg:#f0eeee;--stat-color:#77706e">
            <div class="revisi-stat-icon"><i class="bi bi-calendar-minus"></i></div>
            <div class="revisi-stat-info">
                <small>Belum Ada Tenggat</small>
                <strong>{{ $revisiTanpaTenggat }}</strong>
                <span class="stat-note">Belum ditentukan tanggalnya</span>
            </div>
        </div>

        <div class="revisi-stat" style="--stat-bg:#edf1fa;--stat-color:#6384b5">
            <div class="revisi-stat-icon"><i class="bi bi-wallet2"></i></div>
            <div class="revisi-stat-info">
                <small>Total Biaya Revisi</small>
                <strong class="stat-currency">
                    Rp {{ number_format($totalBiaya, 0, ',', '.') }}
                </strong>
                <span class="stat-note">Akumulasi biaya revisi</span>
            </div>
        </div>

    </div>

    {{-- JUDUL DAN TOMBOL --}}
    <div class="revisi-toolbar">
        <div class="revisi-section-title">
            <div class="revisi-section-icon">
                <i class="bi bi-clipboard2-data"></i>
            </div>
            <div>
                <h3>Data Riwayat Revisi</h3>
                <p>Daftar seluruh revisi pesanan pelanggan JAITIN.</p>
            </div>
        </div>

        <a href="{{ route('karyawan.revisi.create') }}" class="revisi-add-btn">
            <i class="bi bi-plus-circle-fill"></i>
            Tambah Revisi
        </a>
    </div>

    {{-- FILTER --}}
    <div class="revisi-filter-card">

        <div class="revisi-filter-heading">
            <i class="bi bi-funnel-fill"></i>
            Pencarian dan Filter Data
        </div>

        <div class="revisi-filter-grid">

            {{-- PENCARIAN --}}
            <div class="revisi-input-wrap">
                <i class="bi bi-search"></i>
                <input
                    type="text"
                    id="searchRevisi"
                    class="revisi-control"
                    placeholder="Cari pelanggan, pesanan, atau keterangan..."
                >
            </div>

            {{-- FILTER STATUS TENGGAT --}}
            <select id="filterDeadline" class="revisi-control">
                <option value="">Semua Status Tenggat</option>
                <option value="overdue">Melewati Batas</option>
                <option value="tomorrow">Estimasi Besok (H-1)</option>
                <option value="safe">Dalam Batas</option>
                <option value="none">Belum Ditentukan</option>
            </select>

            {{-- FILTER STATUS PENGERJAAN --}}
            <select id="filterWork" class="revisi-control">
                <option value="">Semua Status Pengerjaan</option>
                <option value="Menunggu">Menunggu</option>
                <option value="Sedang Dikerjakan">Sedang Dikerjakan</option>
                <option value="Selesai">Selesai</option>
            </select>

            {{-- TANGGAL MULAI --}}
            <div class="revisi-filter-field">
                <label for="filterTanggalMulai" class="revisi-filter-label">
                    Tanggal Revisi Dari
                </label>

                <input
                    type="date"
                    id="filterTanggalMulai"
                    class="revisi-control"
                >
            </div>

            {{-- TANGGAL SELESAI --}}
            <div class="revisi-filter-field">
                <label for="filterTanggalSelesai" class="revisi-filter-label">
                    Sampai Tanggal
                </label>

                <input
                    type="date"
                    id="filterTanggalSelesai"
                    class="revisi-control"
                >
            </div>

            {{-- PENGURUTAN --}}
            <select id="sortRevisi" class="revisi-control">
                <option value="newest">Tanggal Terbaru</option>
                <option value="oldest">Tanggal Terlama</option>
                <option value="deadline">Batas Waktu Terdekat</option>
                <option value="cost-high">Biaya Tertinggi</option>
                <option value="cost-low">Biaya Terendah</option>
            </select>

            {{-- RESET --}}
            <button type="button" id="resetFilter" class="revisi-reset">
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset Filter
            </button>

        </div>
    </div>

    {{-- TABEL --}}
    <div class="revisi-table-card">

        <div class="revisi-table-heading">
            <div class="revisi-table-heading-left">
                <i class="bi bi-list-ul"></i>
                <h3>Daftar Revisi</h3>
            </div>

            <span class="revisi-table-count" id="jumlahRevisi">
                <i class="bi bi-file-earmark-text"></i>
                {{ $totalRevisi }} data revisi
            </span>
        </div>

        <div class="revisi-table-wrap">
            <table class="revisi-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pelanggan</th>
                        <th>Pesanan</th>
                        <th>Keterangan Revisi</th>
                        <th>Tanggal Revisi</th>
                        <th>Batas Waktu</th>
                        <th>Biaya</th>
                        <th>Status Pengerjaan</th>
                        <th>Progress</th>
                        <th>Status Tenggat</th>
                        <th>Konfirmasi Pelanggan</th>
                        <th>Detail & Riwayat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="revisiTableBody">

                    @forelse($dataRevisi as $index => $item)

                        @php
                            $pesanan = $item->pesanan;
                            $pelanggan = $pesanan?->user;

                            $statusWork = $item->status_revisi ?? 'Menunggu';

                            $workClass = match($statusWork) {
                                'Sedang Dikerjakan' => 'process',
                                'Selesai' => 'done',
                                default => 'waiting',
                            };

                            $progress = match($statusWork) {
                                'Menunggu' => 0,
                                'Sedang Dikerjakan' => 50,
                                'Selesai' => 100,
                                default => 0,
                            };

                            $statusConfirmation = $item->konfirmasi_pelanggan ?? 'Menunggu';

                            $confirmationClass = match($statusConfirmation) {
                                'Disetujui' => 'approved',
                                'Ditolak' => 'rejected',
                                default => 'waiting',
                            };

                            $deadline = $item->batas_waktu_revisi
                                ? \Carbon\Carbon::parse($item->batas_waktu_revisi)
                                : null;

                            $isTomorrow = $deadline &&
                                $deadline->copy()->startOfDay()->equalTo($tomorrow) &&
                                $statusWork !== 'Selesai';

                            if (!$deadline) {
                                $deadlineStatus = 'none';
                                $deadlineLabel = 'Belum Ditentukan';
                            } elseif ($deadline->copy()->startOfDay()->lt($today)) {
                                $deadlineStatus = 'overdue';
                                $deadlineLabel = 'Melewati Batas';
                            } elseif ($isTomorrow) {
                                $deadlineStatus = 'tomorrow';
                                $deadlineLabel = 'Besok (H-1)';
                            } else {
                                $deadlineStatus = 'safe';
                                $deadlineLabel = 'Dalam Batas';
                            }

                            $namaPelanggan = $pelanggan?->nama ?? $pelanggan?->name ?? 'Pelanggan tidak tersedia';
                            $namaPakaian = $pesanan?->jenis_pakaian ?? '-';

                            $searchText = strtolower(
                                $namaPelanggan . ' ' .
                                $namaPakaian . ' ' .
                                ($item->keterangan ?? '') . ' ' .
                                ($item->alasan_revisi ?? '') . ' ' .
                                ($item->id_pesanan ?? '')
                            );

                            $tanggalRevisi = $item->tanggal_revisi
                                ? \Carbon\Carbon::parse($item->tanggal_revisi)
                                : null;

                            $historyItems = $item->riwayatPerubahan;
                        @endphp

                        <tr
                            class="revisi-row {{ $deadlineStatus === 'overdue' ? 'is-overdue' : '' }} {{ $deadlineStatus === 'tomorrow' ? 'is-tomorrow' : '' }}"
                            data-search="{{ $searchText }}"
                            data-status="{{ $deadlineStatus }}"
                            data-work="{{ $statusWork }}"
                            data-date="{{ $tanggalRevisi ? $tanggalRevisi->format('Y-m-d') : '' }}"
                            data-sort-date="{{ $tanggalRevisi ? $tanggalRevisi->timestamp : 0 }}"
                            data-deadline="{{ $deadline ? $deadline->timestamp : 9999999999 }}"
                            data-cost="{{ $item->biaya_revisi ?? 0 }}"
                        >

                            <td>
                                <div class="revisi-number">{{ $index + 1 }}</div>
                            </td>

                            <td>
                                <div class="revisi-customer">{{ $namaPelanggan }}</div>
                                <div class="revisi-subtext">
                                    <i class="bi bi-telephone"></i>
                                    {{ $pelanggan?->no_hp ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="revisi-order-name">{{ $namaPakaian }}</div>
                                <div class="revisi-subtext">
                                    ID Pesanan: {{ $item->id_pesanan ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="revisi-description">
                                    {{ $item->keterangan ?: '-' }}
                                </div>
                            </td>

                            <td>
                                {{ $tanggalRevisi ? $tanggalRevisi->format('d/m/Y H:i') : '-' }}
                            </td>

                            <td>
                                @if($deadline)
                                    <strong>{{ $deadline->format('d/m/Y') }}</strong>

                                    @if($deadlineStatus === 'tomorrow')
                                        <div class="revisi-subtext" style="color:#bd8540;font-weight:800">
                                            <i class="bi bi-alarm"></i> Besok
                                        </div>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <strong>
                                    Rp {{ number_format($item->biaya_revisi ?? 0, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                <span class="revisi-badge status-work {{ $workClass }}">
                                    <i class="bi bi-circle-fill" style="font-size:6px"></i>
                                    {{ $statusWork }}
                                </span>
                            </td>

                            <td>
                                <div class="revisi-progress">
                                    <div class="revisi-progress-label">
                                        <span>Progress</span>
                                        <strong>{{ $progress }}%</strong>
                                    </div>

                                    <div class="revisi-progress-track">
                                        <div
                                            class="revisi-progress-fill {{ $statusWork === 'Selesai' ? 'done' : '' }}"
                                            style="width:{{ $progress }}%"
                                        ></div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="revisi-badge status-deadline {{ $deadlineStatus }}">
                                    @if($deadlineStatus === 'overdue')
                                        <i class="bi bi-exclamation-circle"></i>
                                    @elseif($deadlineStatus === 'tomorrow')
                                        <i class="bi bi-alarm"></i>
                                    @elseif($deadlineStatus === 'safe')
                                        <i class="bi bi-check-circle"></i>
                                    @else
                                        <i class="bi bi-dash-circle"></i>
                                    @endif

                                    {{ $deadlineLabel }}
                                </span>
                            </td>

                            <td>
                                <span class="revisi-badge status-confirmation {{ $confirmationClass }}">
                                    {{ $statusConfirmation }}
                                </span>

                                @if($item->tanggal_konfirmasi)
                                    <div class="revisi-subtext">
                                        {{ \Carbon\Carbon::parse($item->tanggal_konfirmasi)->format('d/m/Y H:i') }}
                                    </div>
                                @endif
                            </td>

                            {{-- DETAIL --}}
                            <td>
                                <details class="revisi-detail">

                                    <summary>
                                        <i class="bi bi-eye-fill"></i>
                                        Lihat Detail
                                    </summary>

                                    <div class="revisi-detail-content">

                                        <p>
                                            <strong>Alasan Revisi</strong><br>
                                            {{ $item->alasan_revisi ?: 'Belum ada alasan revisi.' }}
                                        </p>

                                        <p>
                                            <strong>Keterangan Revisi</strong><br>
                                            {{ $item->keterangan ?: '-' }}
                                        </p>

                                        <p>
                                            <strong>Petugas</strong><br>
                                            {{ $item->user?->nama ?? '-' }}
                                        </p>

                                        <p>
                                            <strong>Status Konfirmasi</strong><br>
                                            {{ $statusConfirmation }}
                                        </p>

                                        <p class="mb-1">
                                            <strong>Dokumentasi Revisi</strong>
                                        </p>

                                        @if($item->foto_sebelum || $item->foto_sesudah)

                                            <div class="revisi-photo-group">

                                                @if($item->foto_sebelum)
                                                    <a
                                                        href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->foto_sebelum) }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="revisi-photo-item"
                                                    >
                                                        <img
                                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->foto_sebelum) }}"
                                                            alt="Foto sebelum revisi"
                                                            loading="lazy"
                                                        >

                                                        <small>Foto Sebelum</small>
                                                    </a>
                                                @endif

                                                @if($item->foto_sesudah)
                                                    <a
                                                        href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->foto_sesudah) }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="revisi-photo-item"
                                                    >
                                                        <img
                                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->foto_sesudah) }}"
                                                            alt="Foto sesudah revisi"
                                                            loading="lazy"
                                                        >

                                                        <small>Foto Sesudah</small>
                                                    </a>
                                                @endif

                                            </div>

                                        @else
                                            <p>Belum ada foto yang diunggah.</p>
                                        @endif

                                        {{-- RIWAYAT PERUBAHAN --}}
                                        <div class="revisi-history">

                                            <div class="revisi-history-title">
                                                <i class="bi bi-clock-history me-1"></i>
                                                Riwayat Perubahan
                                            </div>

                                            @forelse($historyItems as $history)

                                                <div class="revisi-history-item">

                                                    <strong>{{ $history->aksi }}</strong>

                                                    <small>
                                                        <i class="bi bi-person"></i>
                                                        {{ $history->user?->nama ?? 'Pengguna' }}
                                                    </small>

                                                    <small>
                                                        <i class="bi bi-calendar3"></i>
                                                        {{ $history->created_at
                                                            ? \Carbon\Carbon::parse($history->created_at)->format('d/m/Y H:i')
                                                            : '-' }}
                                                    </small>

                                                    @if($history->detail_perubahan)
                                                        <small>
                                                            @foreach($history->detail_perubahan as $key => $value)
                                                                {{ ucfirst(str_replace('_', ' ', $key)) }}:
                                                                {{ is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value }}<br>
                                                            @endforeach
                                                        </small>
                                                    @endif

                                                </div>

                                            @empty
                                                <p class="mb-0">
                                                    Belum ada riwayat perubahan.
                                                </p>
                                            @endforelse

                                        </div>
                                    </div>
                                </details>
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="revisi-actions">

                                    <a
                                        href="{{ route('karyawan.revisi.edit', $item->id_revisi) }}"
                                        class="revisi-action-btn revisi-action-edit"
                                        title="Edit Revisi"
                                        aria-label="Edit Revisi"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form
                                        action="{{ route('karyawan.revisi.destroy', $item->id_revisi) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data revisi ini? Tindakan ini tidak dapat dibatalkan.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="revisi-action-btn revisi-action-delete"
                                            title="Hapus Revisi"
                                            aria-label="Hapus Revisi"
                                        >
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="13" class="revisi-empty">
                                <div class="revisi-empty-icon">
                                    <i class="bi bi-inbox"></i>
                                </div>

                                <strong>Belum Ada Data Revisi</strong>
                                <span>Data revisi pelanggan akan ditampilkan di sini.</span>
                            </td>
                        </tr>

                    @endforelse

                    <tr id="noResult" style="display:none">
                        <td colspan="13" class="revisi-empty">
                            <div class="revisi-empty-icon">
                                <i class="bi bi-search"></i>
                            </div>

                            <strong>Data Tidak Ditemukan</strong>
                            <span>Coba gunakan kata kunci atau filter yang berbeda.</span>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        @if(method_exists($dataRevisi, 'links'))
            <div class="revisi-pagination">
                {{ $dataRevisi->links() }}
            </div>
        @endif

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchRevisi');
    const deadlineFilter = document.getElementById('filterDeadline');
    const workFilter = document.getElementById('filterWork');
    const tanggalMulai = document.getElementById('filterTanggalMulai');
    const tanggalSelesai = document.getElementById('filterTanggalSelesai');
    const sortSelect = document.getElementById('sortRevisi');
    const resetButton = document.getElementById('resetFilter');

    const tableBody = document.getElementById('revisiTableBody');
    const rows = Array.from(document.querySelectorAll('.revisi-row'));
    const noResult = document.getElementById('noResult');
    const jumlahRevisi = document.getElementById('jumlahRevisi');

    /* =====================================================
       PENGURUTAN DATA
    ===================================================== */

    function sortRows() {
        if (!tableBody || !sortSelect) return;

        const sortedRows = [...rows];
        const sortValue = sortSelect.value;

        sortedRows.sort(function (a, b) {

            const dateA = Number(a.dataset.sortDate || 0);
            const dateB = Number(b.dataset.sortDate || 0);

            const deadlineA = Number(a.dataset.deadline || 9999999999);
            const deadlineB = Number(b.dataset.deadline || 9999999999);

            const costA = Number(a.dataset.cost || 0);
            const costB = Number(b.dataset.cost || 0);

            switch (sortValue) {

                case 'oldest':
                    return dateA - dateB;

                case 'deadline':
                    return deadlineA - deadlineB;

                case 'cost-high':
                    return costB - costA;

                case 'cost-low':
                    return costA - costB;

                case 'newest':
                default:
                    return dateB - dateA;
            }
        });

        sortedRows.forEach(function (row) {
            tableBody.insertBefore(row, noResult);
        });
    }

    /* =====================================================
       FILTER DATA
    ===================================================== */

    function filterRevisi() {

        const keyword = searchInput.value.toLowerCase().trim();
        const selectedDeadline = deadlineFilter.value;
        const selectedWork = workFilter.value;

        const startDate = tanggalMulai.value;
        const endDate = tanggalSelesai.value;

        // Validasi rentang tanggal
        if (startDate && endDate && startDate > endDate) {
            tanggalSelesai.setCustomValidity(
                'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.'
            );
        } else {
            tanggalSelesai.setCustomValidity('');
        }

        let visibleCount = 0;

        rows.forEach(function (row) {

            const searchText = (row.dataset.search || '').toLowerCase();
            const deadlineStatus = row.dataset.status || '';
            const workStatus = row.dataset.work || '';
            const revisionDate = row.dataset.date || '';

            const matchSearch = searchText.includes(keyword);

            const matchDeadline =
                selectedDeadline === '' ||
                deadlineStatus === selectedDeadline;

            const matchWork =
                selectedWork === '' ||
                workStatus === selectedWork;

            // Filter tanggal mulai
            const matchStartDate =
                startDate === '' ||
                (revisionDate !== '' && revisionDate >= startDate);

            // Filter tanggal akhir
            const matchEndDate =
                endDate === '' ||
                (revisionDate !== '' && revisionDate <= endDate);

            const isVisible =
                matchSearch &&
                matchDeadline &&
                matchWork &&
                matchStartDate &&
                matchEndDate;

            row.style.display = isVisible ? '' : 'none';

            if (isVisible) {
                visibleCount++;
            }
        });

        // Tampilkan pesan jika data tidak ditemukan
        if (noResult) {
            noResult.style.display =
                rows.length > 0 && visibleCount === 0 ? '' : 'none';
        }

        // Perbarui jumlah data
        if (jumlahRevisi) {
            jumlahRevisi.innerHTML =
                '<i class="bi bi-file-earmark-text"></i> ' +
                visibleCount + ' data ditampilkan';
        }
    }

    /* =====================================================
       VALIDASI TANGGAL
    ===================================================== */

    tanggalMulai.addEventListener('change', function () {

        tanggalSelesai.min = tanggalMulai.value || '';

        if (
            tanggalSelesai.value &&
            tanggalMulai.value &&
            tanggalSelesai.value < tanggalMulai.value
        ) {
            tanggalSelesai.value = '';
        }

        filterRevisi();
    });

    tanggalSelesai.addEventListener('change', function () {

        tanggalMulai.max = tanggalSelesai.value || '';

        if (
            tanggalMulai.value &&
            tanggalSelesai.value &&
            tanggalMulai.value > tanggalSelesai.value
        ) {
            tanggalMulai.value = '';
        }

        filterRevisi();
    });

    /* =====================================================
       EVENT FILTER
    ===================================================== */

    searchInput.addEventListener('input', filterRevisi);
    deadlineFilter.addEventListener('change', filterRevisi);
    workFilter.addEventListener('change', filterRevisi);

    sortSelect.addEventListener('change', function () {
        sortRows();
        filterRevisi();
    });

    /* =====================================================
       RESET FILTER
    ===================================================== */

    resetButton.addEventListener('click', function () {

        searchInput.value = '';
        deadlineFilter.value = '';
        workFilter.value = '';

        tanggalMulai.value = '';
        tanggalSelesai.value = '';

        tanggalMulai.removeAttribute('max');
        tanggalSelesai.removeAttribute('min');

        tanggalSelesai.setCustomValidity('');

        sortSelect.value = 'newest';

        sortRows();
        filterRevisi();
    });

    // Jalankan saat halaman pertama kali dibuka
    sortRows();
    filterRevisi();

});
</script>
@endpush