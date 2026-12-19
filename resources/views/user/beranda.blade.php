
@extends('layouts.user')

@section('title', 'Beranda - JAITIN')
@section('meta-description', 'JAITIN - Temukan inspirasi model pakaian dan pesan layanan jahit sesuai keinginanmu dengan mudah dan praktis.')

@section('styles')
<style>
    .home-page {
        --home-rose: #b8898d;
        --home-rose-dark: #96696e;
        --home-rose-deep: #80575d;
        --home-rose-light: #f7e9e7;
        --home-cream: #fffaf7;
        --home-brown: #493936;
        --home-muted: #927f7b;
        --home-border: #eee1da;

        width: 100%;
        overflow: hidden;
        color: var(--home-brown);
    }

    .home-page *,
    .home-page *::before,
    .home-page *::after {
        box-sizing: border-box;
    }

    .home-page a {
        text-decoration: none;
    }

    /* =================================
       HERO SECTION
    ================================= */

    .home-hero {
        position: relative;
        display: grid;
        grid-template-columns: 1.05fr .95fr;
        align-items: center;
        gap: 55px;

        min-height: 570px;
        padding: 75px max(7%, calc((100% - 1300px) / 2));

        overflow: hidden;
        isolation: isolate;

        background:
            radial-gradient(circle at 85% 15%, rgba(255,255,255,.75), transparent 28%),
            linear-gradient(120deg, #fcf3ef 0%, #f4e5e1 53%, #f9eee8 100%);
    }

    .home-hero::before {
        position: absolute;
        z-index: -1;
        top: -190px;
        right: -95px;

        width: 460px;
        height: 460px;

        border: 1px solid rgba(150,103,109,.13);
        border-radius: 50%;
        content: "";
    }

    .home-hero::after {
        position: absolute;
        z-index: -1;
        bottom: -220px;
        left: 30%;

        width: 380px;
        height: 380px;

        border: 1px solid rgba(150,103,109,.1);
        border-radius: 50%;
        content: "";
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 590px;
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 9px;

        padding: 10px 16px;
        margin-bottom: 25px;

        border: 1px solid #e8d2ce;
        border-radius: 30px;

        background: rgba(255,255,255,.76);
        color: var(--home-rose-dark);

        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
    }

    .hero-label i {
        color: #bd8c83;
        font-size: 13px;
    }

    .hero-title {
        margin: 0 0 20px;

        color: var(--home-brown);
        font-family: 'Playfair Display', serif;

        font-size: clamp(39px, 4.5vw, 62px);
        font-weight: 700;
        line-height: 1.17;
        letter-spacing: -1.2px;
    }

    .hero-title span {
        color: var(--home-rose-dark);
        font-style: italic;
    }

    .hero-description {
        max-width: 480px;
        margin-bottom: 30px;

        color: #806c67;
        font-size: 14px;
        line-height: 1.95;
    }

    .hero-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .hero-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;

        min-height: 49px;
        padding: 13px 21px;

        border: 1px solid transparent;
        border-radius: 12px;

        font-size: 12px;
        font-weight: 800;

        transition: .25s ease;
    }

    
.hero-btn-primary {
    color: #ffffff !important;
    background: #96696e !important;
    border: 1px solid #96696e !important;
    box-shadow: 0 6px 16px rgba(150, 105, 110, 0.20);
}

.hero-btn-primary:hover {
    color: #ffffff !important;
    background: #80575d !important;
    border-color: #80575d !important;
    box-shadow: 0 9px 22px rgba(128, 87, 93, 0.25);
    transform: translateY(-3px);
}

.hero-btn-primary:focus-visible {
    outline: 3px solid rgba(184, 137, 141, 0.35);
    outline-offset: 4px;
}


    .hero-btn-secondary {
        color: var(--home-rose-dark);
        background: rgba(255,255,255,.78);
        border-color: #e5d2cc;
    }

    .hero-btn-secondary:hover {
        color: var(--home-rose-deep);
        background: #fff;
        border-color: var(--home-rose);
        transform: translateY(-2px);
    }

    /* HERO VISUAL */

    .hero-visual {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;

        min-height: 400px;
    }

    .hero-image-frame {
        position: relative;
        width: 100%;
        max-width: 435px;
        height: 390px;

        padding: 10px;

        border: 1px solid rgba(255,255,255,.9);
        border-radius: 48% 48% 25px 25px;

        background: rgba(255,255,255,.52);
        box-shadow: 0 22px 50px rgba(120,90,80,.14);

        transform: rotate(2deg);
    }

    .hero-image-frame img {
        width: 100%;
        height: 100%;
        border-radius: 48% 48% 19px 19px;
        object-fit: cover;
        object-position: center;
    }

    .hero-image-overlay {
        position: absolute;
        inset: 10px;

        border-radius: 48% 48% 19px 19px;
        background: linear-gradient(180deg, transparent 60%, rgba(54,35,34,.13));
        pointer-events: none;
    }

    .hero-floating-card {
        position: absolute;
        right: -5px;
        bottom: 24px;

        display: flex;
        align-items: center;
        gap: 12px;

        max-width: 245px;
        padding: 15px 18px;

        border: 1px solid var(--home-border);
        border-radius: 15px;

        background: #fff;
        box-shadow: 0 13px 30px rgba(73,57,54,.12);

        transform: rotate(-2deg);
    }

    .floating-icon {
        display: flex;
        align-items: center;
        justify-content: center;

        width: 44px;
        height: 44px;
        flex-shrink: 0;

        border-radius: 13px;
        background: #f8e9ed;
        color: #b56c83;
        font-size: 18px;
    }

    .hero-floating-card strong {
        display: block;
        color: var(--home-brown);
        font-size: 12px;
    }

    .hero-floating-card span {
        display: block;
        margin-top: 3px;
        color: var(--home-muted);
        font-size: 10px;
    }

    /* =================================
       BENEFITS
    ================================= */

    .home-benefits {
        position: relative;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;

        padding: 30px 7%;

        border-bottom: 1px solid var(--home-border);
        background: #fff;
    }

    .benefit-item {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;

        padding: 10px;
    }

    .benefit-icon {
        display: flex;
        align-items: center;
        justify-content: center;

        width: 48px;
        height: 48px;
        flex-shrink: 0;

        border-radius: 14px;
        font-size: 19px;
    }

    .benefit-icon.blue {
        color: #527bb4;
        background: #edf3fc;
    }

    .benefit-icon.purple {
        color: #9270b6;
        background: #f2edf8;
    }

    .benefit-icon.green {
        color: #4d9368;
        background: #eaf5ee;
    }

    .benefit-item h3 {
        margin: 0 0 4px;
        color: var(--home-brown);
        font-size: 13px;
        font-weight: 800;
    }

    .benefit-item p {
        margin: 0;
        color: var(--home-muted);
        font-size: 11px;
    }

    /* =================================
       GENERAL SECTION
    ================================= */

    .home-section {
        padding: 82px 7%;
    }

    .section-heading {
        max-width: 650px;
        margin: 0 auto 42px;
        text-align: center;
    }

    .section-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;

        margin-bottom: 12px;

        color: var(--home-rose-dark);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .section-eyebrow::before,
    .section-eyebrow::after {
        width: 22px;
        height: 1px;
        background: #c99b9a;
        content: "";
    }

    .section-heading h2 {
        margin: 0 0 13px;

        color: var(--home-brown);
        font-family: 'Playfair Display', serif;

        font-size: clamp(28px, 3vw, 38px);
        line-height: 1.3;
    }

    .section-heading p {
        max-width: 560px;
        margin: 0 auto;

        color: var(--home-muted);
        font-size: 13px;
        line-height: 1.9;
    }

    /* =================================
       CATEGORY CARDS
    ================================= */

    .category-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;

        max-width: 1120px;
        margin: 0 auto;
    }

    .category-card {
        position: relative;
        overflow: hidden;

        border: 1px solid var(--home-border);
        border-radius: 19px;

        background: #fff;
        box-shadow: 0 5px 20px rgba(120,90,80,.04);

        transition: transform .3s ease, box-shadow .3s ease;
    }

    .category-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 16px 35px rgba(120,90,80,.11);
    }

    .category-image {
        position: relative;
        height: 245px;
        overflow: hidden;
        background: #f4e5e1;
    }

    .category-image::after {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 65%, rgba(50,35,32,.12));
        content: "";
        pointer-events: none;
    }

    .category-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .category-card:hover .category-image img {
        transform: scale(1.07);
    }

    .category-body {
        padding: 22px;
    }

    .category-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;

        padding: 6px 10px;
        margin-bottom: 11px;

        border-radius: 20px;
        background: #f8eded;
        color: var(--home-rose-dark);

        font-size: 9px;
        font-weight: 800;
        letter-spacing: .6px;
        text-transform: uppercase;
    }

    .category-body h3 {
        margin: 0 0 9px;

        color: var(--home-brown);
        font-family: 'Playfair Display', serif;
        font-size: 21px;
    }

    .category-body p {
        min-height: 65px;
        margin: 0 0 18px;

        color: var(--home-muted);
        font-size: 12px;
        line-height: 1.85;
    }

    .category-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;

        color: var(--home-rose-dark);
        font-size: 12px;
        font-weight: 800;

        transition: gap .2s ease, color .2s ease;
    }

    .category-link:hover {
        gap: 14px;
        color: var(--home-rose-deep);
    }

    /* =================================
       STEPS
    ================================= */

    .steps-section {
        position: relative;
        overflow: hidden;
        background: linear-gradient(130deg, #f8eeea, #f3e5e1);
    }

    .steps-section::before {
        position: absolute;
        top: -130px;
        right: -80px;
        width: 300px;
        height: 300px;
        border: 1px solid rgba(150,103,109,.12);
        border-radius: 50%;
        content: "";
    }

    .steps-grid {
        position: relative;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 23px;

        max-width: 1120px;
        margin: 0 auto;
    }

    .step-card {
        position: relative;
        padding: 28px 25px;

        border: 1px solid #ead8d1;
        border-radius: 17px;

        background: rgba(255,255,255,.8);
        box-shadow: 0 5px 17px rgba(120,90,80,.035);

        transition: transform .25s ease, box-shadow .25s ease;
    }

    .step-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 13px 25px rgba(120,90,80,.08);
    }

    .step-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 21px;
    }

    .step-number {
        display: flex;
        align-items: center;
        justify-content: center;

        width: 48px;
        height: 48px;

        border-radius: 15px;
        background: linear-gradient(135deg, var(--home-rose), var(--home-rose-dark));
        color: #fff;

        font-family: 'Playfair Display', serif;
        font-size: 20px;
        font-weight: 800;
    }

    .step-icon {
        display: flex;
        align-items: center;
        justify-content: center;

        width: 42px;
        height: 42px;

        border-radius: 13px;
        font-size: 18px;
    }

    .step-icon.blue {
        color: #527bb4;
        background: #edf3fc;
    }

    .step-icon.orange {
        color: #bc8748;
        background: #fbf2e7;
    }

    .step-icon.green {
        color: #4d9368;
        background: #eaf5ee;
    }

    .step-card h3 {
        margin: 0 0 9px;
        color: var(--home-brown);
        font-size: 15px;
        font-weight: 800;
    }

    .step-card p {
        margin: 0;
        color: var(--home-muted);
        font-size: 12px;
        line-height: 1.9;
    }

    /* =================================
       CTA
    ================================= */

    .home-cta {
        padding: 75px 7%;
        background: #fff;
    }

    .cta-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;

        max-width: 1120px;
        padding: 43px 45px;
        margin: 0 auto;

        overflow: hidden;

        border: 1px solid #ead7d2;
        border-radius: 22px;

        background:
            radial-gradient(circle at 90% 15%, rgba(255,255,255,.75), transparent 30%),
            linear-gradient(115deg, #f4e2df, #fbf1ed);
    }

    .cta-content {
        position: relative;
        z-index: 1;
    }

    .cta-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        margin-bottom: 12px;

        color: var(--home-rose-dark);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .cta-inner h2 {
        margin: 0 0 10px;

        color: var(--home-brown);
        font-family: 'Playfair Display', serif;
        font-size: clamp(24px, 3vw, 35px);
        line-height: 1.3;
    }

    .cta-inner p {
        max-width: 570px;
        margin: 0;

        color: #806c67;
        font-size: 12px;
        line-height: 1.9;
    }

    .cta-inner .hero-btn {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
    }

    /* =================================
       RESPONSIVE
    ================================= */

    @media (max-width: 1050px) {
        .home-hero {
            gap: 30px;
            padding-right: 5%;
            padding-left: 5%;
        }

        .hero-image-frame {
            height: 340px;
        }

        .hero-visual {
            min-height: 355px;
        }

        .category-image {
            height: 210px;
        }

        .category-body {
            padding: 19px;
        }
    }

    @media (max-width: 800px) {
        .home-hero {
            min-height: 0;
            grid-template-columns: 1fr 0.85fr;
            gap: 20px;
            padding-top: 55px;
            padding-bottom: 55px;
        }

        .hero-title {
            font-size: clamp(34px, 5vw, 45px);
        }

        .hero-description {
            font-size: 12px;
        }

        .hero-image-frame {
            height: 300px;
        }

        .hero-visual {
            min-height: 320px;
        }

        .hero-floating-card {
            right: -5px;
            bottom: 10px;
            padding: 11px;
        }

        .benefit-item {
            justify-content: flex-start;
        }

        .home-section {
            padding: 65px 5%;
        }

        .category-grid,
        .steps-grid {
            gap: 16px;
        }

        .category-image {
            height: 175px;
        }

        .category-body {
            padding: 15px;
        }

        .category-body h3 {
            font-size: 18px;
        }

        .category-body p {
            min-height: 85px;
            font-size: 11px;
        }

        .step-card {
            padding: 21px 18px;
        }

        .home-cta {
            padding: 60px 5%;
        }

        .cta-inner {
            padding: 33px 28px;
        }
    }

    @media (max-width: 650px) {
        .home-hero {
            grid-template-columns: 1fr;
            gap: 32px;
            padding: 48px 6% 40px;
        }

        .hero-content {
            max-width: 100%;
        }

        .hero-title {
            font-size: clamp(38px, 9vw, 48px);
        }

        .hero-description {
            max-width: 100%;
            font-size: 13px;
        }

        .hero-visual {
            min-height: 305px;
            padding: 0 10px;
        }

        .hero-image-frame {
            max-width: 350px;
            height: 295px;
        }

        .hero-floating-card {
            right: 0;
            bottom: 8px;
        }

        .home-benefits {
            grid-template-columns: 1fr;
            gap: 5px;
            padding: 22px 7%;
        }

        .benefit-item {
            justify-content: flex-start;
            padding: 9px 0;
        }

        .home-section {
            padding: 53px 6%;
        }

        .section-heading {
            margin-bottom: 29px;
        }

        .category-grid,
        .steps-grid {
            grid-template-columns: 1fr;
            max-width: 430px;
            gap: 19px;
        }

        .category-image {
            height: 245px;
        }

        .category-body {
            padding: 21px;
        }

        .category-body p {
            min-height: 0;
            font-size: 12px;
        }

        .step-card {
            padding: 25px;
        }

        .home-cta {
            padding: 45px 6%;
        }

        .cta-inner {
            align-items: flex-start;
            flex-direction: column;
            padding: 30px 23px;
        }
    }

    @media (max-width: 380px) {
        .hero-title {
            font-size: 35px;
        }

        .hero-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .hero-btn {
            width: 100%;
        }

        .hero-image-frame {
            height: 260px;
        }

        .hero-visual {
            min-height: 275px;
        }

        .hero-floating-card {
            right: -3px;
            padding: 10px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .home-page *,
        .home-page *::before,
        .home-page *::after {
            transition-duration: .01ms !important;
        }
    }
</style>
@endsection

@section('content')

@php
    $user = Auth::user();

    $homeDashboardUrl = $user
        ? match($user->role ?? '') {
            'admin' => route('admin.dashboard'),
            'karyawan' => route('karyawan.dashboard'),
            'pelanggan' => route('pelanggan.dashboard'),
            default => url('/')
        }
        : route('login');
@endphp

<div class="home-page">

    {{-- =================================
         HERO
    ================================= --}}
    <section class="home-hero">

        <div class="hero-content">

            <div class="hero-label">
                <i class="fa-solid fa-scissors"></i>
                JAHITAN SESUAI KEINGINANMU
            </div>

            <h1 class="hero-title">
                Wujudkan Gaya
                <span>Istimewa</span>
                Bersamamu
            </h1>

            <p class="hero-description">
                Temukan inspirasi model pakaian dan pesan jahitan sesuai
                keinginanmu. JAITIN membantu proses pemesanan jahitan
                menjadi lebih mudah, praktis, dan terorganisir.
                Pilih model favoritmu dan wujudkan pakaian impianmu.
            </p>

            <div class="hero-actions">

                <a href="{{ url('/katalog-model') }}"
                   class="hero-btn hero-btn-primary">

                    <i class="fa-solid fa-shirt"></i>
                    Jelajahi Model

                </a>

                <a href="{{ $homeDashboardUrl }}"
                   class="hero-btn hero-btn-secondary">

                    @auth
                        Buka Dashboard
                    @else
                        Mulai Pesan
                    @endauth

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </div>

        <div class="hero-visual">

            <div class="hero-image-frame">

                <img
                    src="https://i.pinimg.com/originals/98/01/ed/9801ed15a000d92037906b38653818c9.jpg"
                    alt="Inspirasi busana dan jahitan JAITIN"
                    fetchpriority="high"
                >

                <div class="hero-image-overlay"></div>

            </div>

            <div class="hero-floating-card">

                <div class="floating-icon">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div>
                    <strong>Gaya Pilihanmu</strong>
                    <span>Jahitan sesuai kebutuhan</span>
                </div>

            </div>

        </div>

    </section>


    {{-- =================================
         KEUNGGULAN
    ================================= --}}
    <section class="home-benefits" aria-label="Keunggulan JAITIN">

        <div class="benefit-item">

            <div class="benefit-icon blue">
                <i class="fa-solid fa-laptop"></i>
            </div>

            <div>
                <h3>Pemesanan Praktis</h3>
                <p>Informasi pesanan lebih terorganisir.</p>
            </div>

        </div>

        <div class="benefit-item">

            <div class="benefit-icon purple">
                <i class="fa-solid fa-shirt"></i>
            </div>

            <div>
                <h3>Inspirasi Beragam</h3>
                <p>Jelajahi referensi model pakaian.</p>
            </div>

        </div>

        <div class="benefit-item">

            <div class="benefit-icon green">
                <i class="fa-solid fa-ruler-combined"></i>
            </div>

            <div>
                <h3>Sesuai Kebutuhan</h3>
                <p>Pesanan jahitan sesuai pilihanmu.</p>
            </div>

        </div>

    </section>


    {{-- =================================
         KATEGORI MODEL
    ================================= --}}
    <section class="home-section" id="kategori">

        <div class="section-heading">

            <span class="section-eyebrow">
                Inspirasi Jahitan
            </span>

            <h2>Temukan Model Favoritmu</h2>

            <p>
                Mulai dari busana untuk acara istimewa hingga kebutuhan
                sehari-hari, temukan inspirasi yang sesuai dengan gayamu.
            </p>

        </div>

        <div class="category-grid">

            {{-- KEBAYA --}}
            <article class="category-card">

                <div class="category-image">
                    <img
                        src="https://cdn-jjmn.jawapos.com/images/19/2025/07/30/kebaya-227429091.jpg"
                        alt="Inspirasi model kebaya"
                        loading="lazy"
                    >
                </div>

                <div class="category-body">

                    <span class="category-tag">
                        <i class="fa-solid fa-gem"></i>
                        Busana Formal
                    </span>

                    <h3>Kebaya</h3>

                    <p>
                        Referensi busana anggun untuk acara formal,
                        perayaan, dan momen istimewa.
                    </p>

                    <a href="{{ url('/katalog-model?kategori=kebaya') }}"
                       class="category-link">

                        Lihat Model
                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

            </article>


            {{-- DRESS --}}
            <article class="category-card">

                <div class="category-image">
                    <img
                        src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=800&q=80"
                        alt="Inspirasi model dress"
                        loading="lazy"
                    >
                </div>

                <div class="category-body">

                    <span class="category-tag">
                        <i class="fa-solid fa-star"></i>
                        Fashion
                    </span>

                    <h3>Dress</h3>

                    <p>
                        Pilihan model dress dengan beragam inspirasi
                        untuk berbagai kesempatan.
                    </p>

                    <a href="{{ url('/katalog-model?kategori=dress') }}"
                       class="category-link">

                        Lihat Model
                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

            </article>


            {{-- PERBAIKAN --}}
            <article class="category-card">

                <div class="category-image">
                    <img
                        src="https://www.berita2bahasa.com/images/articles/2022822_agustus_jahit_wanita_b.jpg"
                        alt="Layanan perbaikan dan penyesuaian pakaian"
                        loading="lazy"
                    >
                </div>

                <div class="category-body">

                    <span class="category-tag">
                        <i class="fa-solid fa-scissors"></i>
                        Layanan Jahit
                    </span>

                    <h3>Perbaikan Pakaian</h3>

                    <p>
                        Solusi untuk menyesuaikan ukuran atau memperbaiki
                        pakaian agar nyaman digunakan kembali.
                    </p>

                    <a href="{{ url('/layanan-jahit') }}"
                       class="category-link">

                        Lihat Layanan
                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

            </article>

        </div>

    </section>


    {{-- =================================
         CARA PEMESANAN
    ================================= --}}
    <section class="home-section steps-section" id="cara-pemesanan">

        <div class="section-heading">

            <span class="section-eyebrow">
                Mudah dan Praktis
            </span>

            <h2>Bagaimana Cara Memesan?</h2>

            <p>
                Ikuti langkah sederhana berikut untuk memulai pemesanan
                jahitan melalui JAITIN.
            </p>

        </div>

        <div class="steps-grid">

            {{-- LANGKAH 1 --}}
            <article class="step-card">

                <div class="step-top">

                    <div class="step-number">01</div>

                    <div class="step-icon blue">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>

                </div>

                <h3>Pilih Model</h3>

                <p>
                    Jelajahi katalog dan temukan model pakaian atau
                    layanan jahit yang sesuai dengan kebutuhanmu.
                </p>

            </article>


            {{-- LANGKAH 2 --}}
            <article class="step-card">

                <div class="step-top">

                    <div class="step-number">02</div>

                    <div class="step-icon orange">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>

                </div>

                <h3>Masuk dan Isi Pesanan</h3>

                <p>
                    Buat akun atau masuk, kemudian lengkapi detail
                    pesanan dan informasi ukuran yang diperlukan.
                </p>

            </article>


            {{-- LANGKAH 3 --}}
            <article class="step-card">

                <div class="step-top">

                    <div class="step-number">03</div>

                    <div class="step-icon green">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                </div>

                <h3>Konfirmasi Pesanan</h3>

                <p>
                    Tinjau detail pesanan dan ikuti proses konfirmasi
                    untuk mengetahui tahap pengerjaan jahitanmu.
                </p>

            </article>

        </div>

    </section>


    {{-- =================================
         CALL TO ACTION
    ================================= --}}
    <section class="home-cta">

        <div class="cta-inner">

            <div class="cta-content">

                <span class="cta-label">
                    <i class="fa-solid fa-heart"></i>
                    Saatnya Tampil Istimewa
                </span>

                <h2>Siap Membuat Jahitan Impianmu?</h2>

                <p>
                    Mulai dengan melihat katalog model atau buat akun
                    JAITIN agar kamu dapat melanjutkan proses pemesanan
                    dan memantau perkembangan pesananmu.
                </p>

            </div>

            @guest
                <a href="{{ route('register') }}"
                   class="hero-btn hero-btn-primary">

                    <i class="fa-solid fa-user-plus"></i>
                    Daftar Sekarang

                </a>
            @else
                <a href="{{ $homeDashboardUrl }}"
                   class="hero-btn hero-btn-primary">

                    <i class="fa-solid fa-arrow-right"></i>
                    Buka Dashboard

                </a>
            @endguest

        </div>

    </section>

</div>

@endsection
