
@extends('layouts.karyawan')

@section('title', 'Ukuran Pelanggan - JAITIN')
@section('page-title', 'Ukuran Pelanggan')
@section('page-description', 'Kelola data ukuran pelanggan untuk kebutuhan pengerjaan jahit.')

@push('styles')
<style>
/* =====================================================
   UKURAN PELANGGAN - JAITIN
===================================================== */

.ukuran-page {
    --primary: #b8898d;
    --primary-dark: #986b70;
    --primary-soft: #f5e7e7;
    --cream: #fffaf6;
    --text: #493b3b;
    --muted: #8c7b7b;
    --border: #eee1dc;

    display: flex;
    flex-direction: column;
    gap: 25px;
    width: 100%;
    color: var(--text);
}

.ukuran-page,
.ukuran-page * {
    box-sizing: border-box;
}

.ukuran-page a {
    text-decoration: none;
}

/* =====================================================
   ANIMATION
===================================================== */

@keyframes ukuranFadeUp {
    from {
        opacity: 0;
        transform: translateY(18px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes ukuranFloat {
    0%, 100% {
        transform: translateY(0) rotate(-5deg);
    }
    50% {
        transform: translateY(-8px) rotate(-2deg);
    }
}

@keyframes ukuranShine {
    0% {
        transform: translateX(-120%) rotate(15deg);
    }
    100% {
        transform: translateX(220%) rotate(15deg);
    }
}

.ukuran-animate {
    animation: ukuranFadeUp .65s ease both;
}

.ukuran-animate-delay-1 {
    animation-delay: .1s;
}

.ukuran-animate-delay-2 {
    animation-delay: .2s;
}

.ukuran-animate-delay-3 {
    animation-delay: .3s;
}

/* =====================================================
   HERO BANNER
===================================================== */

.ukuran-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    min-height: 210px;
    padding: 32px 35px;
    overflow: hidden;
    border-radius: 22px;
    color: #fffaf5;
    background: linear-gradient(115deg, #94666d 0%, #b8898d 55%, #d6a89a 100%);
    box-shadow: 0 13px 32px rgba(142, 98, 104, .15);
}

.ukuran-hero::before,
.ukuran-hero::after {
    position: absolute;
    content: "";
    pointer-events: none;
    border-radius: 50%;
}

.ukuran-hero::before {
    width: 290px;
    height: 290px;
    top: -190px;
    right: 110px;
    border: 1px solid rgba(255,255,255,.22);
    box-shadow:
        0 0 0 25px rgba(255,255,255,.035),
        0 0 0 55px rgba(255,255,255,.025);
}

.ukuran-hero::after {
    width: 210px;
    height: 210px;
    right: -65px;
    bottom: -145px;
    background: rgba(255,255,255,.1);
}

.ukuran-hero-content {
    position: relative;
    z-index: 2;
    max-width: 650px;
}

.ukuran-hero-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 13px;
    margin-bottom: 15px;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 30px;
    background: rgba(255,255,255,.13);
    color: #fffaf5;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
}

.ukuran-hero h2 {
    margin: 0 0 10px;
    color: #fffaf5;
    font-family: 'Playfair Display', serif;
    font-size: clamp(24px, 3vw, 33px);
    font-weight: 700;
    line-height: 1.35;
}

.ukuran-hero h2 span {
    color: #ffead8;
}

.ukuran-hero p {
    max-width: 540px;
    margin: 0;
    color: rgba(255,250,245,.9);
    font-size: 12px;
    line-height: 1.9;
}

.ukuran-hero-decoration {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 105px;
    height: 105px;
    flex-shrink: 0;
    margin-right: 25px;
    border: 1px solid rgba(255,255,255,.32);
    border-radius: 28px;
    background: rgba(255,255,255,.14);
    box-shadow: 0 12px 30px rgba(85,48,51,.08);
    animation: ukuranFloat 4s ease-in-out infinite;
}

.ukuran-hero-decoration .material-symbols-rounded {
    color: #fffaf5;
    font-size: 52px;
}

.ukuran-hero-sparkle {
    position: absolute;
    top: 11px;
    right: 12px;
    color: #ffead8;
    font-size: 19px !important;
}

/* =====================================================
   STATISTICS
===================================================== */

.ukuran-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}

.ukuran-stat-card {
    position: relative;
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
    padding: 20px;
    overflow: hidden;
    border: 1px solid var(--border);
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 6px 20px rgba(99,65,65,.045);
    transition: transform .25s ease, box-shadow .25s ease;
}

.ukuran-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 13px 27px rgba(99,65,65,.09);
}

.ukuran-stat-card::after {
    position: absolute;
    right: -28px;
    bottom: -40px;
    width: 95px;
    height: 95px;
    border-radius: 50%;
    background: var(--stat-soft);
    content: "";
    opacity: .7;
}

.ukuran-stat-icon {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    border-radius: 15px;
    background: var(--stat-soft);
    color: var(--stat-color);
}

.ukuran-stat-icon .material-symbols-rounded {
    font-size: 25px;
}

.ukuran-stat-info {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.ukuran-stat-info span {
    display: block;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.5;
}

.ukuran-stat-info strong {
    display: block;
    margin-top: 4px;
    color: var(--text);
    font-size: 25px;
    font-weight: 800;
    line-height: 1.2;
}

.ukuran-stat-info small {
    display: block;
    margin-top: 5px;
    color: #a18b84;
    font-size: 10px;
}

.stat-total {
    --stat-color: #a36e77;
    --stat-soft: #f5e5e7;
}

.stat-complete {
    --stat-color: #588873;
    --stat-soft: #e4f1e8;
}

.stat-incomplete {
    --stat-color: #b47d49;
    --stat-soft: #f7ebdc;
}

/* =====================================================
   INFORMATION BANNER
===================================================== */

.ukuran-info {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 18px 20px;
    border: 1px solid #ead9d1;
    border-radius: 16px;
    background: linear-gradient(110deg, #fbf0eb, #fffaf5);
}

.ukuran-info-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    border-radius: 13px;
    background: #f1dfe0;
    color: #98676d;
}

.ukuran-info-icon .material-symbols-rounded {
    font-size: 23px;
}

.ukuran-info h3 {
    margin: 0 0 5px;
    color: #604b46;
    font-size: 13px;
    font-weight: 800;
}

.ukuran-info p {
    margin: 0;
    color: #8d7770;
    font-size: 11px;
    line-height: 1.8;
}

/* =====================================================
   MAIN SECTION
===================================================== */

.ukuran-section {
    min-width: 0;
    padding: 24px;
    border: 1px solid var(--border);
    border-radius: 19px;
    background: #fff;
    box-shadow: 0 8px 24px rgba(99,65,65,.055);
}

.ukuran-section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 22px;
}

.ukuran-heading {
    display: flex;
    align-items: center;
    gap: 12px;
}

.ukuran-heading-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 14px;
    background: #f5e5e5;
    color: #80575d;
}

.ukuran-heading-icon .material-symbols-rounded {
    font-size: 24px;
}

.ukuran-heading h2 {
    margin: 0;
    color: var(--text);
    font-size: 16px;
    font-weight: 800;
}

.ukuran-heading p {
    margin: 5px 0 0;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.6;
}

/* =====================================================
   HEADER ACTIONS
===================================================== */

.ukuran-header-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 9px;
}

.btn-tambah-ukuran,
.btn-export-ukuran {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 11px 14px;
    overflow: hidden;
    border: 1px solid transparent;
    border-radius: 11px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
    transition: transform .25s ease, box-shadow .25s ease;
}

.btn-tambah-ukuran {
    background: linear-gradient(120deg, #b8898d, #9f7378);
    color: #fff !important;
    box-shadow: 0 5px 13px rgba(159,115,120,.18);
}

.btn-tambah-ukuran::after {
    position: absolute;
    top: -50%;
    left: -100%;
    width: 45%;
    height: 200%;
    background: rgba(255,255,255,.18);
    content: "";
    transform: rotate(15deg);
    transition: left .5s ease;
}

.btn-tambah-ukuran:hover {
    color: #fff !important;
    transform: translateY(-3px);
    box-shadow: 0 9px 19px rgba(159,115,120,.25);
}

.btn-tambah-ukuran:hover::after {
    left: 150%;
}

.btn-export-ukuran {
    border-color: #eadbd7;
    background: #fffaf7;
    color: #765b56 !important;
}

.btn-export-ukuran:hover {
    transform: translateY(-3px);
}

.btn-export-excel:hover {
    background: #e8f3eb;
    border-color: #c8dfce;
    color: #56846a !important;
}

.btn-export-pdf:hover {
    background: #fbe9e8;
    border-color: #ebcecb;
    color: #a35f60 !important;
}

.btn-tambah-ukuran .material-symbols-rounded,
.btn-export-ukuran .material-symbols-rounded {
    font-size: 18px;
}

/* =====================================================
   SEARCH AND FILTER
===================================================== */

.ukuran-toolbar {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-bottom: 18px;
}

.ukuran-search {
    position: relative;
    width: 100%;
    max-width: 430px;
}

.ukuran-search .material-symbols-rounded {
    position: absolute;
    top: 50%;
    left: 13px;
    color: #a18b84;
    font-size: 20px;
    transform: translateY(-50%);
    pointer-events: none;
}

.ukuran-search input {
    width: 100%;
    height: 43px;
    padding: 0 14px 0 42px;
    border: 1px solid #eee1dc;
    border-radius: 11px;
    outline: none;
    background: #fffdfb;
    color: var(--text);
    font-family: inherit;
    font-size: 11px;
    transition: border-color .2s, box-shadow .2s;
}

.ukuran-search input:focus,
.ukuran-filter select:focus,
.ukuran-date-input:focus {
    border-color: #c99da0;
    box-shadow: 0 0 0 3px rgba(184,137,141,.12);
}

.ukuran-search input::placeholder {
    color: #b3a29c;
}

.ukuran-filter {
    display: grid;
    grid-template-columns: minmax(160px, 1fr) repeat(2, minmax(160px, 1fr)) minmax(180px, 1fr) auto;
    align-items: end;
    gap: 10px;
}

.ukuran-filter-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}

.ukuran-filter-label {
    color: #846e68;
    font-size: 10px;
    font-weight: 800;
}

.ukuran-filter select,
.ukuran-date-input {
    width: 100%;
    height: 43px;
    min-width: 0;
    padding: 0 12px;
    border: 1px solid #eee1dc;
    border-radius: 11px;
    outline: none;
    background: #fffdfb;
    color: #725b57;
    font-family: inherit;
    font-size: 11px;
    transition: border-color .2s, box-shadow .2s;
}

.ukuran-filter select {
    cursor: pointer;
}

.ukuran-date-input {
    color-scheme: light;
    cursor: pointer;
}

.ukuran-date-input::-webkit-calendar-picker-indicator {
    cursor: pointer;
    opacity: .65;
}

.btn-reset-ukuran {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    height: 43px;
    padding: 0 13px;
    border: 1px solid #eee1dc;
    border-radius: 11px;
    background: #fffaf7;
    color: #896c6d;
    font-family: inherit;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
    cursor: pointer;
    transition: all .2s;
}

.btn-reset-ukuran:hover {
    background: #f7e9e6;
    border-color: #e3c9c5;
    transform: translateY(-2px);
}

.btn-reset-ukuran .material-symbols-rounded {
    font-size: 17px;
}

.ukuran-filter-note {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #a18b84;
    font-size: 10px;
}

.ukuran-filter-note .material-symbols-rounded {
    color: #b8898d;
    font-size: 16px;
}

/* =====================================================
   TABLE
===================================================== */

.ukuran-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 13px;
}

.ukuran-table {
    width: 100%;
    min-width: 1450px;
    border-collapse: collapse;
    text-align: left;
}

.ukuran-table thead {
    background: #f7eeea;
}

.ukuran-table th {
    padding: 15px 13px;
    color: #725b57;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.ukuran-table td {
    padding: 14px 13px;
    border-top: 1px solid #f1e8e4;
    color: #655453;
    font-size: 11px;
    white-space: nowrap;
}

.ukuran-table tbody tr {
    transition: background .2s ease;
}

.ukuran-table tbody tr:hover {
    background: #fffaf8;
}

.ukuran-table tbody tr[hidden] {
    display: none;
}

.ukuran-number {
    color: #a18b84 !important;
    font-weight: 700;
}

.ukuran-customer-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.ukuran-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    border-radius: 11px;
    background: #f5e5e7;
    color: #98676d;
    font-size: 12px;
    font-weight: 800;
}

.ukuran-customer-name {
    color: #493b3b;
    font-size: 11px;
    font-weight: 800;
}

.ukuran-value {
    color: #71585a !important;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}

.ukuran-unit {
    margin-left: 3px;
    color: #a18b84;
    font-size: 9px;
}

.ukuran-date {
    color: #8c7b7b !important;
    line-height: 1.7;
}

.ukuran-date small {
    color: #a18b84;
    font-size: 10px;
}

/* =====================================================
   STATUS
===================================================== */

.ukuran-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
}

.ukuran-status::before {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    content: "";
}

.ukuran-status.complete {
    background: #e8f3eb;
    color: #56846a;
}

.ukuran-status.incomplete {
    background: #fff1df;
    color: #b17b43;
}

/* =====================================================
   ACTION BUTTONS
===================================================== */

.ukuran-action-group {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
}

.btn-action-ukuran,
.btn-edit-ukuran {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    padding: 0;
    border: 1px solid transparent;
    border-radius: 10px;
    cursor: pointer;
    text-decoration: none;
    transition: all .25s ease;
}

.btn-action-ukuran .material-symbols-rounded,
.btn-edit-ukuran .material-symbols-rounded {
    font-size: 19px;
}

/* DETAIL */
.btn-detail-ukuran {
    background: #f0edf8;
    color: #75658f !important;
    border-color: #e4def0;
}

.btn-detail-ukuran:hover {
    background: #e5def2;
    border-color: #cfc1e5;
    transform: translateY(-3px);
    box-shadow: 0 5px 12px rgba(117,101,143,.15);
}

/* RIWAYAT */
.btn-riwayat-ukuran {
    background: #edf3f7;
    color: #5c7c91 !important;
    border-color: #dce8ef;
}

.btn-riwayat-ukuran:hover {
    background: #dfeaf1;
    border-color: #c6dce8;
    transform: translateY(-3px);
    box-shadow: 0 5px 12px rgba(92,124,145,.15);
}

/* EDIT */
.btn-edit-ukuran {
    background: #fbefee;
    color: #986b70 !important;
    border-color: #eedbd9;
}

.btn-edit-ukuran:hover {
    background: #f1dedd;
    border-color: #e5c6c5;
    transform: translateY(-3px);
    box-shadow: 0 5px 12px rgba(152,107,112,.15);
}

/* =====================================================
   EMPTY STATE
===================================================== */

.ukuran-empty {
    padding: 48px 20px !important;
    text-align: center;
    white-space: normal !important;
}

.ukuran-empty-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 9px;
    color: var(--muted);
}

.ukuran-empty-content > .material-symbols-rounded {
    font-size: 43px;
    color: #d1afb1;
}

.ukuran-empty-content strong {
    color: var(--text);
    font-size: 13px;
}

.ukuran-empty-content span:last-child {
    font-size: 11px;
    line-height: 1.7;
}

/* =====================================================
   TABLE FOOTER
===================================================== */

.ukuran-table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 16px;
    color: var(--muted);
    font-size: 10px;
}

.ukuran-table-footer strong {
    color: var(--text);
}

.ukuran-table-hint {
    display: flex;
    align-items: center;
    gap: 5px;
}

.ukuran-table-hint .material-symbols-rounded {
    font-size: 17px;
}

.ukuran-no-results {
    display: none;
    padding: 30px 15px;
    border: 1px dashed #e8d7d1;
    border-radius: 12px;
    background: #fffaf7;
    color: #927f7b;
    font-size: 11px;
    text-align: center;
}

.ukuran-no-results .material-symbols-rounded {
    display: block;
    margin-bottom: 7px;
    color: #c49a9d;
    font-size: 30px;
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1100px) {
    .ukuran-section-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .ukuran-header-actions {
        justify-content: flex-start;
        width: 100%;
    }

    .ukuran-filter {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .btn-reset-ukuran {
        width: 100%;
    }
}

@media (max-width: 700px) {
    .ukuran-page {
        gap: 19px;
    }

    .ukuran-hero {
        min-height: auto;
        padding: 25px 22px;
    }

    .ukuran-hero-decoration {
        width: 75px;
        height: 75px;
        margin-right: 0;
        border-radius: 20px;
    }

    .ukuran-hero-decoration .material-symbols-rounded {
        font-size: 38px;
    }

    .ukuran-hero h2 {
        font-size: 24px;
    }

    .ukuran-section {
        padding: 18px 14px;
    }

    .ukuran-search {
        max-width: none;
    }

    .ukuran-filter {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ukuran-table-footer {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (max-width: 520px) {
    .ukuran-hero {
        padding: 22px 18px;
        border-radius: 18px;
    }

    .ukuran-hero-decoration {
        display: none;
    }

    .ukuran-hero h2 {
        font-size: 22px;
    }

    .ukuran-hero p {
        font-size: 11px;
    }

    .ukuran-stats {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .ukuran-stat-card {
        padding: 15px;
    }

    .ukuran-stat-icon {
        width: 42px;
        height: 42px;
    }

    .ukuran-stat-info strong {
        font-size: 22px;
    }

    .ukuran-info {
        padding: 15px;
    }

    .ukuran-heading h2 {
        font-size: 14px;
    }

    .ukuran-heading p {
        font-size: 10px;
        line-height: 1.6;
    }

    .ukuran-heading-icon {
        width: 40px;
        height: 40px;
    }

    .ukuran-header-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .ukuran-header-actions .btn-tambah-ukuran {
        grid-column: 1 / -1;
        width: 100%;
    }

    .ukuran-filter {
        grid-template-columns: 1fr;
    }

    .ukuran-action-group {
        gap: 5px;
    }

    .btn-action-ukuran,
    .btn-edit-ukuran {
        width: 33px;
        height: 33px;
        border-radius: 9px;
    }

    .btn-action-ukuran .material-symbols-rounded,
    .btn-edit-ukuran .material-symbols-rounded {
        font-size: 17px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .ukuran-animate,
    .ukuran-hero-decoration {
        animation: none !important;
    }

    .ukuran-stat-card,
    .btn-tambah-ukuran,
    .btn-action-ukuran,
    .btn-edit-ukuran {
        transition: none !important;
    }
}
</style>
@endpush


@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | PERHITUNGAN DATA UKURAN
    |--------------------------------------------------------------------------
    */

    $kolomUkuran = [
        'panjang_baju',
        'lebar_bahu',
        'lingkar_dada',
        'lingkar_pinggang',
        'lingkar_lengan',
    ];

    $totalUkuran = $ukuran->count();

    $ukuranLengkap = $ukuran->filter(function ($item) use ($kolomUkuran) {
        foreach ($kolomUkuran as $kolom) {
            if ($item->{$kolom} === null || $item->{$kolom} === '') {
                return false;
            }
        }

        return true;
    })->count();

    $ukuranBelumLengkap = $totalUkuran - $ukuranLengkap;
@endphp


<div class="ukuran-page">

    {{-- HERO BANNER --}}
    <section class="ukuran-hero ukuran-animate">

        <div class="ukuran-hero-content">

            <div class="ukuran-hero-label">
                <span class="material-symbols-rounded">auto_awesome</span>
                JAITIN MEASUREMENT CENTER
            </div>

            <h2>
                Data Ukuran<br>
                <span>Pelanggan JAITIN</span>
            </h2>

            <p>
                Kelola dan periksa detail ukuran pelanggan sebagai acuan
                pengerjaan pakaian. Pastikan setiap ukuran tercatat dengan
                tepat agar hasil jahitan sesuai kebutuhan pelanggan.
            </p>

        </div>

        <div class="ukuran-hero-decoration" aria-hidden="true">
            <span class="material-symbols-rounded">straighten</span>
            <span class="material-symbols-rounded ukuran-hero-sparkle">auto_awesome</span>
        </div>

    </section>


    {{-- STATISTIK UKURAN --}}
    <section class="ukuran-stats">

        <article class="ukuran-stat-card ukuran-animate ukuran-animate-delay-1">

            <div class="ukuran-stat-icon stat-total">
                <span class="material-symbols-rounded">groups</span>
            </div>

            <div class="ukuran-stat-info">
                <span>Total Data Ukuran</span>
                <strong>{{ number_format($totalUkuran, 0, ',', '.') }}</strong>
                <small>Seluruh data pelanggan</small>
            </div>

        </article>


        <article class="ukuran-stat-card ukuran-animate ukuran-animate-delay-2">

            <div class="ukuran-stat-icon stat-complete">
                <span class="material-symbols-rounded">task_alt</span>
            </div>

            <div class="ukuran-stat-info">
                <span>Ukuran Lengkap</span>
                <strong>{{ number_format($ukuranLengkap, 0, ',', '.') }}</strong>
                <small>Seluruh 5 ukuran sudah terisi</small>
            </div>

        </article>


        <article class="ukuran-stat-card ukuran-animate ukuran-animate-delay-3">

            <div class="ukuran-stat-icon stat-incomplete">
                <span class="material-symbols-rounded">pending_actions</span>
            </div>

            <div class="ukuran-stat-info">
                <span>Belum Lengkap</span>
                <strong>{{ number_format($ukuranBelumLengkap, 0, ',', '.') }}</strong>
                <small>Masih ada ukuran yang kosong</small>
            </div>

        </article>

    </section>


    {{-- INFORMASI --}}
    <section class="ukuran-info ukuran-animate">

        <div class="ukuran-info-icon">
            <span class="material-symbols-rounded">lightbulb</span>
        </div>

        <div>
            <h3>Perhatikan Kelengkapan Ukuran</h3>
            <p>
                Pastikan lima jenis ukuran pelanggan telah dicatat sebelum
                digunakan dalam proses pengerjaan. Gunakan tombol Edit untuk
                memperbarui data apabila terdapat ukuran yang belum lengkap
                atau perlu disesuaikan.
            </p>
        </div>

    </section>


    {{-- DAFTAR UKURAN --}}
    <section class="ukuran-section ukuran-animate">

        <div class="ukuran-section-header">

            <div class="ukuran-heading">

                <div class="ukuran-heading-icon">
                    <span class="material-symbols-rounded">format_list_bulleted</span>
                </div>

                <div>
                    <h2>Daftar Ukuran Pelanggan</h2>
                    <p>Data ukuran pelanggan yang telah tersimpan dalam sistem.</p>
                </div>

            </div>


            {{-- TOMBOL EXPORT DAN TAMBAH --}}
            <div class="ukuran-header-actions">

                <a href="{{ route('karyawan.ukuran.export.excel') }}"
                   class="btn-export-ukuran btn-export-excel">

                    <span class="material-symbols-rounded">description</span>
                    Export Excel

                </a>

                <a href="{{ route('karyawan.ukuran.export.pdf') }}"
                   class="btn-export-ukuran btn-export-pdf">

                    <span class="material-symbols-rounded">picture_as_pdf</span>
                    Export PDF

                </a>

                <a href="{{ route('karyawan.ukuran.create') }}"
                   class="btn-tambah-ukuran">

                    <span class="material-symbols-rounded">add</span>
                    Tambah Ukuran

                </a>

            </div>

        </div>


        {{-- PENCARIAN DAN FILTER --}}
        <div class="ukuran-toolbar">

            <div class="ukuran-search">

                <span class="material-symbols-rounded">search</span>

                <input
                    type="text"
                    id="searchUkuran"
                    placeholder="Cari nama pelanggan..."
                    autocomplete="off"
                    aria-label="Cari nama pelanggan"
                >

            </div>


            <div class="ukuran-filter">

                {{-- FILTER KELENGKAPAN --}}
                <div class="ukuran-filter-group">

                    <label for="filterUkuran" class="ukuran-filter-label">
                        Status Kelengkapan
                    </label>

                    <select id="filterUkuran" aria-label="Filter kelengkapan ukuran">
                        <option value="all">Semua Data</option>
                        <option value="complete">Ukuran Lengkap</option>
                        <option value="incomplete">Belum Lengkap</option>
                    </select>

                </div>


                {{-- FILTER TANGGAL MULAI --}}
                <div class="ukuran-filter-group">

                    <label for="tanggalMulai" class="ukuran-filter-label">
                        Dari Tanggal
                    </label>

                    <input
                        type="date"
                        id="tanggalMulai"
                        class="ukuran-date-input"
                        aria-label="Filter tanggal pengukuran mulai"
                    >

                </div>


                {{-- FILTER TANGGAL AKHIR --}}
                <div class="ukuran-filter-group">

                    <label for="tanggalSelesai" class="ukuran-filter-label">
                        Sampai Tanggal
                    </label>

                    <input
                        type="date"
                        id="tanggalSelesai"
                        class="ukuran-date-input"
                        aria-label="Filter tanggal pengukuran sampai"
                    >

                </div>


                {{-- RESET --}}
                <div class="ukuran-filter-group">

                    <label class="ukuran-filter-label">
                        Tindakan
                    </label>

                    <button type="button"
                            class="btn-reset-ukuran"
                            id="resetUkuran">

                        <span class="material-symbols-rounded">restart_alt</span>
                        Reset Filter

                    </button>

                </div>

            </div>

            <div class="ukuran-filter-note">
                <span class="material-symbols-rounded">info</span>
                Filter tanggal berdasarkan tanggal pengukuran pelanggan.
            </div>

        </div>


        {{-- TABEL --}}
        <div class="ukuran-table-wrapper">

            <table class="ukuran-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pelanggan</th>
                        <th>Panjang Baju</th>
                        <th>Lebar Bahu</th>
                        <th>Lingkar Dada</th>
                        <th>Lingkar Pinggang</th>
                        <th>Lingkar Lengan</th>
                        <th>Tanggal Pengukuran</th>
                        <th>Terakhir Diperbarui</th>
                        <th>Kelengkapan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>


                <tbody id="ukuranTableBody">

                    @forelse($ukuran as $item)

                        @php
                            $dataLengkap = true;

                            foreach ($kolomUkuran as $kolom) {
                                if ($item->{$kolom} === null || $item->{$kolom} === '') {
                                    $dataLengkap = false;
                                    break;
                                }
                            }

                            $namaPelanggan = $item->user->nama ?? 'Pelanggan';

                            $inisial = mb_strtoupper(
                                mb_substr(trim($namaPelanggan), 0, 1)
                            );

                            $tanggalPengukuran = $item->tanggal
                                ? $item->tanggal->format('Y-m-d')
                                : '';
                        @endphp

                        <tr class="ukuran-row"
                            data-complete="{{ $dataLengkap ? '1' : '0' }}"
                            data-date="{{ $tanggalPengukuran }}">

                            {{-- NOMOR --}}
                            <td class="ukuran-number">
                                {{ $loop->iteration }}
                            </td>


                            {{-- NAMA PELANGGAN --}}
                            <td>
                                <div class="ukuran-customer-cell">

                                    <div class="ukuran-avatar">
                                        {{ $inisial }}
                                    </div>

                                    <span class="ukuran-customer-name">
                                        {{ $namaPelanggan }}
                                    </span>

                                </div>
                            </td>


                            {{-- PANJANG BAJU --}}
                            <td class="ukuran-value">
                                {{ $item->panjang_baju !== null ? number_format((float) $item->panjang_baju, 2, ',', '.') : '-' }}

                                @if($item->panjang_baju !== null)
                                    <span class="ukuran-unit">cm</span>
                                @endif
                            </td>


                            {{-- LEBAR BAHU --}}
                            <td class="ukuran-value">
                                {{ $item->lebar_bahu !== null ? number_format((float) $item->lebar_bahu, 2, ',', '.') : '-' }}

                                @if($item->lebar_bahu !== null)
                                    <span class="ukuran-unit">cm</span>
                                @endif
                            </td>


                            {{-- LINGKAR DADA --}}
                            <td class="ukuran-value">
                                {{ $item->lingkar_dada !== null ? number_format((float) $item->lingkar_dada, 2, ',', '.') : '-' }}

                                @if($item->lingkar_dada !== null)
                                    <span class="ukuran-unit">cm</span>
                                @endif
                            </td>


                            {{-- LINGKAR PINGGANG --}}
                            <td class="ukuran-value">
                                {{ $item->lingkar_pinggang !== null ? number_format((float) $item->lingkar_pinggang, 2, ',', '.') : '-' }}

                                @if($item->lingkar_pinggang !== null)
                                    <span class="ukuran-unit">cm</span>
                                @endif
                            </td>


                            {{-- LINGKAR LENGAN --}}
                            <td class="ukuran-value">
                                {{ $item->lingkar_lengan !== null ? number_format((float) $item->lingkar_lengan, 2, ',', '.') : '-' }}

                                @if($item->lingkar_lengan !== null)
                                    <span class="ukuran-unit">cm</span>
                                @endif
                            </td>


                            {{-- TANGGAL PENGUKURAN --}}
                            <td class="ukuran-date">
                                {{ $item->tanggal?->format('d/m/Y') ?? '-' }}
                            </td>


                            {{-- TERAKHIR DIPERBARUI --}}
                            <td class="ukuran-date">

                                @if($item->tanggal_diperbarui)

                                    {{ $item->tanggal_diperbarui->format('d/m/Y') }}

                                    <br>

                                    <small>
                                        {{ $item->tanggal_diperbarui->format('H:i') }}
                                    </small>

                                @else

                                    <span class="text-muted">
                                        Belum diperbarui
                                    </span>

                                @endif

                            </td>


                            {{-- STATUS KELENGKAPAN --}}
                            <td>

                                @if($dataLengkap)

                                    <span class="ukuran-status complete">
                                        Lengkap
                                    </span>

                                @else

                                    <span class="ukuran-status incomplete">
                                        Belum Lengkap
                                    </span>

                                @endif

                            </td>


                            {{-- AKSI --}}
                            <td>

                                <div class="ukuran-action-group">

                                    {{-- DETAIL --}}
                                    <a href="{{ route('karyawan.ukuran.show', $item->id_ukuran) }}"
                                       class="btn-action-ukuran btn-detail-ukuran"
                                       title="Lihat Detail"
                                       aria-label="Lihat Detail">

                                        <span class="material-symbols-rounded">
                                            visibility
                                        </span>

                                    </a>


                                    {{-- RIWAYAT --}}
                                    <a href="{{ route('karyawan.ukuran.riwayat', $item->id_ukuran) }}"
                                       class="btn-action-ukuran btn-riwayat-ukuran"
                                       title="Lihat Riwayat"
                                       aria-label="Lihat Riwayat">

                                        <span class="material-symbols-rounded">
                                            history
                                        </span>

                                    </a>


                                    {{-- EDIT --}}
                                    <a href="{{ route('karyawan.ukuran.edit', $item->id_ukuran) }}"
                                       class="btn-edit-ukuran"
                                       title="Edit Ukuran"
                                       aria-label="Edit Ukuran">

                                        <span class="material-symbols-rounded">
                                            edit
                                        </span>

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="11" class="ukuran-empty">

                                <div class="ukuran-empty-content">

                                    <span class="material-symbols-rounded">
                                        straighten
                                    </span>

                                    <strong>Belum Ada Data Ukuran</strong>

                                    <span>
                                        Silakan tambahkan data ukuran pelanggan
                                        untuk mulai mengelola ukuran jahit.
                                    </span>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PESAN KETIKA FILTER TIDAK MENEMUKAN DATA --}}
        <div class="ukuran-no-results" id="ukuranNoResults">

            <span class="material-symbols-rounded">search_off</span>

            Tidak ada data ukuran yang sesuai dengan pencarian atau filter.

        </div>


        {{-- FOOTER --}}
        <div class="ukuran-table-footer">

            <span id="ukuranResultCount"
                  data-total="{{ $totalUkuran }}">

                Menampilkan
                <strong>{{ $totalUkuran }}</strong>
                dari
                <strong>{{ $totalUkuran }}</strong>
                data ukuran

            </span>


            <span class="ukuran-table-hint">

                <span class="material-symbols-rounded">swipe</span>

                Geser tabel ke samping untuk melihat kolom lainnya.

            </span>

        </div>

    </section>

</div>


{{-- =====================================================
     JAVASCRIPT PENCARIAN DAN FILTER
===================================================== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchUkuran');
    const filterSelect = document.getElementById('filterUkuran');
    const tanggalMulai = document.getElementById('tanggalMulai');
    const tanggalSelesai = document.getElementById('tanggalSelesai');
    const resetButton = document.getElementById('resetUkuran');

    const rows = document.querySelectorAll('.ukuran-row');
    const noResults = document.getElementById('ukuranNoResults');
    const resultCount = document.getElementById('ukuranResultCount');

    if (
        !searchInput ||
        !filterSelect ||
        !tanggalMulai ||
        !tanggalSelesai ||
        !resetButton
    ) {
        return;
    }

    const totalData = rows.length;

    function filterUkuran() {

        const keyword = searchInput.value
            .trim()
            .toLocaleLowerCase('id-ID');

        const filter = filterSelect.value;
        const mulai = tanggalMulai.value;
        const selesai = tanggalSelesai.value;

        let visibleCount = 0;

        rows.forEach(function (row) {

            const nama = row.textContent.toLocaleLowerCase('id-ID');
            const lengkap = row.dataset.complete === '1';
            const tanggal = row.dataset.date || '';

            // FILTER PENCARIAN
            const cocokNama = nama.includes(keyword);

            // FILTER KELENGKAPAN
            let cocokFilter = true;

            if (filter === 'complete') {
                cocokFilter = lengkap;
            } else if (filter === 'incomplete') {
                cocokFilter = !lengkap;
            }

            // FILTER TANGGAL MULAI
            const cocokTanggalMulai =
                !mulai || (tanggal !== '' && tanggal >= mulai);

            // FILTER TANGGAL SELESAI
            const cocokTanggalSelesai =
                !selesai || (tanggal !== '' && tanggal <= selesai);

            // GABUNGKAN SEMUA FILTER
            const tampil =
                cocokNama &&
                cocokFilter &&
                cocokTanggalMulai &&
                cocokTanggalSelesai;

            row.hidden = !tampil;

            if (tampil) {
                visibleCount++;
            }

        });

        // TAMPILKAN PESAN JIKA TIDAK ADA HASIL
        if (noResults) {
            noResults.style.display =
                totalData > 0 && visibleCount === 0 ? 'block' : 'none';
        }

        // PERBARUI JUMLAH DATA
        if (resultCount) {
            resultCount.innerHTML =
                'Menampilkan <strong>' + visibleCount +
                '</strong> dari <strong>' + totalData +
                '</strong> data ukuran';
        }

    }


    // PENCARIAN
    searchInput.addEventListener('input', filterUkuran);


    // FILTER KELENGKAPAN
    filterSelect.addEventListener('change', filterUkuran);


    // FILTER TANGGAL MULAI
    tanggalMulai.addEventListener('change', function () {

        tanggalSelesai.min = tanggalMulai.value || '';

        if (
            tanggalSelesai.value &&
            tanggalSelesai.value < tanggalMulai.value
        ) {
            tanggalSelesai.value = '';
        }

        filterUkuran();

    });


    // FILTER TANGGAL SELESAI
    tanggalSelesai.addEventListener('change', function () {

        tanggalMulai.max = tanggalSelesai.value || '';

        if (
            tanggalMulai.value &&
            tanggalMulai.value > tanggalSelesai.value
        ) {
            tanggalMulai.value = '';
        }

        filterUkuran();

    });


    // RESET SEMUA FILTER
    resetButton.addEventListener('click', function () {

        searchInput.value = '';
        filterSelect.value = 'all';

        tanggalMulai.value = '';
        tanggalSelesai.value = '';

        tanggalMulai.removeAttribute('max');
        tanggalSelesai.removeAttribute('min');

        filterUkuran();

        searchInput.focus();

    });


    // TAMPILKAN DATA AWAL
    filterUkuran();

});
</script>

@endsection
