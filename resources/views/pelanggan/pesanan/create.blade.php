
@extends('layouts.pelanggan')

@section('title', 'Pesan Jasa Jahit - JAITIN')
@section('page-title', 'Pesan Jasa Jahit')
@section('page-description', 'Buat pesanan jahit sesuai kebutuhan dan model pakaian yang Anda inginkan.')

@section('styles')
<style>
    .pesanan-page {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e5e3;
        --cream: #fffaf5;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;

        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding-bottom: 30px;
        color: var(--ink);
        font-family: inherit;
    }

    .pesanan-page *,
    .pesanan-page *::before,
    .pesanan-page *::after {
        box-sizing: border-box;
    }

    /* HERO BANNER */
    .pesanan-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: clamp(28px, 4vw, 43px);
        margin-bottom: 30px;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 23px;
        background: linear-gradient(115deg, #a9747b 0%, #b8898d 52%, #d6a9a4 100%);
        box-shadow: 0 12px 30px rgba(150, 105, 110, .13);
        animation: pesananHeroEnter .65s ease both;
    }

    .pesanan-hero::before,
    .pesanan-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        pointer-events: none;
    }

    .pesanan-hero::before {
        width: 270px;
        height: 270px;
        top: -145px;
        right: 8%;
        background: rgba(255,255,255,.09);
        animation: pesananFloat 8s ease-in-out infinite;
    }

    .pesanan-hero::after {
        width: 200px;
        height: 200px;
        right: -55px;
        bottom: -120px;
        background: rgba(255,255,255,.12);
        animation: pesananFloat 9s ease-in-out infinite reverse;
    }

    .pesanan-eyebrow {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 13px;
        color: rgba(255,255,255,.88);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .15em;
        text-transform: uppercase;
        animation: pesananTextEnter .65s .08s ease both;
    }

    .pesanan-eyebrow::before {
        content: "";
        width: 23px;
        height: 2px;
        border-radius: 5px;
        background: rgba(255,255,255,.85);
    }

    .pesanan-title {
        position: relative;
        z-index: 1;
        margin: 0 0 12px;
        color: #fffaf5;
        font-family: inherit;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 900;
        line-height: 1.3;
        letter-spacing: -.04em;
        animation: pesananTextEnter .65s .16s ease both;
    }

    .pesanan-subtitle {
        position: relative;
        z-index: 1;
        max-width: 760px;
        margin: 0;
        color: rgba(255,250,245,.91);
        font-family: inherit;
        font-size: .87rem;
        line-height: 1.8;
        animation: pesananTextEnter .65s .24s ease both;
    }

    @keyframes pesananHeroEnter {
        from {
            opacity: 0;
            transform: translateY(16px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pesananTextEnter {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pesananFloat {
        0%, 100% {
            transform: translate3d(0, 0, 0);
        }
        50% {
            transform: translate3d(-12px, 12px, 0);
        }
    }

    /* MAIN CARD */
    .pesanan-card {
        padding: clamp(21px, 3vw, 35px);
        border: 1px solid var(--border);
        border-radius: 22px;
        background: var(--cream);
        box-shadow: 0 8px 28px rgba(104, 63, 76, .055);
        animation: pesananCardEnter .7s .12s ease both;
    }

    @keyframes pesananCardEnter {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .pesanan-section + .pesanan-section {
        margin-top: 40px;
        padding-top: 34px;
        border-top: 1px solid #eee1dc;
    }

    /* SECTION HEADING */
    .section-heading {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 26px;
    }

    .section-number {
        display: inline-flex;
        flex: 0 0 43px;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        border: 1px solid #ecd8d5;
        border-radius: 14px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 14px;
        font-weight: 800;
        box-shadow: 0 4px 10px rgba(150,105,110,.06);
    }

    .section-title {
        margin: 0 0 6px;
        color: var(--ink);
        font-family: inherit;
        font-size: 18px;
        font-weight: 850;
        line-height: 1.4;
        letter-spacing: -.02em;
    }

    .section-description {
        margin: 0;
        color: var(--muted);
        font-family: inherit;
        font-size: 13px;
        line-height: 1.7;
    }

    /* FORM */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px 23px;
    }

    .form-group {
        min-width: 0;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .pesanan-page .form-label {
        display: block;
        margin-bottom: 9px;
        color: #59433f;
        font-family: inherit;
        font-size: 13px;
        font-weight: 750;
    }

    .required {
        color: #b65d70;
    }

    .pesanan-page .form-control,
    .pesanan-page .form-select,
    .pesanan-page textarea {
        display: block;
        width: 100%;
        min-height: 49px;
        padding: 12px 15px;
        border: 1px solid #e6d4cc;
        border-radius: 12px;
        outline: none;
        background: #fff;
        color: var(--ink);
        font-family: inherit;
        font-size: 13px;
        line-height: 1.7;
        transition: border-color .22s ease, box-shadow .22s ease, background .22s ease;
    }

    .pesanan-page .form-control:hover,
    .pesanan-page .form-select:hover,
    .pesanan-page textarea:hover {
        border-color: #d4b3ad;
    }

    .pesanan-page .form-control:focus,
    .pesanan-page .form-select:focus,
    .pesanan-page textarea:focus {
        border-color: var(--pink);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(184, 137, 141, .13);
    }

    .pesanan-page textarea {
        min-height: 120px;
        resize: vertical;
    }

    .pesanan-page .form-control::placeholder,
    .pesanan-page textarea::placeholder {
        color: #b4a19a;
    }

    .form-help {
        display: block;
        margin-top: 8px;
        color: #998780;
        font-family: inherit;
        font-size: 11.5px;
        line-height: 1.7;
    }

    /* ERROR MESSAGE */
    .error-box {
        margin-bottom: 28px;
        padding: 19px 21px;
        border: 1px solid #efc4c8;
        border-radius: 14px;
        background: #fff3f2;
        color: #984c55;
        font-size: 13px;
        animation: pesananTextEnter .35s ease both;
    }

    .error-box strong {
        display: block;
        margin-bottom: 9px;
        font-size: 14px;
    }

    .error-box ul {
        margin: 0;
        padding-left: 20px;
        line-height: 1.9;
    }

    /* REFERENSI MODEL */
    .referensi-info {
        margin: -5px 0 22px;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.8;
    }

    .referensi-subcategory-title,
    .referensi-gallery-title {
        margin: 28px 0 15px;
        color: #59433f;
        font-size: 14px;
        font-weight: 850;
    }

    /* KATEGORI REFERENSI */
    .referensi-category-menu {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin: 24px 0 32px;
    }

    .referensi-category-btn {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
        min-height: 220px;
        padding: 24px;
        overflow: hidden;
        border: 1px solid #eee0dc;
        border-radius: 20px;
        background: linear-gradient(145deg, #fff 0%, #fff8f5 100%);
        color: #493b3b;
        text-align: left;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(90, 60, 60, .04);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease, background .25s ease;
    }

    .referensi-category-btn::before {
        content: "";
        position: absolute;
        width: 145px;
        height: 145px;
        top: -55px;
        right: -45px;
        border-radius: 50%;
        background: rgba(184, 137, 141, .08);
        transition: transform .3s ease;
    }

    .referensi-category-btn::after {
        content: "";
        position: absolute;
        width: 80px;
        height: 80px;
        right: 25px;
        bottom: -48px;
        border-radius: 50%;
        background: rgba(184, 137, 141, .06);
    }

    .referensi-category-btn:hover {
        transform: translateY(-5px);
        border-color: #c99b9e;
        box-shadow: 0 12px 28px rgba(120, 75, 75, .12);
    }

    .referensi-category-btn:hover::before {
        transform: scale(1.2);
    }

    .referensi-category-btn.active {
        padding: 23px;
        border: 2px solid #b8898d;
        background: linear-gradient(145deg, #fff3f0 0%, #fce9e6 100%);
        box-shadow: 0 10px 26px rgba(217, 184, 184, .13);
    }

    .referensi-category-btn.active::before {
        background: rgba(184, 137, 141, .15);
    }

    .category-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 66px;
        height: 66px;
        margin-bottom: 20px;
        border: 1px solid #f0dcd7;
        border-radius: 19px;
        background: #f5e7e3;
        font-size: 34px;
        line-height: 1;
        box-shadow: 0 5px 12px rgba(120, 75, 75, .06);
        transition: transform .25s ease;
    }

    .referensi-category-btn:hover .category-icon {
        transform: scale(1.08) rotate(-4deg);
    }

    .referensi-category-btn.active .category-icon {
        border-color: #dfbfba;
        background: #ead0cc;
    }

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
        color: #563f40;
        font-size: 17px;
        font-weight: 800;
        line-height: 1.4;
    }

    .category-card-content small {
        max-width: 270px;
        min-height: 36px;
        color: #927e7d;
        font-size: 12px;
        line-height: 1.7;
    }

    .category-total {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        padding: 7px 12px;
        border: 1px solid #f0dcd7;
        border-radius: 30px;
        background: #f7e9e6;
        color: #a16f73;
        font-size: 11px;
        font-weight: 700;
    }

    .referensi-category-btn.active .category-total {
        border-color: #b8898d;
        background: #b8898d;
        color: #fff;
    }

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
        transition: all .25s ease;
    }

    .referensi-category-btn:hover .category-arrow,
    .referensi-category-btn.active .category-arrow {
        background: #b8898d;
        color: #fff;
    }

    .referensi-category-btn:hover .category-arrow {
        transform: translateX(3px);
    }

    /* SUBKATEGORI */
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
        background: #fff;
        color: #745d5d;
        font-family: inherit;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
        transition: all .2s ease;
    }

    .referensi-subcategory-btn:hover {
        border-color: #b8898d;
        background: #fff4f1;
        color: #a16f73;
    }

    .referensi-subcategory-btn.active {
        border-color: #b8898d;
        background: #b8898d;
        color: #fff;
        box-shadow: 0 4px 10px rgba(120, 75, 75, .15);
    }

    .referensi-category-description {
        margin: -8px 0 18px;
        color: #998780;
        font-size: 12px;
        line-height: 1.7;
    }

    .referensi-hidden {
        display: none !important;
    }

    /* GALERI REFERENSI */
    .referensi-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-top: 17px;
    }

    .referensi-option {
        position: relative;
        min-width: 0;
        animation: referenceFade .3s ease both;
    }

    @keyframes referenceFade {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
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
        border: 2px solid #eee0d9;
        border-radius: 17px;
        background: #fff;
        cursor: pointer;
        transition: transform .22s ease, border-color .22s ease, box-shadow .22s ease;
    }

    .referensi-card:hover {
        transform: translateY(-4px);
        border-color: #d3aaa5;
        box-shadow: 0 10px 24px rgba(104, 63, 76, .09);
    }

    .referensi-radio:focus-visible + .referensi-card {
        outline: 3px solid rgba(184, 137, 141, .4);
        outline-offset: 3px;
    }

    .referensi-radio:checked + .referensi-card {
        border-color: var(--pink);
        box-shadow: 0 0 0 3px rgba(184, 137, 141, .14);
    }

    .referensi-image-wrap {
        position: relative;
        overflow: hidden;
        background: #f6eae4;
    }

    .referensi-image {
        display: block;
        width: 100%;
        height: 205px;
        object-fit: cover;
        transition: transform .3s ease;
    }

    .referensi-card:hover .referensi-image {
        transform: scale(1.045);
    }

    .referensi-check {
        position: absolute;
        top: 12px;
        right: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border: 2px solid rgba(255,255,255,.9);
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
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 16px;
    }

    .referensi-name {
        margin-bottom: 7px;
        color: #51403c;
        font-size: 13px;
        font-weight: 850;
        line-height: 1.5;
    }

    .referensi-desc {
        flex: 1;
        margin: 0;
        color: #8e7b75;
        font-size: 12px;
        line-height: 1.7;
    }

    .referensi-empty {
        padding: 21px;
        border: 1px dashed #d9bdb5;
        border-radius: 14px;
        background: #fffaf6;
        color: #856f67;
        font-size: 13px;
        line-height: 1.8;
    }

    /* MODEL TERPILIH */
    .selected-reference {
        display: none;
        align-items: center;
        gap: 12px;
        margin-top: 21px;
        padding: 16px 18px;
        border: 1px solid #e7d1c9;
        border-radius: 13px;
        background: #f8efea;
        color: #765951;
        font-size: 13px;
        line-height: 1.7;
        animation: pesananTextEnter .3s ease both;
    }

    .selected-reference.show {
        display: flex;
    }

    .selected-reference-icon {
        display: inline-flex;
        flex: 0 0 31px;
        align-items: center;
        justify-content: center;
        width: 31px;
        height: 31px;
        border-radius: 10px;
        background: #ead5cc;
        color: var(--pink-dark);
        font-weight: 800;
    }

    /* TOMBOL FORM */
    .pesanan-page .button-area {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 13px;
        margin-top: 40px;
        padding-top: 29px;
        border-top: 1px solid #eee1dc;
    }

    .pesanan-page .btn-action {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 49px;
        padding: 13px 25px;
        border: 1px solid transparent;
        border-radius: 12px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 800;
        line-height: 1.4;
        text-align: center;
        text-decoration: none !important;
        white-space: nowrap;
        cursor: pointer;
        visibility: visible !important;
        opacity: 1 !important;
        transition: .22s ease;
    }

    .pesanan-page .btn-submit {
        min-width: 190px;
        border-color: var(--pink-dark) !important;
        background: var(--pink-dark) !important;
        color: #fff !important;
        box-shadow: 0 5px 14px rgba(150, 105, 110, .22);
    }

    .pesanan-page .btn-submit span {
        color: #fff !important;
        transition: transform .2s ease;
    }

    .pesanan-page .btn-submit:hover {
        transform: translateY(-2px);
        border-color: #80575d !important;
        background: #80575d !important;
        color: #fff !important;
        box-shadow: 0 8px 19px rgba(128, 87, 93, .25);
    }

    .pesanan-page .btn-submit:hover span {
        transform: translateX(4px);
    }

    .pesanan-page .btn-cancel {
        min-width: 115px;
        border-color: #dfcec5;
        background: #fff;
        color: #79615a !important;
        box-shadow: 0 2px 6px rgba(75, 52, 58, .035);
    }

    .pesanan-page .btn-cancel:hover {
        transform: translateY(-2px);
        border-color: #cda9a2;
        background: #f8eeea;
        color: var(--pink-dark) !important;
    }

    .pesanan-page .btn-submit:focus-visible,
    .pesanan-page .btn-cancel:focus-visible {
        outline: 3px solid #d6a0a2;
        outline-offset: 4px;
    }

    .pesanan-page .btn-action:active {
        transform: translateY(0);
    }

    /* RESPONSIVE TABLET */
    @media (max-width: 1050px) {
        .referensi-category-menu {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .referensi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    /* RESPONSIVE */
    @media (max-width: 700px) {
        .form-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 20px;
        }

        .form-group.full {
            grid-column: auto;
        }

        .pesanan-card {
            padding: 21px 17px;
            border-radius: 17px;
        }

        .pesanan-hero {
            padding: 27px 22px;
            margin-bottom: 22px;
            border-radius: 18px;
        }

        .pesanan-section + .pesanan-section {
            margin-top: 31px;
            padding-top: 27px;
        }

        .section-heading {
            gap: 12px;
            margin-bottom: 21px;
        }

        .section-number {
            flex-basis: 39px;
            width: 39px;
            height: 39px;
        }

        .section-title {
            font-size: 16px;
        }
    }

    @media (max-width: 560px) {
        .referensi-category-menu {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .referensi-grid {
            grid-template-columns: 1fr;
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
            border-radius: 16px;
            font-size: 30px;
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

        .referensi-image {
            height: 225px;
        }

        .referensi-subcategory-menu {
            gap: 8px;
        }

        .referensi-subcategory-btn {
            padding: 10px 14px;
            font-size: 12px;
        }

        .pesanan-page .button-area {
            flex-direction: column-reverse;
            align-items: stretch;
            gap: 11px;
        }

        .pesanan-page .btn-action {
            width: 100%;
            min-width: 0;
            min-height: 49px;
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
