
@extends('layouts.pelanggan')

@section('title', 'Riwayat Revisi - JAITIN')
@section('page-title', 'Riwayat Revisi')
@section('page-description', 'Lihat perkembangan revisi dan dokumentasi perubahan pesanan jahitmu.')

@section('styles')
<style>
    .riwayat-revisi {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e5e3;
        --cream: #fffaf5;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;

        color: var(--ink);
        display: flex;
        flex-direction: column;
        gap: 25px;
        padding-bottom: 25px;
        animation: revisiFade .6s ease both;
    }

    .riwayat-revisi *,
    .riwayat-revisi *::before,
    .riwayat-revisi *::after {
        box-sizing: border-box;
    }

    @keyframes revisiFade {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes revisiHeroEnter {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes revisiTextEnter {
        from { opacity: 0; transform: translateX(-15px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes revisiIconEnter {
        from { opacity: 0; transform: translateY(12px) rotate(-15deg) scale(.85); }
        to { opacity: 1; transform: translateY(0) rotate(-5deg) scale(1); }
    }

    @keyframes revisiFloat {
        0%, 100% { transform: translateY(0) rotate(-5deg); }
        50% { transform: translateY(-7px) rotate(-2deg); }
    }

    @keyframes revisiCircle {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(-10px, 9px) scale(1.06); }
    }

    /* BANNER */
    .revisi-banner {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 180px;
        padding: 32px 36px;
        border-radius: 22px;
        background: linear-gradient(115deg, #a9747b 0%, #b8898d 52%, #d6a9a4 100%);
        color: white;
        box-shadow: 0 12px 30px rgba(150, 105, 110, .16);
        animation: revisiHeroEnter .7s ease both;
    }

    .revisi-banner::before,
    .revisi-banner::after {
        content: "";
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        background: rgba(255,255,255,.09);
        pointer-events: none;
        animation: revisiCircle 7s ease-in-out infinite;
    }

    .revisi-banner::before {
        width: 240px;
        height: 240px;
        right: 70px;
        top: -150px;
    }

    .revisi-banner::after {
        width: 180px;
        height: 180px;
        right: -45px;
        bottom: -115px;
        animation-delay: 1.5s;
    }

    .revisi-banner-content {
        position: relative;
        z-index: 1;
        max-width: 650px;
        animation: revisiTextEnter .8s .12s ease both;
    }

    .revisi-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 13px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        color: white;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .revisi-banner h2 {
        margin: 0 0 10px;
        color: #fffaf5;
        font-family: inherit;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 900;
        line-height: 1.3;
        letter-spacing: -.04em;
    }

    .revisi-banner p {
        max-width: 570px;
        margin: 0;
        color: rgba(255,250,245,.91);
        font-family: inherit;
        font-size: .87rem;
        line-height: 1.8;
    }

    .revisi-banner-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 100px;
        height: 100px;
        border: 1px solid rgba(255,255,255,.28);
        border-radius: 28px;
        background: rgba(255,255,255,.15);
        color: white;
        font-size: 43px;
        transform: rotate(-5deg);
        box-shadow: 0 10px 25px rgba(91, 56, 61, .08);
        animation: revisiIconEnter .8s .25s ease both,
                   revisiFloat 4s 1s ease-in-out infinite;
    }

    /* SECTION INTRO */
    .revisi-intro {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .revisi-intro h3 {
        margin: 0;
        color: var(--ink);
        font-size: 17px;
        font-weight: 750;
    }

    .revisi-intro p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .revisi-total {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border: 1px solid #eddbd9;
        border-radius: 30px;
        background: #faf0ee;
        color: var(--pink-dark);
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* CARD */
    .revisi-list {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .revisi-card {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: #fffdfb;
        box-shadow: 0 5px 18px rgba(73, 57, 54, .035);
        transition: transform .25s ease, box-shadow .25s ease;
        animation: revisiFade .6s ease both;
    }

    .revisi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(73, 57, 54, .075);
    }

    .revisi-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 22px 25px;
        border-bottom: 1px solid #f0e7e2;
        background: linear-gradient(110deg, #fffaf7, #fffdfb);
    }

    .revisi-card-title {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .revisi-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 45px;
        height: 45px;
        border-radius: 14px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 20px;
    }

    .revisi-card-title small {
        display: block;
        margin-bottom: 5px;
        color: var(--muted);
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .5px;
    }

    .revisi-card-header h5 {
        margin: 0;
        color: var(--ink);
        font-size: 15px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .revisi-id {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 13px;
        border: 1px solid #eddbd9;
        border-radius: 30px;
        background: #f8e8e6;
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .revisi-card-body {
        padding: 24px 25px 25px;
    }

    /* INFORMASI REVISI */
    .revisi-subheading {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 15px;
        color: var(--ink);
        font-size: 13px;
        font-weight: 750;
    }

    .revisi-subheading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 9px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 13px;
    }

    .revisi-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .revisi-info {
        min-width: 0;
        padding: 16px;
        border: 1px solid #f0e6e2;
        border-radius: 13px;
        background: #fffaf7;
        transition: border-color .2s ease, background .2s ease, transform .2s ease;
    }

    .revisi-info:hover {
        border-color: #e3c5c4;
        background: #fff8f6;
        transform: translateY(-2px);
    }

    .revisi-label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        color: #a18d87;
        font-size: 10px;
        font-weight: 600;
    }

    .revisi-value {
        color: #594641;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    /* STATUS */
    .revisi-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 750;
        line-height: 1.2;
    }

    .revisi-status::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-selesai {
        border: 1px solid #d4e9d8;
        background: #eaf6ed;
        color: #378052;
    }

    .status-dikerjakan {
        border: 1px solid #d7e5f8;
        background: #edf4ff;
        color: #3269b2;
    }

    .status-menunggu {
        border: 1px solid #f0dfc4;
        background: #fff5e4;
        color: #a66b13;
    }

    /* KETERANGAN */
    .revisi-keterangan {
        padding: 18px;
        margin-top: 22px;
        border: 1px solid #f0e5df;
        border-radius: 14px;
        background: #fcf7f3;
    }

    .revisi-keterangan-block + .revisi-keterangan-block {
        padding-top: 15px;
        margin-top: 15px;
        border-top: 1px solid #eee3dc;
    }

    .revisi-keterangan .revisi-value {
        font-size: 12px;
        font-weight: 500;
        line-height: 1.9;
        white-space: pre-line;
    }

    /* FOTO */
    .foto-section {
        margin-top: 25px;
    }

    .foto-section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .foto-section-heading h6 {
        margin: 0;
        color: var(--ink);
        font-size: 13px;
        font-weight: 750;
    }

    .foto-section-heading p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 10px;
    }

    .foto-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border-radius: 11px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 15px;
    }

    .foto-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .foto-card {
        min-width: 0;
        padding: 13px;
        border: 1px solid #eee2dd;
        border-radius: 15px;
        background: #fff;
        transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .foto-card:hover {
        border-color: #dcbabb;
        box-shadow: 0 7px 18px rgba(73, 57, 54, .05);
        transform: translateY(-2px);
    }

    .foto-card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        color: var(--ink);
        font-size: 11px;
        font-weight: 750;
    }

    .foto-card-title span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 25px;
        height: 25px;
        border-radius: 8px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 12px;
    }

    .foto-preview-link {
        display: block;
        overflow: hidden;
        border-radius: 11px;
        background: #f8eeee;
    }

    .foto-preview {
        display: block;
        width: 100%;
        height: 250px;
        object-fit: cover;
        background: #f8eeee;
        cursor: pointer;
        transition: transform .35s ease, opacity .25s ease;
    }

    .foto-preview:hover {
        transform: scale(1.035);
        opacity: .92;
    }

    .foto-kosong {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 250px;
        padding: 15px;
        border: 1px dashed #e7cbd1;
        border-radius: 11px;
        background: #fff8f8;
        color: #a18b90;
        text-align: center;
    }

    .foto-kosong-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        margin-bottom: 12px;
        border-radius: 15px;
        background: #f5e8e6;
        font-size: 22px;
    }

    .foto-kosong strong {
        color: #806b70;
        font-size: 11px;
    }

    .foto-kosong small {
        margin-top: 5px;
        font-size: 9px;
    }

    /* EMPTY STATE */
    .revisi-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 55px 22px;
        border: 1px dashed #e5d5cf;
        border-radius: 19px;
        background: #fffdfb;
        text-align: center;
        animation: revisiFade .6s ease both;
    }

    .revisi-empty-icon {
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

    .revisi-empty h5 {
        margin: 0 0 9px;
        color: var(--ink);
        font-size: 16px;
        font-weight: 750;
    }

    .revisi-empty p {
        max-width: 400px;
        margin: 0 0 22px;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.9;
    }

    .btn-revisi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 19px;
        border: 1px solid var(--pink);
        border-radius: 10px;
        background: var(--pink);
        color: #fff !important;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all .25s ease;
    }

    .btn-revisi:hover {
        border-color: var(--pink-dark);
        background: var(--pink-dark);
        transform: translateY(-2px);
        box-shadow: 0 7px 16px rgba(150, 105, 110, .2);
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .revisi-banner {
            padding: 28px;
        }

        .revisi-card-header {
            padding: 20px;
        }

        .revisi-card-body {
            padding: 21px;
        }
    }

    @media (max-width: 650px) {
        .riwayat-revisi {
            gap: 19px;
        }

        .revisi-banner {
            min-height: auto;
            padding: 25px 22px;
            border-radius: 18px;
        }

        .revisi-banner h2 {
            font-size: 22px;
        }

        .revisi-banner p {
            font-size: 11px;
        }

        .revisi-banner-icon {
            width: 65px;
            height: 65px;
            border-radius: 19px;
            font-size: 29px;
        }

        .revisi-intro h3 {
            font-size: 15px;
        }

        .revisi-card {
            border-radius: 16px;
        }

        .revisi-card-header {
            padding: 17px;
        }

        .revisi-card-body {
            padding: 17px;
        }

        .revisi-grid,
        .foto-grid {
            grid-template-columns: 1fr;
        }

        .foto-preview,
        .foto-kosong {
            height: 230px;
        }
    }

    @media (max-width: 420px) {
        .revisi-banner-icon {
            display: none;
        }

        .revisi-card-header {
            align-items: flex-start;
        }

        .revisi-card-title {
            gap: 9px;
        }

        .revisi-card-icon {
            width: 38px;
            height: 38px;
        }

        .revisi-card-header h5 {
            font-size: 13px;
        }

        .revisi-id {
            padding: 7px 9px;
            font-size: 9px;
        }

        .revisi-card-body {
            padding: 14px;
        }

        .revisi-info {
            padding: 13px;
        }

        .revisi-total {
            padding: 7px 10px;
            font-size: 9px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .riwayat-revisi,
        .revisi-banner,
        .revisi-banner-content,
        .revisi-banner-icon,
        .revisi-banner::before,
        .revisi-banner::after,
        .revisi-card,
        .revisi-info,
        .foto-card,
        .foto-preview,
        .btn-revisi,
        .revisi-empty {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endsection

@section('content')

<div class="riwayat-revisi">

    {{-- BANNER --}}
    <div class="revisi-banner">
        <div class="revisi-banner-content">
            <div class="revisi-eyebrow">
                <span>✦</span>
                <span>JAITIN CUSTOMER AREA</span>
            </div>

            <h2>Riwayat Revisi Pesanan</h2>

            <p>
                Pantau setiap perkembangan revisi pesanan jahitmu
                melalui informasi status, keterangan perubahan,
                serta dokumentasi foto sebelum dan sesudah revisi.
            </p>
        </div>

        <div class="revisi-banner-icon">🧵</div>
    </div>

    @if(isset($revisi) && $revisi->count() > 0)

        {{-- JUDUL DAFTAR --}}
        <div class="revisi-intro">
            <div>
                <h3>Daftar Riwayat Revisi</h3>
                <p>Informasi perubahan pada pesanan jahit Anda.</p>
            </div>

            <div class="revisi-total">
                <span>✦</span>
                {{ $revisi->count() }} Revisi
            </div>
        </div>

        <div class="revisi-list">

            @foreach($revisi as $item)

                <div class="revisi-card">

                    {{-- HEADER KARTU --}}
                    <div class="revisi-card-header">

                        <div class="revisi-card-title">
                            <div class="revisi-card-icon">🪡</div>

                            <div>
                                <small>JENIS PESANAN</small>
                                <h5>
                                    {{ $item->pesanan->jenis_pakaian ?? 'Pesanan Jahit' }}
                                </h5>
                            </div>
                        </div>

                        <span class="revisi-id">
                            Revisi #{{ $item->id_revisi }}
                        </span>

                    </div>

                    <div class="revisi-card-body">

                        {{-- INFORMASI REVISI --}}
                        <h6 class="revisi-subheading">
                            <span class="revisi-subheading-icon">📋</span>
                            Informasi Revisi
                        </h6>

                        <div class="revisi-grid">

                            <div class="revisi-info">
                                <div class="revisi-label">Nomor Pesanan</div>
                                <div class="revisi-value">
                                    #{{ $item->id_pesanan }}
                                </div>
                            </div>

                            <div class="revisi-info">
                                <div class="revisi-label">Tanggal Revisi</div>
                                <div class="revisi-value">
                                    {{ $item->tanggal_revisi
                                        ? \Carbon\Carbon::parse($item->tanggal_revisi)->format('d-m-Y H:i')
                                        : 'Belum tersedia' }}
                                </div>
                            </div>

                            <div class="revisi-info">
                                <div class="revisi-label">Biaya Revisi</div>
                                <div class="revisi-value">
                                    {{ $item->biaya_revisi !== null
                                        ? 'Rp ' . number_format((float) $item->biaya_revisi, 0, ',', '.')
                                        : 'Belum ditentukan' }}
                                </div>
                            </div>

                            <div class="revisi-info">
                                <div class="revisi-label">Batas Waktu Revisi</div>
                                <div class="revisi-value">
                                    {{ $item->batas_waktu_revisi
                                        ? \Carbon\Carbon::parse($item->batas_waktu_revisi)->format('d-m-Y')
                                        : 'Belum ditentukan' }}
                                </div>
                            </div>

                            <div class="revisi-info">
                                <div class="revisi-label">Status Revisi</div>

                                @php
                                    $status = strtolower(trim($item->status_revisi ?? 'menunggu'));

                                    $statusClass = match ($status) {
                                        'selesai' => 'status-selesai',
                                        'sedang dikerjakan' => 'status-dikerjakan',
                                        default => 'status-menunggu',
                                    };
                                @endphp

                                <span class="revisi-status {{ $statusClass }}">
                                    {{ $item->status_revisi ?? 'Menunggu' }}
                                </span>
                            </div>

                        </div>

                        {{-- KETERANGAN REVISI --}}
                        <div class="revisi-keterangan">

                            <div class="revisi-keterangan-block">
                                <div class="revisi-label">Keterangan Revisi</div>

                                <div class="revisi-value">
                                    {{ $item->keterangan ?: 'Belum ada keterangan revisi.' }}
                                </div>
                            </div>

                            @if(!empty($item->alasan_revisi))
                                <div class="revisi-keterangan-block">
                                    <div class="revisi-label">Alasan Revisi</div>

                                    <div class="revisi-value">
                                        {{ $item->alasan_revisi }}
                                    </div>
                                </div>
                            @endif

                        </div>

                        {{-- DOKUMENTASI FOTO --}}
                        <div class="foto-section">

                            <div class="foto-section-heading">
                                <div class="foto-section-icon">📷</div>

                                <div>
                                    <h6>Dokumentasi Revisi</h6>
                                    <p>Perbandingan kondisi sebelum dan sesudah revisi.</p>
                                </div>
                            </div>

                            <div class="foto-grid">

                                {{-- FOTO SEBELUM --}}
                                <div class="foto-card">

                                    <div class="foto-card-title">
                                        <span>1</span>
                                        Foto Sebelum Revisi
                                    </div>

                                    @if($item->foto_sebelum)

                                        <a
                                            href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->foto_sebelum) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="foto-preview-link"
                                        >
                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->foto_sebelum) }}"
                                                alt="Foto sebelum revisi"
                                                class="foto-preview"
                                                loading="lazy"
                                            >
                                        </a>

                                    @else

                                        <div class="foto-kosong">
                                            <div class="foto-kosong-icon">📷</div>
                                            <strong>Foto belum tersedia</strong>
                                            <small>Dokumentasi sebelum revisi belum diunggah.</small>
                                        </div>

                                    @endif

                                </div>

                                {{-- FOTO SESUDAH --}}
                                <div class="foto-card">

                                    <div class="foto-card-title">
                                        <span>2</span>
                                        Foto Sesudah Revisi
                                    </div>

                                    @if($item->foto_sesudah)

                                        <a
                                            href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->foto_sesudah) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="foto-preview-link"
                                        >
                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->foto_sesudah) }}"
                                                alt="Foto sesudah revisi"
                                                class="foto-preview"
                                                loading="lazy"
                                            >
                                        </a>

                                    @else

                                        <div class="foto-kosong">
                                            <div class="foto-kosong-icon">📷</div>
                                            <strong>Foto belum tersedia</strong>
                                            <small>Dokumentasi sesudah revisi belum diunggah.</small>
                                        </div>

                                    @endif

                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            @endforeach

        </div>

    @else

        {{-- EMPTY STATE --}}
        <div class="revisi-empty">

            <div class="revisi-empty-icon">🧵</div>

            <h5>Belum Ada Riwayat Revisi</h5>

            <p>
                Saat ini belum ada revisi yang tercatat pada pesananmu.
                Jika nantinya terdapat proses revisi, seluruh informasi
                dan dokumentasinya akan ditampilkan di halaman ini.
            </p>

            <a
                href="{{ route('pelanggan.pesanan.index') }}"
                class="btn-revisi"
            >
                <span>←</span>
                Lihat Pesanan Saya
            </a>

        </div>

    @endif

</div>

@endsection
