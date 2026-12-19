
@extends('layouts.user')

@section('title', 'Layanan Jahit - JAITIN')

@section('styles')
<style>
    /* =====================================================
       JAITIN SERVICE PAGE
    ===================================================== */

    .service-page {
        --service-primary: #b8898d;
        --service-primary-dark: #96696e;
        --service-primary-deep: #80575d;
        --service-soft: #f8eeeb;
        --service-cream: #fcf8f5;
        --service-text: #3e3433;
        --service-muted: #887a76;
        --service-border: #eee3de;

        color: var(--service-text);
        overflow: hidden;
        background: #fffdfb;
    }

    .service-page *,
    .service-page *::before,
    .service-page *::after {
        box-sizing: border-box;
    }

    .service-page a {
        text-decoration: none;
    }

    /* =====================================================
       HERO
    ===================================================== */

    .service-hero {
        position: relative;
        display: grid;
        grid-template-columns: 1.05fr .95fr;
        align-items: center;
        gap: clamp(35px, 5vw, 75px);
        min-height: 540px;
        padding: 75px clamp(30px, 7%, 100px);
        overflow: hidden;
        isolation: isolate;
        background:
            radial-gradient(circle at 85% 15%, rgba(255,255,255,.75), transparent 28%),
            linear-gradient(120deg, #fcf4f0 0%, #f5e6e1 55%, #f0dfdc 100%);
    }

    .service-hero::before {
        position: absolute;
        z-index: -1;
        top: -170px;
        right: -100px;
        width: 440px;
        height: 440px;
        border: 1px solid rgba(184,137,141,.18);
        border-radius: 50%;
        content: "";
    }

    .service-hero::after {
        position: absolute;
        z-index: -1;
        right: 13%;
        bottom: -260px;
        width: 480px;
        height: 480px;
        border: 1px solid rgba(184,137,141,.15);
        border-radius: 50%;
        content: "";
    }

    .service-hero-content {
        position: relative;
        z-index: 2;
        max-width: 570px;
    }

    .service-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 15px;
        margin-bottom: 24px;
        border: 1px solid rgba(184,137,141,.28);
        border-radius: 50px;
        background: rgba(255,255,255,.65);
        color: var(--service-primary-dark);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.7px;
        text-transform: uppercase;
    }

    .service-eyebrow i {
        font-size: 13px;
    }

    .service-hero h1 {
        margin: 0 0 22px;
        color: #3e3231;
        font-family: 'Playfair Display', serif;
        font-size: clamp(38px, 4.5vw, 59px);
        font-weight: 700;
        line-height: 1.16;
        letter-spacing: -1.5px;
    }

    .service-hero h1 span {
        display: inline-block;
        color: var(--service-primary-dark);
        font-style: italic;
    }

    .service-hero p {
        max-width: 490px;
        margin: 0 0 30px;
        color: #806f6a;
        font-size: 13px;
        line-height: 2;
    }

    .service-hero-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 13px;
    }

    .service-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 49px;
        padding: 13px 21px;
        border: 1px solid transparent;
        border-radius: 12px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        transition: .25s ease;
    }

    .service-btn-primary {
        background: var(--service-primary-dark);
        color: #fff !important;
        box-shadow: 0 7px 18px rgba(150,105,110,.2);
    }

    .service-btn-primary:hover {
        transform: translateY(-3px);
        background: var(--service-primary-deep);
        box-shadow: 0 11px 23px rgba(150,105,110,.25);
    }

    .service-btn-secondary {
        border-color: #e5d2cc;
        background: rgba(255,255,255,.75);
        color: var(--service-primary-deep) !important;
    }

    .service-btn-secondary:hover {
        transform: translateY(-3px);
        border-color: var(--service-primary);
        background: #fff;
    }

    .service-btn-secondary i {
        font-size: 11px;
        transition: transform .2s ease;
    }

    .service-btn-secondary:hover i {
        transform: translateX(4px);
    }

    /* HERO IMAGE */

    .service-hero-visual {
        position: relative;
        min-width: 0;
        min-height: 365px;
        padding: 0 15px 15px 0;
    }

    .service-hero-visual::before {
        position: absolute;
        top: -17px;
        right: 0;
        width: 78%;
        height: 90%;
        border: 1px solid rgba(150,105,110,.35);
        border-radius: 180px 180px 22px 22px;
        content: "";
    }

    .service-hero-visual img {
        position: relative;
        display: block;
        width: 100%;
        height: 365px;
        border: 8px solid rgba(255,255,255,.8);
        border-radius: 180px 180px 22px 22px;
        object-fit: cover;
        object-position: center;
        box-shadow: 0 22px 50px rgba(73,57,54,.13);
    }

    .service-image-note {
        position: absolute;
        right: -8px;
        bottom: 35px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 19px;
        border: 1px solid rgba(238,227,222,.9);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(73,57,54,.12);
    }

    .service-image-note > i {
        display: grid;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 13px;
        background: #f8e9e9;
        color: #b87983;
        font-size: 17px;
    }

    .service-image-note strong {
        display: block;
        color: var(--service-text);
        font-size: 12px;
        font-weight: 800;
    }

    .service-image-note span {
        display: block;
        margin-top: 5px;
        color: var(--service-muted);
        font-size: 10px;
    }

    /* =====================================================
       GENERAL SECTION
    ===================================================== */

    .service-section {
        padding: 82px clamp(25px, 7%, 100px);
    }

    .service-section-heading {
        max-width: 660px;
        margin: 0 auto 43px;
        text-align: center;
    }

    .service-section-heading .eyebrow {
        display: inline-block;
        margin-bottom: 13px;
        color: var(--service-primary-dark);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .service-section-heading h2 {
        margin: 0 0 14px;
        color: #423533;
        font-family: 'Playfair Display', serif;
        font-size: clamp(28px, 3.2vw, 39px);
        font-weight: 700;
        line-height: 1.3;
    }

    .service-section-heading p {
        max-width: 570px;
        margin: 0 auto;
        color: var(--service-muted);
        font-size: 12px;
        line-height: 2;
    }

    /* =====================================================
       SERVICE CARDS
    ===================================================== */

    .service-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
        max-width: 1160px;
        margin: 0 auto;
    }

    .service-card {
        position: relative;
        display: flex;
        min-width: 0;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid var(--service-border);
        border-radius: 19px;
        background: #fff;
        box-shadow: 0 5px 22px rgba(90,65,60,.035);
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
    }

    .service-card:hover {
        transform: translateY(-7px);
        border-color: #e3c9c7;
        box-shadow: 0 18px 38px rgba(90,65,60,.11);
    }

    .service-card-image {
        position: relative;
        height: 235px;
        overflow: hidden;
        background: #f3e6e1;
    }

    .service-card-image::after {
        position: absolute;
        inset: 45% 0 0;
        background: linear-gradient(transparent, rgba(45,30,28,.13));
        content: "";
        pointer-events: none;
    }

    .service-card-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .6s cubic-bezier(.2,.7,.2,1);
    }

    .service-card:hover .service-card-image img {
        transform: scale(1.07);
    }

    .service-card-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: flex-start;
        padding: 25px 25px 27px;
    }

    .service-card-icon {
        display: grid;
        width: 48px;
        height: 48px;
        margin-top: -49px;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
        place-items: center;
        border: 4px solid #fff;
        border-radius: 15px;
        background: var(--service-soft);
        color: var(--service-primary-dark);
        font-size: 17px;
        box-sizing: content-box;
    }

    .service-card:nth-child(2) .service-card-icon {
        background: #f5edf4;
        color: #9a7195;
    }

    .service-card:nth-child(3) .service-card-icon {
        background: #edf1f5;
        color: #71849c;
    }

    .service-card h3 {
        margin: 0 0 11px;
        color: #443635;
        font-family: 'Playfair Display', serif;
        font-size: 21px;
        font-weight: 700;
    }

    .service-card p {
        flex: 1;
        margin: 0 0 23px;
        color: var(--service-muted);
        font-size: 12px;
        line-height: 1.95;
    }

    .service-card-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding-bottom: 4px;
        border-bottom: 1px solid rgba(150,105,110,.35);
        color: var(--service-primary-dark);
        font-size: 11px;
        font-weight: 800;
        transition: gap .2s ease, color .2s ease;
    }

    .service-card-link:hover {
        gap: 14px;
        border-color: var(--service-primary-dark);
        color: var(--service-primary-deep);
    }

    .service-card-link i {
        font-size: 10px;
    }

    /* =====================================================
       PROCESS SECTION
    ===================================================== */

    .service-process {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 5% 100%, rgba(255,255,255,.7), transparent 25%),
            linear-gradient(135deg, #f8eeea, #f3e4df);
    }

    .service-process::before {
        position: absolute;
        top: -150px;
        right: -100px;
        width: 350px;
        height: 350px;
        border: 1px solid rgba(184,137,141,.16);
        border-radius: 50%;
        content: "";
    }

    .process-grid {
        position: relative;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 19px;
        max-width: 1160px;
        margin: 0 auto;
    }

    .process-card {
        position: relative;
        min-width: 0;
        padding: 26px 23px;
        border: 1px solid rgba(234,216,209,.95);
        border-radius: 17px;
        background: rgba(255,253,251,.86);
        box-shadow: 0 5px 18px rgba(90,65,60,.025);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .process-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 13px 25px rgba(90,65,60,.07);
    }

    .process-number {
        display: grid;
        width: 46px;
        height: 46px;
        margin-bottom: 22px;
        place-items: center;
        border-radius: 14px;
        background: var(--service-primary-dark);
        color: #fff;
        font-family: 'Playfair Display', serif;
        font-size: 18px;
        font-weight: 700;
        box-shadow: 0 6px 14px rgba(150,105,110,.19);
    }

    .process-card:nth-child(2) .process-number {
        background: #8c7899;
    }

    .process-card:nth-child(3) .process-number {
        background: #82958a;
    }

    .process-card:nth-child(4) .process-number {
        background: #b58c6b;
    }

    .process-card h3 {
        margin: 0 0 10px;
        color: #493a38;
        font-size: 13px;
        font-weight: 800;
    }

    .process-card p {
        margin: 0;
        color: var(--service-muted);
        font-size: 11px;
        line-height: 1.9;
    }

    /* =====================================================
       INFORMATION SECTION
    ===================================================== */

    .service-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        max-width: 1050px;
        margin: 0 auto;
    }

    .service-info-card {
        display: flex;
        min-width: 0;
        align-items: flex-start;
        gap: 17px;
        padding: 24px;
        border: 1px solid var(--service-border);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 17px rgba(90,65,60,.025);
        transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
    }

    .service-info-card:hover {
        transform: translateY(-4px);
        border-color: #e4ceca;
        box-shadow: 0 10px 24px rgba(90,65,60,.06);
    }

    .service-info-card > i {
        display: grid;
        width: 47px;
        height: 47px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 14px;
        background: #f8ebeb;
        color: #ad7780;
        font-size: 17px;
    }

    .service-info-card:nth-child(2) > i {
        background: #edf1f7;
        color: #7188a5;
    }

    .service-info-card:nth-child(3) > i {
        background: #edf3ed;
        color: #78937b;
    }

    .service-info-card:nth-child(4) > i {
        background: #f8f0e7;
        color: #ae8a60;
    }

    .service-info-card h3 {
        margin: 2px 0 8px;
        color: #483937;
        font-size: 13px;
        font-weight: 800;
    }

    .service-info-card p {
        margin: 0;
        color: var(--service-muted);
        font-size: 11px;
        line-height: 1.9;
    }

    /* =====================================================
       CTA
    ===================================================== */

    .service-cta {
        padding: 5px clamp(25px, 7%, 100px) 85px;
    }

    .service-cta-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
        max-width: 1160px;
        min-height: 190px;
        padding: 40px 48px;
        margin: 0 auto;
        overflow: hidden;
        border: 1px solid #ead8d3;
        border-radius: 22px;
        background:
            radial-gradient(circle at 95% 10%, rgba(255,255,255,.7), transparent 25%),
            linear-gradient(115deg, #f6e7e2, #fbf2ee);
    }

    .service-cta-inner::after {
        position: absolute;
        top: -110px;
        right: 20%;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(184,137,141,.18);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .service-cta-inner > div {
        position: relative;
        z-index: 1;
    }

    .service-cta h2 {
        margin: 0 0 11px;
        color: #443533;
        font-family: 'Playfair Display', serif;
        font-size: clamp(23px, 3vw, 33px);
        line-height: 1.3;
    }

    .service-cta p {
        max-width: 590px;
        margin: 0;
        color: #806c67;
        font-size: 12px;
        line-height: 1.9;
    }

    .service-cta .service-btn {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media (max-width: 1050px) {
        .service-hero {
            gap: 35px;
            padding-right: 5%;
            padding-left: 5%;
        }

        .service-hero-visual img {
            height: 330px;
        }

        .service-hero-visual {
            min-height: 330px;
        }

        .service-grid {
            gap: 18px;
        }

        .service-card-body {
            padding: 22px;
        }

        .service-card-image {
            height: 205px;
        }

        .process-grid {
            gap: 14px;
        }

        .process-card {
            padding: 23px 18px;
        }
    }

    @media (max-width: 800px) {
        .service-hero {
            grid-template-columns: 1fr 0.85fr;
            gap: 25px;
            min-height: 460px;
            padding-top: 55px;
            padding-bottom: 55px;
        }

        .service-hero h1 {
            font-size: clamp(34px, 5vw, 45px);
        }

        .service-hero-visual,
        .service-hero-visual img {
            height: 290px;
            min-height: 290px;
        }

        .service-image-note {
            right: -4px;
            bottom: 18px;
            padding: 11px 13px;
        }

        .service-section {
            padding-top: 65px;
            padding-bottom: 65px;
        }

        .service-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            max-width: 650px;
        }

        .service-card:last-child {
            grid-column: 1 / -1;
            max-width: calc(50% - 9px);
            width: 100%;
            justify-self: center;
        }

        .process-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .service-cta-inner {
            padding: 34px;
        }
    }

    @media (max-width: 600px) {
        .service-hero {
            grid-template-columns: 1fr;
            gap: 38px;
            padding: 45px 6% 55px;
        }

        .service-hero-content {
            max-width: 100%;
        }

        .service-eyebrow {
            margin-bottom: 19px;
        }

        .service-hero h1 {
            font-size: clamp(36px, 9vw, 45px);
            letter-spacing: -1px;
        }

        .service-hero p {
            font-size: 12px;
            line-height: 1.9;
        }

        .service-hero-visual {
            width: 100%;
            max-width: 420px;
            min-height: 300px;
            margin: 0 auto;
            padding-right: 10px;
        }

        .service-hero-visual img {
            height: 300px;
            border-radius: 150px 150px 20px 20px;
        }

        .service-image-note {
            right: 0;
            bottom: 18px;
        }

        .service-section {
            padding: 55px 6%;
        }

        .service-section-heading {
            margin-bottom: 30px;
        }

        .service-section-heading h2 {
            font-size: 29px;
        }

        .service-section-heading p {
            font-size: 11px;
        }

        .service-grid {
            grid-template-columns: 1fr;
            max-width: 430px;
            gap: 21px;
        }

        .service-card:last-child {
            grid-column: auto;
            max-width: 100%;
        }

        .service-card-image {
            height: 235px;
        }

        .service-card-body {
            padding: 24px;
        }

        .process-grid {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .process-card {
            display: flex;
            align-items: flex-start;
            gap: 17px;
            padding: 20px;
        }

        .process-number {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            margin: 0;
        }

        .process-card h3 {
            margin-top: 2px;
        }

        .service-info-grid {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .service-info-card {
            padding: 20px;
        }

        .service-cta {
            padding: 0 6% 55px;
        }

        .service-cta-inner {
            align-items: flex-start;
            flex-direction: column;
            gap: 23px;
            padding: 29px 23px;
        }

        .service-cta h2 {
            font-size: 27px;
        }

        .service-cta .service-btn {
            width: 100%;
        }
    }

    @media (max-width: 380px) {
        .service-hero h1 {
            font-size: 34px;
        }

        .service-hero-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .service-hero-actions .service-btn {
            width: 100%;
        }

        .service-card-image {
            height: 205px;
        }

        .service-info-card {
            gap: 12px;
            padding: 17px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .service-page *,
        .service-page *::before,
        .service-page *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
        }
    }
</style>
@endsection

@section('content')
<div class="service-page">

    {{-- HERO --}}
    <section class="service-hero">
        <div class="service-hero-content">
            <div class="service-eyebrow">
                <i class="fa-solid fa-scissors"></i>
                Layanan JAITIN
            </div>

            <h1>
                Jahitan yang<br>
                <span>Pas dengan Gayamu</span>
            </h1>

            <p>
                Temukan layanan jahit untuk membuat pakaian sesuai
                keinginan atau memperbaiki pakaian yang kamu miliki.
                Pilih layanan yang sesuai, lalu lanjutkan pemesanan
                melalui sistem JAITIN.
            </p>

            <div class="service-hero-actions">
                <a href="{{ url('/katalog-model') }}"
                   class="service-btn service-btn-primary">
                    <i class="fa-solid fa-shirt"></i>
                    Jelajahi Model
                </a>

                <a href="{{ route('login') }}"
                   class="service-btn service-btn-secondary">
                    Mulai Pesan
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="service-hero-visual">
            <img
                src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=1000&q=85"
                alt="Inspirasi busana untuk layanan jahit"
                loading="eager"
            >

            <div class="service-image-note">
                <i class="fa-solid fa-heart"></i>
                <div>
                    <strong>Gayamu, Pilihanmu</strong>
                    <span>Inspirasi untuk penampilanmu</span>
                </div>
            </div>
        </div>
    </section>

    {{-- DAFTAR LAYANAN --}}
    <section class="service-section" id="daftar-layanan">
        <div class="service-section-heading">
            <span class="eyebrow">Pilihan Layanan</span>
            <h2>Layanan Jahit untuk Berbagai Kebutuhan</h2>
            <p>
                Pilih jenis layanan yang kamu butuhkan.
                Lihat inspirasi model terlebih dahulu sebelum melanjutkan
                proses pemesanan.
            </p>
        </div>

        <div class="service-grid">

            <article class="service-card">
                <div class="service-card-image">
                    <img
                        src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=850&q=80"
                        alt="Inspirasi jahit kebaya"
                        loading="lazy"
                    >
                </div>

                <div class="service-card-body">
                    <div class="service-card-icon">
                        <i class="fa-solid fa-gem"></i>
                    </div>

                    <h3>Jahit Kebaya</h3>

                    <p>
                        Layanan pembuatan kebaya untuk acara formal,
                        perayaan, atau kebutuhan khusus. Kamu dapat
                        memilih referensi model sebagai inspirasi.
                    </p>

                    <a href="{{ url('/katalog-model?kategori=kebaya') }}"
                       class="service-card-link">
                        Lihat Referensi
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </article>

            <article class="service-card">
                <div class="service-card-image">
                    <img
                        src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=850&q=80"
                        alt="Inspirasi jahit dress"
                        loading="lazy"
                    >
                </div>

                <div class="service-card-body">
                    <div class="service-card-icon">
                        <i class="fa-solid fa-person-dress"></i>
                    </div>

                    <h3>Jahit Dress</h3>

                    <p>
                        Pilihan pembuatan dress dengan referensi model
                        yang dapat disesuaikan dengan acara, preferensi,
                        dan kebutuhan pemakaian.
                    </p>

                    <a href="{{ url('/katalog-model?kategori=dress') }}"
                       class="service-card-link">
                        Lihat Referensi
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </article>

            <article class="service-card">
                <div class="service-card-image">
                    <img
                        src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=850&q=80"
                        alt="Perbaikan pakaian"
                        loading="lazy"
                    >
                </div>

                <div class="service-card-body">
                    <div class="service-card-icon">
                        <i class="fa-solid fa-scissors"></i>
                    </div>

                    <h3>Perbaikan Pakaian</h3>

                    <p>
                        Untuk kebutuhan seperti penyesuaian ukuran,
                        memperpendek pakaian, atau perbaikan sederhana.
                        Detail pekerjaan dapat dikonfirmasi saat pemesanan.
                    </p>

                    <a href="{{ route('login') }}"
                       class="service-card-link">
                        Pesan Layanan
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </article>

        </div>
    </section>

    {{-- ALUR PEMESANAN --}}
    <section class="service-section service-process" id="alur-layanan">
        <div class="service-section-heading">
            <span class="eyebrow">Langkah Pemesanan</span>
            <h2>Mulai dari Pilihan hingga Konfirmasi</h2>
            <p>
                Ikuti tahapan berikut agar informasi kebutuhan jahitanmu
                dapat dicatat dengan jelas.
            </p>
        </div>

        <div class="process-grid">
            <article class="process-card">
                <div class="process-number">01</div>
                <div>
                    <h3>Pilih Layanan</h3>
                    <p>
                        Tentukan jenis jahitan yang sesuai dengan kebutuhanmu.
                    </p>
                </div>
            </article>

            <article class="process-card">
                <div class="process-number">02</div>
                <div>
                    <h3>Masuk ke Akun</h3>
                    <p>
                        Login atau daftar agar dapat melanjutkan proses pemesanan.
                    </p>
                </div>
            </article>

            <article class="process-card">
                <div class="process-number">03</div>
                <div>
                    <h3>Isi Detail Pesanan</h3>
                    <p>
                        Masukkan pilihan model, ukuran, dan informasi tambahan
                        yang diperlukan.
                    </p>
                </div>
            </article>

            <article class="process-card">
                <div class="process-number">04</div>
                <div>
                    <h3>Konfirmasi</h3>
                    <p>
                        Periksa kembali pesanan dan ikuti arahan untuk
                        konfirmasi pengerjaan.
                    </p>
                </div>
            </article>
        </div>
    </section>

    {{-- INFORMASI --}}
    <section class="service-section">
        <div class="service-section-heading">
            <span class="eyebrow">Sebelum Memesan</span>
            <h2>Hal yang Perlu Kamu Siapkan</h2>
            <p>
                Persiapan sederhana dapat membantu proses pemesanan
                menjadi lebih jelas.
            </p>
        </div>

        <div class="service-info-grid">
            <article class="service-info-card">
                <i class="fa-solid fa-image"></i>
                <div>
                    <h3>Referensi Model</h3>
                    <p>
                        Siapkan gambar referensi jika kamu memiliki
                        model pakaian tertentu yang ingin dibuat.
                    </p>
                </div>
            </article>

            <article class="service-info-card">
                <i class="fa-solid fa-ruler-combined"></i>
                <div>
                    <h3>Informasi Ukuran</h3>
                    <p>
                        Siapkan ukuran yang diperlukan. Ikuti petunjuk
                        pengisian ukuran yang tersedia pada proses pemesanan.
                    </p>
                </div>
            </article>

            <article class="service-info-card">
                <i class="fa-solid fa-list-check"></i>
                <div>
                    <h3>Detail Kebutuhan</h3>
                    <p>
                        Tentukan jenis pakaian, kebutuhan perbaikan,
                        dan detail lain yang ingin disampaikan.
                    </p>
                </div>
            </article>

            <article class="service-info-card">
                <i class="fa-solid fa-comments"></i>
                <div>
                    <h3>Konfirmasi dengan Admin</h3>
                    <p>
                        Pastikan detail, biaya, dan perkiraan waktu
                        pengerjaan dikonfirmasi sebelum pesanan diproses.
                    </p>
                </div>
            </article>
        </div>
    </section>

    {{-- CTA --}}
    <section class="service-cta">
        <div class="service-cta-inner">
            <div>
                <h2>Sudah Menemukan Layanan yang Cocok?</h2>
                <p>
                    Masuk atau buat akun JAITIN untuk mengisi detail
                    kebutuhan jahitan dan melanjutkan pemesanan.
                </p>
            </div>

            <a href="{{ route('login') }}"
               class="service-btn service-btn-primary">
                <i class="fa-solid fa-right-to-bracket"></i>
                Masuk untuk Memesan
            </a>
        </div>
    </section>

</div>
@endsection
