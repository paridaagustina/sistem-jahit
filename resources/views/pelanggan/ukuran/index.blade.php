
@extends('layouts.pelanggan')

@section('title', 'Ukuran Saya - JAITIN')
@section('page-title', 'Ukuran Saya')
@section('page-description', 'Kelola dan simpan ukuran tubuh untuk kebutuhan pesanan jahit Anda.')

@section('styles')
<style>
    .ukuran-page {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e5e3;
        --cream: #fffaf5;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;
        --green: #43845b;
        --red: #b75b55;

        display: flex;
        flex-direction: column;
        gap: 24px;
        padding-bottom: 28px;
        color: var(--ink);
        animation: ukuranFade .45s ease both;
    }

    .ukuran-page *,
    .ukuran-page *::before,
    .ukuran-page *::after {
        box-sizing: border-box;
    }

    .ukuran-page .material-symbols-rounded {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-family: 'Material Symbols Rounded';
        font-weight: normal;
        font-style: normal;
        font-size: 21px;
        line-height: 1;
        white-space: nowrap;
        -webkit-font-smoothing: antialiased;
        font-variation-settings: 'FILL' 0, 'wght' 450, 'GRAD' 0, 'opsz' 24;
    }

    @keyframes ukuranFade {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes ukuranFloat {
        0%, 100% { transform: translateY(0) rotate(-5deg); }
        50% { transform: translateY(-6px) rotate(-2deg); }
    }

    /* HERO */
    .ukuran-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
        min-height: 205px;
        padding: 35px 38px;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 23px;
        background: linear-gradient(115deg, #94676d 0%, #b8898d 55%, #d6aaa4 100%);
        color: #fff;
        box-shadow: 0 14px 35px rgba(150,105,110,.17);
    }

    .ukuran-hero::before,
    .ukuran-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        pointer-events: none;
    }

    .ukuran-hero::before {
        width: 280px;
        height: 280px;
        top: -165px;
        right: 80px;
    }

    .ukuran-hero::after {
        width: 210px;
        height: 210px;
        right: -65px;
        bottom: -145px;
    }

    .ukuran-hero-content {
        position: relative;
        z-index: 1;
        max-width: 620px;
    }

    .ukuran-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 15px;
        padding: 8px 13px;
        border: 1px solid rgba(255,255,255,.23);
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: 1.2px;
    }

    .ukuran-eyebrow .material-symbols-rounded {
        font-size: 17px;
    }

    .ukuran-hero h2 {
        margin: 0 0 11px;
        color: #fffaf5;
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(26px, 3vw, 36px);
        font-weight: 700;
        letter-spacing: -.7px;
        line-height: 1.25;
    }

    .ukuran-hero p {
        max-width: 510px;
        margin: 0;
        color: rgba(255,250,245,.88);
        font-size: 12px;
        line-height: 1.9;
    }

    .ukuran-hero-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 112px;
        height: 112px;
        flex-shrink: 0;
        border: 1px solid rgba(255,255,255,.28);
        border-radius: 32px;
        background: rgba(255,255,255,.13);
        color: #fff;
        box-shadow: 0 12px 30px rgba(91,56,61,.1);
        transform: rotate(-5deg);
        animation: ukuranFloat 4s ease-in-out infinite;
    }

    .ukuran-hero-icon .material-symbols-rounded {
        font-size: 53px;
        font-variation-settings: 'FILL' 1, 'wght' 300, 'GRAD' 0, 'opsz' 48;
    }

    /* ALERT */
    .ukuran-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        border-radius: 13px;
        font-size: 12px;
        line-height: 1.7;
        animation: ukuranFade .3s ease;
    }

    .ukuran-alert.success {
        border: 1px solid #d5e9d8;
        background: #eff8f0;
        color: #34794c;
    }

    .ukuran-alert.error {
        border: 1px solid #f0d4d1;
        background: #fff1ef;
        color: #a34d48;
    }

    .ukuran-alert-icon {
        flex-shrink: 0;
        margin-top: 1px;
    }

    .ukuran-alert-icon .material-symbols-rounded {
        font-size: 20px;
    }

    .ukuran-alert ul {
        margin: 7px 0 0;
        padding-left: 19px;
    }

    /* CARD */
    .ukuran-card {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: #fffdfb;
        box-shadow: 0 5px 22px rgba(73,57,54,.035);
        transition: box-shadow .25s ease;
    }

    .ukuran-card:hover {
        box-shadow: 0 10px 28px rgba(73,57,54,.065);
    }

    .ukuran-card-header,
    .ukuran-history-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
        padding: 24px 27px;
        border-bottom: 1px solid #f0e7e2;
        background: linear-gradient(110deg, #fffaf7, #fffdfb);
    }

    .ukuran-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .ukuran-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border: 1px solid #eddbd9;
        border-radius: 15px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        transition: transform .25s ease;
    }

    .ukuran-card:hover .ukuran-heading-icon {
        transform: rotate(-6deg) scale(1.05);
    }

    .ukuran-heading-icon .material-symbols-rounded {
        font-size: 25px;
    }

    .ukuran-card-header h3,
    .ukuran-history-top h3 {
        margin: 0;
        color: var(--ink);
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -.2px;
    }

    .ukuran-card-description {
        margin-top: 6px;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .ukuran-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .ukuran-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 13px;
        border: 1px solid #eddbd9;
        border-radius: 30px;
        background: #faf0ee;
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .ukuran-count .material-symbols-rounded {
        font-size: 17px;
    }

    /* BUTTON */
    .btn-ukuran {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 39px;
        padding: 10px 15px;
        border: 1px solid transparent;
        border-radius: 10px;
        cursor: pointer;
        font-family: inherit;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none !important;
        transition: background .2s ease, border-color .2s ease, transform .2s ease, box-shadow .2s ease;
        white-space: nowrap;
    }

    .btn-ukuran .material-symbols-rounded {
        font-size: 18px;
    }

    .btn-primary-ukuran {
        border-color: var(--pink);
        background: var(--pink);
        color: #fff !important;
    }

    .btn-primary-ukuran:hover {
        border-color: var(--pink-dark);
        background: var(--pink-dark);
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 7px 16px rgba(150,105,110,.2);
    }

    .btn-edit {
        border-color: #eddbd9;
        background: #faf0ee;
        color: var(--pink-dark) !important;
    }

    .btn-edit:hover {
        border-color: #d9b5b5;
        background: #f2dfdd;
        color: var(--pink-deep) !important;
        transform: translateY(-2px);
    }

    .btn-hapus {
        border-color: #f0d6d3;
        background: #fff0ee;
        color: #b75b55 !important;
    }

    .btn-hapus:hover {
        border-color: #e7bcb7;
        background: #fbe2df;
        color: #963e39 !important;
        transform: translateY(-2px);
    }

    .btn-secondary-ukuran {
        border-color: #e8d9d3;
        background: #fff;
        color: #806b65 !important;
    }

    .btn-secondary-ukuran:hover {
        background: #f8eeeb;
        color: var(--pink-deep) !important;
    }

    .btn-ukuran:focus-visible {
        outline: 3px solid rgba(184,137,141,.3);
        outline-offset: 3px;
    }

    /* FORM */
    .ukuran-form-container {
        padding: 27px;
    }

    .ukuran-form-intro {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 23px;
        padding: 13px 15px;
        border: 1px solid #eee2db;
        border-radius: 12px;
        background: #fffaf6;
        color: #8d7771;
        font-size: 11px;
        line-height: 1.7;
    }

    .ukuran-form-intro .material-symbols-rounded {
        flex-shrink: 0;
        color: var(--pink-dark);
        font-size: 20px;
    }

    .ukuran-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0,1fr));
        gap: 21px 20px;
    }

    .ukuran-field {
        min-width: 0;
    }

    .ukuran-field.full {
        grid-column: 1 / -1;
    }

    .ukuran-field label {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 9px;
        color: #66504b;
        font-size: 11px;
        font-weight: 750;
    }

    .ukuran-field label .material-symbols-rounded {
        color: var(--pink-dark);
        font-size: 17px;
    }

    .ukuran-field input {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 44px;
        padding: 11px 14px;
        border: 1px solid #e8d9d3;
        border-radius: 11px;
        outline: none;
        background: #fff;
        color: #493a37;
        font-family: inherit;
        font-size: 12px;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .ukuran-field input:hover {
        border-color: #d8c2ba;
    }

    .ukuran-field input:focus {
        border-color: var(--pink);
        background: #fffdfc;
        box-shadow: 0 0 0 3px rgba(184,137,141,.13);
    }

    .ukuran-field input::placeholder {
        color: #b5a39d;
    }

    .ukuran-field input.is-invalid {
        border-color: #dc6b73;
        background: #fffafa;
    }

    .ukuran-field small {
        display: block;
        margin-top: 7px;
        color: #a18c85;
        font-size: 10px;
        line-height: 1.5;
    }

    .ukuran-error {
        color: #c44d56 !important;
    }

    .ukuran-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 26px;
        padding-top: 21px;
        border-top: 1px solid #f0e7e2;
    }

    .ukuran-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 20px;
        padding: 14px 16px;
        border: 1px solid #eddfd4;
        border-radius: 12px;
        background: #fffaf5;
        color: #927f7b;
        font-size: 10px;
        line-height: 1.8;
    }

    .ukuran-note .material-symbols-rounded {
        flex-shrink: 0;
        margin-top: 1px;
        color: var(--pink-dark);
        font-size: 19px;
    }

    .ukuran-note strong {
        color: var(--pink-dark);
    }

    /* HISTORY */
    .ukuran-history-top p {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .ukuran-table-container {
        padding: 24px 26px 26px;
    }

    .ukuran-table-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 16px;
    }

    .ukuran-table-heading h4 {
        margin: 0;
        color: var(--ink);
        font-size: 13px;
        font-weight: 800;
    }

    .ukuran-table-heading p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 10px;
    }

    .ukuran-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #eee4df;
        border-radius: 13px;
        scrollbar-width: thin;
        scrollbar-color: #d7b7b5 #f9f1ed;
    }

    .ukuran-table {
        width: 100%;
        min-width: 900px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .ukuran-table th {
        padding: 15px 14px;
        border-bottom: 1px solid #eadbd2;
        background: #f8eeeb;
        color: #80575d;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .3px;
        white-space: nowrap;
    }

    .ukuran-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #f1e9e4;
        color: #594641;
        font-size: 11px;
        white-space: nowrap;
        vertical-align: middle;
    }

    .ukuran-table tbody tr {
        background: #fff;
        transition: background .2s ease;
    }

    .ukuran-table tbody tr:hover {
        background: #fff8f5;
    }

    .ukuran-table tbody tr:last-child td {
        border-bottom: none;
    }

    .ukuran-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border: 1px solid #eddbd9;
        border-radius: 9px;
        background: #f8eeeb;
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 800;
    }

    .ukuran-date {
        color: #806b65;
        font-weight: 650;
    }

    .ukuran-measurement {
        color: var(--ink);
        font-weight: 750;
    }

    .ukuran-unit {
        margin-left: 2px;
        color: #a18d87;
        font-size: 9px;
        font-weight: 500;
    }

    .ukuran-actions-table {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .ukuran-actions-table form {
        margin: 0;
    }

    .ukuran-actions-table .btn-ukuran {
        min-height: 33px;
        padding: 7px 10px;
        font-size: 10px;
    }

    .ukuran-actions-table .material-symbols-rounded {
        font-size: 16px;
    }

    .ukuran-table-footer {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .ukuran-table-footer .material-symbols-rounded {
        flex-shrink: 0;
        color: var(--pink-dark);
        font-size: 17px;
    }

    /* EMPTY STATE */
    .ukuran-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 55px 20px;
        text-align: center;
    }

    .ukuran-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 82px;
        height: 82px;
        margin-bottom: 19px;
        border: 1px solid #eddbd9;
        border-radius: 26px;
        background: var(--pink-soft);
        color: var(--pink-dark);
    }

    .ukuran-empty-icon .material-symbols-rounded {
        font-size: 39px;
    }

    .ukuran-empty h4 {
        margin: 0 0 9px;
        color: var(--ink);
        font-size: 16px;
        font-weight: 800;
    }

    .ukuran-empty p {
        max-width: 400px;
        margin: 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.9;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .ukuran-hero { padding: 29px; }
        .ukuran-card-header,
        .ukuran-history-top { padding: 21px; }
        .ukuran-table-container,
        .ukuran-form-container { padding: 20px; }
    }

    @media (max-width: 650px) {
        .ukuran-page { gap: 19px; }

        .ukuran-hero {
            min-height: auto;
            padding: 26px 22px;
            border-radius: 18px;
        }

        .ukuran-hero h2 { font-size: 25px; }
        .ukuran-hero p { font-size: 11px; }

        .ukuran-hero-icon {
            width: 72px;
            height: 72px;
            border-radius: 21px;
        }

        .ukuran-hero-icon .material-symbols-rounded { font-size: 35px; }

        .ukuran-card { border-radius: 17px; }

        .ukuran-card-header,
        .ukuran-history-top {
            align-items: flex-start;
            padding: 18px;
        }

        .ukuran-table-container,
        .ukuran-form-container { padding: 16px; }

        .ukuran-form-grid { gap: 17px 13px; }
    }

    @media (max-width: 420px) {
        .ukuran-hero-icon { display: none; }

        .ukuran-heading-icon {
            width: 41px;
            height: 41px;
        }

        .ukuran-card-header h3,
        .ukuran-history-top h3 { font-size: 14px; }

        .ukuran-card-description { font-size: 10px; }

        .ukuran-form-grid { grid-template-columns: 1fr; }

        .ukuran-field.full { grid-column: auto; }

        .ukuran-actions { flex-direction: column; }

        .ukuran-actions .btn-ukuran { width: 100%; }

        .ukuran-table-heading { align-items: flex-start; }
    }

    @media (prefers-reduced-motion: reduce) {
        .ukuran-page *,
        .ukuran-page *::before,
        .ukuran-page *::after {
            animation: none !important;
            transition: none !important;
            scroll-behavior: auto !important;
        }
    }
</style>
@endsection

@section('content')
<div class="ukuran-page">

    {{-- HERO --}}
    <div class="ukuran-hero">
        <div class="ukuran-hero-content">
            <div class="ukuran-eyebrow">
                <span class="material-symbols-rounded">content_cut</span>
                <span>JAITIN CUSTOMER AREA</span>
            </div>

            <h2>Ukuran Tubuh Saya</h2>

            <p>
                Simpan dan kelola ukuran tubuh Anda dengan mudah.
                Data ukuran yang tersimpan membantu proses pemesanan
                jahitan menjadi lebih praktis, personal, dan teratur.
            </p>
        </div>

        <div class="ukuran-hero-icon" aria-hidden="true">
            <span class="material-symbols-rounded">straighten</span>
        </div>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="ukuran-alert success" role="status">
            <span class="ukuran-alert-icon">
                <span class="material-symbols-rounded">check_circle</span>
            </span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if(session('error'))
        <div class="ukuran-alert error" role="alert">
            <span class="ukuran-alert-icon">
                <span class="material-symbols-rounded">error</span>
            </span>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="ukuran-alert error" role="alert">
            <span class="ukuran-alert-icon">
                <span class="material-symbols-rounded">warning</span>
            </span>
            <div>
                <strong>Mohon periksa kembali data yang Anda masukkan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- FORM UKURAN --}}
    <section class="ukuran-card">
        <div class="ukuran-card-header">
            <div class="ukuran-heading">
                <div class="ukuran-heading-icon">
                    <span class="material-symbols-rounded">straighten</span>
                </div>

                <div>
                    <h3 id="form-title">Tambah Ukuran Tubuh</h3>
                    <div class="ukuran-card-description">
                        Lengkapi informasi pengukuran tubuh Anda.
                    </div>
                </div>
            </div>
        </div>

        <div class="ukuran-form-container">
            <div class="ukuran-form-intro">
                <span class="material-symbols-rounded">info</span>
                <span>
                    Masukkan ukuran dalam satuan sentimeter (cm).
                    Anda dapat menyimpan satu atau beberapa ukuran sekaligus.
                </span>
            </div>

            <form
                id="form-ukuran"
                action="{{ route('pelanggan.ukuran.store') }}"
                method="POST"
            >
                @csrf

                <div class="ukuran-form-grid">
                    <div class="ukuran-field full">
                        <label for="tanggal">
                            <span class="material-symbols-rounded">calendar_month</span>
                            Tanggal pencatatan *
                        </label>

                        <input
                            type="date"
                            name="tanggal"
                            id="tanggal"
                            value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                            required
                            class="@error('tanggal') is-invalid @enderror"
                        >

                        @error('tanggal')
                            <small class="ukuran-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="ukuran-field">
                        <label for="panjang_baju">
                            <span class="material-symbols-rounded">height</span>
                            Panjang baju (cm)
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            max="500"
                            name="panjang_baju"
                            id="panjang_baju"
                            value="{{ old('panjang_baju') }}"
                            placeholder="Contoh: 70"
                            class="@error('panjang_baju') is-invalid @enderror"
                        >

                        @error('panjang_baju')
                            <small class="ukuran-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="ukuran-field">
                        <label for="lebar_bahu">
                            <span class="material-symbols-rounded">accessibility</span>
                            Lebar bahu (cm)
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            max="200"
                            name="lebar_bahu"
                            id="lebar_bahu"
                            value="{{ old('lebar_bahu') }}"
                            placeholder="Contoh: 42"
                            class="@error('lebar_bahu') is-invalid @enderror"
                        >

                        @error('lebar_bahu')
                            <small class="ukuran-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="ukuran-field">
                        <label for="lingkar_dada">
                            <span class="material-symbols-rounded">monitor_heart</span>
                            Lingkar dada (cm)
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            max="300"
                            name="lingkar_dada"
                            id="lingkar_dada"
                            value="{{ old('lingkar_dada') }}"
                            placeholder="Contoh: 92"
                            class="@error('lingkar_dada') is-invalid @enderror"
                        >

                        @error('lingkar_dada')
                            <small class="ukuran-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="ukuran-field">
                        <label for="lingkar_pinggang">
                            <span class="material-symbols-rounded">straighten</span>
                            Lingkar pinggang (cm)
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            max="300"
                            name="lingkar_pinggang"
                            id="lingkar_pinggang"
                            value="{{ old('lingkar_pinggang') }}"
                            placeholder="Contoh: 78"
                            class="@error('lingkar_pinggang') is-invalid @enderror"
                        >

                        @error('lingkar_pinggang')
                            <small class="ukuran-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="ukuran-field full">
                        <label for="lingkar_lengan">
                            <span class="material-symbols-rounded">accessibility_new</span>
                            Lingkar lengan (cm)
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            max="200"
                            name="lingkar_lengan"
                            id="lingkar_lengan"
                            value="{{ old('lingkar_lengan') }}"
                            placeholder="Contoh: 32"
                            class="@error('lingkar_lengan') is-invalid @enderror"
                        >

                        @error('lingkar_lengan')
                            <small class="ukuran-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="ukuran-actions">
                    <button
                        type="submit"
                        class="btn-ukuran btn-primary-ukuran"
                        id="btn-submit"
                    >
                        <span class="material-symbols-rounded">save</span>
                        Simpan Ukuran
                    </button>

                    <button
                        type="button"
                        class="btn-ukuran btn-secondary-ukuran"
                        id="btn-reset"
                        onclick="resetFormUkuran()"
                        style="display: none;"
                    >
                        <span class="material-symbols-rounded">close</span>
                        Batal Edit
                    </button>
                </div>
            </form>

            <div class="ukuran-note">
                <span class="material-symbols-rounded">lightbulb</span>
                <div>
                    <strong>Tips pengukuran:</strong>
                    Gunakan pita ukur dan pastikan posisinya tidak terlalu
                    ketat maupun terlalu longgar. Isi setidaknya satu ukuran tubuh.
                </div>
            </div>
        </div>
    </section>

    {{-- RIWAYAT UKURAN --}}
    <section class="ukuran-card">
        <div class="ukuran-history-top">
            <div>
                <h3>Riwayat Ukuran Tubuh</h3>
                <p>Kelola dan lihat seluruh data pengukuran yang pernah disimpan.</p>
            </div>

            <span class="ukuran-count">
                <span class="material-symbols-rounded">database</span>
                {{ $ukuran->count() }} Data Ukuran
            </span>
        </div>

        @if($ukuran->isNotEmpty())
            <div class="ukuran-table-container">
                <div class="ukuran-table-heading">
                    <div>
                        <h4>Daftar Data Pengukuran</h4>
                        <p>Informasi ukuran tubuh yang tersimpan dalam akun Anda.</p>
                    </div>
                </div>

                <div class="ukuran-table-wrapper">
                    <table class="ukuran-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tanggal</th>
                                <th>Panjang Baju</th>
                                <th>Lebar Bahu</th>
                                <th>Lingkar Dada</th>
                                <th>Lingkar Pinggang</th>
                                <th>Lingkar Lengan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($ukuran as $index => $item)
                                <tr>
                                    <td>
                                        <span class="ukuran-number">
                                            {{ $index + 1 }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="ukuran-date">
                                            {{ $item->tanggal
                                                ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y')
                                                : '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="ukuran-measurement">{{ $item->panjang_baju ?? '-' }}</span>
                                        <span class="ukuran-unit">cm</span>
                                    </td>

                                    <td>
                                        <span class="ukuran-measurement">{{ $item->lebar_bahu ?? '-' }}</span>
                                        <span class="ukuran-unit">cm</span>
                                    </td>

                                    <td>
                                        <span class="ukuran-measurement">{{ $item->lingkar_dada ?? '-' }}</span>
                                        <span class="ukuran-unit">cm</span>
                                    </td>

                                    <td>
                                        <span class="ukuran-measurement">{{ $item->lingkar_pinggang ?? '-' }}</span>
                                        <span class="ukuran-unit">cm</span>
                                    </td>

                                    <td>
                                        <span class="ukuran-measurement">{{ $item->lingkar_lengan ?? '-' }}</span>
                                        <span class="ukuran-unit">cm</span>
                                    </td>

                                    <td>
                                        <div class="ukuran-actions-table">
                                            <button
                                                type="button"
                                                class="btn-ukuran btn-edit"
                                                onclick="editUkuran(this)"
                                                aria-label="Edit data ukuran tanggal {{ $item->tanggal }}"
                                                data-id="{{ $item->id_ukuran }}"
                                                data-tanggal="{{ $item->tanggal }}"
                                                data-panjang_baju="{{ $item->panjang_baju }}"
                                                data-lebar_bahu="{{ $item->lebar_bahu }}"
                                                data-lingkar_dada="{{ $item->lingkar_dada }}"
                                                data-lingkar_pinggang="{{ $item->lingkar_pinggang }}"
                                                data-lingkar_lengan="{{ $item->lingkar_lengan }}"
                                            >
                                                <span class="material-symbols-rounded">edit</span>
                                                Edit
                                            </button>

                                            <form
                                                action="{{ route('pelanggan.ukuran.destroy', $item->id_ukuran) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ukuran ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn-ukuran btn-hapus"
                                                    aria-label="Hapus data ukuran tanggal {{ $item->tanggal }}"
                                                >
                                                    <span class="material-symbols-rounded">delete</span>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="ukuran-table-footer">
                    <span class="material-symbols-rounded">swipe</span>
                    <span>Geser tabel ke samping untuk melihat seluruh informasi ukuran.</span>
                </div>
            </div>
        @else
            <div class="ukuran-empty">
                <div class="ukuran-empty-icon">
                    <span class="material-symbols-rounded">straighten</span>
                </div>

                <h4>Belum Ada Data Ukuran</h4>

                <p>
                    Anda belum memiliki data ukuran tubuh.
                    Silakan tambahkan ukuran pertama Anda melalui formulir
                    di atas agar lebih mudah saat melakukan pemesanan jahit.
                </p>
            </div>
        @endif
    </section>
</div>
@endsection

@section('scripts')
<script>
    const formUkuran = document.getElementById('form-ukuran');

    const formUkuranDefaultAction = @json(route('pelanggan.ukuran.store'));
    const formUkuranUpdateBase = @json(url('/ukuran-saya'));

    const formTitle = document.getElementById('form-title');
    const submitButton = document.getElementById('btn-submit');
    const resetButton = document.getElementById('btn-reset');

    function editUkuran(button) {
        if (!formUkuran || !button) return;

        const data = button.dataset;

        formUkuran.action = formUkuranUpdateBase + '/' + encodeURIComponent(data.id);

        let methodInput = formUkuran.querySelector('input[name="_method"]');

        if (!methodInput) {
            methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            formUkuran.appendChild(methodInput);
        }

        methodInput.value = 'PUT';

        [
            'tanggal',
            'panjang_baju',
            'lebar_bahu',
            'lingkar_dada',
            'lingkar_pinggang',
            'lingkar_lengan'
        ].forEach(function(field) {
            const input = document.getElementById(field);

            if (input) {
                input.value = data[field] || '';
                input.classList.remove('is-invalid');
            }
        });

        formTitle.textContent = 'Edit Ukuran Tubuh';

        submitButton.innerHTML = `
            <span class="material-symbols-rounded">save</span>
            Perbarui Ukuran
        `;

        resetButton.style.display = 'inline-flex';

        formTitle.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    function resetFormUkuran() {
        if (!formUkuran) return;

        formUkuran.action = formUkuranDefaultAction;

        const methodInput = formUkuran.querySelector('input[name="_method"]');

        if (methodInput) {
            methodInput.remove();
        }

        formUkuran.reset();

        const today = new Date();
        const localDate = new Date(
            today.getTime() - today.getTimezoneOffset() * 60000
        ).toISOString().slice(0, 10);

        document.getElementById('tanggal').value = localDate;

        formTitle.textContent = 'Tambah Ukuran Tubuh';

        submitButton.innerHTML = `
            <span class="material-symbols-rounded">save</span>
            Simpan Ukuran
        `;

        resetButton.style.display = 'none';

        formUkuran.querySelectorAll('.is-invalid').forEach(function(input) {
            input.classList.remove('is-invalid');
        });
    }
</script>
@endsection
