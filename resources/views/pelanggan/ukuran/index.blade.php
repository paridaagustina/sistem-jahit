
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

        display: flex;
        flex-direction: column;
        gap: 24px;
        padding-bottom: 25px;
        color: var(--ink);
        animation: ukuranFade .5s ease;
    }

    .ukuran-page *,
    .ukuran-page *::before,
    .ukuran-page *::after {
        box-sizing: border-box;
    }

    @keyframes ukuranFade {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes ukuranHeroEnter {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes ukuranTextEnter {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes ukuranIconEnter {
        from {
            opacity: 0;
            transform: translateY(15px) rotate(-12deg) scale(.85);
        }
        to {
            opacity: 1;
            transform: translateY(0) rotate(-5deg) scale(1);
        }
    }

    @keyframes ukuranFloat {
        0%, 100% {
            transform: translateY(0) rotate(-5deg);
        }
        50% {
            transform: translateY(-7px) rotate(-2deg);
        }
    }

    @keyframes ukuranCircle {
        from {
            transform: scale(.85);
            opacity: .5;
        }
        to {
            transform: scale(1.12);
            opacity: 1;
        }
    }

    /* BANNER */
    .ukuran-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 185px;
        padding: 32px 36px;
        border-radius: 22px;
        background: linear-gradient(
            115deg,
            #a9747b 0%,
            #b8898d 52%,
            #d6a9a4 100%
        );
        color: #fff;
        box-shadow: 0 12px 30px rgba(150, 105, 110, .16);
        animation: ukuranHeroEnter .7s ease both;
    }

    .ukuran-hero::before,
    .ukuran-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        background: rgba(255,255,255,.09);
        pointer-events: none;
    }

    .ukuran-hero::before {
        width: 240px;
        height: 240px;
        right: 70px;
        top: -145px;
        animation: ukuranCircle 5s ease-in-out infinite alternate;
    }

    .ukuran-hero::after {
        width: 190px;
        height: 190px;
        right: -50px;
        bottom: -120px;
        animation: ukuranCircle 6s ease-in-out infinite alternate-reverse;
    }

    .ukuran-hero-content {
        position: relative;
        z-index: 1;
        max-width: 650px;
    }

    .ukuran-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 13px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        animation: ukuranTextEnter .7s .2s ease both;
    }

    .ukuran-hero h2 {
        margin: 0 0 10px;
        color: #fffaf5;
        font-family: inherit;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.3;
        animation: ukuranTextEnter .7s .4s ease both;
    }

    .ukuran-hero p {
        max-width: 550px;
        margin: 0;
        color: rgba(255,250,245,.91);
        font-family: inherit;
        font-size: .87rem;
        line-height: 1.8;
        animation: ukuranTextEnter .7s .5s ease both;
    }

    .ukuran-hero-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100px;
        height: 100px;
        flex-shrink: 0;
        border: 1px solid rgba(255,255,255,.28);
        border-radius: 28px;
        background: rgba(255,255,255,.15);
        color: #fff;
        font-size: 44px;
        transform: rotate(-5deg);
        box-shadow: 0 10px 25px rgba(91, 56, 61, .08);
        animation: ukuranIconEnter .8s .35s ease both,
                   ukuranFloat 4s 1.2s ease-in-out infinite;
    }

    /* ALERT */
    .ukuran-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 17px;
        border-radius: 13px;
        font-size: 12px;
        line-height: 1.7;
        animation: ukuranFade .3s ease;
    }

    .ukuran-alert.success {
        border: 1px solid #d5e9d8;
        background: #edf7ee;
        color: #34794c;
    }

    .ukuran-alert.error {
        border: 1px solid #f0d4d1;
        background: #fff0ee;
        color: #a34d48;
    }

    .ukuran-alert-icon {
        flex-shrink: 0;
        font-size: 16px;
    }

    .ukuran-alert ul {
        padding-left: 20px;
        margin: 8px 0 0;
    }

    /* CARD */
    .ukuran-card {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: #fffdfb;
        box-shadow: 0 5px 20px rgba(73, 57, 54, .035);
        transition: box-shadow .3s ease, transform .3s ease;
        animation: ukuranFade .6s ease both;
    }

    .ukuran-card:hover {
        box-shadow: 0 10px 28px rgba(73, 57, 54, .07);
    }

    .ukuran-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        padding: 24px 26px;
        border-bottom: 1px solid #f0e7e2;
        background: linear-gradient(110deg, #fffaf7, #fffdfb);
    }

    .ukuran-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .ukuran-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 14px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 20px;
        transition: transform .3s ease;
    }

    .ukuran-card:hover .ukuran-heading-icon {
        transform: rotate(-5deg) scale(1.05);
    }

    .ukuran-card-header h3,
    .ukuran-history-top h3 {
        margin: 0;
        color: var(--ink);
        font-size: 15px;
        font-weight: 750;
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
        gap: 11px;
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

    /* BUTTON */
    .btn-ukuran {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 38px;
        padding: 10px 15px;
        border: 1px solid transparent;
        border-radius: 10px;
        cursor: pointer;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all .25s ease;
        white-space: nowrap;
    }

    .btn-tambah,
    .btn-primary-ukuran {
        border-color: var(--pink);
        background: var(--pink);
        color: #fff !important;
    }

    .btn-tambah:hover,
    .btn-primary-ukuran:hover {
        border-color: var(--pink-dark);
        background: var(--pink-dark);
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 7px 16px rgba(150, 105, 110, .2);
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
        outline: 3px solid rgba(184, 137, 141, .3);
        outline-offset: 3px;
    }

    /* FORM */
    .ukuran-form-container {
        padding: 25px 26px;
    }

    .ukuran-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .ukuran-field {
        min-width: 0;
    }

    .ukuran-field.full {
        grid-column: 1 / -1;
    }

    .ukuran-field label {
        display: block;
        margin-bottom: 8px;
        color: #66504b;
        font-size: 11px;
        font-weight: 750;
    }

    .ukuran-field input {
        display: block;
        width: 100%;
        min-width: 0;
        padding: 12px 14px;
        border: 1px solid #e8d9d3;
        border-radius: 10px;
        outline: none;
        background: #fff;
        color: #493a37;
        font-family: inherit;
        font-size: 12px;
        transition: .2s;
    }

    .ukuran-field input:focus {
        border-color: var(--pink);
        box-shadow: 0 0 0 3px rgba(184, 137, 141, .13);
    }

    .ukuran-field input::placeholder {
        color: #b5a39d;
    }

    .ukuran-field input.is-invalid {
        border-color: #dc6b73;
    }

    .ukuran-field small {
        display: block;
        margin-top: 6px;
        color: #a18c85;
        font-size: 10px;
    }

    .ukuran-error {
        color: #c44d56 !important;
    }

    .ukuran-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #f0e7e2;
    }

    .ukuran-note {
        margin-top: 19px;
        padding: 13px 15px;
        border: 1px solid #eddfd4;
        border-radius: 11px;
        background: #fffaf5;
        color: #927f7b;
        font-size: 10px;
        line-height: 1.8;
    }

    .ukuran-note strong {
        color: var(--pink-dark);
    }

    /* HISTORY */
    .ukuran-history-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        padding: 24px 26px;
        border-bottom: 1px solid #f0e7e2;
        background: linear-gradient(110deg, #fffaf7, #fffdfb);
    }

    .ukuran-history-top p {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: 11px;
    }

    .ukuran-table-container {
        padding: 22px 25px 25px;
    }

    .ukuran-table-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 15px;
    }

    .ukuran-table-heading h4 {
        margin: 0;
        color: var(--ink);
        font-size: 13px;
        font-weight: 750;
    }

    .ukuran-table-heading p {
        margin: 4px 0 0;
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
        letter-spacing: .25px;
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
        width: 27px;
        height: 27px;
        border-radius: 9px;
        background: #f8eeeb;
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 750;
    }

    .ukuran-date {
        color: #806b65;
        font-weight: 600;
    }

    .ukuran-measurement {
        color: var(--ink);
        font-weight: 700;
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
        min-height: 32px;
        padding: 7px 10px;
        font-size: 10px;
    }

    .ukuran-table-footer {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 13px;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .ukuran-table-footer i {
        color: var(--pink-dark);
    }

    /* EMPTY STATE */
    .ukuran-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 50px 20px;
        text-align: center;
    }

    .ukuran-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 78px;
        height: 78px;
        margin-bottom: 18px;
        border-radius: 24px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 34px;
    }

    .ukuran-empty h4 {
        margin: 0 0 9px;
        color: var(--ink);
        font-size: 16px;
        font-weight: 750;
    }

    .ukuran-empty p {
        max-width: 400px;
        margin: 0 0 21px;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.9;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .ukuran-hero {
            padding: 28px;
        }

        .ukuran-card-header,
        .ukuran-history-top {
            padding: 21px;
        }

        .ukuran-table-container,
        .ukuran-form-container {
            padding: 19px;
        }
    }

    @media (max-width: 650px) {
        .ukuran-page {
            gap: 19px;
        }

        .ukuran-hero {
            min-height: auto;
            padding: 25px 22px;
            border-radius: 18px;
        }

        .ukuran-hero h2 {
            font-size: 22px;
        }

        .ukuran-hero p {
            font-size: 11px;
        }

        .ukuran-hero-icon {
            width: 65px;
            height: 65px;
            border-radius: 19px;
            font-size: 29px;
        }

        .ukuran-card {
            border-radius: 17px;
        }

        .ukuran-card-header,
        .ukuran-history-top {
            align-items: flex-start;
            padding: 18px;
        }

        .ukuran-header-actions {
            width: 100%;
            justify-content: space-between;
        }

        .ukuran-table-container,
        .ukuran-form-container {
            padding: 15px;
        }

        .ukuran-form-grid {
            gap: 16px 12px;
        }
    }

    @media (max-width: 420px) {
        .ukuran-hero-icon {
            display: none;
        }

        .ukuran-heading-icon {
            width: 40px;
            height: 40px;
        }

        .ukuran-card-header h3,
        .ukuran-history-top h3 {
            font-size: 14px;
        }

        .ukuran-card-description {
            font-size: 10px;
        }

        .ukuran-header-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .ukuran-header-actions .btn-ukuran {
            width: 100%;
        }

        .ukuran-count {
            justify-content: center;
        }

        .ukuran-form-grid {
            grid-template-columns: 1fr;
        }

        .ukuran-field.full {
            grid-column: auto;
        }

        .ukuran-actions .btn-ukuran {
            flex: 1;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ukuran-page,
        .ukuran-hero,
        .ukuran-hero::before,
        .ukuran-hero::after,
        .ukuran-hero h2,
        .ukuran-hero p,
        .ukuran-eyebrow,
        .ukuran-hero-icon,
        .ukuran-table tbody tr,
        .btn-ukuran {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endsection

@section('content')
<div class="ukuran-page">

    {{-- BANNER --}}
    <div class="ukuran-hero">
        <div class="ukuran-hero-content">
            <div class="ukuran-eyebrow">
                <span>✦</span>
                <span>JAITIN CUSTOMER AREA</span>
            </div>

            <h2>Ukuran Tubuh Saya</h2>

            <p>
                Simpan dan kelola ukuran tubuh Anda dengan mudah.
                Data ukuran yang tersimpan dapat membantu proses
                pemesanan jahitan menjadi lebih praktis dan teratur.
            </p>
        </div>

        <div class="ukuran-hero-icon">📏</div>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="ukuran-alert success">
            <span class="ukuran-alert-icon">
                <i class="fas fa-check-circle"></i>
            </span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if(session('error'))
        <div class="ukuran-alert error">
            <span class="ukuran-alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </span>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="ukuran-alert error">
            <span class="ukuran-alert-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </span>
            <div>
                <strong>Terjadi kesalahan:</strong>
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
                    <i class="fas fa-ruler-combined"></i>
                </div>
                <div>
                    <h3 id="form-title">Tambah Ukuran Tubuh</h3>
                    <div class="ukuran-card-description">
                        Isi ukuran tubuh untuk membantu proses pemesanan jahitan.
                    </div>
                </div>
            </div>
        </div>

        <div class="ukuran-form-container">
            <form
                id="form-ukuran"
                action="{{ route('pelanggan.ukuran.store') }}"
                method="POST"
            >
                @csrf

                <div class="ukuran-form-grid">
                    <div class="ukuran-field full">
                        <label for="tanggal">Tanggal pencatatan *</label>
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
                        <label for="panjang_baju">Panjang baju (cm)</label>
                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            max="500"
                            name="panjang_baju"
                            id="panjang_baju"
                            value="{{ old('panjang_baju') }}"
                            placeholder="Contoh: 70"
                        >
                    </div>

                    <div class="ukuran-field">
                        <label for="lebar_bahu">Lebar bahu (cm)</label>
                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            max="200"
                            name="lebar_bahu"
                            id="lebar_bahu"
                            value="{{ old('lebar_bahu') }}"
                            placeholder="Contoh: 42"
                        >
                    </div>

                    <div class="ukuran-field">
                        <label for="lingkar_dada">Lingkar dada (cm)</label>
                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            max="300"
                            name="lingkar_dada"
                            id="lingkar_dada"
                            value="{{ old('lingkar_dada') }}"
                            placeholder="Contoh: 92"
                        >
                    </div>

                    <div class="ukuran-field">
                        <label for="lingkar_pinggang">Lingkar pinggang (cm)</label>
                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            max="300"
                            name="lingkar_pinggang"
                            id="lingkar_pinggang"
                            value="{{ old('lingkar_pinggang') }}"
                            placeholder="Contoh: 78"
                        >
                    </div>

                    <div class="ukuran-field full">
                        <label for="lingkar_lengan">Lingkar lengan (cm)</label>
                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            max="200"
                            name="lingkar_lengan"
                            id="lingkar_lengan"
                            value="{{ old('lingkar_lengan') }}"
                            placeholder="Contoh: 32"
                        >
                    </div>
                </div>

                <div class="ukuran-actions">
                    <button
                        type="submit"
                        class="btn-ukuran btn-primary-ukuran"
                        id="btn-submit"
                    >
                        <i class="fas fa-save"></i>
                        Simpan Ukuran
                    </button>

                    <button
                        type="button"
                        class="btn-ukuran btn-secondary-ukuran"
                        id="btn-reset"
                        onclick="resetFormUkuran()"
                        style="display: none;"
                    >
                        <i class="fas fa-times"></i>
                        Batal Edit
                    </button>
                </div>
            </form>

            <div class="ukuran-note">
                💡 <strong>Tips:</strong> Ukur tubuh menggunakan pita ukur dan pastikan
                pita tidak terlalu ketat. Isi setidaknya satu ukuran tubuh.
            </div>
        </div>
    </section>

    {{-- RIWAYAT UKURAN --}}
    <section class="ukuran-card">
        <div class="ukuran-history-top">
            <div>
                <h3>Riwayat Ukuran Tubuh</h3>
                <p>Daftar ukuran tubuh yang pernah Anda simpan.</p>
            </div>

            <span class="ukuran-count">
                <i class="fas fa-database"></i>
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
                                                data-id="{{ $item->id_ukuran }}"
                                                data-tanggal="{{ $item->tanggal }}"
                                                data-panjang_baju="{{ $item->panjang_baju }}"
                                                data-lebar_bahu="{{ $item->lebar_bahu }}"
                                                data-lingkar_dada="{{ $item->lingkar_dada }}"
                                                data-lingkar_pinggang="{{ $item->lingkar_pinggang }}"
                                                data-lingkar_lengan="{{ $item->lingkar_lengan }}"
                                            >
                                                <i class="fas fa-edit"></i>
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
                                                >
                                                    <i class="fas fa-trash"></i>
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
                    <i class="fas fa-info-circle"></i>
                    <span>Geser tabel ke samping untuk melihat seluruh informasi ukuran.</span>
                </div>
            </div>
        @else
            <div class="ukuran-empty">
                <div class="ukuran-empty-icon">
                    <i class="fas fa-ruler"></i>
                </div>

                <h4>Belum Ada Data Ukuran</h4>

                <p>
                    Anda belum memiliki data ukuran tubuh.
                    Silakan tambahkan ukuran pertama Anda agar
                    lebih mudah saat melakukan pemesanan jahit.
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
            document.getElementById(field).value = data[field] || '';
        });

        formTitle.textContent = 'Edit Ukuran Tubuh';
        submitButton.innerHTML = '<i class="fas fa-save"></i> Perbarui Ukuran';
        resetButton.style.display = 'inline-flex';

        formTitle.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    function resetFormUkuran() {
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
        submitButton.innerHTML = '<i class="fas fa-save"></i> Simpan Ukuran';
        resetButton.style.display = 'none';
    }
</script>
@endsection
