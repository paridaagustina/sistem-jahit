
@extends('layouts.pelanggan')

@section('title', 'Ukuran Saya - JAITIN')
@section('page-title', 'Ukuran Saya')
@section('page-description', 'Kelola dan simpan ukuran tubuh untuk kebutuhan pesanan jahit Anda.')

@section('styles')
<style>
    .ukuran-page {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e5e3;
        --cream: #fffaf5;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;

        display: flex;
        flex-direction: column;
        gap: 24px;
        padding-bottom: 25px;
        color: var(--ink);
        animation: ukuranFade .5s ease;
    }

    .ukuran-page *,
    .ukuran-page *::before,
    .ukuran-page *::after {
        box-sizing: border-box;
    }

    @keyframes ukuranFade {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* BANNER */
    .ukuran-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 185px;
        padding: 32px 36px;
        border-radius: 22px;
        background: linear-gradient(
            115deg,
            #a9747b 0%,
            #b8898d 52%,
            #d6a9a4 100%
        );
        color: #fff;
        box-shadow: 0 12px 30px rgba(150, 105, 110, .16);
    }

    .ukuran-hero::before,
    .ukuran-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        border-radius: 50%;
        background: rgba(255,255,255,.09);
        pointer-events: none;
    }

    .ukuran-hero::before {
        width: 240px;
        height: 240px;
        right: 70px;
        top: -145px;
    }

    .ukuran-hero::after {
        width: 190px;
        height: 190px;
        right: -50px;
        bottom: -120px;
    }

    .ukuran-hero-content {
        position: relative;
        z-index: 1;
        max-width: 650px;
    }

    .ukuran-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 13px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .ukuran-hero h2 {
        margin: 0 0 10px;
        color: #fff;
        font-size: clamp(22px, 3vw, 28px);
        font-weight: 750;
        line-height: 1.3;
        letter-spacing: -.5px;
    }

    .ukuran-hero p {
        max-width: 550px;
        margin: 0;
        color: rgba(255,255,255,.92);
        font-size: 12px;
        line-height: 1.9;
    }

    .ukuran-hero-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100px;
        height: 100px;
        flex-shrink: 0;
        border: 1px solid rgba(255,255,255,.28);
        border-radius: 28px;
        background: rgba(255,255,255,.15);
        color: #fff;
        font-size: 44px;
        transform: rotate(-5deg);
        box-shadow: 0 10px 25px rgba(91, 56, 61, .08);
    }

    /* ALERT */
    .ukuran-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 17px;
        border-radius: 13px;
        font-size: 12px;
        line-height: 1.7;
        animation: ukuranFade .3s ease;
    }

    .ukuran-alert.success {
        border: 1px solid #d5e9d8;
        background: #edf7ee;
        color: #34794c;
    }

    .ukuran-alert.error {
        border: 1px solid #f0d4d1;
        background: #fff0ee;
        color: #a34d48;
    }

    .ukuran-alert-icon {
        flex-shrink: 0;
        font-size: 16px;
    }

    .ukuran-alert ul {
        padding-left: 20px;
        margin: 8px 0 0;
    }

    /* MAIN CARD */
    .ukuran-card {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: #fffdfb;
        box-shadow: 0 5px 20px rgba(73, 57, 54, .035);
    }

    .ukuran-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        padding: 24px 26px;
        border-bottom: 1px solid #f0e7e2;
        background: linear-gradient(110deg, #fffaf7, #fffdfb);
    }

    .ukuran-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .ukuran-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 14px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 20px;
    }

    .ukuran-card-header h3 {
        margin: 0;
        color: var(--ink);
        font-size: 16px;
        font-weight: 750;
    }

    .ukuran-card-description {
        margin-top: 6px;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .ukuran-header-actions {
        display: flex;
        align-items: center;
        gap: 11px;
        flex-wrap: wrap;
    }

    .ukuran-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 13px;
        border: 1px solid #eddbd9;
        border-radius: 30px;
        background: #faf0ee;
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* BUTTON */
    .btn-ukuran {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 38px;
        padding: 10px 15px;
        border: 1px solid transparent;
        border-radius: 10px;
        cursor: pointer;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all .25s ease;
        white-space: nowrap;
    }

    .btn-tambah {
        border-color: var(--pink);
        background: var(--pink);
        color: #fff !important;
    }

    .btn-tambah:hover {
        border-color: var(--pink-dark);
        background: var(--pink-dark);
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 7px 16px rgba(150, 105, 110, .2);
    }

    .btn-edit {
        border-color: #eddbd9;
        background: #faf0ee;
        color: var(--pink-dark) !important;
    }

    .btn-edit:hover {
        border-color: #d9b5b5;
        background: #f2dfdd;
        color: var(--pink-deep) !important;
        transform: translateY(-2px);
    }

    .btn-hapus {
        border-color: #f0d6d3;
        background: #fff0ee;
        color: #b75b55 !important;
    }

    .btn-hapus:hover {
        border-color: #e7bcb7;
        background: #fbe2df;
        color: #963e39 !important;
        transform: translateY(-2px);
    }

    .btn-ukuran:focus-visible {
        outline: 3px solid rgba(184, 137, 141, .3);
        outline-offset: 3px;
    }

    /* TABLE */
    .ukuran-table-container {
        padding: 22px 25px 25px;
    }

    .ukuran-table-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 15px;
    }

    .ukuran-table-heading h4 {
        margin: 0;
        color: var(--ink);
        font-size: 13px;
        font-weight: 750;
    }

    .ukuran-table-heading p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 10px;
    }

    .ukuran-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #eee4df;
        border-radius: 13px;
        scrollbar-width: thin;
        scrollbar-color: #d7b7b5 #f9f1ed;
    }

    .ukuran-table {
        width: 100%;
        min-width: 900px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .ukuran-table th {
        padding: 15px 14px;
        border-bottom: 1px solid #eadbd2;
        background: #f8eeeb;
        color: #80575d;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .25px;
        white-space: nowrap;
    }

    .ukuran-table th:first-child {
        border-top-left-radius: 12px;
    }

    .ukuran-table th:last-child {
        border-top-right-radius: 12px;
    }

    .ukuran-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #f1e9e4;
        color: #594641;
        font-size: 11px;
        white-space: nowrap;
        vertical-align: middle;
    }

    .ukuran-table tbody tr {
        background: #fff;
        transition: background .2s ease;
    }

    .ukuran-table tbody tr:hover {
        background: #fff8f5;
    }

    .ukuran-table tbody tr:last-child td {
        border-bottom: none;
    }

    .ukuran-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 27px;
        height: 27px;
        border-radius: 9px;
        background: #f8eeeb;
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 750;
    }

    .ukuran-date {
        color: #806b65;
        font-weight: 600;
    }

    .ukuran-measurement {
        color: var(--ink);
        font-weight: 700;
    }

    .ukuran-unit {
        margin-left: 2px;
        color: #a18d87;
        font-size: 9px;
        font-weight: 500;
    }

    .ukuran-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .ukuran-actions form {
        margin: 0;
    }

    .ukuran-actions .btn-ukuran {
        min-height: 32px;
        padding: 7px 10px;
        font-size: 10px;
    }

    /* TABLE FOOTER */
    .ukuran-table-footer {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 13px;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .ukuran-table-footer i {
        color: var(--pink-dark);
    }

    /* EMPTY STATE */
    .ukuran-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 50px 20px;
        text-align: center;
    }

    .ukuran-empty-icon {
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

    .ukuran-empty h4 {
        margin: 0 0 9px;
        color: var(--ink);
        font-size: 16px;
        font-weight: 750;
    }

    .ukuran-empty p {
        max-width: 400px;
        margin: 0 0 21px;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.9;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .ukuran-hero {
            padding: 28px;
        }

        .ukuran-card-header {
            padding: 21px;
        }

        .ukuran-table-container {
            padding: 19px;
        }
    }

    @media (max-width: 650px) {
        .ukuran-page {
            gap: 19px;
        }

        .ukuran-hero {
            min-height: auto;
            padding: 25px 22px;
            border-radius: 18px;
        }

        .ukuran-hero h2 {
            font-size: 22px;
        }

        .ukuran-hero p {
            font-size: 11px;
        }

        .ukuran-hero-icon {
            width: 65px;
            height: 65px;
            border-radius: 19px;
            font-size: 29px;
        }

        .ukuran-card {
            border-radius: 17px;
        }

        .ukuran-card-header {
            align-items: flex-start;
            padding: 18px;
        }

        .ukuran-header-actions {
            width: 100%;
            justify-content: space-between;
        }

        .ukuran-table-container {
            padding: 15px;
        }
    }

    @media (max-width: 420px) {
        .ukuran-hero-icon {
            display: none;
        }

        .ukuran-heading-icon {
            width: 40px;
            height: 40px;
        }

        .ukuran-card-header h3 {
            font-size: 14px;
        }

        .ukuran-card-description {
            font-size: 10px;
        }

        .ukuran-header-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .ukuran-header-actions .btn-ukuran {
            width: 100%;
        }

        .ukuran-count {
            justify-content: center;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ukuran-page,
        .ukuran-table tbody tr,
        .btn-ukuran {
            animation: none;
            transition: none;
        }
    }
</style>
@endsection

@section('content')

<div class="ukuran-page">

    {{-- BANNER --}}
    <div class="ukuran-hero">
        <div class="ukuran-hero-content">
            <div class="ukuran-eyebrow">
                <span>✦</span>
                <span>JAITIN CUSTOMER AREA</span>
            </div>

            <h2>Ukuran Tubuh Saya </h2>

            <p>
                Simpan dan kelola ukuran tubuh Anda dengan mudah.
                Data ukuran yang tersimpan dapat membantu proses
                pemesanan jahitan menjadi lebih praktis dan teratur.
            </p>
        </div>

        <div class="ukuran-hero-icon">📏</div>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="ukuran-alert success">
            <span class="ukuran-alert-icon">
                <i class="fas fa-check-circle"></i>
            </span>
            <div>
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if(session('error'))
        <div class="ukuran-alert error">
            <span class="ukuran-alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </span>
            <div>
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="ukuran-alert error">
            <span class="ukuran-alert-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </span>

            <div>
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- KARTU DATA UKURAN --}}
    <div class="ukuran-card">

        <div class="ukuran-card-header">

            <div class="ukuran-heading">
                <div class="ukuran-heading-icon">
                    <i class="fas fa-ruler-combined"></i>
                </div>

                <div>
                    <h3>Riwayat Ukuran Tubuh</h3>
                    <div class="ukuran-card-description">
                        Daftar ukuran tubuh yang pernah Anda simpan.
                    </div>
                </div>
            </div>

            <div class="ukuran-header-actions">

                <span class="ukuran-count">
                    <i class="fas fa-database"></i>
                    {{ $ukuran->count() }} Data Ukuran
                </span>

                <a href="{{ route('pelanggan.ukuran.create') }}"
                   class="btn-ukuran btn-tambah">
                    <i class="fas fa-plus"></i>
                    Tambah Ukuran
                </a>

            </div>

        </div>

        @if($ukuran->count() > 0)

            <div class="ukuran-table-container">

                <div class="ukuran-table-heading">
                    <div>
                        <h4>Daftar Data Pengukuran</h4>
                        <p>Informasi ukuran tubuh yang tersimpan dalam akun Anda.</p>
                    </div>
                </div>

                <div class="ukuran-table-wrapper">

                    <table class="ukuran-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tanggal</th>
                                <th>Panjang Baju</th>
                                <th>Lebar Bahu</th>
                                <th>Lingkar Dada</th>
                                <th>Lingkar Pinggang</th>
                                <th>Lingkar Lengan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($ukuran as $index => $item)

                                <tr>

                                    <td>
                                        <span class="ukuran-number">
                                            {{ $index + 1 }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="ukuran-date">
                                            {{ $item->tanggal
                                                ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y')
                                                : '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="ukuran-measurement">{{ $item->panjang_baju ?? '-' }}</span>
                                        <span class="ukuran-unit">cm</span>
                                    </td>

                                    <td>
                                        <span class="ukuran-measurement">{{ $item->lebar_bahu ?? '-' }}</span>
                                        <span class="ukuran-unit">cm</span>
                                    </td>

                                    <td>
                                        <span class="ukuran-measurement">{{ $item->lingkar_dada ?? '-' }}</span>
                                        <span class="ukuran-unit">cm</span>
                                    </td>

                                    <td>
                                        <span class="ukuran-measurement">{{ $item->lingkar_pinggang ?? '-' }}</span>
                                        <span class="ukuran-unit">cm</span>
                                    </td>

                                    <td>
                                        <span class="ukuran-measurement">{{ $item->lingkar_lengan ?? '-' }}</span>
                                        <span class="ukuran-unit">cm</span>
                                    </td>

                                    <td>
                                        <div class="ukuran-actions">

                                            <a href="{{ route('pelanggan.ukuran.edit', $item->id_ukuran) }}"
                                               class="btn-ukuran btn-edit">
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </a>

                                            <form action="{{ route('pelanggan.ukuran.destroy', $item->id_ukuran) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ukuran ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-ukuran btn-hapus">
                                                    <i class="fas fa-trash"></i>
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="ukuran-table-footer">
                    <i class="fas fa-info-circle"></i>
                    <span>Geser tabel ke samping untuk melihat seluruh informasi ukuran.</span>
                </div>

            </div>

        @else

            {{-- EMPTY STATE --}}
            <div class="ukuran-empty">

                <div class="ukuran-empty-icon">
                    <i class="fas fa-ruler"></i>
                </div>

                <h4>Belum Ada Data Ukuran</h4>

                <p>
                    Anda belum memiliki data ukuran tubuh.
                    Silakan tambahkan ukuran pertama Anda agar
                    lebih mudah saat melakukan pemesanan jahit.
                </p>

                <a href="{{ route('pelanggan.ukuran.create') }}"
                   class="btn-ukuran btn-tambah">
                    <i class="fas fa-plus"></i>
                    Tambah Ukuran Sekarang
                </a>

            </div>

        @endif

    </div>

</div>

@endsection
