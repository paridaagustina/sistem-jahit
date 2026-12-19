
@extends('layouts.pelanggan')

@section('title', 'Riwayat Revisi - JAITIN')
@section('page-title', 'Riwayat Revisi')
@section('page-description', 'Lihat perkembangan revisi dan dokumentasi perubahan pesanan jahitmu.')

@section('styles')
<style>
    .riwayat-revisi {
        --pink: #b87983;
        --pink-dark: #96636f;
        --pink-deep: #80515f;
        --pink-soft: #f8e9e9;
        --mauve: #94718f;
        --mauve-soft: #f0e9f3;
        --peach: #e8b49f;
        --peach-soft: #fff0e8;
        --gold: #c9a75e;
        --gold-soft: #fbf4df;
        --cream: #fffaf5;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;

        display: flex;
        flex-direction: column;
        gap: 25px;
        padding-bottom: 25px;
        color: var(--ink);
        animation: revisiFade .6s ease both;
    }

    .riwayat-revisi *,
    .riwayat-revisi *::before,
    .riwayat-revisi *::after {
        box-sizing: border-box;
    }

    .riwayat-revisi .material-symbols-rounded {
        font-size: inherit;
        line-height: 1;
        vertical-align: middle;
        font-weight: normal;
        font-style: normal;
        font-variation-settings:
            'FILL' 0,
            'wght' 500,
            'GRAD' 0,
            'opsz' 24;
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
        min-height: 190px;
        padding: 34px 38px;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 23px;
        background:
            radial-gradient(circle at 85% 15%, rgba(255,255,255,.2), transparent 25%),
            linear-gradient(115deg, #a66f7c 0%, #b87983 40%, #a486a5 75%, #c49b9b 100%);
        color: white;
        box-shadow: 0 14px 32px rgba(150, 105, 110, .18);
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
        margin-bottom: 14px;
        padding: 8px 13px;
        border: 1px solid rgba(255,255,255,.27);
        border-radius: 30px;
        background: rgba(255,255,255,.14);
        color: white;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: 1px;
    }

    .revisi-eyebrow .material-symbols-rounded {
        color: #ffe5b2;
        font-size: 15px;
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
        color: rgba(255,250,245,.93);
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
        width: 105px;
        height: 105px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        background: linear-gradient(145deg, rgba(255,255,255,.22), rgba(255,255,255,.08));
        color: #fff5e9;
        font-size: 48px;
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
        font-weight: 800;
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
        padding: 10px 15px;
        border: 1px solid #e7d9eb;
        border-radius: 30px;
        background: linear-gradient(120deg, #f4ebf5, #faf0ee);
        color: var(--mauve);
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .revisi-total .material-symbols-rounded {
        color: var(--pink);
        font-size: 16px;
    }

    /* LIST DAN CARD */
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
        background:
            linear-gradient(105deg, #fff4f1 0%, #f8f0f5 55%, #fffaf0 100%);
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
        width: 47px;
        height: 47px;
        border: 1px solid #edd9dc;
        border-radius: 15px;
        background: linear-gradient(145deg, #f9e7e8, #f1e6f2);
        color: var(--pink-dark);
        font-size: 23px;
        box-shadow: 0 4px 10px rgba(150, 105, 110, .06);
    }

    .revisi-card-title small {
        display: block;
        margin-bottom: 5px;
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .6px;
    }

    .revisi-card-header h5 {
        margin: 0;
        color: var(--ink);
        font-size: 15px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .revisi-id {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 8px 13px;
        border: 1px solid #ead8e9;
        border-radius: 30px;
        background: linear-gradient(120deg, #f3e8f3, #fceced);
        color: var(--mauve);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .revisi-card-body {
        padding: 25px;
    }

    /* SUBHEADING */
    .revisi-subheading {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 16px;
        color: var(--ink);
        font-size: 13px;
        font-weight: 800;
    }

    .revisi-subheading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: linear-gradient(145deg, #f8e8e8, #f0e8f3);
        color: var(--pink-dark);
        font-size: 17px;
    }

    /* INFORMASI */
    .revisi-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .revisi-info {
        position: relative;
        min-width: 0;
        padding: 17px;
        border: 1px solid #f0e6e2;
        border-radius: 14px;
        background: #fffaf7;
        transition: border-color .2s ease, background .2s ease, transform .2s ease;
    }

    .revisi-info:nth-child(4n + 1) {
        background: linear-gradient(135deg, #fff8f7, #fffdfb);
        border-color: #f0e0df;
    }

    .revisi-info:nth-child(4n + 2) {
        background: linear-gradient(135deg, #faf6fc, #fffdfb);
        border-color: #e9dfed;
    }

    .revisi-info:nth-child(4n + 3) {
        background: linear-gradient(135deg, #fff8ef, #fffdfb);
        border-color: #f0e5d4;
    }

    .revisi-info:nth-child(4n + 4) {
        background: linear-gradient(135deg, #f6f8f3, #fffdfb);
        border-color: #e2e9dd;
    }

    .revisi-info:hover {
        border-color: #dcbabb;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(73, 57, 54, .035);
    }

    .revisi-label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        color: #9b8581;
        font-size: 10px;
        font-weight: 700;
    }

    .revisi-value {
        color: #594641;
        font-size: 12px;
        font-weight: 750;
        line-height: 1.7;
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
        font-weight: 800;
        line-height: 1.2;
    }

    .revisi-status::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        box-shadow: 0 0 0 3px rgba(255,255,255,.5);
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
        position: relative;
        overflow: hidden;
        padding: 19px;
        margin-top: 22px;
        border: 1px solid #eddfdf;
        border-radius: 15px;
        background: linear-gradient(120deg, #fff7f4 0%, #faf5fa 100%);
    }

    .revisi-keterangan::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(180deg, var(--pink), var(--mauve), var(--peach));
    }

    .revisi-keterangan-block + .revisi-keterangan-block {
        padding-top: 15px;
        margin-top: 15px;
        border-top: 1px solid #eee3e8;
    }

    .revisi-keterangan .revisi-value {
        font-size: 12px;
        font-weight: 500;
        line-height: 1.9;
        white-space: pre-line;
    }

    /* DOKUMENTASI FOTO */
    .foto-section {
        margin-top: 26px;
    }

    .foto-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 16px;
    }

    .foto-section-heading h6 {
        margin: 0;
        color: var(--ink);
        font-size: 13px;
        font-weight: 800;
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
        width: 38px;
        height: 38px;
        border: 1px solid #ebdce8;
        border-radius: 12px;
        background: linear-gradient(145deg, #f6e8f1, #fff0e9);
        color: var(--mauve);
        font-size: 19px;
    }

    .foto-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .foto-card {
        min-width: 0;
        padding: 14px;
        border: 1px solid #eee2dd;
        border-radius: 16px;
        background: #fff;
        transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .foto-card:hover {
        border-color: #dcbabb;
        box-shadow: 0 7px 18px rgba(73, 57, 54, .06);
        transform: translateY(-2px);
    }

    .foto-card-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 13px;
        color: var(--ink);
        font-size: 11px;
        font-weight: 800;
    }

    .foto-card-title span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 27px;
        height: 27px;
        border-radius: 9px;
        background: linear-gradient(145deg, #f8e7e9, #f1e8f4);
        color: var(--pink-dark);
        font-size: 12px;
        font-weight: 800;
    }

    .foto-card:nth-child(2) .foto-card-title span {
        background: linear-gradient(145deg, #fcebdc, #f9e9ed);
        color: #a66d57;
    }

    .foto-preview-link {
        display: block;
        overflow: hidden;
        border-radius: 12px;
        background: #f8eeee;
        outline-offset: 3px;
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
        border-radius: 12px;
        background: linear-gradient(145deg, #fff8f8, #faf5fa);
        color: #a18b90;
        text-align: center;
    }

    .foto-kosong-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        margin-bottom: 12px;
        border-radius: 17px;
        background: linear-gradient(145deg, #f5e5e8, #eee7f2);
        color: var(--pink-dark);
        font-size: 24px;
    }

    .foto-kosong strong {
        color: #806b70;
        font-size: 11px;
    }

    .foto-kosong small {
        margin-top: 5px;
        font-size: 9px;
        line-height: 1.6;
    }

    /* EMPTY STATE */
    .revisi-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 58px 22px;
        border: 1px dashed #e5d5cf;
        border-radius: 20px;
        background:
            radial-gradient(circle at 15% 10%, rgba(232,180,159,.10), transparent 30%),
            radial-gradient(circle at 90% 90%, rgba(148,113,143,.09), transparent 30%),
            #fffdfb;
        text-align: center;
        animation: revisiFade .6s ease both;
    }

    .revisi-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 82px;
        height: 82px;
        margin-bottom: 18px;
        border: 1px solid #eddde7;
        border-radius: 25px;
        background: linear-gradient(145deg, #f8e7e9, #f0e9f4, #fff0e7);
        color: var(--pink-dark);
        font-size: 36px;
    }

    .revisi-empty h5 {
        margin: 0 0 9px;
        color: var(--ink);
        font-size: 16px;
        font-weight: 800;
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
        gap: 9px;
        padding: 12px 20px;
        border: 1px solid var(--pink);
        border-radius: 11px;
        background: linear-gradient(120deg, var(--pink-dark), var(--mauve));
        color: #fff !important;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none !important;
        box-shadow: 0 6px 15px rgba(150, 105, 110, .15);
        transition: all .25s ease;
    }

    .btn-revisi:hover {
        border-color: var(--pink-deep);
        background: linear-gradient(120deg, var(--pink-deep), #80617f);
        transform: translateY(-2px);
        box-shadow: 0 9px 19px rgba(150, 105, 110, .22);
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
            width: 68px;
            height: 68px;
            border-radius: 19px;
            font-size: 31px;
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
            width: 39px;
            height: 39px;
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
            padding: 14px;
        }

        .revisi-total {
            padding: 8px 10px;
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
                <span class="material-symbols-rounded">auto_awesome</span>
                <span>JAITIN CUSTOMER AREA</span>
            </div>

            <h2>Riwayat Revisi Pesanan</h2>

            <p>
                Pantau setiap perkembangan revisi pesanan jahitmu
                melalui informasi status, keterangan perubahan,
                serta dokumentasi foto sebelum dan sesudah revisi.
            </p>
        </div>

        <div class="revisi-banner-icon">
            <span class="material-symbols-rounded">design_services</span>
        </div>
    </div>

    @if(isset($revisi) && $revisi->count() > 0)

        {{-- JUDUL DAFTAR --}}
        <div class="revisi-intro">
            <div>
                <h3>Daftar Riwayat Revisi</h3>
                <p>Informasi perubahan pada pesanan jahit Anda.</p>
            </div>

            <div class="revisi-total">
                <span class="material-symbols-rounded">history</span>
                {{ $revisi->count() }} Revisi
            </div>
        </div>

        <div class="revisi-list">

            @foreach($revisi as $item)

                <div class="revisi-card">

                    {{-- HEADER KARTU --}}
                    <div class="revisi-card-header">

                        <div class="revisi-card-title">
                            <div class="revisi-card-icon">
                                <span class="material-symbols-rounded">content_cut</span>
                            </div>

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
                            <span class="revisi-subheading-icon">
                                <span class="material-symbols-rounded">description</span>
                            </span>
                            Informasi Revisi
                        </h6>

                        <div class="revisi-grid">

                            <div class="revisi-info">
                                <div class="revisi-label">
                                    <span class="material-symbols-rounded">receipt_long</span>
                                    Nomor Pesanan
                                </div>
                                <div class="revisi-value">
                                    #{{ $item->id_pesanan }}
                                </div>
                            </div>

                            <div class="revisi-info">
                                <div class="revisi-label">
                                    <span class="material-symbols-rounded">calendar_month</span>
                                    Tanggal Revisi
                                </div>
                                <div class="revisi-value">
                                    {{ $item->tanggal_revisi
                                        ? \Carbon\Carbon::parse($item->tanggal_revisi)->format('d-m-Y H:i')
                                        : 'Belum tersedia' }}
                                </div>
                            </div>

                            <div class="revisi-info">
                                <div class="revisi-label">
                                    <span class="material-symbols-rounded">payments</span>
                                    Biaya Revisi
                                </div>
                                <div class="revisi-value">
                                    {{ $item->biaya_revisi !== null
                                        ? 'Rp ' . number_format((float) $item->biaya_revisi, 0, ',', '.')
                                        : 'Belum ditentukan' }}
                                </div>
                            </div>

                            <div class="revisi-info">
                                <div class="revisi-label">
                                    <span class="material-symbols-rounded">event</span>
                                    Batas Waktu Revisi
                                </div>
                                <div class="revisi-value">
                                    {{ $item->batas_waktu_revisi
                                        ? \Carbon\Carbon::parse($item->batas_waktu_revisi)->format('d-m-Y')
                                        : 'Belum ditentukan' }}
                                </div>
                            </div>

                            <div class="revisi-info">
                                <div class="revisi-label">
                                    <span class="material-symbols-rounded">flag</span>
                                    Status Revisi
                                </div>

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
                                <div class="revisi-label">
                                    <span class="material-symbols-rounded">edit_note</span>
                                    Keterangan Revisi
                                </div>

                                <div class="revisi-value">
                                    {{ $item->keterangan ?: 'Belum ada keterangan revisi.' }}
                                </div>
                            </div>

                            @if(!empty($item->alasan_revisi))
                                <div class="revisi-keterangan-block">
                                    <div class="revisi-label">
                                        <span class="material-symbols-rounded">info</span>
                                        Alasan Revisi
                                    </div>

                                    <div class="revisi-value">
                                        {{ $item->alasan_revisi }}
                                    </div>
                                </div>
                            @endif

                        </div>

                        {{-- DOKUMENTASI FOTO --}}
                        <div class="foto-section">

                            <div class="foto-section-heading">
                                <div class="foto-section-icon">
                                    <span class="material-symbols-rounded">photo_library</span>
                                </div>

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
                                            <div class="foto-kosong-icon">
                                                <span class="material-symbols-rounded">image</span>
                                            </div>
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
                                            <div class="foto-kosong-icon">
                                                <span class="material-symbols-rounded">image</span>
                                            </div>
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

            <div class="revisi-empty-icon">
                <span class="material-symbols-rounded">content_cut</span>
            </div>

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
                <span class="material-symbols-rounded">arrow_back</span>
                Lihat Pesanan Saya
            </a>

        </div>

    @endif

</div>

@endsection
