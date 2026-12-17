
@extends('layouts.karyawan')

@section('title', 'Detail Ukuran Pelanggan')
@section('page-title', 'Detail Ukuran Pelanggan')
@section('page-description', 'Informasi lengkap ukuran tubuh pelanggan JAITIN.')

@push('styles')
<style>
/* =====================================================
   JAITIN - DETAIL UKURAN PELANGGAN
   WARM DUSTY ROSE & PEACH DESIGN
===================================================== */

.ukuran-detail-page {
    --pink: #b8898d;
    --pink-dark: #96696e;
    --pink-soft: #f8eeeb;
    --cream: #fffaf6;
    --text: #493936;
    --muted: #927f7b;
    --border: #eee2dc;

    color: var(--text);
    animation: pageFade .55s ease both;
}

.ukuran-detail-page * {
    box-sizing: border-box;
}

/* =====================================================
   BANNER
===================================================== */

.detail-banner {
    position: relative;
    overflow: hidden;
    padding: 36px 35px;
    border-radius: 23px;
    background: linear-gradient(
        115deg,
        #a8757c 0%,
        #bd8c8e 48%,
        #dda99b 100%
    );
    margin-bottom: 26px;
    border: 1px solid rgba(255,255,255,.25);
    box-shadow: 0 9px 28px rgba(150,105,110,.13);
    min-height: 220px;
    display: flex;
    align-items: center;
}

.detail-banner::before {
    content: "";
    position: absolute;
    width: 290px;
    height: 290px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.18);
    right: 105px;
    top: -185px;
    pointer-events: none;
}

.detail-banner::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,.07);
    right: -65px;
    bottom: -115px;
    pointer-events: none;
}

.banner-content,
.detail-actions {
    position: relative;
    z-index: 2;
}

.banner-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,.13);
    border: 1px solid rgba(255,255,255,.28);
    color: #fffaf5;
    padding: 9px 15px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .7px;
    margin-bottom: 17px;
}

.detail-banner h3 {
    color: #fffaf1;
    font-family: Georgia, 'Times New Roman', serif;
    font-weight: 700;
    font-size: 32px;
    line-height: 1.3;
    margin-bottom: 11px;
    letter-spacing: .2px;
}

.detail-banner p {
    color: rgba(255,250,245,.92);
    font-size: 13px;
    line-height: 1.8;
    max-width: 620px;
    margin-bottom: 0;
}

.banner-decoration {
    position: absolute;
    right: 60px;
    top: 50%;
    transform: translateY(-50%) rotate(7deg);
    width: 108px;
    height: 108px;
    border-radius: 28px;
    background: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.3);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff7ef;
    font-size: 43px;
    box-shadow: 0 8px 25px rgba(95,55,60,.08);
    z-index: 1;
}

.banner-decoration::after {
    content: "✦";
    position: absolute;
    font-size: 20px;
    right: 10px;
    top: 5px;
    color: #fff6e9;
}

/* =====================================================
   BUTTON
===================================================== */

.btn-soft {
    border-radius: 12px;
    padding: 11px 18px;
    font-weight: 750;
    font-size: 12px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all .25s ease;
    border: 1px solid transparent;
    cursor: pointer;
}

.btn-soft:hover {
    transform: translateY(-3px);
}

.btn-pink {
    background: #96696e;
    color: white;
    box-shadow: 0 5px 13px rgba(90,55,60,.16);
}

.btn-pink:hover {
    background: #80575d;
    color: white;
    box-shadow: 0 8px 18px rgba(90,55,60,.23);
}

.btn-outline-soft {
    border-color: rgba(255,255,255,.5);
    color: #704e50;
    background: #fffaf5;
}

.btn-outline-soft:hover {
    background: #fff;
    border-color: #fff;
    color: #96696e;
    box-shadow: 0 5px 14px rgba(90,55,60,.09);
}

/* =====================================================
   MAIN CARD
===================================================== */

.detail-card {
    position: relative;
    background: #fff;
    border: 1px solid #eee4df;
    border-radius: 19px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(73,57,54,.035);
    height: 100%;
    transition: transform .25s ease, box-shadow .25s ease;
    animation: detailFade .55s ease both;
}

.detail-card:hover {
    box-shadow: 0 10px 26px rgba(150,105,110,.09);
}

.detail-card h5 {
    color: var(--text);
    font-weight: 850;
    font-size: 16px;
    margin-bottom: 23px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-icon {
    width: 37px;
    height: 37px;
    border-radius: 12px;
    background: #f8e9e7;
    color: #a4777b;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}

/* =====================================================
   CUSTOMER PROFILE
===================================================== */

.customer-profile {
    background: linear-gradient(120deg, #fff9f5, #f9ebea);
    border: 1px solid #f0e1dc;
    border-radius: 16px;
    padding: 17px;
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 22px;
    transition: all .25s ease;
}

.customer-profile:hover {
    border-color: #d9b4b2;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(150,105,110,.07);
}

.customer-avatar {
    width: 58px;
    height: 58px;
    flex-shrink: 0;
    border-radius: 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #c99a9e, #96696e);
    color: white;
    font-size: 25px;
    box-shadow: 0 5px 12px rgba(150,105,110,.18);
}

.customer-name {
    font-weight: 850;
    font-size: 16px;
    color: var(--text);
    margin-bottom: 5px;
}

.customer-id {
    font-size: 11px;
    color: var(--muted);
}

/* =====================================================
   CUSTOMER INFORMATION
===================================================== */

.info-item {
    padding: 15px 0;
    border-bottom: 1px solid #f0e8e4;
}

.info-item:last-child {
    border-bottom: none;
}

.info-label {
    font-size: 11px;
    font-weight: 650;
    color: var(--muted);
    margin-bottom: 7px;
}

.info-value {
    font-weight: 750;
    font-size: 13px;
    color: var(--text);
}

.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border-radius: 30px;
    padding: 7px 12px;
    font-size: 11px;
    font-weight: 800;
}

.status-complete {
    background: #e7f5eb;
    color: #348653;
}

.status-incomplete {
    background: #fff1dc;
    color: #ad7925;
}

/* =====================================================
   PROGRESS
===================================================== */

.progress-area {
    background: linear-gradient(135deg, #fffaf7, #fff4ef);
    border: 1px solid #f0e3dd;
    padding: 16px;
    border-radius: 15px;
    margin-top: 17px;
}

.progress-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    font-size: 12px;
    font-weight: 750;
    margin-bottom: 11px;
}

.progress-heading span:last-child {
    color: var(--pink-dark);
}

.custom-progress {
    height: 9px;
    border-radius: 30px;
    background: #eee3df;
    overflow: hidden;
}

.custom-progress-bar {
    height: 100%;
    border-radius: 30px;
    background: linear-gradient(90deg, #c99a9e, #96696e);
    transition: width .8s cubic-bezier(.2,.8,.2,1);
    animation: progressLoad 1s ease both;
}

/* =====================================================
   MEASUREMENTS
===================================================== */

.measurement-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
}

.measurement-item {
    position: relative;
    overflow: hidden;
    background: linear-gradient(145deg, #fffaf7, #fff);
    border: 1px solid #eee4df;
    border-radius: 16px;
    padding: 18px;
    min-height: 125px;
    transition: all .25s ease;
}

.measurement-item::after {
    content: "";
    position: absolute;
    width: 75px;
    height: 75px;
    border-radius: 50%;
    background: rgba(248,233,231,.35);
    right: -35px;
    bottom: -40px;
    pointer-events: none;
}

.measurement-item:hover {
    transform: translateY(-4px);
    border-color: #d9b8b8;
    box-shadow: 0 9px 20px rgba(150,105,110,.09);
}

.measurement-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
    position: relative;
    z-index: 1;
}

.measurement-icon {
    width: 37px;
    height: 37px;
    border-radius: 11px;
    background: #f8e9e7;
    color: #a4777b;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
}

.measurement-check {
    font-size: 14px;
    color: #48a36a;
}

.measurement-item span {
    display: block;
    color: var(--muted);
    font-size: 11px;
    font-weight: 650;
    margin-bottom: 7px;
    position: relative;
    z-index: 1;
}

.measurement-value {
    display: flex;
    align-items: baseline;
    gap: 5px;
    position: relative;
    z-index: 1;
}

.measurement-value strong {
    color: var(--text);
    font-size: 23px;
    font-weight: 850;
    line-height: 1.2;
}

.measurement-value small {
    font-size: 11px;
    font-weight: 650;
    color: var(--muted);
}

.measurement-empty {
    color: #b7a8a3 !important;
}

/* =====================================================
   ALERT
===================================================== */

.measurement-alert {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 16px;
    background: #fff7e9;
    border: 1px solid #f2e2bf;
    color: #98712e;
    border-radius: 14px;
    font-size: 12px;
    line-height: 1.8;
}

.measurement-alert i {
    font-size: 18px;
    margin-top: 1px;
    flex-shrink: 0;
}

.measurement-success {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin-top: 20px;
    padding: 16px;
    background: #edf8f0;
    border: 1px solid #d8eddf;
    border-radius: 14px;
    color: #398253;
    font-size: 12px;
    line-height: 1.8;
}

.measurement-success i {
    font-size: 18px;
    flex-shrink: 0;
}

/* =====================================================
   HISTORY BUTTON
===================================================== */

.history-button {
    margin-top: 20px;
    width: 100%;
    justify-content: center;
    padding: 13px;
}

/* =====================================================
   ANIMATION
===================================================== */

@keyframes pageFade {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes detailFade {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes progressLoad {
    from {
        width: 0;
    }
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media(max-width: 991px) {
    .detail-banner {
        min-height: 200px;
    }

    .banner-decoration {
        right: 25px;
        width: 85px;
        height: 85px;
        font-size: 36px;
    }
}

@media(max-width: 767px) {
    .detail-banner {
        padding: 25px;
        min-height: 190px;
    }

    .detail-banner h3 {
        font-size: 25px;
    }

    .detail-banner p {
        max-width: 85%;
    }

    .banner-decoration {
        width: 65px;
        height: 65px;
        right: 15px;
        font-size: 28px;
        opacity: .7;
    }

    .detail-card {
        padding: 20px;
    }
}

@media(max-width: 576px) {
    .measurement-grid {
        grid-template-columns: 1fr;
    }

    .detail-actions {
        display: grid !important;
        grid-template-columns: 1fr 1fr;
        width: 100%;
    }

    .detail-actions a {
        justify-content: center;
        padding: 11px 8px;
        font-size: 11px;
    }

    .detail-banner {
        padding: 21px;
    }

    .detail-banner h3 {
        font-size: 22px;
        max-width: 85%;
    }

    .detail-banner p {
        font-size: 12px;
        max-width: 100%;
    }

    .banner-decoration {
        width: 53px;
        height: 53px;
        right: 12px;
        top: 25px;
        transform: rotate(7deg);
        font-size: 24px;
    }

    .detail-card {
        padding: 18px;
    }

    .measurement-item {
        min-height: 110px;
    }

    .customer-profile {
        padding: 14px;
    }
}

@media(prefers-reduced-motion: reduce) {
    .ukuran-detail-page *,
    .ukuran-detail-page *::before,
    .ukuran-detail-page *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>
@endpush

@section('content')

@php
    $kolomUkuran = [
        'panjang_baju' => [
            'label' => 'Panjang Baju',
            'icon' => 'bi-rulers',
        ],
        'lebar_bahu' => [
            'label' => 'Lebar Bahu',
            'icon' => 'bi-arrows',
        ],
        'lingkar_dada' => [
            'label' => 'Lingkar Dada',
            'icon' => 'bi-person-bounding-box',
        ],
        'lingkar_pinggang' => [
            'label' => 'Lingkar Pinggang',
            'icon' => 'bi-circle',
        ],
        'lingkar_lengan' => [
            'label' => 'Lingkar Lengan',
            'icon' => 'bi-arrows-angle-expand',
        ],
    ];

    $jumlahTerisi = collect(array_keys($kolomUkuran))
        ->filter(fn($kolom) => $ukuran->{$kolom} !== null && $ukuran->{$kolom} !== '')
        ->count();

    $totalUkuran = count($kolomUkuran);
    $lengkap = $jumlahTerisi === $totalUkuran;
    $persentase = ($jumlahTerisi / $totalUkuran) * 100;
@endphp

<div class="ukuran-detail-page">

    {{-- BANNER --}}
    <div class="detail-banner">

        <div class="banner-decoration">
            <i class="bi bi-rulers"></i>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 w-100">

            <div class="banner-content">

                <div class="banner-label">
                    <i class="bi bi-person-lines-fill"></i>
                    DATA PELANGGAN JAITIN
                </div>

                <h3>Detail Ukuran Pelanggan</h3>

                <p>
                    Informasi lengkap ukuran tubuh pelanggan untuk kebutuhan jahitan.
                    Pastikan setiap ukuran tercatat dengan tepat agar hasil jahitan
                    sesuai kebutuhan pelanggan.
                </p>

            </div>

            <div class="detail-actions d-flex flex-wrap gap-2">

                <a href="{{ route('karyawan.ukuran.index') }}"
                   class="btn-soft btn-outline-soft">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>

                <a href="{{ route('karyawan.ukuran.edit', $ukuran->id_ukuran) }}"
                   class="btn-soft btn-pink">
                    <i class="bi bi-pencil-square"></i>
                    Edit Ukuran
                </a>

            </div>

        </div>
    </div>

    <div class="row g-4">

        {{-- INFORMASI PELANGGAN --}}
        <div class="col-lg-4">

            <div class="detail-card">

                <h5>
                    <span class="section-icon">
                        <i class="bi bi-person-vcard"></i>
                    </span>
                    Informasi Pelanggan
                </h5>

                <div class="customer-profile">

                    <div class="customer-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div>
                        <div class="customer-name">
                            {{ $ukuran->user->nama ?? 'Pelanggan' }}
                        </div>

                        <div class="customer-id">
                            <i class="bi bi-hash"></i>
                            ID Ukuran {{ $ukuran->id_ukuran }}
                        </div>
                    </div>

                </div>

                <div class="info-item">

                    <div class="info-label">
                        <i class="bi bi-calendar3 me-1"></i>
                        Tanggal Pengukuran
                    </div>

                    <div class="info-value">
                        {{ $ukuran->tanggal?->translatedFormat('d F Y') ?? '-' }}
                    </div>

                </div>

                <div class="info-item">

                    <div class="info-label">
                        <i class="bi bi-clock-history me-1"></i>
                        Terakhir Diperbarui
                    </div>

                    <div class="info-value">
                        {{ $ukuran->tanggal_diperbarui?->translatedFormat('d F Y, H:i') ?? 'Belum diperbarui' }}
                    </div>

                </div>

                <div class="info-item">

                    <div class="info-label">
                        <i class="bi bi-patch-check me-1"></i>
                        Status Ukuran
                    </div>

                    <div>
                        @if($lengkap)

                            <span class="status-pill status-complete">
                                <i class="bi bi-check-circle-fill"></i>
                                Lengkap
                            </span>

                        @else

                            <span class="status-pill status-incomplete">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                Belum Lengkap
                            </span>

                        @endif
                    </div>

                </div>

                {{-- PROGRESS KELENGKAPAN --}}
                <div class="progress-area">

                    <div class="progress-heading">
                        <span>
                            <i class="bi bi-clipboard-check me-1"></i>
                            Kelengkapan Data
                        </span>

                        <span>
                            {{ $jumlahTerisi }}/{{ $totalUkuran }} ukuran
                        </span>
                    </div>

                    <div class="custom-progress">

                        <div class="custom-progress-bar"
                             style="width: {{ $persentase }}%;">
                        </div>

                    </div>

                    <div class="text-end mt-2">
                        <small style="font-size:11px;color:var(--muted);">
                            {{ number_format($persentase, 0) }}% terisi
                        </small>
                    </div>

                </div>

                {{-- RIWAYAT PERUBAHAN --}}
                <a href="{{ route('karyawan.ukuran.riwayat', $ukuran->id_ukuran) }}"
                   class="btn-soft btn-outline-soft history-button">

                    <i class="bi bi-clock-history"></i>

                    Lihat Riwayat Perubahan

                    <i class="bi bi-arrow-right ms-auto"></i>

                </a>

            </div>

        </div>

        {{-- RINCIAN UKURAN --}}
        <div class="col-lg-8">

            <div class="detail-card">

                <h5>
                    <span class="section-icon">
                        <i class="bi bi-rulers"></i>
                    </span>
                    Rincian Ukuran Tubuh
                </h5>

                <div class="measurement-grid">

                    @foreach($kolomUkuran as $kolom => $detail)

                        <div class="measurement-item">

                            <div class="measurement-top">

                                <div class="measurement-icon">
                                    <i class="bi {{ $detail['icon'] }}"></i>
                                </div>

                                @if($ukuran->{$kolom} !== null && $ukuran->{$kolom} !== '')

                                    <i class="bi bi-check-circle-fill measurement-check"></i>

                                @else

                                    <i class="bi bi-dash-circle text-muted"></i>

                                @endif

                            </div>

                            <span>
                                {{ $detail['label'] }}
                            </span>

                            <div class="measurement-value">

                                @if($ukuran->{$kolom} !== null && $ukuran->{$kolom} !== '')

                                    <strong>
                                        {{ number_format((float) $ukuran->{$kolom}, 2, ',', '.') }}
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

                {{-- STATUS KELENGKAPAN --}}
                @if(!$lengkap)

                    <div class="measurement-alert mt-4">

                        <i class="bi bi-info-circle-fill"></i>

                        <div>
                            <strong>Data ukuran belum lengkap.</strong>
                            <br>

                            Masih ada
                            {{ $totalUkuran - $jumlahTerisi }}
                            ukuran yang belum diisi.

                            Silakan lengkapi data ukuran pelanggan agar dapat
                            digunakan sebagai acuan jahitan.
                        </div>

                    </div>

                @else

                    <div class="measurement-success">

                        <i class="bi bi-check-circle-fill"></i>

                        <div>
                            <strong>Semua ukuran sudah lengkap.</strong>
                            <br>

                            Data ukuran pelanggan siap digunakan sebagai
                            acuan jahitan.
                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection
