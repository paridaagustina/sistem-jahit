
@extends('layouts.user')

@section('title', 'Tentang Kami - JAITIN')

@section('styles')
<style>
    .about-page {
        --rose: #b8898d;
        --rose-dark: #96696e;
        --rose-deep: #79555a;
        --rose-soft: #f5e8e5;
        --cream: #faf7f3;
        --ivory: #fffdfb;
        --text: #493936;
        --muted: #927f7b;
        --border: #eee3dd;
        color: var(--text);
        overflow: hidden;
        background: var(--ivory);
    }

    .about-page * {
        box-sizing: border-box;
    }

    .about-container {
        width: min(1160px, calc(100% - 48px));
        margin: 0 auto;
    }

    /* =========================
       HERO
    ========================= */

    .about-hero {
        position: relative;
        padding: 86px 0 95px;
        background:
            radial-gradient(circle at 5% 15%, rgba(255,255,255,.85), transparent 27%),
            radial-gradient(circle at 95% 90%, rgba(209,159,148,.14), transparent 30%),
            linear-gradient(120deg, #f5e7e2 0%, #faf6f2 58%, #fffdfb 100%);
    }

    .about-hero::before {
        content: "";
        position: absolute;
        width: 340px;
        height: 340px;
        border: 1px solid rgba(152,103,109,.10);
        border-radius: 50%;
        top: -190px;
        right: -80px;
        pointer-events: none;
    }

    .about-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(152,103,109,.10);
        border-radius: 50%;
        bottom: -130px;
        left: -90px;
        pointer-events: none;
    }

    .about-hero-grid {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 1.04fr .96fr;
        align-items: center;
        gap: 75px;
    }

    .about-label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 17px;
        border: 1px solid rgba(152,103,109,.12);
        border-radius: 50px;
        background: rgba(255,253,251,.85);
        color: var(--rose-dark);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        margin-bottom: 25px;
    }

    .about-label i {
        font-size: 13px;
    }

    .about-hero h1 {
        max-width: 600px;
        font-family: 'Playfair Display', serif;
        font-size: clamp(39px, 5.4vw, 65px);
        line-height: 1.13;
        letter-spacing: -1.5px;
        font-weight: 700;
        margin: 0 0 25px;
        color: #493936;
    }

    .about-hero h1 span {
        color: var(--rose-dark);
        font-style: italic;
    }

    .about-hero-content > p {
        max-width: 570px;
        color: var(--muted);
        font-size: 14px;
        line-height: 2;
        margin: 0 0 15px;
    }

    .about-hero-bottom {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-top: 31px;
    }

    .about-hero-bottom-line {
        width: 43px;
        height: 2px;
        background: var(--rose);
    }

    .about-hero-bottom span {
        color: var(--rose-dark);
        font-family: 'Playfair Display', serif;
        font-size: 14px;
        font-style: italic;
    }

    .about-hero-image {
        position: relative;
        min-width: 0;
        padding: 0 12px 22px 0;
    }

    .about-hero-image::before {
        content: "";
        position: absolute;
        inset: 24px -10px -2px 35px;
        border: 1px solid rgba(152,103,109,.35);
        border-radius: 170px 170px 25px 25px;
        z-index: 0;
    }

    .about-hero-image img {
        position: relative;
        z-index: 1;
        display: block;
        width: 100%;
        height: 455px;
        object-fit: cover;
        object-position: center;
        border-radius: 170px 170px 24px 24px;
        box-shadow: 0 25px 55px rgba(73,57,54,.13);
    }

    .about-image-badge {
        position: absolute;
        z-index: 2;
        bottom: 43px;
        left: -38px;
        display: flex;
        align-items: center;
        gap: 13px;
        max-width: calc(100% - 10px);
        padding: 17px 21px;
        border: 1px solid rgba(238,225,218,.8);
        border-radius: 16px;
        background: var(--ivory);
        box-shadow: 0 12px 35px rgba(73,57,54,.12);
    }

    .about-image-badge i {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        border-radius: 13px;
        background: var(--rose-soft);
        color: var(--rose-dark);
        font-size: 19px;
    }

    .about-image-badge strong {
        display: block;
        color: var(--text);
        font-size: 12px;
        margin-bottom: 5px;
    }

    .about-image-badge small {
        color: var(--muted);
        font-size: 10px;
    }

    .about-image-caption {
        position: absolute;
        z-index: 2;
        right: 0;
        top: 45px;
        writing-mode: vertical-rl;
        color: rgba(255,253,251,.95);
        font-family: 'Playfair Display', serif;
        font-size: 12px;
        letter-spacing: 3px;
        text-transform: uppercase;
        text-shadow: 0 2px 8px rgba(0,0,0,.3);
    }

    /* =========================
       SECTION GLOBAL
    ========================= */

    .about-section {
        padding: 92px 0;
    }

    .about-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: var(--rose-dark);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2.2px;
        margin-bottom: 15px;
    }

    .about-eyebrow::before {
        content: "";
        display: inline-block;
        width: 25px;
        height: 1px;
        background: var(--rose);
    }

    .about-heading {
        text-align: center;
        max-width: 720px;
        margin: 0 auto 52px;
    }

    .about-heading .about-eyebrow {
        justify-content: center;
    }

    .about-heading h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(30px, 4vw, 43px);
        line-height: 1.25;
        letter-spacing: -.6px;
        margin: 0 0 16px;
        color: var(--text);
    }

    .about-heading p {
        max-width: 650px;
        margin: auto;
        color: var(--muted);
        font-size: 13px;
        line-height: 2;
    }

    /* =========================
       STORY
    ========================= */

    .story-grid {
        display: grid;
        grid-template-columns: .92fr 1.08fr;
        align-items: center;
        gap: 75px;
    }

    .story-image {
        position: relative;
        padding: 0 0 20px 20px;
    }

    .story-image::before {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 78%;
        height: 78%;
        border-radius: 22px;
        background: var(--rose-soft);
    }

    .story-image img {
        position: relative;
        z-index: 1;
        display: block;
        width: 100%;
        height: 430px;
        object-fit: cover;
        border-radius: 20px;
        box-shadow: 0 18px 40px rgba(73,57,54,.10);
    }

    .story-content h3 {
        max-width: 550px;
        font-family: 'Playfair Display', serif;
        font-size: clamp(27px, 3.2vw, 37px);
        line-height: 1.35;
        margin: 0 0 22px;
        color: var(--text);
    }

    .story-content > p {
        color: var(--muted);
        font-size: 13px;
        line-height: 2;
        margin: 0 0 15px;
    }

    .story-highlight {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-top: 26px;
        padding: 21px;
        border-left: 3px solid var(--rose);
        border-radius: 0 14px 14px 0;
        background: var(--cream);
    }

    .story-highlight i {
        flex-shrink: 0;
        color: var(--rose-dark);
        font-size: 20px;
        margin-top: 3px;
    }

    .story-highlight p {
        color: var(--text);
        font-family: 'Playfair Display', serif;
        font-size: 14px;
        font-style: italic;
        line-height: 1.8;
        margin: 0;
    }

    /* =========================
       VALUES
    ========================= */

    .values-section {
        position: relative;
        background:
            radial-gradient(circle at 100% 0%, rgba(209,159,148,.10), transparent 25%),
            var(--cream);
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 23px;
    }

    .value-card {
        position: relative;
        padding: 34px 29px 32px;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: var(--ivory);
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
        overflow: hidden;
    }

    .value-card::after {
        content: "";
        position: absolute;
        width: 110px;
        height: 110px;
        right: -50px;
        bottom: -55px;
        border: 1px solid rgba(184,137,141,.17);
        border-radius: 50%;
        transition: transform .3s ease;
    }

    .value-card:hover {
        transform: translateY(-7px);
        border-color: rgba(184,137,141,.45);
        box-shadow: 0 20px 42px rgba(73,57,54,.08);
    }

    .value-card:hover::after {
        transform: scale(1.35);
    }

    .value-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 57px;
        height: 57px;
        margin-bottom: 25px;
        border-radius: 17px;
        background: var(--rose-soft);
        color: var(--rose-dark);
        font-size: 22px;
    }

    .value-card:nth-child(2) .value-icon {
        background: #edf0e8;
        color: #78836b;
    }

    .value-card:nth-child(3) .value-icon {
        background: #f5eee0;
        color: #aa8753;
    }

    .value-card h3 {
        font-size: 16px;
        line-height: 1.5;
        margin: 0 0 12px;
        color: var(--text);
    }

    .value-card p {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.95;
        margin: 0;
    }

    .value-index {
        position: absolute;
        top: 30px;
        right: 27px;
        color: #d9c9c3;
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        font-style: italic;
    }

    /* =========================
       COMMITMENT
    ========================= */

    .about-commitment {
        display: grid;
        grid-template-columns: 1fr .95fr;
        align-items: center;
        gap: 75px;
    }

    .commitment-content h2 {
        max-width: 550px;
        font-family: 'Playfair Display', serif;
        font-size: clamp(29px, 4vw, 42px);
        line-height: 1.3;
        margin: 0 0 20px;
        color: var(--text);
    }

    .commitment-content > p {
        color: var(--muted);
        font-size: 13px;
        line-height: 2;
        margin: 0 0 28px;
    }

    .commitment-list {
        display: grid;
        gap: 20px;
    }

    .commitment-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }

    .commitment-item > i {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 11px;
        background: #edf3e9;
        color: #718565;
        font-size: 14px;
    }

    .commitment-item strong {
        display: block;
        color: var(--text);
        font-size: 13px;
        margin: 1px 0 6px;
    }

    .commitment-item span {
        display: block;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.85;
    }

    .commitment-image {
        position: relative;
    }

    .commitment-image::before {
        content: "";
        position: absolute;
        z-index: 0;
        top: -14px;
        right: -14px;
        width: 65%;
        height: 65%;
        border: 1px solid rgba(184,137,141,.45);
        border-radius: 22px;
    }

    .commitment-image img {
        position: relative;
        z-index: 1;
        display: block;
        width: 100%;
        height: 455px;
        object-fit: cover;
        border-radius: 22px;
        box-shadow: 0 18px 45px rgba(73,57,54,.10);
    }

    .commitment-image-caption {
        position: absolute;
        z-index: 2;
        bottom: 22px;
        left: -20px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 18px;
        border-radius: 12px;
        background: var(--ivory);
        color: var(--rose-dark);
        box-shadow: 0 8px 25px rgba(73,57,54,.10);
        font-size: 11px;
        font-weight: 700;
    }

    /* =========================
       CTA
    ========================= */

    .about-cta {
        padding: 0 24px 88px;
    }

    .about-cta-inner {
        position: relative;
        isolation: isolate;
        width: min(1160px, 100%);
        margin: auto;
        padding: 65px 30px;
        border-radius: 28px;
        overflow: hidden;
        background: linear-gradient(115deg, #79555a 0%, #98676d 48%, #bd8b85 100%);
        color: var(--ivory);
        text-align: center;
        box-shadow: 0 20px 45px rgba(121,85,90,.17);
    }

    .about-cta-inner::before,
    .about-cta-inner::after {
        content: "";
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        pointer-events: none;
    }

    .about-cta-inner::before {
        width: 340px;
        height: 340px;
        top: -210px;
        left: -90px;
    }

    .about-cta-inner::after {
        width: 280px;
        height: 280px;
        right: -80px;
        bottom: -190px;
    }

    .about-cta-label {
        display: inline-block;
        margin-bottom: 15px;
        color: #f9dfd9;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .about-cta-inner h2 {
        max-width: 700px;
        margin: 0 auto 15px;
        color: var(--ivory);
        font-family: 'Playfair Display', serif;
        font-size: clamp(29px, 4.5vw, 43px);
        line-height: 1.25;
    }

    .about-cta-inner > p {
        max-width: 610px;
        margin: 0 auto 30px;
        color: #fff0ed;
        font-size: 13px;
        line-height: 1.9;
    }

    .about-actions {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 13px;
    }

    .about-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 47px;
        padding: 13px 23px;
        border: 1px solid transparent;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all .25s ease;
    }

    .about-btn-light {
        background: var(--ivory);
        color: var(--rose-deep);
        border-color: var(--ivory);
        box-shadow: 0 5px 15px rgba(73,57,54,.10);
    }

    .about-btn-light:hover {
        transform: translateY(-3px);
        background: #f5e7e2;
        color: var(--rose-deep);
        box-shadow: 0 9px 20px rgba(73,57,54,.16);
    }

    .about-btn-outline {
        background: transparent;
        color: var(--ivory);
        border-color: rgba(255,253,251,.65);
    }

    .about-btn-outline:hover {
        transform: translateY(-3px);
        background: var(--ivory);
        color: var(--rose-deep);
        border-color: var(--ivory);
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 950px) {
        .about-hero-grid {
            gap: 45px;
        }

        .about-hero-image img {
            height: 390px;
        }

        .story-grid,
        .about-commitment {
            gap: 42px;
        }

        .commitment-image img {
            height: 400px;
        }
    }

    @media (max-width: 760px) {
        .about-hero {
            padding: 65px 0 75px;
        }

        .about-hero-grid {
            grid-template-columns: 1fr;
            gap: 48px;
        }

        .about-hero-content {
            max-width: 650px;
        }

        .about-hero h1 {
            max-width: 600px;
        }

        .about-hero-image {
            width: min(500px, calc(100% - 20px));
            margin: 0 auto;
        }

        .about-hero-image img {
            height: 420px;
        }

        .about-image-badge {
            left: -12px;
        }

        .story-grid,
        .about-commitment {
            grid-template-columns: 1fr;
            gap: 38px;
        }

        .story-image {
            max-width: 580px;
        }

        .story-image img {
            height: 390px;
        }

        .commitment-content {
            order: 1;
        }

        .commitment-image {
            order: 2;
            max-width: 600px;
        }

        .values-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 560px) {
        .about-container {
            width: min(100% - 34px, 1160px);
        }

        .about-hero {
            padding: 52px 0 65px;
        }

        .about-label {
            font-size: 9px;
            margin-bottom: 20px;
        }

        .about-hero h1 {
            font-size: clamp(36px, 10vw, 46px);
            letter-spacing: -.8px;
        }

        .about-hero-content > p {
            font-size: 13px;
        }

        .about-hero-image {
            width: calc(100% - 12px);
        }

        .about-hero-image img {
            height: 340px;
            border-radius: 125px 125px 20px 20px;
        }

        .about-hero-image::before {
            inset: 18px -7px -3px 23px;
            border-radius: 125px 125px 20px 20px;
        }

        .about-image-badge {
            bottom: 25px;
            left: -10px;
            padding: 12px 14px;
            gap: 10px;
        }

        .about-image-badge i {
            width: 38px;
            height: 38px;
            font-size: 16px;
        }

        .about-image-badge strong {
            font-size: 10px;
        }

        .about-image-badge small {
            font-size: 9px;
        }

        .about-image-caption {
            right: -5px;
            font-size: 9px;
        }

        .about-section {
            padding: 62px 0;
        }

        .about-heading {
            margin-bottom: 32px;
        }

        .about-heading h2 {
            font-size: 30px;
        }

        .about-heading p {
            font-size: 12px;
        }

        .story-grid {
            gap: 30px;
        }

        .story-image {
            padding: 0 0 13px 13px;
        }

        .story-image img {
            height: 300px;
            border-radius: 16px;
        }

        .story-content h3 {
            font-size: 28px;
        }

        .story-content > p {
            font-size: 12px;
        }

        .story-highlight {
            padding: 17px;
        }

        .story-highlight p {
            font-size: 12px;
        }

        .values-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .value-card {
            padding: 27px 24px;
        }

        .value-icon {
            margin-bottom: 19px;
        }

        .commitment-content h2 {
            font-size: 30px;
        }

        .commitment-content > p {
            font-size: 12px;
        }

        .commitment-image img {
            height: 310px;
            border-radius: 16px;
        }

        .commitment-image-caption {
            left: -7px;
            bottom: 15px;
            font-size: 10px;
        }

        .about-cta {
            padding: 0 16px 58px;
        }

        .about-cta-inner {
            padding: 45px 20px;
            border-radius: 21px;
        }

        .about-cta-inner h2 {
            font-size: 29px;
        }

        .about-cta-inner > p {
            font-size: 12px;
        }

        .about-actions {
            flex-direction: column;
        }

        .about-btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .about-page *,
        .about-page *::before,
        .about-page *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
        }
    }
</style>
@endsection

@section('content')
<div class="about-page">

    {{-- HERO --}}
    <section class="about-hero">
        <div class="about-container">
            <div class="about-hero-grid">

                <div class="about-hero-content">
                    <div class="about-label">
                        <i class="fa-solid fa-heart"></i>
                        Tentang JAITIN
                    </div>

                    <h1>
                        Setiap Jahitan Punya <span>Cerita.</span>
                    </h1>

                    <p>
                        JAITIN hadir sebagai sistem informasi pemesanan
                        jahitan yang membantu pelanggan menemukan layanan
                        jahit sesuai kebutuhan. Kami ingin membuat proses
                        pemesanan terasa lebih praktis, teratur, dan mudah
                        dipahami.
                    </p>

                    <p>
                        Dari pilihan model hingga pengajuan detail pesanan,
                        JAITIN dirancang untuk membantu menghubungkan
                        kebutuhan pelanggan dengan layanan jahit.
                    </p>

                    <div class="about-hero-bottom">
                        <div class="about-hero-bottom-line"></div>
                        <span>Elegance in every stitch</span>
                    </div>
                </div>

                <div class="about-hero-image">
                    <img
                        src="https://esmodjakarta.com/assets/efn/upload/images/MARCOM/woman.sewing.on.sewing.machine.2023.11.27.05.37.20.utc_optimal.webp"
                        alt="Aktivitas menjahit dan pembuatan pakaian"
                        loading="lazy"
                    >

                    <div class="about-image-caption">
                        JAITIN — Sewing with Care
                    </div>

                    <div class="about-image-badge">
                        <i class="fa-solid fa-scissors"></i>
                        <div>
                            <strong>Detail dalam Setiap Jahitan</strong>
                            <small>Berawal dari kebutuhanmu</small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- CERITA KAMI --}}
    <section class="about-section">
        <div class="about-container">
            <div class="story-grid">

                <div class="story-image">
                    <img
                        src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=900&q=85"
                        alt="Peralatan dan proses pembuatan pakaian"
                        loading="lazy"
                    >
                </div>

                <div class="story-content">
                    <div class="about-eyebrow">Cerita Kami</div>

                    <h3>Membuat Pemesanan Jahitan Lebih Praktis</h3>

                    <p>
                        Memesan pakaian sesuai keinginan membutuhkan
                        komunikasi yang jelas antara pelanggan dan
                        penyedia layanan jahit. Informasi mengenai model,
                        ukuran, dan detail pakaian menjadi bagian penting
                        dari proses tersebut.
                    </p>

                    <p>
                        Melalui JAITIN, kami menghadirkan sebuah platform
                        berbasis web yang dirancang untuk membantu
                        pelanggan melihat pilihan layanan dan mengajukan
                        pesanan secara lebih terstruktur.
                    </p>

                    <p>
                        Kami percaya bahwa pengalaman pemesanan yang baik
                        dimulai dari informasi yang mudah dipahami dan
                        proses yang jelas.
                    </p>

                    <div class="story-highlight">
                        <i class="fa-solid fa-quote-left"></i>
                        <p>
                            Setiap kebutuhan pakaian itu unik. JAITIN hadir
                            untuk membantu proses pemesanan menjadi lebih
                            mudah dan terorganisasi.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- NILAI KAMI --}}
    <section class="about-section values-section">
        <div class="about-container">

            <div class="about-heading">
                <div class="about-eyebrow">Nilai Kami</div>
                <h2>Apa yang Kami Utamakan?</h2>
                <p>
                    JAITIN dikembangkan dengan fokus pada pengalaman
                    pelanggan dan pengelolaan informasi pemesanan yang
                    lebih baik.
                </p>
            </div>

            <div class="values-grid">

                <article class="value-card">
                    <span class="value-index">01</span>
                    <div class="value-icon">
                        <i class="fa-solid fa-heart"></i>
                    </div>
                    <h3>Berorientasi pada Pelanggan</h3>
                    <p>
                        Membantu pelanggan menemukan layanan yang sesuai
                        dan menyampaikan kebutuhan jahitan dengan lebih
                        jelas.
                    </p>
                </article>

                <article class="value-card">
                    <span class="value-index">02</span>
                    <div class="value-icon">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <h3>Informasi Terstruktur</h3>
                    <p>
                        Membantu proses pengajuan pesanan agar detail yang
                        dibutuhkan dapat dicatat secara lebih teratur.
                    </p>
                </article>

                <article class="value-card">
                    <span class="value-index">03</span>
                    <div class="value-icon">
                        <i class="fa-solid fa-laptop"></i>
                    </div>
                    <h3>Kemudahan Digital</h3>
                    <p>
                        Memanfaatkan platform berbasis web agar informasi
                        layanan dan pemesanan dapat diakses dengan lebih
                        praktis.
                    </p>
                </article>

            </div>
        </div>
    </section>

    {{-- VISI DAN KOMITMEN --}}
    <section class="about-section">
        <div class="about-container">
            <div class="about-commitment">

                <div class="commitment-content">
                    <div class="about-eyebrow">Visi dan Komitmen</div>

                    <h2>Mendukung Pengalaman Pemesanan yang Lebih Baik</h2>

                    <p>
                        JAITIN bertujuan menjadi platform pemesanan jahitan
                        yang praktis dan mudah digunakan, sekaligus
                        mendukung pengelolaan informasi pesanan secara
                        lebih teratur.
                    </p>

                    <div class="commitment-list">

                        <div class="commitment-item">
                            <i class="fa-solid fa-check"></i>
                            <div>
                                <strong>Proses yang Jelas</strong>
                                <span>
                                    Menyediakan panduan agar pelanggan
                                    memahami tahapan pemesanan.
                                </span>
                            </div>
                        </div>

                        <div class="commitment-item">
                            <i class="fa-solid fa-check"></i>
                            <div>
                                <strong>Detail yang Terorganisasi</strong>
                                <span>
                                    Membantu pencatatan kebutuhan dan
                                    keterangan pesanan secara terstruktur.
                                </span>
                            </div>
                        </div>

                        <div class="commitment-item">
                            <i class="fa-solid fa-check"></i>
                            <div>
                                <strong>Pengalaman yang Mudah Digunakan</strong>
                                <span>
                                    Mengutamakan tampilan yang nyaman
                                    digunakan melalui komputer maupun
                                    perangkat seluler.
                                </span>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="commitment-image">
                    <img
                        src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1000&q=85"
                        alt="Inspirasi gaya dan pakaian"
                        loading="lazy"
                    >

                    <div class="commitment-image-caption">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        Style begins with your idea
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="about-cta">
        <div class="about-cta-inner">

            <div class="about-cta-label">
                Wujudkan Gaya yang Kamu Inginkan
            </div>

            <h2>Temukan Layanan Jahit yang Sesuai</h2>

            <p>
                Jelajahi pilihan model dan layanan jahit di JAITIN.
                Mulai perjalananmu untuk mewujudkan pakaian sesuai
                kebutuhan dan keinginanmu.
            </p>

            <div class="about-actions">
                <a href="{{ route('user.katalog') }}"
                   class="about-btn about-btn-light">
                    <i class="fa-solid fa-shirt"></i>
                    Jelajahi Katalog
                </a>

                <a href="{{ route('user.layanan') }}"
                   class="about-btn about-btn-outline">
                    <i class="fa-solid fa-scissors"></i>
                    Lihat Layanan Jahit
                </a>
            </div>

        </div>
    </section>

</div>
@endsection
