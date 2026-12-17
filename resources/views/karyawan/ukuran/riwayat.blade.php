
@extends('layouts.karyawan')

@section('title', 'Riwayat Ukuran Pelanggan - JAITIN')
@section('page-title', 'Riwayat Ukuran')
@section('page-description', 'Lihat catatan perubahan ukuran pelanggan.')

@push('styles')
<style>
/* =====================================================
   JAITIN - RIWAYAT UKURAN
===================================================== */

.history-page {
    --primary: #b8898d;
    --primary-dark: #96676e;
    --primary-soft: #f7e9e9;
    --cream: #fffaf6;
    --text: #493b3b;
    --muted: #96847e;
    --border: #eee2dd;
    color: var(--text);
    display: flex;
    flex-direction: column;
    gap: 23px;
    width: 100%;
}

.history-page,
.history-page * {
    box-sizing: border-box;
}

.history-page a {
    text-decoration: none;
}

/* ANIMATION */

@keyframes historyFade {
    from {
        opacity: 0;
        transform: translateY(17px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes historyFloat {
    0%, 100% { transform: translateY(0) rotate(-5deg); }
    50% { transform: translateY(-7px) rotate(2deg); }
}

.history-animate {
    animation: historyFade .6s ease both;
}

.history-delay-1 { animation-delay: .1s; }
.history-delay-2 { animation-delay: .2s; }
.history-delay-3 { animation-delay: .3s; }

/* HERO */

.history-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    min-height: 195px;
    padding: 30px 34px;
    overflow: hidden;
    border-radius: 23px;
    color: #fffaf5;
    background: linear-gradient(115deg, #90636b 0%, #b8898d 58%, #d5a69b 100%);
    box-shadow: 0 13px 30px rgba(142, 98, 104, .15);
}

.history-hero::before,
.history-hero::after {
    position: absolute;
    content: "";
    border-radius: 50%;
    pointer-events: none;
}

.history-hero::before {
    width: 260px;
    height: 260px;
    top: -175px;
    right: 120px;
    border: 1px solid rgba(255,255,255,.22);
    box-shadow:
        0 0 0 25px rgba(255,255,255,.035),
        0 0 0 55px rgba(255,255,255,.025);
}

.history-hero::after {
    width: 200px;
    height: 200px;
    right: -60px;
    bottom: -140px;
    background: rgba(255,255,255,.09);
}

.history-hero-content {
    position: relative;
    z-index: 2;
    max-width: 650px;
}

.history-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 13px;
    margin-bottom: 14px;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 30px;
    background: rgba(255,255,255,.13);
    color: #fffaf5;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.1px;
}

.history-hero h2 {
    margin: 0 0 9px;
    color: #fffaf5;
    font-family: 'Playfair Display', serif;
    font-size: clamp(24px, 3vw, 32px);
    font-weight: 700;
}

.history-hero h2 span {
    color: #ffead8;
}

.history-hero p {
    max-width: 530px;
    margin: 0;
    color: rgba(255,250,245,.9);
    font-size: 12px;
    line-height: 1.9;
}

.history-hero-icon {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100px;
    height: 100px;
    flex-shrink: 0;
    margin-right: 22px;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 28px;
    background: rgba(255,255,255,.14);
    animation: historyFloat 4s ease-in-out infinite;
}

.history-hero-icon .material-symbols-rounded {
    color: white;
    font-size: 50px;
}

/* BACK BUTTON */

.history-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    align-self: flex-start;
    padding: 10px 15px;
    border: 1px solid var(--border);
    border-radius: 11px;
    background: #fff;
    color: #806367 !important;
    font-size: 11px;
    font-weight: 800;
    transition: .25s ease;
}

.history-back:hover {
    background: var(--primary-soft);
    border-color: #e7c9cb;
    transform: translateX(-3px);
}

.history-back .material-symbols-rounded {
    font-size: 18px;
}

/* CUSTOMER INFORMATION */

.history-customer {
    position: relative;
    display: flex;
    align-items: center;
    gap: 19px;
    padding: 23px;
    overflow: hidden;
    border: 1px solid var(--border);
    border-radius: 19px;
    background: #fff;
    box-shadow: 0 7px 22px rgba(99,65,65,.045);
}

.history-customer-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 61px;
    height: 61px;
    flex-shrink: 0;
    border-radius: 19px;
    background: linear-gradient(135deg, #f5e2e4, #f9eee7);
    color: #986b71;
    font-size: 23px;
    font-weight: 800;
}

.history-customer-info {
    flex: 1;
    min-width: 0;
}

.history-overline {
    display: block;
    margin-bottom: 5px;
    color: #a18b84;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.history-customer-info h3 {
    margin: 0;
    color: var(--text);
    font-size: 17px;
    font-weight: 800;
}

.history-customer-info p {
    margin: 5px 0 0;
    color: var(--muted);
    font-size: 11px;
}

.history-customer-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.history-meta-item {
    min-width: 105px;
    padding: 12px 15px;
    border: 1px solid #f0e6e2;
    border-radius: 12px;
    background: #fffaf7;
}

.history-meta-item span {
    display: block;
    color: var(--muted);
    font-size: 9px;
}

.history-meta-item strong {
    display: block;
    margin-top: 5px;
    color: var(--text);
    font-size: 14px;
    font-weight: 800;
}

/* SECTION HEADING */

.history-section {
    padding: 24px;
    border: 1px solid var(--border);
    border-radius: 20px;
    background: white;
    box-shadow: 0 7px 22px rgba(99,65,65,.045);
}

.history-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 24px;
}

.history-heading-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.history-heading-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 14px;
    background: var(--primary-soft);
    color: var(--primary-dark);
}

.history-heading-icon .material-symbols-rounded {
    font-size: 23px;
}

.history-heading-left h3 {
    margin: 0;
    color: var(--text);
    font-size: 15px;
    font-weight: 800;
}

.history-heading-left p {
    margin: 4px 0 0;
    color: var(--muted);
    font-size: 10px;
}

.history-total-badge {
    padding: 8px 12px;
    border-radius: 30px;
    background: var(--primary-soft);
    color: #a36e77;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

/* TIMELINE */

.history-timeline {
    position: relative;
    padding-left: 31px;
}

.history-timeline::before {
    position: absolute;
    top: 13px;
    bottom: 20px;
    left: 10px;
    width: 2px;
    background: linear-gradient(to bottom, #d5a5aa, #f1e5df);
    content: "";
}

.history-item {
    position: relative;
    margin-bottom: 22px;
    animation: historyFade .5s ease both;
}

.history-item:last-child {
    margin-bottom: 0;
}

.history-dot {
    position: absolute;
    top: 20px;
    left: -27px;
    z-index: 2;
    width: 14px;
    height: 14px;
    border: 3px solid #fff;
    border-radius: 50%;
    background: #bd858d;
    box-shadow: 0 0 0 2px #e8cdd0;
}

.history-item:first-child .history-dot {
    background: #6eaa82;
    box-shadow: 0 0 0 2px #d9ecdf;
}

.history-record {
    overflow: hidden;
    border: 1px solid #eee5e1;
    border-radius: 16px;
    background: #fff;
    transition: .25s ease;
}

.history-record:hover {
    border-color: #dfc1c3;
    box-shadow: 0 8px 22px rgba(99,65,65,.07);
    transform: translateY(-2px);
}

.history-record-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 17px 19px;
    border-bottom: 1px solid #f1e9e5;
    background: linear-gradient(110deg, #fffaf7, #fff);
}

.history-record-title {
    display: flex;
    align-items: center;
    gap: 11px;
}

.history-record-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    border-radius: 12px;
    background: #f5e5e7;
    color: #986b71;
}

.history-record-icon .material-symbols-rounded {
    font-size: 20px;
}

.history-record-title h4 {
    margin: 0;
    color: var(--text);
    font-size: 13px;
    font-weight: 800;
}

.history-record-title p {
    margin: 4px 0 0;
    color: var(--muted);
    font-size: 10px;
}

.history-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 7px 10px;
    border-radius: 30px;
    background: #f6e9ea;
    color: #a36e77;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

.history-badge.latest {
    background: #e7f2e9;
    color: #56846a;
}

.history-actor {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 13px 19px;
    color: var(--muted);
    font-size: 10px;
}

.history-actor .material-symbols-rounded {
    color: #b8898d;
    font-size: 18px;
}

.history-actor strong {
    color: #725b57;
}

/* TABLE */

.history-table-wrap {
    padding: 0 19px 17px;
    overflow-x: auto;
}

.history-table {
    width: 100%;
    min-width: 490px;
    border-collapse: separate;
    border-spacing: 0;
    overflow: hidden;
    border: 1px solid #f0e7e3;
    border-radius: 11px;
}

.history-table thead {
    background: #f9f1ed;
}

.history-table th {
    padding: 12px 14px;
    color: #806862;
    font-size: 10px;
    font-weight: 800;
    text-align: left;
    white-space: nowrap;
}

.history-table td {
    padding: 12px 14px;
    border-top: 1px solid #f1eae6;
    color: #725b57;
    font-size: 11px;
}

.history-table tbody tr {
    transition: background .2s;
}

.history-table tbody tr:hover {
    background: #fffaf7;
}

.history-table td:first-child {
    font-weight: 800;
}

.history-value {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.history-value.before {
    color: #b2766d;
}

.history-value.after {
    color: #56846a;
}

.history-value .material-symbols-rounded {
    font-size: 14px;
}

.history-unit {
    color: #a18b84;
    font-size: 9px;
}

.history-no-change {
    color: #b3a29c;
    font-size: 10px;
    font-style: italic;
}

/* EMPTY STATE */

.history-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 55px 20px;
    border: 1px dashed #e6d5d0;
    border-radius: 17px;
    background: #fffcf9;
    text-align: center;
}

.history-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 76px;
    height: 76px;
    margin-bottom: 17px;
    border-radius: 25px;
    background: #f7e8e9;
    color: #b8898d;
}

.history-empty-icon .material-symbols-rounded {
    font-size: 38px;
}

.history-empty h4 {
    margin: 0 0 7px;
    color: var(--text);
    font-size: 15px;
    font-weight: 800;
}

.history-empty p {
    max-width: 380px;
    margin: 0;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.8;
}

/* FOOTER */

.history-footer {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 14px 16px;
    border: 1px solid #eee1d9;
    border-radius: 13px;
    background: #fffaf6;
    color: #927c72;
    font-size: 10px;
    line-height: 1.7;
}

.history-footer .material-symbols-rounded {
    flex-shrink: 0;
    color: #b8898d;
    font-size: 19px;
}

/* RESPONSIVE */

@media(max-width: 850px) {
    .history-customer {
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .history-customer-meta {
        width: 100%;
        padding-left: 80px;
    }
}

@media(max-width: 600px) {
    .history-page {
        gap: 17px;
    }

    .history-hero {
        min-height: auto;
        padding: 24px 20px;
        border-radius: 18px;
    }

    .history-hero-icon {
        width: 70px;
        height: 70px;
        margin: 0;
        border-radius: 19px;
    }

    .history-hero-icon .material-symbols-rounded {
        font-size: 35px;
    }

    .history-hero h2 {
        font-size: 23px;
    }

    .history-hero p {
        font-size: 11px;
    }

    .history-section {
        padding: 17px 13px;
    }

    .history-customer {
        padding: 17px;
        gap: 13px;
    }

    .history-customer-avatar {
        width: 49px;
        height: 49px;
        border-radius: 15px;
    }

    .history-customer-info h3 {
        font-size: 14px;
    }

    .history-customer-meta {
        padding-left: 0;
        gap: 8px;
    }

    .history-meta-item {
        flex: 1;
        min-width: 0;
        padding: 10px;
    }

    .history-section-heading {
        align-items: flex-start;
    }

    .history-heading-left h3 {
        font-size: 13px;
    }

    .history-timeline {
        padding-left: 23px;
    }

    .history-timeline::before {
        left: 6px;
    }

    .history-dot {
        left: -23px;
        width: 12px;
        height: 12px;
    }

    .history-record-header {
        align-items: flex-start;
        padding: 14px;
    }

    .history-record-title h4 {
        font-size: 11px;
    }

    .history-record-title p {
        font-size: 9px;
    }

    .history-badge {
        padding: 6px 8px;
        font-size: 8px;
    }

    .history-actor {
        padding: 11px 14px;
        flex-wrap: wrap;
    }

    .history-table-wrap {
        padding: 0 12px 13px;
    }
}

@media(max-width: 430px) {
    .history-hero-icon {
        display: none;
    }

    .history-section-heading {
        flex-direction: column;
    }

    .history-total-badge {
        margin-left: 55px;
    }

    .history-record-header {
        flex-wrap: wrap;
    }
}

@media(prefers-reduced-motion: reduce) {
    .history-animate,
    .history-hero-icon,
    .history-item {
        animation: none !important;
    }

    .history-record,
    .history-back {
        transition: none !important;
    }
}
</style>
@endpush

@section('content')

@php
    $kolomUkuran = [
        'panjang_baju' => 'Panjang Baju',
        'lebar_bahu' => 'Lebar Bahu',
        'lingkar_dada' => 'Lingkar Dada',
        'lingkar_pinggang' => 'Lingkar Pinggang',
        'lingkar_lengan' => 'Lingkar Lengan',
    ];

    // Ambil riwayat yang sudah dimuat oleh controller.
    $daftarRiwayat = $ukuran->riwayat;

    $namaPelanggan = $ukuran->user->nama ?? 'Pelanggan';
    $inisial = mb_strtoupper(mb_substr(trim($namaPelanggan), 0, 1));
@endphp

<div class="history-page">

    {{-- HERO --}}
    <section class="history-hero history-animate">
        <div class="history-hero-content">
            <div class="history-label">
                <span class="material-symbols-rounded">auto_awesome</span>
                JAITIN MEASUREMENT HISTORY
            </div>

            <h2>
                Riwayat Perubahan<br>
                <span>Ukuran Pelanggan</span>
            </h2>

            <p>
                Pantau setiap perubahan data ukuran pelanggan secara
                terstruktur. Semua catatan tersimpan agar riwayat pengukuran
                tetap mudah diperiksa.
            </p>
        </div>

        <div class="history-hero-icon" aria-hidden="true">
            <span class="material-symbols-rounded">history</span>
        </div>
    </section>

    {{-- KEMBALI --}}
    <a href="{{ route('karyawan.ukuran.show', $ukuran->id_ukuran) }}"
       class="history-back history-animate">
        <span class="material-symbols-rounded">arrow_back</span>
        Kembali ke Detail Ukuran
    </a>

    {{-- INFORMASI PELANGGAN --}}
    <section class="history-customer history-animate history-delay-1">

        <div class="history-customer-avatar">
            {{ $inisial }}
        </div>

        <div class="history-customer-info">
            <span class="history-overline">Informasi Pelanggan</span>
            <h3>{{ $namaPelanggan }}</h3>
            <p>Data pengukuran pelanggan JAITIN</p>
        </div>

        <div class="history-customer-meta">
            <div class="history-meta-item">
                <span>ID Ukuran</span>
                <strong>#{{ $ukuran->id_ukuran }}</strong>
            </div>

            <div class="history-meta-item">
                <span>Total Riwayat</span>
                <strong>{{ $daftarRiwayat->count() }}</strong>
            </div>
        </div>

    </section>

    {{-- DAFTAR RIWAYAT --}}
    <section class="history-section history-animate history-delay-2">

        <div class="history-section-heading">

            <div class="history-heading-left">
                <div class="history-heading-icon">
                    <span class="material-symbols-rounded">manage_history</span>
                </div>

                <div>
                    <h3>Catatan Aktivitas</h3>
                    <p>Rekam jejak perubahan data ukuran pelanggan.</p>
                </div>
            </div>

            <span class="history-total-badge">
                {{ $daftarRiwayat->count() }} Catatan Tersimpan
            </span>

        </div>

        @if($daftarRiwayat->isNotEmpty())

            <div class="history-timeline">

                @foreach($daftarRiwayat as $item)

                    <article class="history-item"
                             style="animation-delay: {{ min($loop->index * 0.07, 0.5) }}s">

                        <span class="history-dot"></span>

                        <div class="history-record">

                            {{-- HEADER RIWAYAT --}}
                            <div class="history-record-header">

                                <div class="history-record-title">

                                    <div class="history-record-icon">
                                        <span class="material-symbols-rounded">
                                            {{ $loop->last ? 'add_task' : 'edit_note' }}
                                        </span>
                                    </div>

                                    <div>
                                        <h4>{{ $item->aksi }}</h4>

                                        <p>
                                            <span class="material-symbols-rounded"
                                                  style="font-size:13px; vertical-align:middle;">
                                                schedule
                                            </span>

                                            {{ $item->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                                        </p>
                                    </div>

                                </div>

                                <span class="history-badge {{ $loop->first ? 'latest' : '' }}">
                                    <span class="material-symbols-rounded"
                                          style="font-size:13px;">
                                        {{ $loop->first ? 'verified' : 'history' }}
                                    </span>

                                    {{ $loop->first ? 'Terbaru' : 'Riwayat' }}
                                </span>

                            </div>

                            {{-- PELAKU PERUBAHAN --}}
                            <div class="history-actor">
                                <span class="material-symbols-rounded">account_circle</span>

                                <span>Dilakukan oleh:</span>

                                <strong>
                                    {{ $item->user->nama ?? 'Pengguna tidak diketahui' }}
                                </strong>
                            </div>

                            {{-- PERBANDINGAN UKURAN --}}
                            <div class="history-table-wrap">

                                <table class="history-table">

                                    <thead>
                                        <tr>
                                            <th>Jenis Ukuran</th>
                                            <th>Data Sebelumnya</th>
                                            <th>Data Sesudahnya</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @foreach($kolomUkuran as $kolom => $label)

                                            @php
                                                $sebelum = $item->data_sebelum[$kolom] ?? null;
                                                $sesudah = $item->data_sesudah[$kolom] ?? null;

                                                $nilaiBerubah = (string) ($sebelum ?? '') !== (string) ($sesudah ?? '');
                                            @endphp

                                            <tr>
                                                <td>{{ $label }}</td>

                                                <td>
                                                    @if($sebelum !== null && $sebelum !== '')
                                                        <span class="history-value before">
                                                            {{ number_format((float) $sebelum, 2, ',', '.') }}
                                                            <span class="history-unit">cm</span>
                                                        </span>
                                                    @else
                                                        <span class="history-no-change">Belum diisi</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    @if($sesudah !== null && $sesudah !== '')
                                                        <span class="history-value after">
                                                            {{ number_format((float) $sesudah, 2, ',', '.') }}
                                                            <span class="history-unit">cm</span>
                                                        </span>
                                                    @else
                                                        <span class="history-no-change">Belum diisi</span>
                                                    @endif
                                                </td>
                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        @else

            {{-- EMPTY STATE --}}
            <div class="history-empty">

                <div class="history-empty-icon">
                    <span class="material-symbols-rounded">history</span>
                </div>

                <h4>Belum Ada Riwayat Perubahan</h4>

                <p>
                    Belum terdapat catatan perubahan ukuran untuk pelanggan ini.
                    Riwayat akan muncul secara otomatis setelah data ukuran
                    ditambahkan atau diperbarui.
                </p>

            </div>

        @endif

    </section>

    {{-- INFORMASI --}}
    <div class="history-footer history-animate history-delay-3">
        <span class="material-symbols-rounded">info</span>
        <span>
            Riwayat ini digunakan sebagai dokumentasi perubahan ukuran.
            Data sebelumnya dan data terbaru ditampilkan agar setiap perubahan
            dapat diperiksa kembali.
        </span>
    </div>

</div>

@endsection
