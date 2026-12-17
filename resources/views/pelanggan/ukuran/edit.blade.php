
@extends('layouts.pelanggan')

@section('title', 'Edit Ukuran - JAITIN')
@section('page-title', 'Edit Ukuran Saya')
@section('page-description', 'Perbarui informasi ukuran tubuh Anda.')

@section('content')
<style>
    .ukuran-edit-page {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e5e3;
        --cream: #fffaf5;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;

        width: 100%;
        color: var(--ink);
        padding-bottom: 25px;
    }

    .ukuran-edit-page * {
        box-sizing: border-box;
    }

    /* HERO */
    .ukuran-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 30px 34px;
        margin-bottom: 28px;
        border-radius: 22px;
        background: linear-gradient(115deg, #a9747b 0%, #b8898d 52%, #d6a9a4 100%);
        box-shadow: 0 10px 25px rgba(150, 105, 110, .15);
    }

    .ukuran-hero::before,
    .ukuran-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.09);
        pointer-events: none;
    }

    .ukuran-hero::before {
        width: 210px;
        height: 210px;
        right: 75px;
        top: -125px;
    }

    .ukuran-hero::after {
        width: 150px;
        height: 150px;
        right: -35px;
        bottom: -90px;
    }

    .ukuran-hero-content {
        position: relative;
        z-index: 1;
    }

    .ukuran-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px;
        color: rgba(255,255,255,.82);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .ukuran-hero h2 {
        margin: 0 0 9px;
        color: #fff;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.4px;
    }

    .ukuran-hero p {
        max-width: 540px;
        margin: 0;
        color: rgba(255,255,255,.88);
        font-size: 13px;
        line-height: 1.7;
    }

    .ukuran-hero-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 68px;
        height: 68px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 20px;
        background: rgba(255,255,255,.16);
        color: #fff;
        font-size: 27px;
        backdrop-filter: blur(5px);
    }

    /* ALERT */
    .ukuran-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 19px;
        margin-bottom: 22px;
        border-radius: 14px;
        font-size: 13px;
        line-height: 1.6;
    }

    .ukuran-alert-error {
        color: #991b1b;
        background: #fff1f0;
        border: 1px solid #fecaca;
    }

    .ukuran-alert-icon {
        margin-top: 2px;
        font-size: 17px;
    }

    .ukuran-alert ul {
        margin: 7px 0 0;
        padding-left: 19px;
    }

    /* FORM CARD */
    .ukuran-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 20px;
        box-shadow: 0 7px 24px rgba(73, 57, 54, .045);
    }

    .ukuran-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 24px 27px;
        border-bottom: 1px solid #f0e5df;
        background: linear-gradient(120deg, #fffaf7, #fff);
    }

    .ukuran-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 14px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 19px;
    }

    .ukuran-card-header h3 {
        margin: 0 0 5px;
        color: var(--ink);
        font-size: 17px;
        font-weight: 800;
    }

    .ukuran-card-header p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .ukuran-card-body {
        padding: 27px;
    }

    .ukuran-section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 20px;
        color: var(--pink-deep);
        font-size: 13px;
        font-weight: 800;
    }

    .ukuran-section-title i {
        font-size: 15px;
    }

    /* FORM GRID */
    .ukuran-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 23px 25px;
    }

    .ukuran-field {
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-width: 0;
    }

    .ukuran-field label {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #5c4743;
        font-size: 12px;
        font-weight: 750;
    }

    .ukuran-field label .required {
        color: #c46f79;
    }

    .ukuran-input-wrap {
        position: relative;
    }

    .ukuran-field input {
        display: block;
        width: 100%;
        height: 47px;
        padding: 11px 48px 11px 14px;
        border: 1px solid var(--border);
        border-radius: 11px;
        outline: none;
        background: #fffdfb;
        color: var(--ink);
        font-family: inherit;
        font-size: 13px;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .ukuran-field input:hover {
        border-color: #d6b8b3;
    }

    .ukuran-field input:focus {
        border-color: var(--pink);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(184, 137, 141, .12);
    }

    .ukuran-field input::placeholder {
        color: #b6a5a0;
    }

    .ukuran-field input[type="date"] {
        padding-right: 13px;
        color-scheme: light;
    }

    .ukuran-input-unit {
        position: absolute;
        top: 50%;
        right: 14px;
        transform: translateY(-50%);
        color: var(--muted);
        font-size: 11px;
        font-weight: 700;
        pointer-events: none;
    }

    .ukuran-error {
        color: #dc2626;
        font-size: 11px;
        line-height: 1.4;
    }

    .ukuran-field input.is-invalid {
        border-color: #ef9a9a;
        background: #fffafa;
    }

    /* INFO */
    .ukuran-info {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 18px;
        margin-top: 28px;
        border: 1px solid #eadbd2;
        border-radius: 13px;
        background: #fffaf5;
        color: #80645e;
        font-size: 12px;
        line-height: 1.8;
    }

    .ukuran-info i {
        margin-top: 3px;
        color: var(--pink-dark);
        font-size: 16px;
    }

    .ukuran-info strong {
        color: var(--pink-deep);
    }

    /* ACTIONS */
    .ukuran-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding-top: 24px;
        margin-top: 25px;
        border-top: 1px solid #f0e5df;
    }

    .ukuran-actions-note {
        color: var(--muted);
        font-size: 11px;
    }

    .ukuran-actions-buttons {
        display: flex;
        justify-content: flex-end;
        gap: 11px;
        flex-wrap: wrap;
    }

    .btn-ukuran {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 43px;
        padding: 11px 19px;
        border: none;
        border-radius: 11px;
        text-decoration: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 12px;
        font-weight: 750;
        transition: all .22s ease;
    }

    .btn-kembali {
        border: 1px solid var(--border);
        background: #fff;
        color: #806b65;
    }

    .btn-kembali:hover {
        border-color: #d4b5b0;
        background: #fff8f5;
        color: var(--pink-deep);
        transform: translateY(-2px);
    }

    .btn-simpan {
        background: linear-gradient(115deg, #a9747b, #b8898d);
        color: #fff;
        box-shadow: 0 5px 13px rgba(150, 105, 110, .18);
    }

    .btn-simpan:hover {
        background: linear-gradient(115deg, #96696e, #a9747b);
        color: #fff;
        box-shadow: 0 7px 17px rgba(150, 105, 110, .24);
        transform: translateY(-2px);
    }

    .btn-ukuran:active {
        transform: scale(.98);
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .ukuran-hero {
            padding: 25px;
        }

        .ukuran-card-body {
            padding: 23px;
        }

        .ukuran-grid {
            gap: 20px;
        }

        .ukuran-actions {
            align-items: flex-start;
            flex-direction: column;
        }

        .ukuran-actions-buttons {
            width: 100%;
        }
    }

    @media (max-width: 550px) {
        .ukuran-hero {
            padding: 22px;
            border-radius: 17px;
        }

        .ukuran-hero h2 {
            font-size: 20px;
        }

        .ukuran-hero p {
            font-size: 12px;
        }

        .ukuran-hero-icon {
            width: 49px;
            height: 49px;
            border-radius: 14px;
            font-size: 20px;
        }

        .ukuran-card {
            border-radius: 16px;
        }

        .ukuran-card-header {
            padding: 19px;
        }

        .ukuran-card-body {
            padding: 19px;
        }

        .ukuran-grid {
            grid-template-columns: 1fr;
            gap: 19px;
        }

        .ukuran-actions-buttons {
            flex-direction: column-reverse;
        }

        .ukuran-actions-buttons .btn-ukuran {
            width: 100%;
        }

        .ukuran-actions-note {
            line-height: 1.6;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ukuran-edit-page *,
        .ukuran-edit-page *::before,
        .ukuran-edit-page *::after {
            transition: none !important;
            animation: none !important;
        }
    }
</style>

<div class="ukuran-edit-page">

    {{-- HERO --}}
    <div class="ukuran-hero">
        <div class="ukuran-hero-content">
            <span class="ukuran-eyebrow">
                <i class="fas fa-user-circle"></i>
                AREA PELANGGAN JAITIN
            </span>

            <h2>Edit Ukuran Saya</h2>

            <p>
                Perbarui informasi ukuran tubuh Anda sesuai hasil pengukuran terbaru
                agar proses pemesanan jahitan tetap sesuai dengan kebutuhan.
            </p>
        </div>

        <div class="ukuran-hero-icon">
            <i class="fas fa-edit"></i>
        </div>
    </div>

    {{-- ERROR VALIDASI --}}
    @if($errors->any())
        <div class="ukuran-alert ukuran-alert-error">
            <i class="fas fa-exclamation-circle ukuran-alert-icon"></i>

            <div>
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- FORM CARD --}}
    <div class="ukuran-card">

        <div class="ukuran-card-header">
            <div class="ukuran-card-icon">
                <i class="fas fa-ruler-combined"></i>
            </div>

            <div>
                <h3>Form Perubahan Ukuran</h3>
                <p>Silakan sesuaikan data ukuran tubuh pada kolom berikut.</p>
            </div>
        </div>

        <div class="ukuran-card-body">

            <div class="ukuran-section-title">
                <i class="fas fa-clipboard-list"></i>
                Informasi Pengukuran Tubuh
            </div>

            <form action="{{ route('pelanggan.ukuran.update', $ukuran->id_ukuran) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="ukuran-grid">

                    {{-- TANGGAL --}}
                    <div class="ukuran-field">
                        <label for="tanggal">
                            Tanggal Pengukuran
                            <span class="required">*</span>
                        </label>

                        <div class="ukuran-input-wrap">
                            <input
                                type="date"
                                id="tanggal"
                                name="tanggal"
                                class="@error('tanggal') is-invalid @enderror"
                                value="{{ old('tanggal', $ukuran->tanggal ? \Carbon\Carbon::parse($ukuran->tanggal)->format('Y-m-d') : '') }}"
                                required
                            >
                        </div>

                        @error('tanggal')
                            <span class="ukuran-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- PANJANG BAJU --}}
                    <div class="ukuran-field">
                        <label for="panjang_baju">Panjang Baju</label>

                        <div class="ukuran-input-wrap">
                            <input
                                type="number"
                                id="panjang_baju"
                                name="panjang_baju"
                                step="0.01"
                                min="0.01"
                                max="500"
                                placeholder="Contoh: 100"
                                class="@error('panjang_baju') is-invalid @enderror"
                                value="{{ old('panjang_baju', $ukuran->panjang_baju) }}"
                            >
                            <span class="ukuran-input-unit">cm</span>
                        </div>

                        @error('panjang_baju')
                            <span class="ukuran-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- LEBAR BAHU --}}
                    <div class="ukuran-field">
                        <label for="lebar_bahu">Lebar Bahu</label>

                        <div class="ukuran-input-wrap">
                            <input
                                type="number"
                                id="lebar_bahu"
                                name="lebar_bahu"
                                step="0.01"
                                min="0.01"
                                max="200"
                                placeholder="Contoh: 38"
                                class="@error('lebar_bahu') is-invalid @enderror"
                                value="{{ old('lebar_bahu', $ukuran->lebar_bahu) }}"
                            >
                            <span class="ukuran-input-unit">cm</span>
                        </div>

                        @error('lebar_bahu')
                            <span class="ukuran-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- LINGKAR DADA --}}
                    <div class="ukuran-field">
                        <label for="lingkar_dada">Lingkar Dada</label>

                        <div class="ukuran-input-wrap">
                            <input
                                type="number"
                                id="lingkar_dada"
                                name="lingkar_dada"
                                step="0.01"
                                min="0.01"
                                max="300"
                                placeholder="Contoh: 90"
                                class="@error('lingkar_dada') is-invalid @enderror"
                                value="{{ old('lingkar_dada', $ukuran->lingkar_dada) }}"
                            >
                            <span class="ukuran-input-unit">cm</span>
                        </div>

                        @error('lingkar_dada')
                            <span class="ukuran-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- LINGKAR PINGGANG --}}
                    <div class="ukuran-field">
                        <label for="lingkar_pinggang">Lingkar Pinggang</label>

                        <div class="ukuran-input-wrap">
                            <input
                                type="number"
                                id="lingkar_pinggang"
                                name="lingkar_pinggang"
                                step="0.01"
                                min="0.01"
                                max="300"
                                placeholder="Contoh: 75"
                                class="@error('lingkar_pinggang') is-invalid @enderror"
                                value="{{ old('lingkar_pinggang', $ukuran->lingkar_pinggang) }}"
                            >
                            <span class="ukuran-input-unit">cm</span>
                        </div>

                        @error('lingkar_pinggang')
                            <span class="ukuran-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- LINGKAR LENGAN --}}
                    <div class="ukuran-field">
                        <label for="lingkar_lengan">Lingkar Lengan</label>

                        <div class="ukuran-input-wrap">
                            <input
                                type="number"
                                id="lingkar_lengan"
                                name="lingkar_lengan"
                                step="0.01"
                                min="0.01"
                                max="200"
                                placeholder="Contoh: 30"
                                class="@error('lingkar_lengan') is-invalid @enderror"
                                value="{{ old('lingkar_lengan', $ukuran->lingkar_lengan) }}"
                            >
                            <span class="ukuran-input-unit">cm</span>
                        </div>

                        @error('lingkar_lengan')
                            <span class="ukuran-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                {{-- INFORMATION --}}
                <div class="ukuran-info">
                    <i class="fas fa-info-circle"></i>

                    <div>
                        <strong>Informasi Pengukuran</strong><br>
                        Minimal satu ukuran tubuh harus diisi. Seluruh ukuran menggunakan
                        satuan sentimeter (cm). Pastikan angka yang dimasukkan sesuai
                        dengan hasil pengukuran sebenarnya.
                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="ukuran-actions">
                    <span class="ukuran-actions-note">
                        <i class="fas fa-shield-alt"></i>
                        Pastikan data ukuran sudah benar sebelum disimpan.
                    </span>

                    <div class="ukuran-actions-buttons">
                        <a href="{{ route('pelanggan.ukuran.index') }}"
                           class="btn-ukuran btn-kembali">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn-ukuran btn-simpan">
                            <i class="fas fa-save"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
