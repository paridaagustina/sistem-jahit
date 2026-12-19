
@extends('layouts.user')

@section('title', 'Kontak Kami - JAITIN')

@section('styles')
<style>
    .contact-page {
        --pink: #c18e88;
        --pink-dark: #98676d;
        --pink-deep: #79555a;
        --pink-light: #f5e9e5;
        --pink-soft: #fbf3f0;
        --cream: #faf7f3;
        --white: #fffdfb;
        --text: #493936;
        --muted: #927f7b;
        --border: #eee3de;
        color: var(--text);
        overflow: hidden;
        background: #fffdfb;
    }

    .contact-page *,
    .contact-page *::before,
    .contact-page *::after {
        box-sizing: border-box;
    }

    .contact-container {
        width: min(1120px, calc(100% - 48px));
        margin-inline: auto;
    }

    /* ================================
       HERO
    ================================= */

    .contact-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: 78px 24px 84px;
        text-align: center;
        background:
            radial-gradient(circle at 12% 20%, rgba(255,255,255,.75), transparent 28%),
            radial-gradient(circle at 90% 85%, rgba(209,159,148,.17), transparent 30%),
            linear-gradient(125deg, #f5e7e2 0%, #faf6f2 55%, #fffdfb 100%);
    }

    .contact-hero::before,
    .contact-hero::after {
        position: absolute;
        z-index: -1;
        content: "";
        border: 1px solid rgba(152,103,109,.12);
        border-radius: 50%;
        pointer-events: none;
    }

    .contact-hero::before {
        width: 340px;
        height: 340px;
        top: -210px;
        left: -90px;
    }

    .contact-hero::after {
        width: 420px;
        height: 420px;
        right: -170px;
        bottom: -300px;
    }

    .contact-label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 17px;
        margin-bottom: 23px;
        border: 1px solid rgba(152,103,109,.15);
        border-radius: 40px;
        background: rgba(255,253,251,.82);
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.7px;
        text-transform: uppercase;
        box-shadow: 0 5px 18px rgba(73,57,54,.035);
    }

    .contact-label i {
        font-size: 13px;
    }

    .contact-hero h1 {
        max-width: 800px;
        margin: 0 auto 18px;
        font-family: 'Playfair Display', serif;
        font-size: clamp(36px, 5vw, 55px);
        font-weight: 700;
        line-height: 1.18;
        letter-spacing: -.8px;
        color: var(--text);
    }

    .contact-hero h1 span {
        color: var(--pink-dark);
        font-style: italic;
    }

    .contact-hero p {
        max-width: 620px;
        margin: 0 auto;
        color: #887570;
        font-size: 13px;
        line-height: 2;
    }

    /* ================================
       MAIN CONTACT SECTION
    ================================= */

    .contact-section {
        padding: 76px 0 82px;
    }

    .contact-layout {
        display: grid;
        grid-template-columns: .85fr 1.15fr;
        align-items: stretch;
        gap: 27px;
    }

    /* CONTACT INFORMATION */

    .contact-info {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        padding: 36px 32px;
        border-radius: 23px;
        background: linear-gradient(150deg, #79555a 0%, #98676d 52%, #bd8b85 100%);
        color: white;
        box-shadow: 0 15px 38px rgba(121,85,90,.16);
    }

    .contact-info::before {
        position: absolute;
        z-index: -1;
        content: "";
        width: 270px;
        height: 270px;
        top: -125px;
        right: -110px;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 50%;
        box-shadow:
            0 0 0 22px rgba(255,255,255,.035),
            0 0 0 48px rgba(255,255,255,.025);
    }

    .contact-info::after {
        position: absolute;
        z-index: -1;
        content: "";
        width: 190px;
        height: 190px;
        bottom: -130px;
        left: -90px;
        border-radius: 50%;
        background: rgba(255,255,255,.055);
    }

    .contact-info-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        width: fit-content;
        padding: 8px 12px;
        margin-bottom: 19px;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 30px;
        background: rgba(255,255,255,.10);
        color: #fff4f0;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .contact-info h2 {
        max-width: 320px;
        margin: 0 0 13px;
        font-family: 'Playfair Display', serif;
        font-size: 29px;
        line-height: 1.35;
    }

    .contact-info > p {
        margin: 0 0 32px;
        color: #f7e8e5;
        font-size: 12px;
        line-height: 1.95;
    }

    .contact-info-list {
        display: grid;
        gap: 23px;
    }

    .contact-info-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .contact-info-icon {
        display: grid;
        flex: 0 0 43px;
        width: 43px;
        height: 43px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 13px;
        background: rgba(255,255,255,.13);
        color: #fff;
        font-size: 16px;
    }

    .contact-info-item h3 {
        margin: 2px 0 6px;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
    }

    .contact-info-item p,
    .contact-info-item a {
        display: block;
        margin: 0;
        color: #f5e5e2;
        font-size: 11px;
        line-height: 1.8;
        text-decoration: none;
        overflow-wrap: anywhere;
    }

    .contact-info-item a:hover {
        color: white;
        text-decoration: underline;
    }

    .contact-social {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: auto;
        padding-top: 28px;
        border-top: 1px solid rgba(255,255,255,.2);
        margin-top: 32px;
    }

    .contact-social-label {
        margin-right: auto;
        color: #f5e5e2;
        font-size: 11px;
        font-weight: 600;
    }

    .contact-social a {
        display: grid;
        width: 38px;
        height: 38px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.17);
        border-radius: 11px;
        background: rgba(255,255,255,.12);
        color: white;
        font-size: 15px;
        text-decoration: none;
        transition: .25s ease;
    }

    .contact-social a:hover {
        transform: translateY(-3px);
        background: rgba(255,255,255,.24);
    }

    /* FORM CARD */

    .contact-form-card {
        padding: 38px;
        border: 1px solid var(--border);
        border-radius: 23px;
        background: var(--white);
        box-shadow: 0 12px 38px rgba(73,57,54,.045);
    }

    .contact-form-heading {
        margin-bottom: 27px;
    }

    .contact-eyebrow {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 11px;
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
    }

    .contact-eyebrow::before {
        content: "";
        width: 22px;
        height: 1px;
        background: var(--pink);
    }

    .contact-form-heading h2 {
        margin: 0 0 10px;
        font-family: 'Playfair Display', serif;
        font-size: 29px;
        line-height: 1.35;
        color: var(--text);
    }

    .contact-form-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.9;
    }

    /* ALERT */

    .contact-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 14px 16px;
        margin-bottom: 20px;
        border-radius: 12px;
        font-size: 12px;
        line-height: 1.7;
    }

    .contact-alert-success {
        border: 1px solid #cce9d4;
        background: #edf8f0;
        color: #27643a;
    }

    .contact-alert-error {
        border: 1px solid #f2d1ce;
        background: #fff0ef;
        color: #943d37;
    }

    .contact-alert-error > div {
        min-width: 0;
    }

    .contact-alert ul {
        padding-left: 18px;
        margin: 7px 0 0;
    }

    /* FORM FIELDS */

    .contact-form {
        display: grid;
        gap: 19px;
    }

    .contact-field {
        display: grid;
        gap: 8px;
    }

    .contact-field label {
        color: #554541;
        font-size: 11px;
        font-weight: 700;
    }

    .contact-field label span {
        color: #c65d65;
    }

    .contact-field input,
    .contact-field select,
    .contact-field textarea {
        display: block;
        width: 100%;
        min-height: 47px;
        padding: 12px 15px;
        border: 1px solid #e9ded9;
        border-radius: 11px;
        outline: none;
        background: #fffdfa;
        color: var(--text);
        font-family: inherit;
        font-size: 12px;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .contact-field input:hover,
    .contact-field select:hover,
    .contact-field textarea:hover {
        border-color: #d9b8b0;
    }

    .contact-field input:focus,
    .contact-field select:focus,
    .contact-field textarea:focus {
        border-color: var(--pink);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(193,142,136,.12);
    }

    .contact-field input::placeholder,
    .contact-field textarea::placeholder {
        color: #b6a5a0;
    }

    .contact-field textarea {
        min-height: 145px;
        resize: vertical;
        line-height: 1.8;
    }

    .contact-field select {
        cursor: pointer;
    }

    .contact-field .field-error {
        color: #c0392b;
        font-size: 11px;
    }

    .contact-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        min-height: 49px;
        padding: 13px 20px;
        border: 0;
        border-radius: 11px;
        background: linear-gradient(110deg, #98676d, #b98280);
        color: white;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 6px 15px rgba(152,103,109,.15);
        transition: .25s ease;
    }

    .contact-submit:hover {
        transform: translateY(-2px);
        background: linear-gradient(110deg, #79555a, #98676d);
        box-shadow: 0 9px 20px rgba(152,103,109,.22);
    }

    .contact-submit:active {
        transform: translateY(0);
    }

    .contact-form-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin: -4px 0 0;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.7;
        text-align: center;
    }

    .contact-form-note i {
        color: #8aab91;
    }

    /* ================================
       SECTION HEADING
    ================================= */

    .contact-section-heading {
        max-width: 650px;
        margin: 0 auto 35px;
        text-align: center;
    }

    .contact-section-heading h2 {
        margin: 0 0 12px;
        font-family: 'Playfair Display', serif;
        font-size: clamp(27px, 3.5vw, 36px);
        line-height: 1.3;
        color: var(--text);
    }

    .contact-section-heading p {
        max-width: 590px;
        margin: auto;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.9;
    }

    /* ================================
       OPERATING HOURS
    ================================= */

    .contact-hours-section {
        padding: 70px 0;
        background:
            radial-gradient(circle at 100% 0%, rgba(209,159,148,.10), transparent 30%),
            var(--cream);
    }

    .contact-hours-card {
        max-width: 680px;
        padding: 30px 34px;
        margin: auto;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: var(--white);
        box-shadow: 0 8px 28px rgba(73,57,54,.035);
    }

    .contact-hours-title {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 21px;
        border-bottom: 1px solid var(--border);
    }

    .contact-hours-title > i {
        display: grid;
        flex: 0 0 46px;
        width: 46px;
        height: 46px;
        place-items: center;
        border-radius: 13px;
        background: var(--pink-light);
        color: var(--pink-dark);
        font-size: 17px;
    }

    .contact-hours-title h3 {
        margin: 0 0 5px;
        color: var(--text);
        font-size: 14px;
    }

    .contact-hours-title p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
    }

    .contact-hours-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 16px 2px;
        border-bottom: 1px solid #f1e9e5;
        font-size: 12px;
    }

    .contact-hours-row:last-child {
        padding-bottom: 2px;
        border-bottom: 0;
    }

    .contact-hours-row span:first-child {
        color: var(--muted);
    }

    .contact-hours-row span:last-child {
        color: var(--text);
        font-weight: 700;
        text-align: right;
    }

    /* ================================
       FAQ
    ================================= */

    .contact-faq {
        padding: 75px 0 80px;
    }

    .contact-faq-list {
        display: grid;
        max-width: 820px;
        gap: 13px;
        margin: auto;
    }

    .contact-faq-item {
        padding: 22px 25px;
        border: 1px solid var(--border);
        border-radius: 15px;
        background: var(--white);
        transition: border-color .2s, box-shadow .2s, transform .2s;
    }

    .contact-faq-item:hover {
        transform: translateY(-2px);
        border-color: #dfc5bd;
        box-shadow: 0 8px 22px rgba(73,57,54,.045);
    }

    .contact-faq-item h3 {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 0 0 10px;
        color: var(--text);
        font-size: 12px;
        line-height: 1.6;
    }

    .contact-faq-item h3 i {
        flex: 0 0 auto;
        margin-top: 2px;
        color: var(--pink-dark);
        font-size: 14px;
    }

    .contact-faq-item p {
        margin: 0 0 0 26px;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.9;
    }

    /* ================================
       CTA
    ================================= */

    .contact-cta {
        padding: 0 24px 76px;
    }

    .contact-cta-inner {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        width: min(1120px, 100%);
        margin: auto;
        padding: 55px 28px;
        border-radius: 23px;
        background: linear-gradient(115deg, #79555a 0%, #98676d 50%, #bd8b85 100%);
        color: #fffdfb;
        text-align: center;
        box-shadow: 0 13px 32px rgba(152,103,109,.17);
    }

    .contact-cta-inner::before,
    .contact-cta-inner::after {
        position: absolute;
        z-index: -1;
        content: "";
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        pointer-events: none;
    }

    .contact-cta-inner::before {
        width: 300px;
        height: 300px;
        top: -210px;
        left: -80px;
        box-shadow: 0 0 0 25px rgba(255,255,255,.035);
    }

    .contact-cta-inner::after {
        width: 260px;
        height: 260px;
        right: -90px;
        bottom: -190px;
    }

    .contact-cta-icon {
        display: grid;
        width: 48px;
        height: 48px;
        margin: 0 auto 17px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 15px;
        background: rgba(255,255,255,.13);
        color: white;
        font-size: 19px;
    }

    .contact-cta-inner h2 {
        margin: 0 0 12px;
        color: #fffdfb;
        font-family: 'Playfair Display', serif;
        font-size: clamp(27px, 4vw, 37px);
        line-height: 1.3;
    }

    .contact-cta-inner p {
        max-width: 580px;
        margin: 0 auto 25px;
        color: #f9eae7;
        font-size: 12px;
        line-height: 1.9;
    }

    .contact-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 47px;
        padding: 13px 25px;
        border: 1px solid rgba(255,255,255,.5);
        border-radius: 11px;
        background: #fffdfb;
        color: var(--pink-dark);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 5px 15px rgba(73,57,54,.10);
        transition: .25s ease;
    }

    .contact-cta-btn:hover {
        transform: translateY(-3px);
        background: #f5e7e2;
        color: var(--pink-deep);
        box-shadow: 0 9px 20px rgba(73,57,54,.15);
    }

    /* ================================
       RESPONSIVE
    ================================= */

    @media (max-width: 950px) {
        .contact-layout {
            grid-template-columns: .9fr 1.1fr;
            gap: 18px;
        }

        .contact-info {
            padding: 29px 24px;
        }

        .contact-form-card {
            padding: 29px 25px;
        }

        .contact-info h2 {
            font-size: 25px;
        }
    }

    @media (max-width: 760px) {
        .contact-layout {
            grid-template-columns: 1fr;
            max-width: 620px;
            margin: auto;
        }

        .contact-info {
            padding: 32px;
        }

        .contact-info-list {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 20px;
        }

        .contact-social {
            margin-top: 28px;
        }

        .contact-section {
            padding: 55px 0 65px;
        }
    }

    @media (max-width: 600px) {
        .contact-container {
            width: min(100% - 32px, 1120px);
        }

        .contact-hero {
            padding: 54px 18px 59px;
        }

        .contact-hero h1 {
            font-size: 36px;
        }

        .contact-hero p {
            font-size: 12px;
            line-height: 1.9;
        }

        .contact-label {
            margin-bottom: 18px;
            font-size: 9px;
        }

        .contact-section {
            padding: 42px 0 48px;
        }

        .contact-info {
            padding: 27px 23px;
            border-radius: 19px;
        }

        .contact-info h2 {
            font-size: 26px;
        }

        .contact-info > p {
            margin-bottom: 25px;
        }

        .contact-info-list {
            grid-template-columns: 1fr;
            gap: 19px;
        }

        .contact-form-card {
            padding: 26px 21px;
            border-radius: 19px;
        }

        .contact-form-heading h2 {
            font-size: 25px;
        }

        .contact-form {
            gap: 16px;
        }

        .contact-section-heading {
            margin-bottom: 27px;
        }

        .contact-section-heading h2 {
            font-size: 27px;
        }

        .contact-hours-section {
            padding: 48px 0;
        }

        .contact-hours-card {
            padding: 22px 19px;
        }

        .contact-hours-row {
            gap: 12px;
            font-size: 11px;
        }

        .contact-faq {
            padding: 50px 0 55px;
        }

        .contact-faq-item {
            padding: 19px 17px;
        }

        .contact-faq-item p {
            margin-left: 25px;
        }

        .contact-cta {
            padding: 0 16px 50px;
        }

        .contact-cta-inner {
            padding: 40px 21px;
            border-radius: 19px;
        }

        .contact-cta-inner h2 {
            font-size: 28px;
        }

        .contact-cta-btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .contact-page *,
        .contact-page *::before,
        .contact-page *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
        }
    }
</style>
@endsection

@section('content')
<div class="contact-page">

    {{-- HERO --}}
    <section class="contact-hero">
        <div class="contact-label">
            <i class="fa-solid fa-comments"></i>
            Hubungi Kami
        </div>

        <h1>
            Ada yang Ingin <span>Ditanyakan?</span>
        </h1>

        <p>
            Kami siap membantu menjawab pertanyaanmu seputar layanan jahit,
            proses pemesanan, dan informasi lainnya. Sampaikan pesanmu
            melalui informasi kontak atau formulir berikut.
        </p>
    </section>

    {{-- INFORMASI KONTAK DAN FORM --}}
    <section class="contact-section">
        <div class="contact-container">
            <div class="contact-layout">

                {{-- INFORMASI KONTAK --}}
                <aside class="contact-info">
                    <div class="contact-info-tag">
                        <i class="fa-solid fa-heart"></i>
                        JAITIN Customer Care
                    </div>

                    <h2>Mari Terhubung dengan JAITIN</h2>

                    <p>
                        Punya pertanyaan atau membutuhkan informasi lebih
                        lanjut? Pilih informasi kontak yang tersedia untuk
                        mengetahui cara menghubungi kami.
                    </p>

                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <h3>Email</h3>
                                <p>Tambahkan alamat email resmi JAITIN</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <h3>Telepon / WhatsApp</h3>
                                <p>Tambahkan nomor kontak resmi</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <h3>Alamat</h3>
                                <p>Tambahkan alamat usaha atau lokasi layanan</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div>
                                <h3>Jam Operasional</h3>
                                <p>Silakan periksa jadwal operasional yang berlaku</p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-social">
                        <span class="contact-social-label">Ikuti JAITIN</span>

                        {{-- Ganti # dengan URL media sosial resmi --}}
                        <a href="#"
                           aria-label="Instagram JAITIN"
                           title="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>

                        <a href="#"
                           aria-label="Facebook JAITIN"
                           title="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>

                        <a href="#"
                           aria-label="WhatsApp JAITIN"
                           title="WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </div>
                </aside>

                {{-- FORM PESAN --}}
                <div class="contact-form-card">
                    <div class="contact-form-heading">
                        <div class="contact-eyebrow">Kirim Pesan</div>
                        <h2>Bagaimana Kami Bisa Membantu?</h2>
                        <p>
                            Isi formulir berikut dengan informasi yang
                            benar agar pesanmu dapat ditindaklanjuti.
                        </p>
                    </div>

                    @if (session('success'))
                        <div class="contact-alert contact-alert-success">
                            <i class="fa-solid fa-circle-check"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="contact-alert contact-alert-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <div>
                                <strong>Periksa kembali isian berikut:</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('kontak.kirim') }}"
                          method="POST"
                          class="contact-form">
                        @csrf

                        <div class="contact-field">
                            <label for="nama">
                                Nama Lengkap <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                value="{{ old('nama', auth()->user()->name ?? '') }}"
                                placeholder="Masukkan nama lengkap"
                                maxlength="100"
                                autocomplete="name"
                                required
                            >

                            @error('nama')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="contact-field">
                            <label for="email">
                                Alamat Email <span>*</span>
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', auth()->user()->email ?? '') }}"
                                placeholder="nama@email.com"
                                maxlength="150"
                                autocomplete="email"
                                required
                            >

                            @error('email')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="contact-field">
                            <label for="subjek">
                                Subjek Pesan <span>*</span>
                            </label>

                            <select id="subjek" name="subjek" required>
                                <option value="">Pilih topik pertanyaan</option>

                                <option value="Informasi Layanan"
                                    @selected(old('subjek') === 'Informasi Layanan')>
                                    Informasi Layanan
                                </option>

                                <option value="Pemesanan Jahitan"
                                    @selected(old('subjek') === 'Pemesanan Jahitan')>
                                    Pemesanan Jahitan
                                </option>

                                <option value="Status Pesanan"
                                    @selected(old('subjek') === 'Status Pesanan')>
                                    Status Pesanan
                                </option>

                                <option value="Keluhan atau Saran"
                                    @selected(old('subjek') === 'Keluhan atau Saran')>
                                    Keluhan atau Saran
                                </option>

                                <option value="Lainnya"
                                    @selected(old('subjek') === 'Lainnya')>
                                    Lainnya
                                </option>
                            </select>

                            @error('subjek')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="contact-field">
                            <label for="pesan">
                                Isi Pesan <span>*</span>
                            </label>

                            <textarea
                                id="pesan"
                                name="pesan"
                                placeholder="Tuliskan pertanyaan atau pesanmu di sini..."
                                maxlength="3000"
                                required
                            >{{ old('pesan') }}</textarea>

                            @error('pesan')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="contact-submit">
                            <i class="fa-solid fa-paper-plane"></i>
                            Kirim Pesan
                        </button>

                        <p class="contact-form-note">
                            <i class="fa-solid fa-shield-halved"></i>
                            Pastikan alamat email yang kamu masukkan aktif
                            agar mudah dihubungi jika diperlukan.
                        </p>
                    </form>
                </div>

            </div>
        </div>
    </section>

    {{-- JAM OPERASIONAL --}}
    <section class="contact-hours-section">
        <div class="contact-container">
            <div class="contact-section-heading">
                <div class="contact-eyebrow" style="justify-content:center;">
                    Informasi Layanan
                </div>

                <h2>Jam Operasional</h2>

                <p>
                    Periksa jadwal layanan sebelum menghubungi pengelola
                    JAITIN. Sesuaikan jadwal berikut dengan jam operasional
                    sebenarnya.
                </p>
            </div>

            <div class="contact-hours-card">
                <div class="contact-hours-title">
                    <i class="fa-solid fa-calendar-days"></i>

                    <div>
                        <h3>Jadwal Pelayanan</h3>
                        <p>Waktu layanan pelanggan</p>
                    </div>
                </div>

                <div class="contact-hours-row">
                    <span>Senin – Jumat</span>
                    <span>Sesuaikan jadwal</span>
                </div>

                <div class="contact-hours-row">
                    <span>Sabtu</span>
                    <span>Sesuaikan jadwal</span>
                </div>

                <div class="contact-hours-row">
                    <span>Minggu dan Hari Libur</span>
                    <span>Sesuaikan jadwal</span>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="contact-faq">
        <div class="contact-container">
            <div class="contact-section-heading">
                <div class="contact-eyebrow" style="justify-content:center;">
                    Pusat Bantuan
                </div>

                <h2>Pertanyaan yang Sering Diajukan</h2>

                <p>
                    Temukan jawaban singkat sebelum mengirimkan pertanyaan
                    kepada pengelola.
                </p>
            </div>

            <div class="contact-faq-list">
                <article class="contact-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Bagaimana cara mengajukan pesanan jahitan?
                    </h3>

                    <p>
                        Kamu dapat melihat katalog dan layanan jahit,
                        kemudian login untuk mengajukan pesanan melalui
                        fitur yang tersedia.
                    </p>
                </article>

                <article class="contact-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Bagaimana jika saya memiliki pertanyaan tentang pesanan?
                    </h3>

                    <p>
                        Sampaikan pertanyaan melalui formulir kontak.
                        Sertakan informasi yang relevan agar pengelola
                        lebih mudah memahami kebutuhanmu.
                    </p>
                </article>

                <article class="contact-faq-item">
                    <h3>
                        <i class="fa-solid fa-circle-question"></i>
                        Apakah formulir kontak langsung mengirim email?
                    </h3>

                    <p>
                        Formulir pada halaman ini diproses melalui route
                        Laravel yang telah ditentukan. Pastikan proses
                        penyimpanan atau pengiriman pesan pada controller
                        sudah dikonfigurasi dengan benar.
                    </p>
                </article>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="contact-cta">
        <div class="contact-cta-inner">
            <div class="contact-cta-icon">
                <i class="fa-solid fa-scissors"></i>
            </div>

            <h2>Mulai Perjalanan Jahitmu</h2>

            <p>
                Jelajahi katalog model dan layanan JAITIN untuk menemukan
                pilihan yang sesuai dengan kebutuhanmu.
            </p>

            <a href="{{ route('user.katalog') }}"
               class="contact-cta-btn">
                <i class="fa-solid fa-shirt"></i>
                Jelajahi Katalog
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </section>

</div>
@endsection
