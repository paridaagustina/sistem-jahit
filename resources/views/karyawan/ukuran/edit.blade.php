@extends('layouts.karyawan')

@section('title', 'Edit Ukuran - JAITIN')
@section('page-title', 'Edit Ukuran Pelanggan')
@section('page-description', 'Perbarui data ukuran pelanggan sesuai hasil pengukuran terbaru.')

@push('styles')
<style>
    .ukuran-edit {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-soft: #f8eeeb;
        --cream: #fffaf6;
        --text: #493936;
        --muted: #927f7b;
        --border: #eee1dc;

        color: var(--text);
        max-width: 1100px;
        margin: 0 auto;
    }

    .ukuran-edit *,
    .ukuran-edit *::before,
    .ukuran-edit *::after {
        box-sizing: border-box;
    }

    /* BANNER */
    .ukuran-edit .edit-banner {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 30px 32px;
        margin-bottom: 25px;
        border-radius: 20px;
        background: linear-gradient(120deg, #b8898d, #d5aeb0);
        color: white;
        box-shadow: 0 10px 25px rgba(184, 137, 141, .17);
        animation: editFade .5s ease;
    }

    .ukuran-edit .banner-content {
        position: relative;
        z-index: 2;
    }

    .ukuran-edit .banner-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        margin-bottom: 12px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        background: rgba(255,255,255,.15);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .4px;
    }

    .ukuran-edit .edit-banner h2 {
        margin: 0 0 9px;
        color: white;
        font-size: 25px;
        font-weight: 750;
    }

    .ukuran-edit .edit-banner p {
        max-width: 540px;
        margin: 0;
        color: rgba(255,255,255,.9);
        font-size: 13px;
        line-height: 1.7;
    }

    .ukuran-edit .banner-icon {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 85px;
        height: 85px;
        flex-shrink: 0;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 23px;
        background: rgba(255,255,255,.17);
    }

    .ukuran-edit .banner-icon .material-symbols-rounded {
        font-size: 47px;
    }

    .ukuran-edit .banner-decoration {
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.09);
        pointer-events: none;
    }

    .ukuran-edit .decoration-one {
        width: 180px;
        height: 180px;
        right: 90px;
        top: -110px;
    }

    .ukuran-edit .decoration-two {
        width: 120px;
        height: 120px;
        right: -25px;
        bottom: -75px;
    }

    /* INFO STEPS */
    .ukuran-edit .step-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .ukuran-edit .step-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px;
        border: 1px solid var(--border);
        border-radius: 14px;
        background: #fff;
        transition: .25s ease;
    }

    .ukuran-edit .step-card:hover {
        transform: translateY(-3px);
        border-color: #d9b5b6;
        box-shadow: 0 7px 18px rgba(120, 75, 75, .06);
    }

    .ukuran-edit .step-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border-radius: 11px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 15px;
        font-weight: 750;
    }

    .ukuran-edit .step-card strong {
        display: block;
        margin-bottom: 3px;
        color: var(--text);
        font-size: 12px;
    }

    .ukuran-edit .step-card small {
        color: var(--muted);
        font-size: 10px;
        line-height: 1.5;
    }

    /* FORM CARD */
    .ukuran-edit .form-card {
        padding: 28px;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: #fff;
        box-shadow: 0 8px 25px rgba(99, 65, 65, .045);
        animation: editFade .6s ease;
    }

    .ukuran-edit .form-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 22px;
        margin-bottom: 22px;
        border-bottom: 1px solid #f0e6e2;
    }

    .ukuran-edit .heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 49px;
        height: 49px;
        flex-shrink: 0;
        border-radius: 15px;
        background: var(--pink-soft);
        color: var(--pink-dark);
    }

    .ukuran-edit .heading-icon .material-symbols-rounded {
        font-size: 27px;
    }

    .ukuran-edit .form-heading h3 {
        margin: 0 0 5px;
        color: var(--text);
        font-size: 17px;
        font-weight: 750;
    }

    .ukuran-edit .form-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
    }

    /* ALERT */
    .ukuran-edit .alert-error {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 17px;
        margin-bottom: 22px;
        border: 1px solid #f0cccc;
        border-radius: 12px;
        background: #fff4f3;
        color: #a33d48;
        font-size: 12px;
    }

    .ukuran-edit .alert-error > .material-symbols-rounded {
        flex-shrink: 0;
        font-size: 22px;
    }

    .ukuran-edit .alert-error strong {
        display: block;
        margin-bottom: 5px;
    }

    .ukuran-edit .alert-error ul {
        padding-left: 18px;
        margin: 5px 0 0;
        line-height: 1.7;
    }

    /* SECTION */
    .ukuran-edit .form-section {
        margin-top: 25px;
    }

    .ukuran-edit .form-section:first-of-type {
        margin-top: 0;
    }

    .ukuran-edit .form-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 13px;
        margin-bottom: 18px;
        border-bottom: 1px solid #f3e9e5;
        color: var(--pink-dark);
        font-size: 14px;
        font-weight: 750;
    }

    .ukuran-edit .form-section-title .material-symbols-rounded {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 31px;
        height: 31px;
        border-radius: 9px;
        background: var(--pink-soft);
        font-size: 19px;
    }

    .ukuran-edit .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 19px;
    }

    .ukuran-edit .form-group {
        min-width: 0;
    }

    .ukuran-edit .full-width {
        grid-column: 1 / -1;
    }

    .ukuran-edit label {
        display: block;
        margin-bottom: 8px;
        color: #594646;
        font-size: 12px;
        font-weight: 700;
    }

    .ukuran-edit .required {
        margin-left: 3px;
        color: #c45f6a;
    }

    /* INPUT */
    .ukuran-edit .form-control {
        display: block;
        width: 100%;
        min-height: 45px;
        padding: 11px 13px;
        border: 1px solid #e8dcd7;
        border-radius: 11px;
        outline: none;
        background: #fff;
        color: var(--text);
        font-family: inherit;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .ukuran-edit .form-control:hover {
        border-color: #d5b4b3;
    }

    .ukuran-edit .form-control:focus {
        border-color: var(--pink);
        background: #fffdfc;
        box-shadow: 0 0 0 3px rgba(184, 137, 141, .13);
    }

    .ukuran-edit .form-control.is-invalid {
        border-color: #d98b91;
        background: #fffafa;
    }

    .ukuran-edit .form-control option {
        color: var(--text);
    }

    .ukuran-edit .field-hint {
        display: flex;
        align-items: flex-start;
        gap: 5px;
        margin-top: 7px;
        color: #9a8987;
        font-size: 10px;
        line-height: 1.6;
    }

    .ukuran-edit .field-hint .material-symbols-rounded {
        font-size: 14px;
    }

    .ukuran-edit .field-error {
        margin-top: 6px;
        color: #b6424b;
        font-size: 11px;
    }

    /* UNIT */
    .ukuran-edit .input-unit {
        position: relative;
    }

    .ukuran-edit .input-unit .form-control {
        padding-right: 48px;
    }

    .ukuran-edit .unit-label {
        position: absolute;
        top: 50%;
        right: 13px;
        transform: translateY(-50%);
        color: var(--muted);
        font-size: 11px;
        font-weight: 700;
        pointer-events: none;
    }

    /* NOTICE */
    .ukuran-edit .measurement-notice {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 17px;
        margin-top: 25px;
        border: 1px solid #eadbd5;
        border-radius: 12px;
        background: var(--cream);
    }

    .ukuran-edit .measurement-notice .material-symbols-rounded {
        color: var(--pink-dark);
        font-size: 21px;
        flex-shrink: 0;
    }

    .ukuran-edit .measurement-notice strong {
        display: block;
        margin-bottom: 4px;
        color: #76585b;
        font-size: 12px;
    }

    .ukuran-edit .measurement-notice p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
    }

    /* ACTIONS */
    .ukuran-edit .form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 11px;
        flex-wrap: wrap;
        padding-top: 23px;
        margin-top: 27px;
        border-top: 1px solid #f0e6e2;
    }

    .ukuran-edit .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 11px 19px;
        border: 1px solid transparent;
        border-radius: 11px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all .25s ease;
    }

    .ukuran-edit .btn .material-symbols-rounded {
        font-size: 18px;
    }

    .ukuran-edit .btn-primary {
        background: var(--pink);
        color: white;
        box-shadow: 0 4px 10px rgba(184, 137, 141, .16);
    }

    .ukuran-edit .btn-primary:hover {
        transform: translateY(-2px);
        background: var(--pink-dark);
        box-shadow: 0 7px 15px rgba(150, 105, 110, .2);
    }

    .ukuran-edit .btn-secondary {
        border-color: #e6d7d2;
        background: white;
        color: #76585b;
    }

    .ukuran-edit .btn-secondary:hover {
        transform: translateY(-2px);
        background: #faf3f0;
        border-color: #d7b9b6;
    }

    @keyframes editFade {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .ukuran-edit .edit-banner {
            padding: 24px;
        }

        .ukuran-edit .edit-banner h2 {
            font-size: 21px;
        }

        .ukuran-edit .step-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .ukuran-edit .form-card {
            padding: 22px;
        }
    }

    @media (max-width: 540px) {
        .ukuran-edit .edit-banner {
            padding: 21px;
        }

        .ukuran-edit .banner-icon {
            width: 58px;
            height: 58px;
            border-radius: 15px;
        }

        .ukuran-edit .banner-icon .material-symbols-rounded {
            font-size: 32px;
        }

        .ukuran-edit .edit-banner h2 {
            font-size: 19px;
        }

        .ukuran-edit .edit-banner p {
            font-size: 11px;
        }

        .ukuran-edit .form-card {
            padding: 18px;
            border-radius: 15px;
        }

        .ukuran-edit .form-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .ukuran-edit .full-width {
            grid-column: auto;
        }

        .ukuran-edit .form-heading h3 {
            font-size: 15px;
        }

        .ukuran-edit .form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .ukuran-edit .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="ukuran-edit">

    {{-- BANNER HEADER --}}
    <div class="edit-banner">
        <div class="banner-decoration decoration-one"></div>
        <div class="banner-decoration decoration-two"></div>

        <div class="banner-content">
            <div class="banner-label">
                <span class="material-symbols-rounded" style="font-size:15px;">edit_note</span>
                PENGELOLAAN DATA UKURAN
            </div>

            <h2>Edit Ukuran Pelanggan</h2>

            <p>
                Perbarui informasi ukuran tubuh pelanggan dengan teliti
                agar data pengukuran tetap akurat dan sesuai kebutuhan jahitan.
            </p>
        </div>

        <div class="banner-icon">
            <span class="material-symbols-rounded">straighten</span>
        </div>
    </div>

    {{-- STEP INFORMATION --}}
    <div class="step-grid">
        <div class="step-card">
            <div class="step-number">01</div>
            <div>
                <strong>Periksa Pelanggan</strong>
                <small>Pastikan data pelanggan sudah benar.</small>
            </div>
        </div>

        <div class="step-card">
            <div class="step-number">02</div>
            <div>
                <strong>Perbarui Ukuran</strong>
                <small>Sesuaikan dengan hasil pengukuran terbaru.</small>
            </div>
        </div>

        <div class="step-card">
            <div class="step-number">03</div>
            <div>
                <strong>Simpan Perubahan</strong>
                <small>Pastikan seluruh data sudah diperiksa.</small>
            </div>
        </div>
    </div>

    {{-- FORM CARD --}}
    <div class="form-card">

        <div class="form-heading">
            <div class="heading-icon">
                <span class="material-symbols-rounded">edit_note</span>
            </div>

            <div>
                <h3>Formulir Edit Ukuran</h3>
                <p>Periksa dan perbarui informasi ukuran pelanggan sebelum menyimpan perubahan.</p>
            </div>
        </div>

        {{-- VALIDATION ERROR --}}
        @if($errors->any())
            <div class="alert-error">
                <span class="material-symbols-rounded">error</span>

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

        <form
            action="{{ route('karyawan.ukuran.update', $ukuran->id_ukuran) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            {{-- INFORMASI PELANGGAN --}}
            <div class="form-section">
                <div class="form-section-title">
                    <span class="material-symbols-rounded">person</span>
                    Informasi Pelanggan
                </div>

                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="id_user">
                            Nama Pelanggan<span class="required">*</span>
                        </label>

                        <select
                            name="id_user"
                            id="id_user"
                            class="form-control @error('id_user') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih Pelanggan --</option>

                            @foreach($pelanggan as $item)
                                <option
                                    value="{{ $item->id_user }}"
                                    {{ old('id_user', $ukuran->id_user) == $item->id_user ? 'selected' : '' }}
                                >
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>

                        @error('id_user')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                        <div class="field-hint">
                            <span class="material-symbols-rounded">info</span>
                            Pilih pelanggan yang sesuai dengan data pengukuran ini.
                        </div>
                    </div>
                </div>
            </div>

            {{-- DETAIL UKURAN --}}
            <div class="form-section">
                <div class="form-section-title">
                    <span class="material-symbols-rounded">straighten</span>
                    Detail Ukuran Tubuh
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="panjang_baju">Panjang Baju (cm)</label>

                        <div class="input-unit">
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="panjang_baju"
                                id="panjang_baju"
                                class="form-control @error('panjang_baju') is-invalid @enderror"
                                value="{{ old('panjang_baju', $ukuran->panjang_baju) }}"
                                placeholder="Contoh: 70"
                            >
                            <span class="unit-label">cm</span>
                        </div>

                        @error('panjang_baju')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="lebar_bahu">Lebar Bahu (cm)</label>

                        <div class="input-unit">
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="lebar_bahu"
                                id="lebar_bahu"
                                class="form-control @error('lebar_bahu') is-invalid @enderror"
                                value="{{ old('lebar_bahu', $ukuran->lebar_bahu) }}"
                                placeholder="Contoh: 42"
                            >
                            <span class="unit-label">cm</span>
                        </div>

                        @error('lebar_bahu')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="lingkar_dada">Lingkar Dada (cm)</label>

                        <div class="input-unit">
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="lingkar_dada"
                                id="lingkar_dada"
                                class="form-control @error('lingkar_dada') is-invalid @enderror"
                                value="{{ old('lingkar_dada', $ukuran->lingkar_dada) }}"
                                placeholder="Contoh: 92"
                            >
                            <span class="unit-label">cm</span>
                        </div>

                        @error('lingkar_dada')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="lingkar_pinggang">Lingkar Pinggang (cm)</label>

                        <div class="input-unit">
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="lingkar_pinggang"
                                id="lingkar_pinggang"
                                class="form-control @error('lingkar_pinggang') is-invalid @enderror"
                                value="{{ old('lingkar_pinggang', $ukuran->lingkar_pinggang) }}"
                                placeholder="Contoh: 80"
                            >
                            <span class="unit-label">cm</span>
                        </div>

                        @error('lingkar_pinggang')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="lingkar_lengan">Lingkar Lengan (cm)</label>

                        <div class="input-unit">
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="lingkar_lengan"
                                id="lingkar_lengan"
                                class="form-control @error('lingkar_lengan') is-invalid @enderror"
                                value="{{ old('lingkar_lengan', $ukuran->lingkar_lengan) }}"
                                placeholder="Contoh: 30"
                            >
                            <span class="unit-label">cm</span>
                        </div>

                        @error('lingkar_lengan')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tanggal">
                            Tanggal Pengukuran<span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            name="tanggal"
                            id="tanggal"
                            class="form-control @error('tanggal') is-invalid @enderror"
                            value="{{ old('tanggal', $ukuran->tanggal ? \Carbon\Carbon::parse($ukuran->tanggal)->format('Y-m-d') : '') }}"
                            required
                        >

                        @error('tanggal')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                        <div class="field-hint">
                            <span class="material-symbols-rounded">calendar_month</span>
                            Masukkan tanggal pengukuran terakhir.
                        </div>
                    </div>

                </div>
            </div>

            {{-- INFORMATION NOTICE --}}
            <div class="measurement-notice">
                <span class="material-symbols-rounded">lightbulb</span>

                <div>
                    <strong>Perhatikan sebelum menyimpan</strong>
                    <p>
                        Pastikan ukuran tubuh sudah sesuai dengan hasil pengukuran.
                        Seluruh ukuran menggunakan satuan sentimeter (cm).
                        Perubahan data akan menggantikan informasi ukuran sebelumnya.
                    </p>
                </div>
            </div>

            {{-- FORM ACTIONS --}}
            <div class="form-actions">
                <a
                    href="{{ route('karyawan.ukuran.index') }}"
                    class="btn btn-secondary"
                >
                    <span class="material-symbols-rounded">arrow_back</span>
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <span class="material-symbols-rounded">save</span>
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection