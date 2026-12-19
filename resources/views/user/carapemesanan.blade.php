
@extends('layouts.user')

@section('title', 'Cara Pemesanan - JAITIN')

@section('styles')
<style>
    /* =====================================================
       JAITIN - ORDER GUIDE
    ===================================================== */

    .order-guide {
        --pink: #b8898d;
        --pink-dark: #98676d;
        --pink-deep: #80575d;
        --pink-soft: #f8eae7;
        --cream: #fcf8f5;
        --text: #443735;
        --muted: #897b77;
        --border: #eee3de;

        position: relative;
        color: var(--text);
        overflow: hidden;
        background: #fffdfb;
    }

    .order-guide *,
    .order-guide *::before,
    .order-guide *::after {
        box-sizing: border-box;
    }

    .order-guide a {
        text-decoration: none;
    }

    /* =====================================================
       HERO
    ===================================================== */

    .guide-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 405px;
        padding: 80px 24px;
        overflow: hidden;
        text-align: center;
        isolation: isolate;
        background:
            radial-gradient(circle at 15% 15%, rgba(255,255,255,.8), transparent 28%),
            radial-gradient(circle at 90% 85%, rgba(255,255,255,.6), transparent 30%),
            linear-gradient(125deg, #f8e9e4, #fbf5f1 60%, #f3e4df);
    }

    .guide-hero::before,
    .guide-hero::after {
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(184,137,141,.18);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .guide-hero::before {
        top: -200px;
        left: -110px;
        width: 440px;
        height: 440px;
    }

    .guide-hero::after {
        right: -100px;
        bottom: -230px;
        width: 470px;
        height: 470px;
    }

    .guide-hero-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        margin: auto;
    }

    .guide-label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 17px;
        margin-bottom: 23px;
        border: 1px solid rgba(184,137,141,.25);
        border-radius: 50px;
        background: rgba(255,255,255,.75);
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        box-shadow: 0 5px 15px rgba(90,65,60,.035);
    }

    .guide-label i {
        font-size: 13px;
    }

    .guide-hero h1 {
        max-width: 780px;
        margin: 0 auto 19px;
        color: #443634;
        font-family: 'Playfair Display', serif;
        font-size: clamp(37px, 5vw, 57px);
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -1.3px;
    }

    .guide-hero h1 span {
        color: var(--pink-dark);
        font-style: italic;
    }

    .guide-hero p {
        max-width: 650px;
        margin: 0 auto;
        color: #83736e;
        font-size: 13px;
        line-height: 2;
    }

    .guide-hero-decoration {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        margin-top: 29px;
        color: var(--pink);
    }

    .guide-hero-decoration span {
        width: 42px;
        height: 1px;
        background: #d8b5b1;
    }

    .guide-hero-decoration i {
        font-size: 12px;
    }

    /* =====================================================
       GENERAL SECTION
    ===================================================== */

    .guide-container {
        width: min(1160px, calc(100% - 64px));
        margin: 0 auto;
    }

    .guide-section {
        padding: 82px 0;
    }

    .guide-heading {
        max-width: 680px;
        margin: 0 auto 44px;
        text-align: center;
    }

    .guide-heading .eyebrow {
        display: inline-block;
        margin-bottom: 13px;
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .guide-heading h2 {
        margin: 0 0 14px;
        color: #443634;
        font-family: 'Playfair Display', serif;
        font-size: clamp(28px, 3.5vw, 39px);
        font-weight: 700;
        line-height: 1.3;
    }

    .guide-heading p {
        max-width: 590px;
        margin: 0 auto;
        color: var(--muted);
        font-size: 12px;
        line-height: 2;
    }

    /* =====================================================
       ORDER STEPS
    ===================================================== */

    .steps-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 21px;
    }

    .step-card {
        position: relative;
        display: flex;
        min-width: 0;
        flex-direction: column;
        padding: 27px 24px 29px;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: #fff;
        box-shadow: 0 5px 20px rgba(90,65,60,.035);
        transition: transform .28s ease, box-shadow .28s ease, border-color .28s ease;
    }

    .step-card::after {
        position: absolute;
        right: -38px;
        bottom: -45px;
        width: 120px;
        height: 120px;
        border: 1px solid rgba(184,137,141,.12);
        border-radius: 50%;
        content: "";
        transition: transform .3s ease;
    }

    .step-card:hover {
        transform: translateY(-7px);
        border-color: #e2c9c6;
        box-shadow: 0 16px 34px rgba(152,103,109,.10);
    }

    .step-card:hover::after {
        transform: scale(1.3);
    }

    .step-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }

    .step-number {
        display: grid;
        width: 45px;
        height: 45px;
        place-items: center;
        border-radius: 14px;
        background: #f8eae7;
        color: var(--pink-dark);
        font-family: 'Playfair Display', serif;
        font-size: 17px;
        font-weight: 700;
    }

    .step-index {
        color: #cbb9b3;
        font-family: 'Playfair Display', serif;
        font-size: 12px;
        font-style: italic;
    }

    .step-icon {
        display: grid;
        width: 52px;
        height: 52px;
        margin-bottom: 19px;
        place-items: center;
        border-radius: 16px;
        background: #f8efec;
        color: #a8757b;
        font-size: 20px;
        transition: transform .25s ease;
    }

    .step-card:hover .step-icon {
        transform: rotate(-6deg) scale(1.05);
    }

    .step-card:nth-child(2) .step-icon {
        background: #f0edf6;
        color: #89749e;
    }

    .step-card:nth-child(3) .step-icon {
        background: #edf2f3;
        color: #6e9098;
    }

    .step-card:nth-child(4) .step-icon {
        background: #edf3ec;
        color: #769477;
    }

    .step-card h3 {
        position: relative;
        z-index: 1;
        margin: 0 0 11px;
        color: #453735;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.5;
    }

    .step-card p {
        position: relative;
        z-index: 1;
        margin: 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.95;
    }

    /* =====================================================
       GUIDE NOTE
    ===================================================== */

    .guide-note {
        display: flex;
        align-items: flex-start;
        gap: 17px;
        padding: 23px 26px;
        margin-top: 28px;
        border: 1px solid #ecd9d3;
        border-radius: 17px;
        background: linear-gradient(110deg, #f8ece8, #fcf5f1);
    }

    .guide-note > i {
        display: grid;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 13px;
        background: #fff;
        color: #b58b62;
        font-size: 18px;
        box-shadow: 0 4px 12px rgba(90,65,60,.05);
    }

    .guide-note strong {
        display: block;
        margin: 2px 0 7px;
        color: #4b3b38;
        font-size: 13px;
        font-weight: 800;
    }

    .guide-note p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.9;
    }

    /* =====================================================
       PREPARATION
    ===================================================== */

    .preparation-section {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 100% 0%, rgba(255,255,255,.8), transparent 28%),
            #faf5f1;
    }

    .preparation-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        max-width: 1050px;
        margin: 0 auto;
    }

    .preparation-card {
        display: flex;
        min-width: 0;
        align-items: flex-start;
        gap: 18px;
        padding: 25px;
        border: 1px solid #eee1da;
        border-radius: 17px;
        background: rgba(255,255,255,.9);
        box-shadow: 0 4px 16px rgba(90,65,60,.025);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .preparation-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(90,65,60,.07);
    }

    .preparation-icon {
        display: grid;
        width: 49px;
        height: 49px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 15px;
        background: #f8eae7;
        color: #a8757b;
        font-size: 18px;
    }

    .preparation-card:nth-child(2) .preparation-icon {
        background: #edf1f7;
        color: #7388a5;
    }

    .preparation-card:nth-child(3) .preparation-icon {
        background: #edf3ed;
        color: #77947c;
    }

    .preparation-card:nth-child(4) .preparation-icon {
        background: #f8f0e7;
        color: #ae8a60;
    }

    .preparation-card h3 {
        margin: 2px 0 8px;
        color: #493a37;
        font-size: 13px;
        font-weight: 800;
    }

    .preparation-card p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.95;
    }

    /* =====================================================
       FAQ
    ===================================================== */

    .faq-list {
        display: grid;
        max-width: 850px;
        gap: 13px;
        margin: 0 auto;
    }

    .faq-item {
        padding: 22px 25px;
        border: 1px solid var(--border);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 3px 13px rgba(90,65,60,.025);
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .faq-item:hover {
        border-color: #e5cfca;
        box-shadow: 0 8px 20px rgba(90,65,60,.05);
    }

    .faq-item h3 {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin: 0 0 11px;
        color: #493a37;
        font-size: 13px;
        font-weight: 800;
        line-height: 1.6;
    }

    .faq-item h3 i {
        display: grid;
        width: 25px;
        height: 25px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 8px;
        background: #f8eae7;
        color: var(--pink-dark);
        font-size: 12px;
    }

    .faq-item p {
        margin: 0 0 0 38px;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.95;
    }

    /* =====================================================
       CTA
    ===================================================== */

    .guide-cta {
        padding: 5px 32px 85px;
    }

    .cta-inner {
        position: relative;
        width: min(1160px, 100%);
        min-height: 275px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 48px 30px;
        margin: 0 auto;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 25px;
        background:
            radial-gradient(circle at 10% 100%, rgba(255,255,255,.12), transparent 30%),
            radial-gradient(circle at 95% 0%, rgba(255,255,255,.13), transparent 28%),
            linear-gradient(120deg, #80575d, #a9787c 55%, #c18e88);
        color: #fff;
        text-align: center;
        box-shadow: 0 15px 35px rgba(128,87,93,.15);
    }

    .cta-inner::before,
    .cta-inner::after {
        position: absolute;
        width: 270px;
        height: 270px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .cta-inner::before {
        top: -160px;
        left: -90px;
    }

    .cta-inner::after {
        right: -100px;
        bottom: -180px;
    }

    .cta-content {
        position: relative;
        z-index: 1;
        max-width: 700px;
    }

    .cta-label {
        display: inline-block;
        margin-bottom: 14px;
        color: #f7dfd9;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .cta-inner h2 {
        margin: 0 0 14px;
        color: #fff;
        font-family: 'Playfair Display', serif;
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 700;
        line-height: 1.3;
    }

    .cta-inner p {
        max-width: 590px;
        margin: 0 auto 27px;
        color: #f8e9e6;
        font-size: 12px;
        line-height: 1.9;
    }

    .cta-actions {
        position: relative;
        z-index: 1;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
    }

    .guide-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 46px;
        padding: 13px 22px;
        border: 1px solid transparent;
        border-radius: 11px;
        font-size: 11px;
        font-weight: 800;
        transition: .25s ease;
    }

    .guide-btn-light {
        background: #fffdfb;
        color: #79555a !important;
        box-shadow: 0 5px 15px rgba(40,20,20,.08);
    }

    .guide-btn-light:hover {
        transform: translateY(-3px);
        background: #f8eae7;
    }

    .guide-btn-outline {
        border-color: rgba(255,255,255,.6);
        background: transparent;
        color: #fff !important;
    }

    .guide-btn-outline:hover {
        transform: translateY(-3px);
        background: rgba(255,255,255,.13);
        border-color: #fff;
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media (max-width: 1050px) {
        .guide-container {
            width: calc(100% - 70px);
        }

        .steps-grid {
            gap: 15px;
        }

        .step-card {
            padding: 23px 19px;
        }

        .step-card h3 {
            font-size: 13px;
        }

        .step-card p {
            font-size: 10px;
        }
    }

    @media (max-width: 850px) {
        .guide-hero {
            min-height: 360px;
            padding: 65px 25px;
        }

        .guide-section {
            padding: 65px 0;
        }

        .steps-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .step-card {
            padding: 25px;
        }

        .step-card p {
            font-size: 11px;
        }

        .preparation-grid {
            gap: 14px;
        }

        .preparation-card {
            padding: 21px;
        }
    }

    @media (max-width: 600px) {
        .guide-hero {
            min-height: auto;
            padding: 57px 22px 62px;
        }

        .guide-hero h1 {
            font-size: clamp(34px, 9vw, 43px);
            letter-spacing: -.8px;
        }

        .guide-hero p {
            font-size: 11px;
            line-height: 1.9;
        }

        .guide-container {
            width: calc(100% - 36px);
        }

        .guide-section {
            padding: 55px 0;
        }

        .guide-heading {
            margin-bottom: 30px;
        }

        .guide-heading h2 {
            font-size: 29px;
        }

        .guide-heading p {
            font-size: 11px;
        }

        .steps-grid {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .step-card {
            padding: 23px;
        }

        .step-top {
            margin-bottom: 18px;
        }

        .step-icon {
            width: 47px;
            height: 47px;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .step-card h3 {
            font-size: 14px;
        }

        .step-card p {
            font-size: 11px;
        }

        .guide-note {
            gap: 12px;
            padding: 18px;
            margin-top: 20px;
        }

        .guide-note > i {
            width: 38px;
            height: 38px;
            font-size: 16px;
        }

        .guide-note p {
            font-size: 10px;
        }

        .preparation-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .preparation-card {
            gap: 14px;
            padding: 19px;
        }

        .preparation-icon {
            width: 44px;
            height: 44px;
            font-size: 16px;
        }

        .preparation-card p {
            font-size: 10px;
        }

        .faq-list {
            gap: 11px;
        }

        .faq-item {
            padding: 19px;
        }

        .faq-item h3 {
            gap: 10px;
            font-size: 12px;
        }

        .faq-item p {
            margin-left: 35px;
            font-size: 10px;
        }

        .guide-cta {
            padding: 0 18px 55px;
        }

        .cta-inner {
            min-height: auto;
            padding: 38px 20px;
            border-radius: 20px;
        }

        .cta-inner h2 {
            font-size: 29px;
        }

        .cta-inner p {
            font-size: 11px;
        }

        .cta-actions {
            width: 100%;
            flex-direction: column;
        }

        .guide-btn {
            width: 100%;
        }
    }

    @media (max-width: 370px) {
        .guide-hero h1 {
            font-size: 32px;
        }

        .guide-label {
            font-size: 9px;
            letter-spacing: 1.2px;
        }

        .guide-heading h2 {
            font-size: 26px;
        }

        .step-card,
        .preparation-card {
            padding: 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .order-guide *,
        .order-guide *::before,
        .order-guide *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
        }
    }
</style>
@endsection

@section('content')
<div class="order-guide">

    {{-- HERO --}}
    <section class="guide-hero">
        <div class="guide-hero-content">
            <div class="guide-label">
                <i class="fa-solid fa-book-open"></i>
                Panduan Pemesanan
            </div>

            <h1>
                Pesan Jahitan Jadi Lebih <span>Mudah</span>
            </h1>

            <p>
                Belum pernah memesan jahitan secara online? Jangan khawatir.
                Ikuti panduan sederhana berikut untuk memulai pesanan jahitan
                sesuai model dan kebutuhanmu bersama JAITIN.
            </p>

            <div class="guide-hero-decoration">
                <span></span>
                <i class="fa-solid fa-scissors"></i>
                <span></span>
            </div>
        </div>
    </section>

    {{-- LANGKAH PEMESANAN --}}
    <section class="guide-section">
        <div class="guide-container">
            <div class="guide-heading">
                <div class="eyebrow">Langkah Pemesanan</div>
                <h2>Bagaimana Cara Memesan?</h2>
                <p>
                    Ikuti empat langkah berikut untuk mengajukan pesanan
                    jahitan melalui sistem JAITIN.
                </p>
            </div>

            <div class="steps-grid">

                <article class="step-card">
                    <div class="step-top">
                        <div class="step-number">01</div>
                        <span class="step-index">STEP ONE</span>
                    </div>

                    <div class="step-icon">
                        <i class="fa-solid fa-shirt"></i>
                    </div>

                    <h3>Pilih Model atau Layanan</h3>

                    <p>
                        Jelajahi katalog model dan pilih layanan jahit
                        yang sesuai, seperti kebaya, dress, atau perbaikan
                        pakaian.
                    </p>
                </article>

                <article class="step-card">
                    <div class="step-top">
                        <div class="step-number">02</div>
                        <span class="step-index">STEP TWO</span>
                    </div>

                    <div class="step-icon">
                        <i class="fa-solid fa-user-lock"></i>
                    </div>

                    <h3>Masuk ke Akun</h3>

                    <p>
                        Login terlebih dahulu. Jika belum mempunyai akun,
                        lakukan registrasi agar kamu dapat mengajukan
                        pesanan melalui sistem.
                    </p>
                </article>

                <article class="step-card">
                    <div class="step-top">
                        <div class="step-number">03</div>
                        <span class="step-index">STEP THREE</span>
                    </div>

                    <div class="step-icon">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>

                    <h3>Lengkapi Detail Pesanan</h3>

                    <p>
                        Isi informasi pesanan sesuai formulir yang tersedia,
                        termasuk model, ukuran, kebutuhan jahitan, dan
                        keterangan tambahan jika diperlukan.
                    </p>
                </article>

                <article class="step-card">
                    <div class="step-top">
                        <div class="step-number">04</div>
                        <span class="step-index">STEP FOUR</span>
                    </div>

                    <div class="step-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                    <h3>Tunggu Konfirmasi</h3>

                    <p>
                        Periksa kembali detail pesanan. Admin akan
                        memeriksa permintaanmu dan memberikan informasi
                        lanjutan mengenai pesanan.
                    </p>
                </article>

            </div>

            <div class="guide-note">
                <i class="fa-solid fa-lightbulb"></i>

                <div>
                    <strong>Tips sebelum memesan</strong>
                    <p>
                        Siapkan referensi model dan ukuran tubuh yang
                        diperlukan. Pastikan informasi yang dimasukkan
                        sudah benar agar proses konfirmasi lebih mudah.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- PERSIAPAN --}}
    <section class="guide-section preparation-section">
        <div class="guide-container">
            <div class="guide-heading">
                <div class="eyebrow">Sebelum Memesan</div>
                <h2>Persiapkan Hal Berikut</h2>
                <p>
                    Informasi yang jelas akan membantu proses pengajuan
                    pesanan dan komunikasi dengan admin.
                </p>
            </div>

            <div class="preparation-grid">

                <article class="preparation-card">
                    <div class="preparation-icon">
                        <i class="fa-solid fa-image"></i>
                    </div>

                    <div>
                        <h3>Referensi Model</h3>
                        <p>
                            Siapkan foto atau gambaran model pakaian yang
                            diinginkan agar detail desain lebih mudah
                            dipahami.
                        </p>
                    </div>
                </article>

                <article class="preparation-card">
                    <div class="preparation-icon">
                        <i class="fa-solid fa-ruler-combined"></i>
                    </div>

                    <div>
                        <h3>Ukuran Tubuh</h3>
                        <p>
                            Siapkan ukuran tubuh yang diperlukan sesuai
                            jenis pakaian atau arahan dari pihak penjahit.
                        </p>
                    </div>
                </article>

                <article class="preparation-card">
                    <div class="preparation-icon">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>

                    <div>
                        <h3>Detail dan Catatan</h3>
                        <p>
                            Tuliskan detail tambahan, seperti perubahan
                            model, jenis perbaikan, atau kebutuhan khusus
                            lainnya.
                        </p>
                    </div>
                </article>

                <article class="preparation-card">
                    <div class="preparation-icon">
                        <i class="fa-solid fa-comments"></i>
                    </div>

                    <div>
                        <h3>Informasi Kontak</h3>
                        <p>
                            Pastikan informasi akun dan kontak yang
                            digunakan benar agar admin dapat menghubungimu
                            jika diperlukan.
                        </p>
                    </div>
                </article>

            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="guide-section">
        <div class="guide-container">
            <div class="guide-heading">
                <div class="eyebrow">Pertanyaan Umum</div>
                <h2>Masih Ada yang Ingin Ditanyakan?</h2>
                <p>
                    Berikut beberapa informasi yang perlu diketahui
                    sebelum mengajukan pesanan.
                </p>
            </div>

            <div class="faq-list">

                <article class="faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Apakah saya harus mempunyai akun?
                    </h3>

                    <p>
                        Ya, kamu perlu login untuk mengajukan pesanan.
                        Jika belum memiliki akun, pilih menu registrasi
                        terlebih dahulu.
                    </p>
                </article>

                <article class="faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Bagaimana jika model yang saya inginkan tidak ada di katalog?
                    </h3>

                    <p>
                        Periksa pilihan layanan yang tersedia dan siapkan
                        referensi model. Kamu dapat menyampaikan kebutuhan
                        tersebut kepada admin untuk mendapatkan informasi
                        lebih lanjut.
                    </p>
                </article>

                <article class="faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Apakah pesanan langsung dikerjakan setelah dikirim?
                    </h3>

                    <p>
                        Pesanan perlu diperiksa terlebih dahulu. Tunggu
                        konfirmasi admin mengenai detail dan tindak lanjut
                        pesananmu.
                    </p>
                </article>

                <article class="faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Bagaimana mengetahui perkembangan pesanan?
                    </h3>

                    <p>
                        Masuk ke akun JAITIN dan periksa halaman pesanan
                        jika fitur riwayat atau status pesanan tersedia
                        pada akunmu.
                    </p>
                </article>

            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="guide-cta">
        <div class="cta-inner">

            <div class="cta-content">
                <span class="cta-label">Wujudkan Gayamu Bersama JAITIN</span>

                <h2>Siap Membuat Pakaian Impianmu?</h2>

                <p>
                    Mulai dengan menjelajahi berbagai model dan layanan jahit
                    yang tersedia di JAITIN.
                </p>
            </div>

            <div class="cta-actions">
                <a href="{{ route('user.katalog') }}"
                   class="guide-btn guide-btn-light">
                    <i class="fa-solid fa-shirt"></i>
                    Lihat Katalog Model
                </a>

                <a href="{{ route('login') }}"
                   class="guide-btn guide-btn-outline">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    Masuk untuk Memesan
                </a>
            </div>

        </div>
    </section>

</div>
@endsection
