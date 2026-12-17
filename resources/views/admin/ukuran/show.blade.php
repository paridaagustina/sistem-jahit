
@extends('layouts.admin')

@section('title', 'Detail Ukuran - JAITIN')
@section('page-title', 'Detail Ukuran Pelanggan')
@section('page-description', 'Informasi lengkap ukuran dan riwayat pembaruan pelanggan.')

@section('content')
@php
    $nama = $ukuran->user->nama
        ?? $ukuran->user->name
        ?? 'Pelanggan';

    $daftarUkuran = [
        'Panjang Baju' => $ukuran->panjang_baju,
        'Lebar Bahu' => $ukuran->lebar_bahu,
        'Lingkar Dada' => $ukuran->lingkar_dada,
        'Lingkar Pinggang' => $ukuran->lingkar_pinggang,
        'Lingkar Lengan' => $ukuran->lingkar_lengan,
    ];

    $jumlahTerisi = collect($daftarUkuran)
        ->filter(fn($nilai) => $nilai !== null && $nilai !== '')
        ->count();

    $totalUkuran = count($daftarUkuran);
    $persentase = $totalUkuran > 0
        ? ($jumlahTerisi / $totalUkuran) * 100
        : 0;

    $lengkap = $jumlahTerisi === $totalUkuran;
@endphp

<style>
    .detail-size {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f8eeeb;
        --cream: #fffaf6;
        --text: #493936;
        --muted: #927f7b;
        --border: #eee2dc;

        color: var(--text);
        animation: detailFade .45s ease both;
    }

    .detail-size *,
    .detail-size *::before,
    .detail-size *::after {
        box-sizing: border-box;
    }

    /* BANNER */
    .detail-banner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 180px;
        overflow: hidden;
        padding: 30px 34px;
        margin-bottom: 20px;
        border-radius: 21px;
        background: linear-gradient(
            115deg,
            #a8757c 0%,
            #bd8c8e 52%,
            #dda99b 100%
        );
        box-shadow: 0 9px 25px rgba(150,105,110,.12);
    }

    .detail-banner::before {
        content: "";
        position: absolute;
        width: 270px;
        height: 270px;
        top: -175px;
        right: 110px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 50%;
    }

    .detail-banner::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        right: -60px;
        bottom: -120px;
        border-radius: 50%;
        background: rgba(255,255,255,.09);
    }

    .banner-content {
        position: relative;
        z-index: 1;
        max-width: 680px;
    }

    .banner-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 13px;
        margin-bottom: 13px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        background: rgba(255,255,255,.14);
        color: #fffaf5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .6px;
    }

    .banner-content h2 {
        margin: 0 0 9px;
        color: #fffaf5;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 28px;
        font-weight: 700;
        line-height: 1.3;
    }

    .banner-content p {
        max-width: 580px;
        margin: 0;
        color: rgba(255,250,245,.92);
        font-size: 12px;
        line-height: 1.8;
    }

    .banner-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 88px;
        height: 88px;
        flex-shrink: 0;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 24px;
        background: rgba(255,255,255,.15);
        color: #fffaf5;
        font-size: 37px;
        transform: rotate(5deg);
    }

    /* ACTION BUTTONS */
    .detail-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 23px;
    }

    .toolbar-info {
        color: var(--muted);
        font-size: 11px;
    }

    .toolbar-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 10px 16px;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        transition: all .22s ease;
    }

    .detail-btn:hover {
        transform: translateY(-2px);
    }

    .btn-back {
        border-color: #e8dcd7;
        background: #fff;
        color: #76585b;
    }

    .btn-back:hover {
        border-color: #d7b9b6;
        background: #faf3f0;
        color: var(--pink-dark);
    }

    .btn-edit {
        background: var(--pink);
        color: #fff;
        box-shadow: 0 4px 12px rgba(184,137,141,.17);
    }

    .btn-edit:hover {
        background: var(--pink-dark);
        color: #fff;
        box-shadow: 0 6px 15px rgba(150,105,110,.2);
    }

    /* MAIN LAYOUT
       KIRI: RINCIAN UKURAN
       KANAN: INFORMASI PELANGGAN
    */
    .detail-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(270px, .85fr);
        gap: 22px;
        align-items: start;
    }

    .detail-column {
        display: flex;
        flex-direction: column;
        gap: 22px;
        min-width: 0;
    }

    /* CARD */
    .detail-card {
        min-width: 0;
        padding: 24px;
        border: 1px solid var(--border);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 5px 20px rgba(73,57,54,.035);
        transition: box-shadow .25s ease;
    }

    .detail-card:hover {
        box-shadow: 0 9px 25px rgba(150,105,110,.07);
    }

    .card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 17px;
        margin-bottom: 19px;
        border-bottom: 1px solid #f0e8e4;
    }

    .heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 13px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 18px;
    }

    .card-heading h3 {
        margin: 0 0 4px;
        color: var(--text);
        font-size: 14px;
        font-weight: 800;
    }

    .card-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    /* MEASUREMENTS */
    .measurement-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .measurement-item {
        position: relative;
        min-height: 132px;
        overflow: hidden;
        padding: 17px;
        border: 1px solid #eee4df;
        border-radius: 15px;
        background: linear-gradient(145deg, #fffaf7, #fff);
        transition: all .25s ease;
    }

    .measurement-item::after {
        content: "";
        position: absolute;
        right: -32px;
        bottom: -40px;
        width: 85px;
        height: 85px;
        border-radius: 50%;
        background: rgba(248,233,231,.4);
        pointer-events: none;
    }

    .measurement-item:hover {
        transform: translateY(-3px);
        border-color: #d9b8b8;
        box-shadow: 0 8px 18px rgba(150,105,110,.08);
    }

    .measurement-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 13px;
    }

    .measurement-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 11px;
        background: #f8e9e7;
        color: #a4777b;
        font-size: 15px;
    }

    .measurement-check {
        color: #48a36a;
        font-size: 14px;
    }

    .measurement-empty-icon {
        color: #b7a8a3;
        font-size: 14px;
    }

    .measurement-label {
        position: relative;
        z-index: 1;
        display: block;
        margin-bottom: 7px;
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
    }

    .measurement-value {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: baseline;
        gap: 5px;
    }

    .measurement-value strong {
        color: var(--text);
        font-size: 23px;
        font-weight: 850;
        line-height: 1.2;
    }

    .measurement-value small {
        color: var(--muted);
        font-size: 10px;
        font-weight: 650;
    }

    .measurement-empty {
        color: #b7a8a3 !important;
    }

    /* CUSTOMER PROFILE */
    .detail-customer {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 16px;
        margin-bottom: 18px;
        border: 1px solid #f0e1dc;
        border-radius: 14px;
        background: linear-gradient(120deg, #fff9f5, #f9ebea);
    }

    .detail-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 54px;
        height: 54px;
        flex-shrink: 0;
        border-radius: 16px;
        background: linear-gradient(135deg, #c99a9e, #96696e);
        color: #fff;
        font-size: 21px;
        font-weight: 800;
        box-shadow: 0 5px 13px rgba(150,105,110,.16);
    }

    .customer-info {
        min-width: 0;
    }

    .customer-info strong {
        display: block;
        margin-bottom: 5px;
        color: var(--text);
        font-size: 13px;
        font-weight: 850;
        overflow-wrap: anywhere;
    }

    .customer-info small {
        color: var(--muted);
        font-size: 10px;
    }

    /* CUSTOMER INFO */
    .info-row {
        display: flex;
        flex-direction: column;
        gap: 7px;
        padding: 14px 0;
        border-bottom: 1px solid #f1eae6;
    }

    .info-row:last-of-type {
        border-bottom: none;
    }

    .info-label {
        color: var(--muted);
        font-size: 10px;
    }

    .info-value {
        color: var(--text);
        font-size: 12px;
        font-weight: 750;
    }

    /* STATUS */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: fit-content;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
    }

    .status-complete {
        background: #e9f6ed;
        color: #388453;
    }

    .status-incomplete {
        background: #fff3df;
        color: #a87525;
    }

    /* PROGRESS */
    .progress-box {
        padding: 16px;
        margin-top: 17px;
        border: 1px solid #f0e3dd;
        border-radius: 13px;
        background: linear-gradient(135deg, #fffaf7, #fff4ef);
    }

    .progress-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
        font-size: 10px;
        font-weight: 750;
    }

    .progress-heading span:last-child {
        color: var(--pink-dark);
    }

    .progress-track {
        height: 9px;
        overflow: hidden;
        border-radius: 30px;
        background: #eee3df;
    }

    .progress-fill {
        height: 100%;
        border-radius: 30px;
        background: linear-gradient(90deg, #c99a9e, #96696e);
        animation: progressLoad .9s ease both;
    }

    .progress-caption {
        margin-top: 9px;
        color: var(--muted);
        font-size: 10px;
        text-align: right;
    }

    /* HISTORY */
    .history-list {
        position: relative;
    }

    .history-item {
        position: relative;
        padding: 0 0 20px 25px;
        margin-left: 7px;
        border-left: 2px solid #f0dfdc;
    }

    .history-item:last-child {
        padding-bottom: 0;
        border-left-color: transparent;
    }

    .history-dot {
        position: absolute;
        top: 1px;
        left: -8px;
        width: 14px;
        height: 14px;
        border: 3px solid #fff;
        border-radius: 50%;
        background: var(--pink);
        box-shadow: 0 0 0 2px #e8d3d1;
    }

    .history-content {
        padding: 14px;
        border: 1px solid #eee5e0;
        border-radius: 13px;
        background: #fffdfb;
    }

    .history-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 8px;
    }

    .history-top strong {
        color: var(--text);
        font-size: 12px;
        font-weight: 800;
    }

    .history-date {
        color: var(--muted);
        font-size: 10px;
    }

    .history-user {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 11px;
        color: var(--muted);
        font-size: 10px;
    }

    .history-data {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-top: 10px;
    }

    .history-data-box {
        min-width: 0;
        padding: 12px;
        border: 1px solid #f0e4df;
        border-radius: 11px;
        background: #fff9f5;
    }

    .history-data-box.after {
        border-color: #e5e9dd;
        background: #f8faf4;
    }

    .history-data-box h6 {
        margin: 0 0 9px;
        color: #76585b;
        font-size: 10px;
        font-weight: 800;
    }

    .history-data-box.after h6 {
        color: #64805f;
    }

    .history-data-box p {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        margin: 0;
        padding: 6px 0;
        border-bottom: 1px solid rgba(150,105,110,.1);
        color: var(--muted);
        font-size: 10px;
    }

    .history-data-box p:last-child {
        border-bottom: none;
    }

    .history-data-box p strong {
        color: var(--text);
        text-align: right;
        overflow-wrap: anywhere;
    }

    .history-empty {
        padding: 28px 18px;
        border: 1px dashed #e7d7d1;
        border-radius: 14px;
        background: #fffaf7;
        text-align: center;
    }

    .history-empty i {
        display: block;
        margin-bottom: 10px;
        color: #bd9294;
        font-size: 28px;
    }

    .history-empty strong {
        display: block;
        margin-bottom: 5px;
        color: var(--text);
        font-size: 12px;
    }

    .history-empty p {
        margin: 0;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.7;
    }

    /* ANIMATION */
    @keyframes detailFade {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes progressLoad {
        from { width: 0; }
    }

    /* RESPONSIVE */
    @media(max-width: 1050px) {
        .detail-layout {
            grid-template-columns: minmax(0, 1.4fr) minmax(250px, .85fr);
            gap: 17px;
        }

        .detail-card {
            padding: 20px;
        }
    }

    @media(max-width: 850px) {
        .detail-layout {
            grid-template-columns: 1fr;
        }

        .detail-column:first-child {
            order: 1;
        }

        .detail-column:last-child {
            order: 2;
        }
    }

    @media(max-width: 600px) {
        .detail-banner {
            min-height: 160px;
            padding: 23px 20px;
        }

        .banner-content h2 {
            max-width: 85%;
            font-size: 23px;
        }

        .banner-content p {
            font-size: 11px;
        }

        .banner-icon {
            position: absolute;
            top: 20px;
            right: 18px;
            width: 52px;
            height: 52px;
            border-radius: 14px;
            font-size: 23px;
            opacity: .8;
        }

        .detail-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .toolbar-actions {
            width: 100%;
        }

        .detail-btn {
            flex: 1;
            padding: 10px 12px;
            font-size: 10px;
        }

        .detail-card {
            padding: 18px;
        }

        .measurement-grid {
            gap: 10px;
        }

        .measurement-item {
            min-height: 120px;
            padding: 13px;
        }

        .measurement-value strong {
            font-size: 20px;
        }

        .history-data {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 380px) {
        .measurement-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(prefers-reduced-motion: reduce) {
        .detail-size *,
        .detail-size *::before,
        .detail-size *::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<div class="detail-size">

    {{-- BANNER --}}
    <div class="detail-banner">
        <div class="banner-content">
            <div class="banner-label">
                <i class="fa-solid fa-ruler-combined"></i>
                DATA UKURAN PELANGGAN
            </div>

            <h2>Detail Ukuran Pelanggan</h2>

            <p>
                Lihat informasi lengkap ukuran tubuh pelanggan, status
                kelengkapan pengukuran, serta riwayat perubahan data ukuran
                pada sistem JAITIN.
            </p>
        </div>

        <div class="banner-icon">
            <i class="fa-solid fa-ruler-combined"></i>
        </div>
    </div>

    {{-- TOMBOL AKSI DI LUAR BANNER --}}
    <div class="detail-toolbar">
        <div class="toolbar-info">
            <i class="fa-solid fa-circle-info"></i>
            Detail data pengukuran pelanggan
        </div>

        <div class="toolbar-actions">
            <a href="{{ route('admin.ukuran.index') }}" class="detail-btn btn-back">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>

            <a href="{{ route('admin.ukuran.edit', $ukuran->id_ukuran) }}"
               class="detail-btn btn-edit">
                <i class="fa-solid fa-pen-to-square"></i>
                Edit Ukuran
            </a>
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="detail-layout">

        {{-- KOLOM KIRI: RINCIAN UKURAN DAN RIWAYAT --}}
        <div class="detail-column">

            {{-- RINCIAN UKURAN --}}
            <section class="detail-card">
                <div class="card-heading">
                    <div class="heading-icon">
                        <i class="fa-solid fa-ruler-combined"></i>
                    </div>

                    <div>
                        <h3>Rincian Ukuran Tubuh</h3>
                        <p>Data hasil pengukuran tubuh pelanggan dalam sentimeter.</p>
                    </div>
                </div>

                <div class="measurement-grid">
                    @foreach ($daftarUkuran as $label => $nilai)
                        <div class="measurement-item">
                            <div class="measurement-top">
                                <div class="measurement-icon">
                                    <i class="fa-solid fa-ruler"></i>
                                </div>

                                @if ($nilai !== null && $nilai !== '')
                                    <i class="fa-solid fa-circle-check measurement-check"></i>
                                @else
                                    <i class="fa-solid fa-minus-circle measurement-empty-icon"></i>
                                @endif
                            </div>

                            <span class="measurement-label">{{ $label }}</span>

                            <div class="measurement-value">
                                @if ($nilai !== null && $nilai !== '')
                                    <strong>
                                        {{ number_format((float) $nilai, 2, ',', '.') }}
                                    </strong>
                                    <small>cm</small>
                                @else
                                    <strong class="measurement-empty">-</strong>
                                    <small>Belum diisi</small>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- RIWAYAT PERUBAHAN --}}
            <section class="detail-card">
                <div class="card-heading">
                    <div class="heading-icon">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>

                    <div>
                        <h3>Riwayat Perubahan</h3>
                        <p>Catatan aktivitas pembaruan data ukuran pelanggan.</p>
                    </div>
                </div>

                @forelse ($ukuran->riwayat as $riwayat)
                    <div class="history-item">
                        <span class="history-dot"></span>

                        <div class="history-content">
                            <div class="history-top">
                                <strong>{{ $riwayat->aksi }}</strong>

                                <span class="history-date">
                                    <i class="fa-regular fa-clock"></i>
                                    {{ $riwayat->created_at?->format('d-m-Y H:i') ?? '-' }}
                                </span>
                            </div>

                            <div class="history-user">
                                <i class="fa-solid fa-user-pen"></i>
                                {{ $riwayat->user->nama ?? 'Pengguna' }}
                            </div>

                            @if ($riwayat->data_sebelum)
                                <div class="history-data">
                                    <div class="history-data-box">
                                        <h6>
                                            <i class="fa-solid fa-clock-rotate-left"></i>
                                            Data Sebelumnya
                                        </h6>

                                        @foreach ($riwayat->data_sebelum as $label => $nilai)
                                            <p>
                                                <span>{{ ucwords(str_replace('_', ' ', $label)) }}</span>
                                                <strong>
                                                    {{ $nilai !== null && $nilai !== '' ? $nilai . ' cm' : '-' }}
                                                </strong>
                                            </p>
                                        @endforeach
                                    </div>

                                    <div class="history-data-box after">
                                        <h6>
                                            <i class="fa-solid fa-circle-check"></i>
                                            Data Setelah Perubahan
                                        </h6>

                                        @foreach (($riwayat->data_sesudah ?? []) as $label => $nilai)
                                            <p>
                                                <span>{{ ucwords(str_replace('_', ' ', $label)) }}</span>
                                                <strong>
                                                    {{ $nilai !== null && $nilai !== '' ? $nilai . ' cm' : '-' }}
                                                </strong>
                                            </p>
                                        @endforeach
                                    </div>
                                </div>
                            @elseif ($riwayat->data_sesudah)
                                <p style="margin:0;color:#927f7b;font-size:11px;">
                                    <i class="fa-solid fa-circle-info"></i>
                                    Data ukuran pertama kali dicatat.
                                </p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="history-empty">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <strong>Belum Ada Riwayat Perubahan</strong>
                        <p>
                            Aktivitas perubahan ukuran pelanggan akan ditampilkan
                            di bagian ini.
                        </p>
                    </div>
                @endforelse
            </section>

        </div>

        {{-- KOLOM KANAN: INFORMASI PELANGGAN --}}
        <div class="detail-column">

            <section class="detail-card">
                <div class="card-heading">
                    <div class="heading-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <div>
                        <h3>Informasi Pelanggan</h3>
                        <p>Identitas pemilik data ukuran.</p>
                    </div>
                </div>

                <div class="detail-customer">
                    <div class="detail-avatar">
                        {{ strtoupper(substr($nama, 0, 1)) }}
                    </div>

                    <div class="customer-info">
                        <strong>{{ $nama }}</strong>
                        <small>
                            <i class="fa-solid fa-hashtag"></i>
                            ID Ukuran {{ $ukuran->id_ukuran }}
                        </small>
                    </div>
                </div>

                <div class="info-row">
                    <span class="info-label">
                        <i class="fa-regular fa-calendar"></i>
                        Tanggal Pengukuran
                    </span>

                    <span class="info-value">
                        {{ $ukuran->tanggal?->format('d-m-Y') ?? '-' }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">
                        <i class="fa-solid fa-clipboard-check"></i>
                        Status Data
                    </span>

                    <span class="info-value">
                        @if($lengkap)
                            <span class="status-pill status-complete">
                                <i class="fa-solid fa-circle-check"></i>
                                Lengkap
                            </span>
                        @else
                            <span class="status-pill status-incomplete">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                Belum Lengkap
                            </span>
                        @endif
                    </span>
                </div>

                {{-- PROGRESS KELENGKAPAN --}}
                <div class="progress-box">
                    <div class="progress-heading">
                        <span>
                            <i class="fa-solid fa-chart-simple"></i>
                            Kelengkapan Ukuran
                        </span>

                        <span>{{ $jumlahTerisi }}/{{ $totalUkuran }}</span>
                    </div>

                    <div class="progress-track">
                        <div class="progress-fill"
                             style="width: {{ $persentase }}%;">
                        </div>
                    </div>

                    <div class="progress-caption">
                        {{ number_format($persentase, 0) }}% data telah terisi
                    </div>
                </div>
            </section>

        </div>

    </div>
</div>
@endsection
