
@extends('layouts.user')

@section('title', 'Katalog Model - JAITIN')
@section('meta-description', 'Jelajahi koleksi model pakaian JAITIN dan temukan inspirasi jahitan sesuai gaya dan kebutuhan Anda.')

@section('styles')
<style>
    .catalog-wrapper {
        --rose: #b8898d;
        --rose-dark: #96696e;
        --rose-deep: #80575d;
        --rose-soft: #f6e9e6;
        --ivory: #fffaf6;
        --cream: #f9f3ed;
        --brown: #493936;
        --muted: #927f7b;
        --border: #eee2da;
        --gold: #b99a70;

        width: 100%;
        max-width: 1420px;
        padding: 42px 28px 85px;
        margin: 0 auto;
        color: var(--brown);
        font-family: inherit;
    }

    .catalog-wrapper *,
    .catalog-wrapper *::before,
    .catalog-wrapper *::after {
        box-sizing: border-box;
    }

    .catalog-wrapper a {
        text-decoration: none;
    }

    /* =====================================
       EDITORIAL HERO
    ===================================== */

    .catalog-hero {
        position: relative;
        display: grid;
        grid-template-columns: 1.15fr .85fr;
        align-items: center;
        min-height: 335px;
        padding: 48px 65px;
        margin-bottom: 38px;
        overflow: hidden;
        isolation: isolate;
        border: 1px solid #eadbd3;
        border-radius: 25px;
        background:
            radial-gradient(circle at 85% 15%, rgba(255,255,255,.9), transparent 25%),
            linear-gradient(115deg, #fcf4ef 0%, #f3e3df 60%, #f9eee7 100%);
    }

    .catalog-hero::before {
        position: absolute;
        z-index: -1;
        top: -175px;
        left: -100px;
        width: 370px;
        height: 370px;
        border: 1px solid rgba(150,105,110,.13);
        border-radius: 50%;
        content: "";
    }

    .catalog-hero::after {
        position: absolute;
        z-index: -1;
        right: 24%;
        bottom: -230px;
        width: 350px;
        height: 350px;
        border: 1px solid rgba(150,105,110,.12);
        border-radius: 50%;
        content: "";
    }

    .catalog-hero-content {
        position: relative;
        z-index: 2;
        max-width: 590px;
    }

    .catalog-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        color: var(--rose-dark);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2.3px;
        text-transform: uppercase;
    }

    .catalog-eyebrow i {
        font-size: 14px;
    }

    .catalog-hero h1 {
        margin: 0 0 17px;
        color: var(--brown);
        font-family: 'Playfair Display', serif;
        font-size: clamp(36px, 4.5vw, 53px);
        font-weight: 700;
        letter-spacing: -1.3px;
        line-height: 1.17;
    }

    .catalog-hero h1 span {
        display: block;
        color: var(--rose-dark);
        font-style: italic;
        font-weight: 600;
    }

    .catalog-hero-description {
        max-width: 490px;
        margin: 0;
        color: #806c67;
        font-size: 13px;
        line-height: 1.95;
    }

    .catalog-hero-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 13px;
        margin-top: 27px;
    }

    .catalog-total {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        min-height: 43px;
        padding: 0 17px;
        border: 1px solid #e5d0ca;
        border-radius: 30px;
        background: rgba(255,255,255,.76);
        color: var(--rose-dark);
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 4px 12px rgba(73,57,54,.035);
    }

    .catalog-hero-note {
        color: #927c76;
        font-size: 10px;
        font-weight: 600;
    }

    .catalog-hero-visual {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 245px;
    }

    .hero-decoration {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 215px;
        height: 215px;
        border: 1px solid rgba(150,105,110,.2);
        border-radius: 50%;
        background: rgba(255,255,255,.24);
        box-shadow: 0 0 0 14px rgba(255,255,255,.14),
                    0 0 0 28px rgba(255,255,255,.1);
    }

    .hero-decoration-inner {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 175px;
        height: 175px;
        border: 1px solid rgba(255,255,255,.8);
        border-radius: 50%;
        background: rgba(255,255,255,.55);
        color: var(--rose-dark);
        text-align: center;
        box-shadow: 0 12px 35px rgba(73,57,54,.07);
    }

    .hero-decoration-inner i {
        margin-bottom: 12px;
        font-size: 39px;
    }

    .hero-decoration-inner strong {
        color: var(--brown);
        font-family: 'Playfair Display', serif;
        font-size: 19px;
    }

    .hero-decoration-inner span {
        margin-top: 6px;
        color: var(--muted);
        font-size: 9px;
        letter-spacing: 1.3px;
        text-transform: uppercase;
    }

    .hero-small-label {
        position: absolute;
        right: 2px;
        bottom: 28px;
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 12px 15px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 8px 23px rgba(73,57,54,.1);
        transform: rotate(-3deg);
    }

    .hero-small-label i {
        color: #b98b61;
        font-size: 17px;
    }

    .hero-small-label span {
        color: var(--brown);
        font-size: 10px;
        font-weight: 800;
    }

    /* =====================================
       FILTER PANEL
    ===================================== */

    .catalog-filter {
        position: relative;
        padding: 26px 28px 28px;
        margin-bottom: 43px;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: #fff;
        box-shadow: 0 8px 30px rgba(73,57,54,.05);
    }

    .filter-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 23px;
    }

    .filter-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 13px;
        background: #f1edf8;
        color: #8b70ae;
        font-size: 16px;
    }

    .filter-heading h3 {
        margin: 0 0 4px;
        color: var(--brown);
        font-size: 14px;
        font-weight: 800;
    }

    .filter-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1.35fr auto;
        align-items: end;
        gap: 15px;
    }

    .filter-group label {
        display: block;
        margin-bottom: 9px;
        color: var(--brown);
        font-size: 11px;
        font-weight: 800;
    }

    .filter-group select,
    .filter-group input {
        width: 100%;
        height: 48px;
        padding: 0 14px;
        border: 1px solid var(--border);
        border-radius: 11px;
        outline: none;
        background: #fffdfb;
        color: var(--brown);
        font-family: inherit;
        font-size: 12px;
        transition: .25s ease;
    }

    .filter-group select:focus,
    .filter-group input:focus {
        border-color: var(--rose);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(184,137,141,.12);
    }

    .filter-group input::placeholder {
        color: #b6a6a1;
    }

    .filter-actions {
        display: flex;
        gap: 9px;
    }

    .btn-filter,
    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 48px;
        padding: 0 19px;
        border-radius: 11px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
        cursor: pointer;
        transition: all .25s ease;
    }

    .btn-filter {
        border: 1px solid var(--rose-dark);
        background: var(--rose-dark);
        color: #fff;
        box-shadow: 0 5px 14px rgba(150,105,110,.17);
    }

    .btn-filter:hover {
        border-color: var(--rose-deep);
        background: var(--rose-deep);
        color: #fff;
        box-shadow: 0 9px 20px rgba(128,87,93,.23);
        transform: translateY(-2px);
    }

    .btn-reset {
        border: 1px solid #e8d8d1;
        background: #fffaf7;
        color: var(--rose-dark);
    }

    .btn-reset:hover {
        border-color: var(--rose);
        background: var(--rose-soft);
        color: var(--rose-deep);
        transform: translateY(-2px);
    }

    .btn-filter:focus-visible,
    .btn-reset:focus-visible,
    .empty-reset:focus-visible {
        outline: 3px solid rgba(184,137,141,.3);
        outline-offset: 3px;
    }

    /* =====================================
       COLLECTION HEADING
    ===================================== */

    .catalog-section-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
    }

    .collection-title {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .collection-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 14px;
        background: #edf3fc;
        color: #527bb4;
        font-size: 17px;
    }

    .collection-title small {
        display: block;
        margin-bottom: 4px;
        color: var(--rose-dark);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .collection-title h2 {
        margin: 0;
        color: var(--brown);
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        font-weight: 700;
    }

    .catalog-result-count {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        border: 1px solid var(--border);
        border-radius: 30px;
        background: #fff;
        color: var(--rose-dark);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* =====================================
       MODEL CARDS
    ===================================== */

    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 24px;
    }

    .catalog-card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 5px 20px rgba(73,57,54,.045);
        animation: catalogFadeUp .55s ease both;
        transition: transform .32s ease, box-shadow .32s ease, border-color .32s ease;
    }

    .catalog-card:hover {
        border-color: #dfc3bf;
        box-shadow: 0 17px 38px rgba(73,57,54,.12);
        transform: translateY(-7px);
    }

    .catalog-image {
        position: relative;
        height: 285px;
        overflow: hidden;
        background: linear-gradient(135deg, #f7e9e7, #f3e9e0);
    }

    .catalog-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .65s cubic-bezier(.2,.7,.2,1);
    }

    .catalog-card:hover .catalog-image img {
        transform: scale(1.075);
    }

    .catalog-image::after {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            180deg,
            rgba(40,25,25,.12),
            transparent 27%,
            transparent 70%,
            rgba(40,25,25,.1)
        );
        content: "";
        pointer-events: none;
    }

    .catalog-category {
        position: absolute;
        z-index: 1;
        top: 14px;
        left: 14px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        max-width: calc(100% - 28px);
        padding: 9px 12px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.8);
        border-radius: 30px;
        background: rgba(255,250,246,.94);
        color: var(--rose-dark);
        font-size: 9px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
        box-shadow: 0 4px 13px rgba(73,57,54,.1);
        backdrop-filter: blur(9px);
    }

    .catalog-info {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 20px 19px 17px;
    }

    .catalog-info .jenis {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: var(--rose-dark);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .catalog-info .jenis::before {
        width: 19px;
        height: 2px;
        border-radius: 5px;
        background: var(--gold);
        content: "";
    }

    .catalog-info h3 {
        margin: 0 0 10px;
        color: var(--brown);
        font-family: 'Playfair Display', serif;
        font-size: 19px;
        font-weight: 700;
        line-height: 1.4;
    }

    .catalog-info p {
        display: -webkit-box;
        min-height: 62px;
        margin: 0;
        overflow: hidden;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.9;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
    }

    .catalog-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 13px 19px;
        border-top: 1px solid #f1e9e4;
        background: #fffdfb;
    }

    .catalog-card-footer span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #9b8983;
        font-size: 9px;
        font-weight: 700;
    }

    .catalog-card-footer span i {
        color: #b98b61;
    }

    .catalog-card-footer > i {
        color: var(--rose-dark);
        font-size: 12px;
        transition: transform .25s ease;
    }

    .catalog-card:hover .catalog-card-footer > i {
        transform: scale(1.2);
    }

    /* =====================================
       EMPTY STATE
    ===================================== */

    .catalog-empty {
        padding: 75px 25px;
        border: 1px dashed #d9b9b6;
        border-radius: 21px;
        background:
            radial-gradient(circle at 50% 0%, #fff, transparent 65%),
            linear-gradient(145deg, #fff, #fffaf7);
        text-align: center;
    }

    .empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 82px;
        height: 82px;
        margin: 0 auto 23px;
        border: 1px solid #ead6d2;
        border-radius: 26px;
        background: #f7eae7;
        color: var(--rose-dark);
        font-size: 29px;
        box-shadow: 0 8px 20px rgba(150,105,110,.09);
    }

    .catalog-empty h3 {
        margin: 0 0 11px;
        color: var(--brown);
        font-family: 'Playfair Display', serif;
        font-size: 25px;
    }

    .catalog-empty p {
        max-width: 430px;
        margin: 0 auto 24px;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.9;
    }

    .empty-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 46px;
        padding: 0 21px;
        border: 1px solid var(--rose-dark);
        border-radius: 11px;
        background: var(--rose-dark);
        color: #fff !important;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 6px 16px rgba(150,105,110,.18);
        transition: .25s ease;
    }

    .empty-reset:hover {
        border-color: var(--rose-deep);
        background: var(--rose-deep);
        transform: translateY(-2px);
    }

    /* =====================================
       PAGINATION
    ===================================== */

    .catalog-pagination {
        display: flex;
        justify-content: center;
        margin-top: 42px;
    }

    .catalog-wrapper .pagination {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        margin: 0;
    }

    .catalog-wrapper .pagination .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 39px;
        min-height: 39px;
        border: 1px solid var(--border);
        border-radius: 10px !important;
        background: #fff;
        color: var(--rose-dark);
        font-size: 11px;
        box-shadow: none;
        transition: .2s ease;
    }

    .catalog-wrapper .pagination .page-item.active .page-link {
        border-color: var(--rose-dark);
        background: var(--rose-dark);
        color: #fff;
        box-shadow: 0 5px 12px rgba(150,105,110,.2);
    }

    .catalog-wrapper .pagination .page-link:hover {
        border-color: var(--rose);
        background: var(--rose-soft);
        color: var(--rose-deep);
    }

    .catalog-wrapper .pagination .page-item.disabled .page-link {
        background: #faf7f4;
        color: #c5b8b2;
    }

    /* =====================================
       BOTTOM BRAND NOTE
    ===================================== */

    .catalog-bottom-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding-top: 35px;
        margin-top: 50px;
        border-top: 1px solid var(--border);
        color: #a18d86;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .5px;
        text-align: center;
    }

    .catalog-bottom-note i {
        color: var(--rose);
    }

    /* =====================================
       ANIMATION
    ===================================== */

    @keyframes catalogFadeUp {
        from {
            opacity: 0;
            transform: translateY(17px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* =====================================
       RESPONSIVE
    ===================================== */

    @media (max-width: 1150px) {
        .catalog-hero {
            padding: 42px;
        }

        .catalog-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 800px) {
        .catalog-wrapper {
            padding: 32px 19px 65px;
        }

        .catalog-hero {
            grid-template-columns: 1fr .65fr;
            gap: 15px;
            padding: 38px 30px;
        }

        .catalog-hero h1 {
            font-size: 37px;
        }

        .hero-decoration {
            width: 170px;
            height: 170px;
        }

        .hero-decoration-inner {
            width: 140px;
            height: 140px;
        }

        .hero-decoration-inner i {
            font-size: 30px;
        }

        .hero-decoration-inner strong {
            font-size: 16px;
        }

        .hero-small-label {
            right: -5px;
        }

        .catalog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .catalog-image {
            height: 240px;
        }
    }

    @media (max-width: 560px) {
        .catalog-wrapper {
            padding: 23px 13px 48px;
        }

        .catalog-hero {
            grid-template-columns: 1fr;
            gap: 20px;
            padding: 35px 23px 25px;
            border-radius: 19px;
            margin-bottom: 25px;
        }

        .catalog-hero h1 {
            font-size: clamp(34px, 9vw, 43px);
        }

        .catalog-hero-description {
            font-size: 12px;
        }

        .catalog-hero-visual {
            min-height: 185px;
        }

        .hero-decoration {
            width: 160px;
            height: 160px;
        }

        .hero-decoration-inner {
            width: 132px;
            height: 132px;
        }

        .hero-small-label {
            right: 5px;
            bottom: 10px;
        }

        .catalog-filter {
            padding: 19px 16px;
            margin-bottom: 32px;
        }

        .filter-heading {
            margin-bottom: 19px;
        }

        .filter-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .filter-actions {
            grid-column: auto;
            width: 100%;
        }

        .filter-actions button,
        .filter-actions a {
            flex: 1;
        }

        .catalog-section-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 13px;
            margin-bottom: 19px;
        }

        .collection-title h2 {
            font-size: 21px;
        }

        .catalog-grid {
            gap: 12px;
        }

        .catalog-image {
            height: 190px;
        }

        .catalog-info {
            padding: 14px 13px;
        }

        .catalog-info h3 {
            font-size: 16px;
        }

        .catalog-info p {
            min-height: 58px;
            font-size: 10px;
        }

        .catalog-card-footer {
            padding: 11px 13px;
        }

        .catalog-card-footer span {
            font-size: 8px;
        }

        .catalog-category {
            top: 9px;
            left: 9px;
            padding: 7px 9px;
            font-size: 8px;
        }

        .catalog-empty {
            padding: 55px 18px;
        }

        .catalog-bottom-note {
            font-size: 9px;
            line-height: 1.8;
        }
    }

    @media (max-width: 370px) {
        .catalog-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .catalog-image {
            height: 260px;
        }

        .catalog-info {
            padding: 17px;
        }

        .catalog-info h3 {
            font-size: 19px;
        }

        .catalog-info p {
            min-height: 0;
            font-size: 11px;
        }

        .catalog-card-footer {
            padding: 13px 17px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .catalog-wrapper *,
        .catalog-wrapper *::before,
        .catalog-wrapper *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
            scroll-behavior: auto !important;
        }
    }
    
</style>
@endsection

@section('content')

<div class="catalog-wrapper">

    {{-- =====================================
         EDITORIAL HERO
    ===================================== --}}

    <header class="catalog-hero">

        <div class="catalog-hero-content">

            <span class="catalog-eyebrow">
                <i class="fa-solid fa-scissors"></i>
                Koleksi Inspirasi JAITIN
            </span>

            <h1>
                Temukan Gaya
                <span>Istimewa Milikmu.</span>
            </h1>

            <p class="catalog-hero-description">
                Setiap pakaian memiliki cerita. Temukan inspirasi
                desain yang mencerminkan kepribadianmu dan wujudkan
                menjadi jahitan yang istimewa bersama JAITIN.
            </p>

            <div class="catalog-hero-meta">

                <div class="catalog-total">
                    <i class="fa-solid fa-layer-group"></i>
                    {{ $totalModel }} Model Tersedia
                </div>

                <span class="catalog-hero-note">
                    Inspirasi untuk setiap momen.
                </span>

            </div>

        </div>

        <div class="catalog-hero-visual">

            <div class="hero-decoration">

                <div class="hero-decoration-inner">
                    <i class="fa-solid fa-shirt"></i>
                    <strong>JAITIN</strong>
                    <span>Made with care</span>
                </div>

            </div>

            <div class="hero-small-label">
                <i class="fa-solid fa-gem"></i>
                <span>Elegan & Personal</span>
            </div>

        </div>

    </header>


    {{-- =====================================
         FILTER
    ===================================== --}}

    <section class="catalog-filter">

        <div class="filter-heading">

            <div class="filter-heading-icon">
                <i class="fa-solid fa-sliders"></i>
            </div>

            <div>
                <h3>Temukan Model Pilihan</h3>
                <p>Atur pencarian untuk menemukan desain favoritmu.</p>
            </div>

        </div>

        <form action="{{ route('user.katalog') }}" method="GET">

            <div class="filter-grid">

                <div class="filter-group">

                    <label for="kategori">
                        Kategori Model
                    </label>

                    <select name="kategori" id="kategori">

                        <option value="">Semua Kategori</option>

                        @foreach($kategoriList as $key => $nama)
                            @if($kategoriTersedia->contains($key))
                                <option value="{{ $key }}"
                                    {{ request('kategori') == $key ? 'selected' : '' }}>
                                    {{ $nama }}
                                </option>
                            @endif
                        @endforeach

                    </select>

                </div>


                <div class="filter-group">

                    <label for="jenis">
                        Jenis Model
                    </label>

                    <select name="jenis" id="jenis">

                        <option value="">Semua Jenis</option>

                        @foreach($jenisModel as $jenis)
                            <option value="{{ $jenis }}"
                                {{ request('jenis') == $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach

                    </select>

                </div>


                <div class="filter-group">

                    <label for="search">
                        Cari Model
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        placeholder="Cari nama model..."
                        value="{{ request('search') }}"
                    >

                </div>


                <div class="filter-actions">

                    <button type="submit" class="btn-filter">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Cari
                    </button>

                    <a href="{{ route('user.katalog') }}" class="btn-reset">
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset
                    </a>

                </div>

            </div>

        </form>

    </section>


    {{-- =====================================
         KOLEKSI MODEL
    ===================================== --}}

    <section class="catalog-collection">

        <div class="catalog-section-heading">

            <div class="collection-title">

                <div class="collection-icon">
                    <i class="fa-solid fa-shirt"></i>
                </div>

                <div>
                    <small>Curated Collection</small>
                    <h2>Koleksi Model</h2>
                </div>

            </div>

            <div class="catalog-result-count">
                <i class="fa-solid fa-images"></i>
                Menampilkan {{ $referensiModels->count() }}
                dari {{ $referensiModels->total() }} model
            </div>

        </div>


        @if($referensiModels->count() > 0)

            <div class="catalog-grid">

                @foreach($referensiModels as $model)

                    <article class="catalog-card">

                        <div class="catalog-image">

                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::url($model->foto) }}"
                                alt="{{ $model->nama_model }}"
                                loading="lazy"
                                onerror="this.style.display='none'"
                            >

                            <span class="catalog-category">
                                <i class="fa-solid fa-tag"></i>
                                {{ $kategoriList[$model->kategori] ?? ucfirst($model->kategori) }}
                            </span>

                        </div>


                        <div class="catalog-info">

                            <div class="jenis">
                                {{ $model->jenis_model }}
                            </div>

                            <h3>
                                {{ $model->nama_model }}
                            </h3>

                            <p>
                                {{ $model->deskripsi ?: 'Belum ada deskripsi untuk model ini.' }}
                            </p>

                        </div>


                        <div class="catalog-card-footer">

                            <span>
                                <i class="fa-solid fa-sparkles"></i>
                                Inspirasi JAITIN
                            </span>

                            <i class="fa-regular fa-heart"></i>

                        </div>

                    </article>

                @endforeach

            </div>


            {{-- PAGINATION --}}
            <div class="catalog-pagination">
                {{ $referensiModels->links() }}
            </div>


        @else

            {{-- EMPTY STATE --}}
            <div class="catalog-empty">

                <div class="empty-icon">
                    <i class="fa-solid fa-shirt"></i>
                </div>

                <h3>Belum Ada Model yang Cocok</h3>

                <p>
                    Kami belum menemukan model yang sesuai dengan
                    kategori atau kata kunci pencarianmu. Coba ubah
                    filter pencarian untuk menemukan inspirasi lainnya.
                </p>

                <a href="{{ route('user.katalog') }}" class="empty-reset">
                    <i class="fa-solid fa-rotate-left"></i>
                    Tampilkan Semua Model
                </a>

            </div>

        @endif

    </section>


    {{-- BRAND NOTE --}}
    <div class="catalog-bottom-note">
        <i class="fa-solid fa-heart"></i>
        Temukan inspirasi, pilih gayamu, dan wujudkan bersama JAITIN.
        <i class="fa-solid fa-heart"></i>
    </div>

</div>


{{-- =====================================
     FILTER JENIS BERDASARKAN KATEGORI
===================================== --}}

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const kategori = document.getElementById('kategori');
        const jenis = document.getElementById('jenis');

        if (kategori && jenis) {

            kategori.addEventListener('change', function () {

                jenis.value = '';

                this.form.submit();

            });

        }

    });
</script>

@endsection
