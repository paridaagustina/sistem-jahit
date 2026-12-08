
@extends('layouts.pelanggan')

@section('title', 'Pesan Jasa Jahit - JAITIN')

@section('styles')
<style>
    .pesanan-page {
        --pink: #b77d8b;
        --pink-dark: #965e6d;
        --pink-soft: #f8eaf0;
        --cream: #fffaf7;
        --ink: #49343a;
        --muted: #856d73;
        --border: #ecd9df;
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        color: var(--ink);
    }

    .pesanan-hero {
        position: relative;
        overflow: hidden;
        padding: clamp(24px, 4vw, 36px);
        margin-bottom: 24px;
        border: 1px solid #edd5dd;
        border-radius: 22px;
        background: linear-gradient(120deg, #f6e4e9, #fff7f3 60%, #f3e6e8);
    }

    .pesanan-hero::after {
        content: "";
        position: absolute;
        top: -65px;
        right: -45px;
        width: 170px;
        height: 170px;
        border-radius: 50%;
        background: rgba(183, 125, 139, .12);
        pointer-events: none;
    }

    .pesanan-eyebrow {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: var(--pink-dark);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .pesanan-eyebrow::before {
        content: "";
        width: 22px;
        height: 2px;
        border-radius: 2px;
        background: var(--pink);
    }

    .pesanan-title {
        position: relative;
        z-index: 1;
        margin: 0 0 10px;
        color: #3e2930;
        font-size: clamp(25px, 3vw, 34px);
        font-weight: 800;
        line-height: 1.25;
    }

    .pesanan-subtitle {
        position: relative;
        z-index: 1;
        max-width: 720px;
        margin: 0;
        color: #785e66;
        font-size: 14px;
        line-height: 1.8;
    }

    .pesanan-card {
        padding: clamp(18px, 3vw, 30px);
        border: 1px solid var(--border);
        border-radius: 20px;
        background: var(--cream);
        box-shadow: 0 10px 30px rgba(104, 63, 76, .055);
    }

    .pesanan-section + .pesanan-section {
        margin-top: 32px;
        padding-top: 28px;
        border-top: 1px solid #f0e1e5;
    }

    .section-heading {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-bottom: 22px;
    }

    .section-number {
        display: inline-flex;
        flex: 0 0 38px;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 14px;
        font-weight: 800;
    }

    .section-title {
        margin: 0 0 5px;
        color: var(--ink);
        font-size: 18px;
        font-weight: 800;
    }

    .section-description {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 21px 20px;
    }

    .form-group {
        min-width: 0;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    
/* =========================================
   KATEGORI REFERENSI MODEL - MODERN CARD
========================================= */

.referensi-category-menu {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin: 24px 0 32px;
}

/* CARD UTAMA */
.referensi-category-btn {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    width: 100%;
    min-height: 220px;
    padding: 24px;
    overflow: hidden;

    background: linear-gradient(145deg, #ffffff 0%, #fff8f5 100%);
    border: 1px solid #eee0dc;
    border-radius: 22px;

    text-align: left;
    color: #493b3b;
    cursor: pointer;

    box-shadow: 0 4px 14px rgba(90, 60, 60, 0.04);
    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease,
        border-color 0.25s ease,
        background 0.25s ease;
}

/* DEKORASI LATAR CARD */
.referensi-category-btn::before {
    content: "";
    position: absolute;
    width: 145px;
    height: 145px;
    right: -45px;
    top: -55px;
    border-radius: 50%;
    background: rgba(184, 137, 141, 0.08);
    transition: transform 0.3s ease;
}

.referensi-category-btn::after {
    content: "";
    position: absolute;
    width: 80px;
    height: 80px;
    right: 25px;
    bottom: -48px;
    border-radius: 50%;
    background: rgba(184, 137, 141, 0.06);
}

/* HOVER */
.referensi-category-btn:hover {
    transform: translateY(-5px);
    border-color: #c99b9e;
    box-shadow: 0 12px 28px rgba(120, 75, 75, 0.12);
}

.referensi-category-btn:hover::before {
    transform: scale(1.2);
}

/* CARD TERPILIH */
.referensi-category-btn.active {
    background: linear-gradient(145deg, #fff3f0 0%, #fce9e6 100%);
    border: 2px solid #b8898d;
    padding: 23px;
    box-shadow: 0 10px 26px rgba(217, 184, 184, 0.13);
}

.referensi-category-btn.active::before {
    background: rgba(184, 137, 141, 0.15);
}

/* IKON KATEGORI */
.category-icon {
    position: relative;
    z-index: 1;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 66px;
    height: 66px;
    margin-bottom: 20px;

    border-radius: 19px;
    background: #f5e7e3;
    border: 1px solid #f0dcd7;

    font-size: 36px;
    line-height: 1;

    box-shadow: 0 5px 12px rgba(120, 75, 75, 0.06);
    transition: transform 0.25s ease;
}

.referensi-category-btn:hover .category-icon {
    transform: scale(1.08) rotate(-4deg);
}

.referensi-category-btn.active .category-icon {
    background: #ead0cc;
    border-color: #dfbfba;
}

/* KONTEN CARD */
.category-card-content {
    position: relative;
    z-index: 1;

    display: flex;
    flex-direction: column;
    align-items: flex-start;
    width: 100%;
    gap: 7px;
}

.category-card-content strong {
    font-size: 18px;
    font-weight: 750;
    line-height: 1.3;
    color: #563f40;
}

.category-card-content small {
    max-width: 270px;
    min-height: 36px;

    font-size: 12.5px;
    line-height: 1.6;
    color: #927e7d;
}

/* JUMLAH MODEL */
.category-total {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    margin-top: 8px;
    padding: 7px 12px;

    background: #f7e9e6;
    border: 1px solid #f0dcd7;
    border-radius: 30px;

    font-size: 11px;
    font-weight: 700;
    color: #a16f73;
}

.referensi-category-btn.active .category-total {
    background: #b8898d;
    border-color: #b8898d;
    color: #ffffff;
}

/* TANDA PANAH */
.category-arrow {
    position: absolute;
    z-index: 2;
    right: 22px;
    bottom: 23px;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 34px;
    height: 34px;

    border-radius: 50%;
    background: #f7e9e6;
    color: #a7797d;

    font-size: 19px;
    transition: all 0.25s ease;
}

.referensi-category-btn:hover .category-arrow {
    background: #b8898d;
    color: #ffffff;
    transform: translateX(3px);
}

.referensi-category-btn.active .category-arrow {
    background: #b8898d;
    color: #ffffff;
}

/* =========================================
   SUBKATEGORI
========================================= */

.referensi-subcategory-menu {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin: 16px 0 24px;
}

.referensi-subcategory-btn {
    padding: 11px 19px;
    border: 1px solid #eadbd7;
    border-radius: 30px;

    background: #ffffff;
    color: #745d5d;

    font-size: 13px;
    font-weight: 600;
    cursor: pointer;

    transition: all 0.2s ease;
}

.referensi-subcategory-btn:hover {
    border-color: #b8898d;
    background: #fff4f1;
    color: #a16f73;
}

.referensi-subcategory-btn.active {
    border-color: #b8898d;
    background: #b8898d;
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(120, 75, 75, 0.15);
}

/* =========================================
   RESPONSIVE TABLET
========================================= */

@media (max-width: 900px) {
    .referensi-category-menu {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .referensi-category-btn {
        min-height: 215px;
        padding: 20px;
    }

    .referensi-category-btn.active {
        padding: 19px;
    }
}

/* =========================================
   RESPONSIVE HP
========================================= */

@media (max-width: 560px) {
    .referensi-category-menu {
        grid-template-columns: 1fr;
        gap: 13px;
    }

    .referensi-category-btn {
        min-height: 175px;
        padding: 19px;
    }

    .referensi-category-btn.active {
        padding: 18px;
    }

    .category-icon {
        width: 57px;
        height: 57px;
        margin-bottom: 14px;
        font-size: 30px;
        border-radius: 16px;
    }

    .category-card-content strong {
        font-size: 16px;
    }

    .category-card-content small {
        min-height: auto;
        font-size: 12px;
    }

    .category-arrow {
        right: 17px;
        bottom: 18px;
    }
}

    .pesanan-page .form-label {
        display: block;
        margin-bottom: 8px;
        color: #533c43;
        font-size: 13px;
        font-weight: 750;
    }

    .required {
        color: #b75d75;
    }

    .pesanan-page .form-control,
    .pesanan-page .form-select,
    .pesanan-page textarea {
        display: block;
        width: 100%;
        min-height: 46px;
        padding: 12px 14px;
        border: 1px solid #e5cbd4;
        border-radius: 11px;
        outline: none;
        background: #fff;
        color: var(--ink);
        font-family: inherit;
        font-size: 14px;
        line-height: 1.5;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .pesanan-page .form-control:focus,
    .pesanan-page .form-select:focus,
    .pesanan-page textarea:focus {
        border-color: var(--pink);
        box-shadow: 0 0 0 4px rgba(183, 125, 139, .13);
    }

    .pesanan-page textarea {
        min-height: 112px;
        resize: vertical;
    }

    .pesanan-page .form-control::placeholder,
    .pesanan-page textarea::placeholder {
        color: #b09ba1;
    }

    .form-help {
        display: block;
        margin-top: 7px;
        color: #947c83;
        font-size: 12px;
        line-height: 1.6;
    }

    .error-box {
        margin-bottom: 24px;
        padding: 16px 18px;
        border: 1px solid #efb9c4;
        border-radius: 13px;
        background: #fff0f2;
        color: #963f55;
        font-size: 13px;
    }

    .error-box strong {
        display: block;
        margin-bottom: 8px;
    }

    .error-box ul {
        margin: 0;
        padding-left: 20px;
        line-height: 1.8;
    }

    /* REFERENSI MODEL */

    .referensi-info {
        margin: -5px 0 19px;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .referensi-subcategory-title,
    .referensi-gallery-title {
        margin: 22px 0 12px;
        color: #533c43;
        font-size: 15px;
        font-weight: 800;
    }

    .referensi-category-menu,
    .referensi-subcategory-menu {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .referensi-category-btn,
    .referensi-subcategory-btn {
        padding: 11px 18px;
        border: 1px solid #e5cbd4;
        border-radius: 11px;
        background: #fff;
        color: #704b57;
        font-family: inherit;
        font-size: 13px;
        font-weight: 750;
        cursor: pointer;
        transition: .2s ease;
    }

    .referensi-category-btn:hover,
    .referensi-subcategory-btn:hover {
        border-color: #c58b9b;
        background: #fbf0f3;
    }

    .referensi-category-btn.active,
    .referensi-subcategory-btn.active {
        border-color: #cf728c;
        background: #ddbbc5;
        color: #fff;
    }

    .referensi-category-description {
        margin: -8px 0 18px;
        color: #947c83;
        font-size: 12px;
        line-height: 1.7;
    }

    .referensi-hidden {
        display: none !important;
    }

    .referensi-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .referensi-option {
        position: relative;
        min-width: 0;
    }

    .referensi-radio {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
        pointer-events: none;
    }

    .referensi-card {
        display: flex;
        height: 100%;
        flex-direction: column;
        overflow: hidden;
        border: 2px solid #efdee3;
        border-radius: 15px;
        background: #fff;
        cursor: pointer;
        transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
    }

    .referensi-card:hover {
        transform: translateY(-3px);
        border-color: #d4a5b1;
        box-shadow: 0 9px 22px rgba(104, 63, 76, .09);
    }

    .referensi-radio:focus-visible + .referensi-card {
        outline: 3px solid rgba(183, 125, 139, .4);
        outline-offset: 3px;
    }

    .referensi-radio:checked + .referensi-card {
        border-color: var(--pink);
        box-shadow: 0 0 0 3px rgba(183, 125, 139, .13);
    }

    .referensi-image-wrap {
        position: relative;
        overflow: hidden;
        background: #f7eaee;
    }

    .referensi-image {
        display: block;
        width: 100%;
        height: 180px;
        object-fit: cover;
        transition: transform .25s ease;
    }

    .referensi-card:hover .referensi-image {
        transform: scale(1.035);
    }

    .referensi-check {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border: 2px solid rgba(255, 255, 255, .9);
        border-radius: 50%;
        background: #fff;
        color: transparent;
        font-size: 15px;
        font-weight: 800;
        box-shadow: 0 2px 8px rgba(55, 30, 38, .12);
    }

    .referensi-radio:checked + .referensi-card .referensi-check {
        background: var(--pink-dark);
        color: #fff;
    }

    .referensi-content {
        padding: 14px;
    }

    .referensi-name {
        margin-bottom: 6px;
        color: #4c343c;
        font-size: 14px;
        font-weight: 800;
    }

    .referensi-desc {
        margin: 0;
        color: #8b737b;
        font-size: 12px;
        line-height: 1.6;
    }

    .referensi-empty {
        padding: 20px;
        border: 1px dashed #d9bdc5;
        border-radius: 12px;
        background: #fff;
        color: #856d73;
        font-size: 13px;
        line-height: 1.7;
    }

    .selected-reference {
        display: none;
        align-items: center;
        gap: 10px;
        margin-top: 16px;
        padding: 13px 15px;
        border: 1px solid #ead0d8;
        border-radius: 12px;
        background: #fbf0f3;
        color: #76505c;
        font-size: 13px;
        line-height: 1.6;
    }

    .selected-reference.show {
        display: flex;
    }

    .selected-reference-icon {
        display: inline-flex;
        flex: 0 0 28px;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: #efd7df;
        color: var(--pink-dark);
        font-weight: 800;
    }

    /* TOMBOL FORM */

    .pesanan-page .button-area {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 14px;
        margin-top: 32px;
        padding-top: 26px;
        border-top: 1px solid #f0e1e5;
    }

    .pesanan-page .btn-action {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 48px;
        padding: 13px 24px;
        border: 1px solid transparent;
        border-radius: 12px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.4;
        text-align: center;
        text-decoration: none !important;
        white-space: nowrap;
        cursor: pointer;
        visibility: visible !important;
        opacity: 1 !important;
        transition: .2s ease;
    }

    .pesanan-page .btn-submit {
        min-width: 190px;
        background: #a33f5b !important;
        border-color: #a33f5b !important;
        color: #fff !important;
        box-shadow: 0 5px 14px rgba(163, 63, 91, .25);
    }

    .pesanan-page .btn-submit span {
        color: #fff !important;
    }

    .pesanan-page .btn-submit:hover {
        background: #843047 !important;
        border-color: #843047 !important;
        color: #fff !important;
        box-shadow: 0 7px 18px rgba(132, 48, 71, .3);
        transform: translateY(-2px);
    }

    .pesanan-page .btn-cancel {
        min-width: 110px;
        border-color: #d9bdc5;
        background: #fff;
        color: #704b57 !important;
        box-shadow: 0 2px 6px rgba(75, 52, 58, .04);
    }

    .pesanan-page .btn-cancel:hover {
        background: #f8eaf0;
        border-color: #c99ba9;
        color: #704b57 !important;
    }

    .pesanan-page .btn-submit:focus-visible,
    .pesanan-page .btn-cancel:focus-visible {
        outline: 3px solid #d6a0af;
        outline-offset: 4px;
    }

    .pesanan-page .btn-action:active {
        transform: translateY(0);
    }

    @media (max-width: 1000px) {
        .referensi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .form-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 18px;
        }

        .form-group.full {
            grid-column: auto;
        }

        .pesanan-card {
            border-radius: 16px;
        }

        .pesanan-hero {
            border-radius: 17px;
        }
    }

    @media (max-width: 480px) {
        .referensi-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .referensi-image {
            height: 215px;
        }

        .referensi-category-menu,
        .referensi-subcategory-menu {
            gap: 8px;
        }

        .referensi-category-btn,
        .referensi-subcategory-btn {
            padding: 10px 13px;
            font-size: 12px;
        }

        .pesanan-page .button-area {
            flex-direction: column-reverse;
            align-items: stretch;
            gap: 12px;
        }

        .pesanan-page .btn-action {
            width: 100%;
            min-width: 0;
            min-height: 49px;
            padding: 13px 18px;
        }

        .section-heading {
            gap: 10px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .pesanan-page *,
        .pesanan-page *::before,
        .pesanan-page *::after {
            transition: none !important;
            animation: none !important;
        }
    }
</style>
@endsection

@section('content')
<div class="pesanan-page">

    <header class="pesanan-hero">
        <div class="pesanan-eyebrow">Layanan JAITIN</div>

        <h1 class="pesanan-title">Pesan Jasa Jahit</h1>

        <p class="pesanan-subtitle">
            Lengkapi detail pakaian, ukuran, dan tanggal penyelesaian yang
            diharapkan. Anda juga dapat memilih referensi model untuk membantu
            penjahit memahami kebutuhan Anda.
        </p>
    </header>

    <div class="pesanan-card">

        @if ($errors->any())
            <div class="error-box" role="alert" aria-live="polite">
                <strong>Periksa kembali data pesanan Anda:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pelanggan.pesanan.store') }}" method="POST">
            @csrf

            {{-- BAGIAN 1: INFORMASI PESANAN --}}
            <section class="pesanan-section" aria-labelledby="informasi-pesanan-title">

                <div class="section-heading">
                    <span class="section-number">01</span>

                    <div>
                        <h2 class="section-title" id="informasi-pesanan-title">
                            Informasi Pesanan
                        </h2>

                        <p class="section-description">
                            Lengkapi jenis pakaian dan detail pengerjaan.
                        </p>
                    </div>
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label class="form-label" for="jenis_pakaian">
                            Jenis Pakaian <span class="required">*</span>
                        </label>

                        <select
                            id="jenis_pakaian"
                            name="jenis_pakaian"
                            class="form-select"
                            required
                        >
                            <option value="">Pilih jenis pakaian</option>

                            @foreach ([
                                'Kebaya',
                                'Pakaian',
                                'Dress',
                                'Perbaikan Pakaian',
                                'Permak'
                            ] as $jenis)
                                <option
                                    value="{{ $jenis }}"
                                    @selected(old('jenis_pakaian') === $jenis)
                                >
                                    {{ $jenis === 'Permak' ? 'Permak / Penyesuaian Ukuran' : $jenis }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="model_pakaian">
                            Model Pakaian
                        </label>

                        <input
                            id="model_pakaian"
                            type="text"
                            name="model_pakaian"
                            class="form-control"
                            value="{{ old('model_pakaian') }}"
                            placeholder="Contoh: Dress panjang lengan panjang"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="jumlah">
                            Jumlah <span class="required">*</span>
                        </label>

                        <input
                            id="jumlah"
                            type="number"
                            name="jumlah"
                            class="form-control"
                            value="{{ old('jumlah', 1) }}"
                            min="1"
                            step="1"
                            required
                        >

                        <small class="form-help">
                            Masukkan jumlah pakaian yang ingin dijahit atau diperbaiki.
                        </small>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="tanggal_harapan">
                            Tanggal yang Diharapkan <span class="required">*</span>
                        </label>

                        <input
                            id="tanggal_harapan"
                            type="date"
                            name="tanggal_harapan"
                            class="form-control"
                            value="{{ old('tanggal_harapan') }}"
                            min="{{ now()->toDateString() }}"
                            required
                        >

                        <small class="form-help">
                            Pilih tanggal target penyelesaian pesanan Anda.
                        </small>
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="ukuran">
                            Ukuran <span class="required">*</span>
                        </label>

                        <textarea
                            id="ukuran"
                            name="ukuran"
                            placeholder="Contoh: Lingkar dada 90 cm, panjang baju 65 cm, panjang lengan 55 cm"
                            required
                        >{{ old('ukuran') }}</textarea>

                        <small class="form-help">
                            Cantumkan ukuran dalam sentimeter bila memungkinkan.
                        </small>
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="catatan">
                            Catatan Tambahan
                        </label>

                        <textarea
                            id="catatan"
                            name="catatan"
                            placeholder="Tuliskan detail tambahan, pilihan bahan, warna, atau permintaan khusus..."
                        >{{ old('catatan') }}</textarea>
                    </div>

                </div>
            </section>

            {{-- BAGIAN 2: REFERENSI MODEL --}}
            <section class="pesanan-section" aria-labelledby="referensi-title">

                <div class="section-heading">
                    <span class="section-number">02</span>

                    <div>
                        <h2 class="section-title" id="referensi-title">
                            Referensi Model dari Penjahit
                        </h2>

                        <p class="section-description">
                            Pilih kategori, jenis model, kemudian pilih foto pakaian
                            yang Anda inginkan.
                        </p>
                    </div>
                </div>

                <p class="referensi-info">
                    Pilih kategori pakaian terlebih dahulu. Setelah itu,
                    pilih jenis model untuk melihat koleksi foto yang tersedia.
                </p>

                @php
                    $idPilihanLama = old(
                        'model_katalog_id',
                        old('referensi_pilihan')
                    );

                    $kategoriGroups = collect($referensiModel ?? [])
                        ->where('aktif', 1)
                        ->groupBy(function ($item) {
                            return strtolower(trim($item->kategori ?? 'lainnya'));
                        });

                    $namaKategori = [
                        'kebaya' => 'Kebaya',
                        'dress' => 'Dress',
                        'pakaian' => 'Pakaian',
                        'perbaikan' => 'Perbaikan Pakaian',
                        'perbaikan pakaian' => 'Perbaikan Pakaian',
                        'permak' => 'Permak',
                    ];
                @endphp

                {{-- ID MODEL YANG DIPILIH UNTUK DIKIRIM KE CONTROLLER --}}
                <input
                    type="hidden"
                    name="model_katalog_id"
                    id="model_katalog_id"
                    value="{{ $idPilihanLama }}"
                >

                @if ($kategoriGroups->isNotEmpty())

                    <h3 class="referensi-subcategory-title">
                        1. Pilih Kategori Pakaian
                    </h3>

                   
<div class="referensi-category-menu" id="referensiCategoryMenu">

    @foreach ($kategoriGroups as $kategori => $modelsDalamKategori)

        @php
            $iconKategori = match ($kategori) {
                'dress' => '👗',
                'kebaya' => '🌸',
                'perbaikan', 'perbaikan pakaian', 'permak' => '🧵',
                'pakaian' => '👚',
                default => '✂️',
            };

            $deskripsiKategori = match ($kategori) {
                'dress' => 'Pilihan model dress untuk berbagai acara.',
                'kebaya' => 'Koleksi model kebaya dengan berbagai desain.',
                'perbaikan', 'perbaikan pakaian', 'permak' => 'Perbaikan, permak, dan penyesuaian pakaian.',
                'pakaian' => 'Berbagai pilihan model pakaian.',
                default => 'Lihat koleksi model pakaian tersedia.',
            };
        @endphp

        <button
            type="button"
            class="referensi-category-btn"
            data-kategori-key="{{ md5($kategori) }}"
        >

            <span class="category-icon">
                {{ $iconKategori }}
            </span>

            <span class="category-card-content">
                <strong>
                    {{ $namaKategori[$kategori] ?? ucwords($kategori) }}
                </strong>

                <small>
                    {{ $deskripsiKategori }}
                </small>

                <span class="category-total">
                    {{ $modelsDalamKategori->count() }} Model tersedia
                </span>
            </span>

            <span class="category-arrow">→</span>

        </button>

    @endforeach

</div>


                    <h3 class="referensi-subcategory-title">
                        2. Pilih Jenis Model
                    </h3>

                    <div
                        class="referensi-subcategory-menu"
                        id="referensiSubcategoryMenu"
                    >

                        @foreach ($kategoriGroups as $kategori => $modelsDalamKategori)

                            @php
                                $kategoriKey = md5($kategori);

                                $subkategoriGroups = $modelsDalamKategori->groupBy(
                                    fn ($item) => trim($item->jenis_model ?: 'Lainnya')
                                );
                            @endphp

                            @foreach ($subkategoriGroups as $subkategori => $modelsDalamSubkategori)
                                <button
                                    type="button"
                                    class="referensi-subcategory-btn referensi-hidden"
                                    data-kategori-key="{{ $kategoriKey }}"
                                    data-subkategori-key="{{ md5($subkategori) }}"
                                >
                                    {{ $subkategori }}
                                </button>
                            @endforeach

                        @endforeach

                    </div>

                    <p class="referensi-category-description">
                        Pilih salah satu jenis model untuk menampilkan foto-foto
                        referensi yang tersedia.
                    </p>

                    <h3 class="referensi-gallery-title">
                        3. Pilih Foto Model
                    </h3>

                    <div class="referensi-grid" id="referensiGallery">

                        @foreach ($kategoriGroups as $kategori => $modelsDalamKategori)

                            @php
                                $kategoriKey = md5($kategori);

                                $kategoriPakaian = match ($kategori) {
                                    'kebaya' => 'Kebaya',
                                    'dress' => 'Dress',
                                    'perbaikan', 'perbaikan pakaian' => 'Perbaikan Pakaian',
                                    'permak' => 'Permak',
                                    default => 'Pakaian',
                                };
                            @endphp

                            @foreach ($modelsDalamKategori as $model)

                                @php
                                    $subkategori = trim($model->jenis_model ?: 'Lainnya');
                                    $subkategoriKey = md5($subkategori);

                                    $isSelected = (string) $idPilihanLama ===
                                                  (string) $model->id;
                                @endphp

                                <div
                                    class="referensi-option referensi-hidden"
                                    data-kategori-key="{{ $kategoriKey }}"
                                    data-subkategori-key="{{ $subkategoriKey }}"
                                >

                                    <input
                                        type="radio"
                                        class="referensi-radio"
                                        id="referensi_model_{{ $model->id }}"
                                        name="referensi_kartu_tampilan"
                                        value="{{ $model->id }}"
                                        data-id="{{ $model->id }}"
                                        data-nama="{{ $model->nama_model }}"
                                        data-kategori="{{ $kategori }}"
                                        data-jenis-model="{{ $subkategori }}"
                                        data-jenis-pakaian="{{ $kategoriPakaian }}"
                                        data-kategori-key="{{ $kategoriKey }}"
                                        data-subkategori-key="{{ $subkategoriKey }}"
                                        @checked($isSelected)
                                    >

                                    <label
                                        for="referensi_model_{{ $model->id }}"
                                        class="referensi-card"
                                    >

                                        <div class="referensi-image-wrap">
                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::url($model->foto) }}"
                                                alt="Referensi {{ $model->nama_model }}"
                                                class="referensi-image"
                                                loading="lazy"
                                            >

                                            <span class="referensi-check" aria-hidden="true">
                                                ✓
                                            </span>
                                        </div>

                                        <div class="referensi-content">

                                            <div class="referensi-name">
                                                {{ $model->nama_model }}
                                            </div>

                                            <p class="referensi-desc">
                                                {{ $model->deskripsi ?: 'Referensi model pakaian dari katalog JAITIN.' }}
                                            </p>

                                            <small class="form-help">
                                                {{ $subkategori }}
                                            </small>

                                        </div>

                                    </label>

                                </div>

                            @endforeach

                        @endforeach

                    </div>

                    <div
                        id="referensiEmpty"
                        class="referensi-empty referensi-hidden"
                    >
                        Belum ada foto untuk jenis model ini. Silakan pilih jenis
                        model lainnya atau hubungi admin JAITIN.
                    </div>

                    <small class="form-help">
                        Klik salah satu foto untuk memilih model pakaian.
                    </small>

                @else

                    <div class="referensi-empty">
                        Belum ada katalog referensi model yang tersedia.
                        Silakan hubungi admin atau jelaskan model pakaian yang
                        diinginkan pada kolom catatan tambahan.
                    </div>

                @endif

                {{-- INFORMASI MODEL YANG DIPILIH --}}
                <div
                    id="selectedReference"
                    class="selected-reference"
                    aria-live="polite"
                >
                    <span class="selected-reference-icon" aria-hidden="true">
                        ✓
                    </span>

                    <span>
                        Model yang dipilih:
                        <strong id="selectedReferenceName"></strong>
                    </span>
                </div>

            </section>

            {{-- TOMBOL FORM --}}
            <div class="button-area">

                <a href="{{ route('dashboard') }}" class="btn-action btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-action btn-submit">
                    Kirim Pesanan <span aria-hidden="true">→</span>
                </button>

            </div>

        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const categoryButtons = document.querySelectorAll(
        '.referensi-category-btn'
    );

    const subcategoryButtons = document.querySelectorAll(
        '.referensi-subcategory-btn'
    );

    const referenceCards = document.querySelectorAll(
        '.referensi-option'
    );

    const referenceRadios = document.querySelectorAll(
        '.referensi-radio'
    );

    const modelKatalogId = document.getElementById('model_katalog_id');

    const selectedReference = document.getElementById('selectedReference');
    const selectedReferenceName = document.getElementById('selectedReferenceName');

    const emptyMessage = document.getElementById('referensiEmpty');

    const jenisPakaian = document.getElementById('jenis_pakaian');
    const modelPakaian = document.getElementById('model_pakaian');
    const dateInput = document.getElementById('tanggal_harapan');

    if (!modelKatalogId) {
        return;
    }

    let activeCategory = null;
    let activeSubcategory = null;

    // Menampilkan submenu sesuai kategori.
    function showCategory(categoryKey, preferredSubcategory = null) {

        activeCategory = categoryKey;
        activeSubcategory = null;

        categoryButtons.forEach(function (button) {
            button.classList.toggle(
                'active',
                button.dataset.kategoriKey === categoryKey
            );
        });

        const availableSubcategories = [];

        subcategoryButtons.forEach(function (button) {

            const isMatch = button.dataset.kategoriKey === categoryKey;

            button.classList.toggle('referensi-hidden', !isMatch);
            button.classList.remove('active');

            if (isMatch) {
                availableSubcategories.push(button);
            }
        });

        let selectedSubcategory = availableSubcategories.find(
            button => button.dataset.subkategoriKey === preferredSubcategory
        );

        if (!selectedSubcategory) {
            selectedSubcategory = availableSubcategories[0];
        }

        if (selectedSubcategory) {
            showSubcategory(
                categoryKey,
                selectedSubcategory.dataset.subkategoriKey
            );
        } else {
            showGallery(categoryKey, null);
        }
    }

    // Menampilkan foto sesuai jenis model.
    function showSubcategory(categoryKey, subcategoryKey) {

        activeCategory = categoryKey;
        activeSubcategory = subcategoryKey;

        subcategoryButtons.forEach(function (button) {

            const isMatch =
                button.dataset.kategoriKey === categoryKey &&
                button.dataset.subkategoriKey === subcategoryKey;

            button.classList.toggle('active', isMatch);
        });

        showGallery(categoryKey, subcategoryKey);
    }

    // Filter galeri.
    function showGallery(categoryKey, subcategoryKey) {

        let visibleCount = 0;

        referenceCards.forEach(function (card) {

            const isMatch =
                card.dataset.kategoriKey === categoryKey &&
                (
                    subcategoryKey === null ||
                    card.dataset.subkategoriKey === subcategoryKey
                );

            card.classList.toggle('referensi-hidden', !isMatch);

            if (isMatch) {
                visibleCount++;
            }
        });

        if (emptyMessage) {
            emptyMessage.classList.toggle(
                'referensi-hidden',
                visibleCount > 0
            );
        }
    }

    // Klik kategori.
    categoryButtons.forEach(function (button) {

        button.addEventListener('click', function () {
            showCategory(button.dataset.kategoriKey);
        });

    });

    // Klik jenis model.
    subcategoryButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            showSubcategory(
                button.dataset.kategoriKey,
                button.dataset.subkategoriKey
            );

        });

    });

    // Sinkronisasi pilihan model.
    function syncReferenceSelection(radio) {

        if (!radio) {
            modelKatalogId.value = '';

            if (selectedReferenceName) {
                selectedReferenceName.textContent = '';
            }

            if (selectedReference) {
                selectedReference.classList.remove('show');
            }

            return;
        }

        const id = radio.dataset.id || '';
        const nama = radio.dataset.nama || 'Model dipilih';
        const jenis = radio.dataset.jenisPakaian || '';
        const subkategori = radio.dataset.jenisModel || '';

        // ID katalog yang akan dikirim ke controller.
        modelKatalogId.value = id;

        if (selectedReferenceName && selectedReference) {

            selectedReferenceName.textContent =
                nama + (subkategori ? ' - ' + subkategori : '');

            selectedReference.classList.add('show');
        }

        // Isi jenis pakaian otomatis berdasarkan kategori katalog.
        if (jenisPakaian && jenis) {

            const tersedia = Array.from(jenisPakaian.options)
                .some(option => option.value === jenis);

            if (tersedia) {
                jenisPakaian.value = jenis;
            }
        }

        // Isi nama model otomatis.
        if (modelPakaian) {
            modelPakaian.value = nama;
        }
    }

    // Ketika foto dipilih.
    referenceRadios.forEach(function (radio) {

        radio.addEventListener('change', function () {
            syncReferenceSelection(radio);
        });

    });

    // Pulihkan pilihan lama jika validasi gagal.
    const selectedRadio = document.querySelector(
        '.referensi-radio:checked'
    );

    if (selectedRadio) {

        showCategory(
            selectedRadio.dataset.kategoriKey,
            selectedRadio.dataset.subkategoriKey
        );

        syncReferenceSelection(selectedRadio);

    } else if (categoryButtons.length > 0) {

        showCategory(categoryButtons[0].dataset.kategoriKey);

    }

    // Tanggal minimal hari ini.
    if (dateInput) {

        const today = new Date();

        dateInput.min = [
            today.getFullYear(),
            String(today.getMonth() + 1).padStart(2, '0'),
            String(today.getDate()).padStart(2, '0')
        ].join('-');
    }

});
</script>
@endsection
