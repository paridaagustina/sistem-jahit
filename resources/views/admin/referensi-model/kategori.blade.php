
@extends('layouts.admin')

@section('title')
    @if ($kategori === 'kebaya')
        Katalog Kebaya - JAITIN
    @elseif ($kategori === 'dress')
        Katalog Dress - JAITIN
    @else
        Perbaikan Pakaian - JAITIN
    @endif
@endsection

@section('page-title')
    @if ($kategori === 'kebaya')
        Katalog Kebaya
    @elseif ($kategori === 'dress')
        Katalog Dress
    @else
        Perbaikan Pakaian
    @endif
@endsection

@section('page-description', 'Pilih referensi model dan lihat inspirasi jahitan JAITIN.')

@section('styles')
<style>
    .katalog-page {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e5e3;
        --pink-light: #fbf3f1;
        --cream: #fffaf5;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;

        width: 100%;
        padding-bottom: 30px;
        color: var(--ink);
        font-family: inherit;
    }

    .katalog-page *,
    .katalog-page *::before,
    .katalog-page *::after {
        box-sizing: border-box;
    }

    @keyframes katalogFadeUp {
        from {
            opacity: 0;
            transform: translateY(22px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes katalogFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
    }

    @keyframes katalogPulse {
        0%, 100% {
            box-shadow: 0 0 0 0 rgba(255,255,255,.12);
        }
        50% {
            box-shadow: 0 0 0 12px rgba(255,255,255,0);
        }
    }

    @keyframes katalogShine {
        from { transform: translateX(-150%) skewX(-20deg); }
        to { transform: translateX(250%) skewX(-20deg); }
    }

    .katalog-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
        animation: katalogFadeUp .6s ease both;
    }

    .katalog-back {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: var(--pink-dark);
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        transition: .25s ease;
    }

    .katalog-back:hover {
        color: var(--pink-deep);
        transform: translateX(-4px);
    }

    .katalog-back-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: white;
        font-size: 18px;
        transition: .25s ease;
    }

    .katalog-back:hover .katalog-back-icon {
        background: var(--pink-soft);
        border-color: var(--pink);
    }

    .katalog-breadcrumb {
        color: #a18e89;
        font-size: 11px;
    }

    .katalog-breadcrumb strong {
        color: var(--pink-dark);
    }

    .katalog-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 190px;
        overflow: hidden;
        padding: 32px 35px;
        margin-bottom: 25px;
        border-radius: 22px;
        background: linear-gradient(
            115deg,
            #a9747b 0%,
            #b8898d 52%,
            #d6a9a4 100%
        );
        box-shadow: 0 13px 30px rgba(150,105,110,.17);
        animation: katalogFadeUp .7s ease both;
    }

    .katalog-hero::before,
    .katalog-hero::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.17);
        border-radius: 50%;
        pointer-events: none;
    }

    .katalog-hero::before {
        width: 250px;
        height: 250px;
        top: -160px;
        right: 120px;
        animation: katalogFloat 7s ease-in-out infinite;
    }

    .katalog-hero::after {
        width: 190px;
        height: 190px;
        right: -55px;
        bottom: -125px;
        background: rgba(255,255,255,.07);
        animation: katalogFloat 8s ease-in-out infinite reverse;
    }

    .katalog-hero-content {
        position: relative;
        z-index: 1;
        max-width: 680px;
    }

    .katalog-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        margin-bottom: 13px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.15);
        color: #fffaf5;
        font-size: 10px;
        font-weight: 850;
        letter-spacing: 1.2px;
    }

    .katalog-hero h2 {
        margin: 0 0 9px;
        color: #fffaf5;
        font-family: inherit;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.3;
    }

    .katalog-hero p {
        max-width: 580px;
        margin: 0;
        color: rgba(255,250,245,.92);
        font-family: inherit;
        font-size: 13px;
        line-height: 1.8;
    }

    .katalog-brand {
        position: relative;
        z-index: 1;
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 88px;
        height: 88px;
        border: 1px solid rgba(255,255,255,.4);
        border-radius: 25px;
        background: rgba(255,255,255,.17);
        color: #fffaf5;
        font-size: 17px;
        font-weight: 900;
        letter-spacing: 1px;
        animation: katalogPulse 4s ease-in-out infinite;
    }

    .katalog-notice {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 22px 24px;
        margin-bottom: 30px;
        border: 1px solid var(--border);
        border-radius: 17px;
        background: white;
        box-shadow: 0 7px 22px rgba(91,61,58,.045);
        animation: katalogFadeUp .7s ease .12s both;
    }

    .katalog-notice-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 47px;
        height: 47px;
        flex-shrink: 0;
        border-radius: 14px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 22px;
    }

    .katalog-notice-content h3 {
        margin: 1px 0 7px;
        color: var(--ink);
        font-size: 15px;
        font-weight: 850;
    }

    .katalog-notice-content p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.9;
    }

    .katalog-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 19px;
        animation: katalogFadeUp .7s ease .2s both;
    }

    .katalog-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 7px;
        color: var(--ink);
        font-size: 19px;
        font-weight: 900;
        letter-spacing: -.4px;
    }

    .katalog-section-title::before {
        content: "";
        display: block;
        width: 5px;
        height: 24px;
        flex-shrink: 0;
        border-radius: 5px;
        background: var(--pink);
    }

    .katalog-section-description {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.8;
    }

    .katalog-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
        padding: 8px 12px;
        border: 1px solid #ead8d5;
        border-radius: 30px;
        background: var(--pink-light);
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 850;
    }

    .katalog-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .katalog-card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: white;
        box-shadow: 0 5px 18px rgba(91,61,58,.045);
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
        animation: katalogFadeUp .65s ease both;
    }

    .katalog-card:hover {
        transform: translateY(-8px);
        border-color: #d8b7b8;
        box-shadow: 0 17px 35px rgba(126,83,88,.13);
    }

    .katalog-card-link {
        display: flex;
        flex: 1;
        flex-direction: column;
        color: inherit;
        text-decoration: none;
    }

    .katalog-card-link:focus-visible,
    .katalog-action:focus-visible {
        outline: 3px solid var(--pink);
        outline-offset: 3px;
    }

    .katalog-placeholder {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 13px;
        min-height: 195px;
        overflow: hidden;
        padding: 25px;
        background: linear-gradient(145deg, #f8eaea, #f2e1df 55%, #ead3d1);
        color: var(--pink-dark);
        text-align: center;
        transition: .35s ease;
    }

    .katalog-placeholder::before,
    .katalog-placeholder::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(150,105,110,.13);
        border-radius: 50%;
        transition: .45s ease;
    }

    .katalog-placeholder::before {
        width: 180px;
        height: 180px;
        top: -115px;
        left: -60px;
    }

    .katalog-placeholder::after {
        width: 145px;
        height: 145px;
        right: -70px;
        bottom: -85px;
    }

    .katalog-card:hover .katalog-placeholder::before {
        transform: scale(1.2);
    }

    .katalog-card:hover .katalog-placeholder::after {
        transform: scale(1.25);
    }

    .katalog-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 76px;
        height: 76px;
        border: 1px solid rgba(255,255,255,.8);
        border-radius: 24px;
        background: rgba(255,255,255,.65);
        box-shadow: 0 7px 18px rgba(126,83,88,.08);
        font-size: 37px;
        transition: transform .35s ease;
    }

    .katalog-card:hover .katalog-icon {
        transform: translateY(-5px) rotate(-5deg);
    }

    .katalog-placeholder-text {
        position: relative;
        z-index: 1;
        color: var(--pink-deep);
        font-size: 12px;
        font-weight: 800;
        line-height: 1.6;
    }

    .katalog-photo {
        position: relative;
        width: 100%;
        height: 260px;
        overflow: hidden;
        background: #f5e5e3;
    }

    .katalog-photo img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .45s ease;
    }

    .katalog-card:hover .katalog-photo img {
        transform: scale(1.06);
    }

    .katalog-card-content {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 21px 21px 18px;
    }

    .katalog-card-content h3 {
        margin: 0 0 10px;
        color: var(--ink);
        font-size: 16px;
        font-weight: 850;
        line-height: 1.55;
        transition: color .2s ease;
    }

    .katalog-card:hover .katalog-card-content h3 {
        color: var(--pink-dark);
    }

    .katalog-card-content p {
        flex: 1;
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.85;
    }

    .katalog-tag {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        align-self: flex-start;
        padding: 7px 11px;
        margin-top: 16px;
        border: 1px solid #ead8d5;
        border-radius: 30px;
        background: var(--pink-light);
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 800;
    }

    .katalog-tag::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--pink);
    }

    .katalog-action {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 43px;
        overflow: hidden;
        padding: 11px 15px;
        margin: 0 20px 20px;
        border: 1px solid var(--pink);
        border-radius: 10px;
        background: var(--pink);
        color: #fffaf5;
        text-decoration: none;
        text-align: center;
        font-size: 12px;
        font-weight: 850;
        transition: .25s ease;
    }

    .katalog-action::before {
        content: "";
        position: absolute;
        top: -50%;
        left: 0;
        width: 35%;
        height: 200%;
        background: rgba(255,255,255,.17);
        transform: translateX(-150%) skewX(-20deg);
    }

    .katalog-action:hover::before {
        animation: katalogShine .7s ease;
    }

    .katalog-action:hover {
        transform: translateY(-2px);
        border-color: var(--pink-dark);
        background: var(--pink-dark);
        box-shadow: 0 7px 15px rgba(150,105,110,.2);
    }

    .katalog-action span {
        font-size: 17px;
        transition: transform .25s ease;
    }

    .katalog-action:hover span {
        transform: translateX(4px);
    }

    .katalog-empty {
        padding: 45px 25px;
        border: 1px dashed #d8b7b8;
        border-radius: 17px;
        background: white;
        color: var(--muted);
        text-align: center;
        line-height: 1.8;
        animation: katalogFadeUp .6s ease both;
    }

    .katalog-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        margin: 0 auto 15px;
        border-radius: 20px;
        background: var(--pink-soft);
        font-size: 29px;
    }

    .katalog-empty strong {
        display: block;
        margin-bottom: 7px;
        color: var(--ink);
        font-size: 15px;
    }

    .katalog-empty p {
        margin: 0;
        font-size: 12px;
    }

    .katalog-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-top: 20px;
        margin-top: 30px;
        border-top: 1px solid var(--border);
        color: #a18e89;
        font-size: 10px;
        animation: katalogFadeUp .7s ease .4s both;
    }

    .katalog-footer strong {
        color: var(--pink-dark);
        font-weight: 900;
        letter-spacing: .6px;
    }

    @media (max-width: 1100px) {
        .katalog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }
    }

    @media (max-width: 700px) {
        .katalog-hero {
            padding: 27px 23px;
            border-radius: 18px;
        }

        .katalog-hero h2 {
            font-size: 23px;
        }

        .katalog-brand {
            width: 68px;
            height: 68px;
            border-radius: 19px;
            font-size: 14px;
        }

        .katalog-notice {
            padding: 18px;
        }

        .katalog-section-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .katalog-count {
            align-self: flex-start;
        }
    }

    @media (max-width: 550px) {
        .katalog-top {
            align-items: flex-start;
        }

        .katalog-breadcrumb {
            display: none;
        }

        .katalog-hero {
            padding: 25px 20px;
        }

        .katalog-brand {
            display: none;
        }

        .katalog-hero p {
            font-size: 12px;
        }

        .katalog-notice {
            gap: 12px;
        }

        .katalog-notice-icon {
            width: 40px;
            height: 40px;
            font-size: 19px;
        }

        .katalog-notice-content h3 {
            font-size: 14px;
        }

        .katalog-notice-content p {
            font-size: 11px;
        }

        .katalog-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .katalog-placeholder {
            min-height: 175px;
        }

        .katalog-photo {
            height: 230px;
        }

        .katalog-card-content {
            padding: 19px;
        }

        .katalog-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .katalog-page *,
        .katalog-page *::before,
        .katalog-page *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }
    }
</style>
@endsection

@section('content')

@php
    $daftarJenis = [
        'kebaya' => [
            [
                'slug' => 'kebaya-klasik',
                'nama' => 'Kebaya Klasik',
                'deskripsi' => 'Kumpulan referensi kebaya klasik untuk inspirasi jahitan.',
                'ikon' => '🪡',
            ],
            [
                'slug' => 'kebaya-modern',
                'nama' => 'Kebaya Modern',
                'deskripsi' => 'Kumpulan foto kebaya modern dengan beragam desain dan detail.',
                'ikon' => '👗',
            ],
            [
                'slug' => 'kebaya-minimalis',
                'nama' => 'Kebaya Minimalis',
                'deskripsi' => 'Referensi kebaya minimalis dengan desain sederhana dan elegan.',
                'ikon' => '🌷',
            ],
        ],

        'dress' => [
            [
                'slug' => 'dress-pesta',
                'nama' => 'Dress Pesta',
                'deskripsi' => 'Kumpulan referensi dress untuk acara pesta.',
                'ikon' => '✨',
            ],
            [
                'slug' => 'dress-formal',
                'nama' => 'Dress Formal',
                'deskripsi' => 'Referensi dress formal untuk acara resmi.',
                'ikon' => '👗',
            ],
            [
                'slug' => 'dress-casual',
                'nama' => 'Dress Casual',
                'deskripsi' => 'Kumpulan referensi dress untuk gaya sehari-hari.',
                'ikon' => '🌸',
            ],
        ],
    ];

    $pilihanJenis = $daftarJenis[$kategori] ?? [];
    $isPerbaikan = $kategori === 'perbaikan';
@endphp

<div class="katalog-page">

    <div class="katalog-top">
        <a class="katalog-back" href="{{ route('admin.referensi-model.index') }}">
            <span class="katalog-back-icon">&larr;</span>
            Kembali ke Referensi Model
        </a>

        <div class="katalog-breadcrumb">
            Referensi Model /
            <strong>
                @if ($kategori === 'kebaya')
                    Kebaya
                @elseif ($kategori === 'dress')
                    Dress
                @else
                    Perbaikan Pakaian
                @endif
            </strong>
        </div>
    </div>

    <header class="katalog-hero">
        <div class="katalog-hero-content">
            <div class="katalog-label">
                <span>✦</span>
                JAITIN · MODEL COLLECTION
            </div>

            <h2>
                @if ($kategori === 'kebaya')
                    Katalog Kebaya
                @elseif ($kategori === 'dress')
                    Katalog Dress
                @else
                    Galeri Perbaikan Pakaian
                @endif
            </h2>

            <p>
                @if ($isPerbaikan)
                    Lihat berbagai foto referensi perbaikan pakaian yang tersedia
                    sebagai inspirasi layanan jahit JAITIN.
                @else
                    Temukan inspirasi model {{ $kategori }} JAITIN.
                    Pilih jenis model untuk melihat galeri referensi lebih lanjut.
                @endif
            </p>
        </div>

        <div class="katalog-brand">JAITIN</div>
    </header>

    <section class="katalog-notice">
        <div class="katalog-notice-icon">✧</div>

        <div class="katalog-notice-content">
            <h3>
                @if ($isPerbaikan)
                    Referensi Perbaikan Pakaian
                @elseif ($kategori === 'kebaya')
                    Pilihan Jenis Kebaya
                @else
                    Pilihan Jenis Dress
                @endif
            </h3>

            <p>
                @if ($isPerbaikan)
                    Seluruh foto referensi perbaikan pakaian ditampilkan langsung
                    dalam satu galeri. Referensi dapat berupa mengecilkan pakaian,
                    memendekkan pakaian, mengganti resleting, dan jenis perbaikan lainnya.
                @elseif ($kategori === 'kebaya')
                    Pilih Kebaya Klasik, Kebaya Modern, atau Kebaya Minimalis.
                    Setiap pilihan membuka galeri foto khusus untuk jenis tersebut.
                @else
                    Pilih Dress Pesta, Dress Formal, atau Dress Casual untuk
                    melihat kumpulan foto referensi masing-masing.
                @endif
            </p>
        </div>
    </section>

    @if ($isPerbaikan)

        {{-- GALERI LANGSUNG PERBAIKAN PAKAIAN --}}

        <div class="katalog-section-heading">
            <div>
                <h3 class="katalog-section-title">
                    Galeri Referensi Perbaikan Pakaian
                </h3>

                <p class="katalog-section-description">
                    Seluruh foto referensi perbaikan pakaian ditampilkan di bawah ini.
                </p>
            </div>

            <span class="katalog-count">
                ✦ {{ $referensiModels->count() }} Referensi
            </span>
        </div>

        @if ($referensiModels->count() > 0)

            <div class="katalog-grid">

                @foreach ($referensiModels as $referensi)
                    <article class="katalog-card">

                        <div class="katalog-photo">
                            <img
                                src="{{ asset('storage/' . $referensi->foto) }}"
                                alt="{{ $referensi->nama_model }}"
                                loading="lazy"
                            >
                        </div>

                        <div class="katalog-card-content">
                            <h3>{{ $referensi->nama_model }}</h3>

                            <p>
                                {{ $referensi->deskripsi ?: 'Referensi perbaikan pakaian JAITIN.' }}
                            </p>

                            <span class="katalog-tag">
                                Perbaikan Pakaian
                            </span>
                        </div>

                    </article>
                @endforeach

            </div>

        @else

            <div class="katalog-empty">
                <div class="katalog-empty-icon">✧</div>

                <strong>Belum Ada Referensi Perbaikan Pakaian</strong>

                <p>
                    Referensi foto perbaikan pakaian yang aktif akan ditampilkan
                    di halaman ini setelah ditambahkan oleh admin.
                </p>
            </div>

        @endif

    @else

        {{-- PILIHAN JENIS KEBAYA DAN DRESS --}}

        <div class="katalog-section-heading">
            <div>
                <h3 class="katalog-section-title">
                    {{ $kategori === 'kebaya' ? 'Pilihan Model Kebaya' : 'Pilihan Model Dress' }}
                </h3>

                <p class="katalog-section-description">
                    Klik salah satu kartu untuk membuka galeri jenis model yang dipilih.
                </p>
            </div>

            <span class="katalog-count">
                ✦ {{ count($pilihanJenis) }} Pilihan Model
            </span>
        </div>

        @if (count($pilihanJenis) > 0)

            <div class="katalog-grid">

                @foreach ($pilihanJenis as $jenis)
                    <article class="katalog-card">

                        <a
                            class="katalog-card-link"
                            href="{{ route('admin.referensi-model.jenis', [
                                'kategori' => $kategori,
                                'jenis' => $jenis['slug']
                            ]) }}"
                        >
                            <div class="katalog-placeholder">
                                <span class="katalog-icon">
                                    {{ $jenis['ikon'] }}
                                </span>

                                <span class="katalog-placeholder-text">
                                    Galeri {{ $jenis['nama'] }}
                                </span>
                            </div>

                            <div class="katalog-card-content">
                                <h3>{{ $jenis['nama'] }}</h3>

                                <p>{{ $jenis['deskripsi'] }}</p>

                                <span class="katalog-tag">
                                    Referensi Model
                                </span>
                            </div>
                        </a>

                        <a
                            class="katalog-action"
                            href="{{ route('admin.referensi-model.jenis', [
                                'kategori' => $kategori,
                                'jenis' => $jenis['slug']
                            ]) }}"
                        >
                            Lihat Galeri
                            <span>&rarr;</span>
                        </a>

                    </article>
                @endforeach

            </div>

        @else

            <div class="katalog-empty">
                <div class="katalog-empty-icon">✧</div>

                <strong>Kategori tidak ditemukan.</strong>

                <p>
                    Silakan kembali ke halaman Referensi Model dan pilih kategori yang tersedia.
                </p>
            </div>

        @endif

    @endif

    <footer class="katalog-footer">
        <span>
            © {{ date('Y') }} <strong>JAITIN</strong> · Sistem Manajemen Jahit
        </span>

        <span>
            Inspirasi model dan layanan jahit dalam satu tempat.
        </span>
    </footer>

</div>

@endsection
