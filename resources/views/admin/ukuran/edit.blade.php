
@extends('layouts.admin')

@section('title', 'Edit Ukuran Pelanggan - JAITIN')
@section('page-title', 'Edit Ukuran Pelanggan')
@section('page-description', 'Perbarui data ukuran tubuh pelanggan sesuai hasil pengukuran terbaru.')

@section('styles')
<style>
    .admin-ukuran-edit {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f8eeeb;
        --cream: #fffaf6;
        --text: #493936;
        --muted: #927f7b;
        --border: #eee2dc;

        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        color: var(--text);
        animation: ukuranFade .45s ease;
    }

    .admin-ukuran-edit *,
    .admin-ukuran-edit *::before,
    .admin-ukuran-edit *::after {
        box-sizing: border-box;
    }

    /* BANNER */
    .admin-ukuran-edit .edit-banner {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        min-height: 205px;
        padding: 32px 38px;
        margin-bottom: 26px;
        border-radius: 21px;
        color: #fff;
        background: linear-gradient(
            115deg,
            #a8757c 0%,
            #bd8c8e 52%,
            #dda99b 100%
        );
        box-shadow: 0 10px 28px rgba(150, 105, 110, .15);
    }

    .admin-ukuran-edit .banner-content {
        position: relative;
        z-index: 2;
        max-width: 680px;
    }

    .admin-ukuran-edit .banner-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 13px;
        margin-bottom: 15px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        background: rgba(255,255,255,.14);
        color: #fffaf5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .7px;
    }

    .admin-ukuran-edit .edit-banner h2 {
        margin: 0 0 10px;
        color: #fffaf5;
        font-family: Georgia, serif;
        font-size: 29px;
        font-weight: 700;
    }

    .admin-ukuran-edit .edit-banner p {
        max-width: 570px;
        margin: 0;
        color: rgba(255,255,255,.9);
        font-size: 13px;
        line-height: 1.8;
    }

    .admin-ukuran-edit .banner-icon {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 92px;
        height: 92px;
        flex-shrink: 0;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 25px;
        background: rgba(255,255,255,.15);
        color: white;
        font-size: 43px;
        transform: rotate(5deg);
    }

    .admin-ukuran-edit .banner-decoration {
        position: absolute;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 50%;
        pointer-events: none;
    }

    .admin-ukuran-edit .decoration-one {
        width: 260px;
        height: 260px;
        top: -165px;
        right: 100px;
    }

    .admin-ukuran-edit .decoration-two {
        width: 180px;
        height: 180px;
        right: -65px;
        bottom: -115px;
        background: rgba(255,255,255,.07);
    }

    /* FORM CARD */
    .admin-ukuran-edit .form-card {
        padding: 30px;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 7px 25px rgba(73,57,54,.045);
    }

    .admin-ukuran-edit .form-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 23px;
        margin-bottom: 25px;
        border-bottom: 1px solid #f0e7e2;
    }

    .admin-ukuran-edit .heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 49px;
        height: 49px;
        flex-shrink: 0;
        border-radius: 15px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 22px;
    }

    .admin-ukuran-edit .form-heading h3 {
        margin: 0 0 5px;
        color: var(--text);
        font-size: 17px;
        font-weight: 800;
    }

    .admin-ukuran-edit .form-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.7;
    }

    /* ERROR */
    .admin-ukuran-edit .errors {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 18px;
        margin-bottom: 24px;
        border: 1px solid #f0cccc;
        border-radius: 13px;
        background: #fff4f3;
        color: #a33d48;
        font-size: 12px;
        line-height: 1.7;
    }

    .admin-ukuran-edit .errors-icon {
        flex-shrink: 0;
        font-size: 21px;
    }

    .admin-ukuran-edit .errors strong {
        display: block;
        margin-bottom: 5px;
    }

    .admin-ukuran-edit .errors ul {
        padding-left: 18px;
        margin: 0;
    }

    /* SECTION */
    .admin-ukuran-edit .form-section {
        margin-top: 29px;
    }

    .admin-ukuran-edit .form-section:first-of-type {
        margin-top: 0;
    }

    .admin-ukuran-edit .section-title {
        display: flex;
        align-items: center;
        gap: 11px;
        padding-bottom: 14px;
        margin-bottom: 21px;
        border-bottom: 1px solid #f1e8e4;
        color: var(--pink-dark);
        font-size: 14px;
        font-weight: 800;
    }

    .admin-ukuran-edit .section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        border-radius: 10px;
        background: var(--pink-soft);
        font-size: 17px;
    }

    /* GRID */
    .admin-ukuran-edit .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 21px;
    }

    .admin-ukuran-edit .field {
        min-width: 0;
    }

    .admin-ukuran-edit .field.full {
        grid-column: 1 / -1;
    }

    .admin-ukuran-edit .field label {
        display: block;
        margin-bottom: 9px;
        color: #594646;
        font-size: 12px;
        font-weight: 750;
    }

    .admin-ukuran-edit .required {
        margin-left: 3px;
        color: #c45f6a;
    }

    /* INPUT */
    .admin-ukuran-edit .input-wrapper {
        position: relative;
    }

    .admin-ukuran-edit .form-control {
        display: block;
        width: 100%;
        min-height: 47px;
        padding: 12px 14px;
        border: 1px solid #e8dcd7;
        border-radius: 11px;
        outline: none;
        background: #fff;
        color: var(--text);
        font-family: inherit;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .admin-ukuran-edit .form-control:hover {
        border-color: #d5b4b3;
    }

    .admin-ukuran-edit .form-control:focus {
        border-color: var(--pink);
        background: #fffdfc;
        box-shadow: 0 0 0 3px rgba(184,137,141,.13);
    }

    .admin-ukuran-edit .form-control.is-invalid {
        border-color: #d98b91;
        background: #fffafa;
    }

    .admin-ukuran-edit .form-control option {
        color: var(--text);
    }

    .admin-ukuran-edit .input-unit .form-control {
        padding-right: 50px;
    }

    .admin-ukuran-edit .unit-label {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        color: var(--muted);
        font-size: 11px;
        font-weight: 750;
        pointer-events: none;
    }

    .admin-ukuran-edit .field-hint {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 8px;
        color: #9a8987;
        font-size: 10px;
        line-height: 1.6;
    }

    .admin-ukuran-edit .field-error {
        margin-top: 6px;
        color: #b6424b;
        font-size: 11px;
    }

    /* NOTICE */
    .admin-ukuran-edit .measurement-notice {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 17px 18px;
        margin-top: 29px;
        border: 1px solid #eadbd5;
        border-radius: 13px;
        background: var(--cream);
    }

    .admin-ukuran-edit .notice-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        border-radius: 11px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 18px;
    }

    .admin-ukuran-edit .measurement-notice strong {
        display: block;
        margin-bottom: 5px;
        color: #76585b;
        font-size: 12px;
    }

    .admin-ukuran-edit .measurement-notice p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.8;
    }

    /* BUTTON */
    .admin-ukuran-edit .form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 24px;
        margin-top: 28px;
        border-top: 1px solid #f0e6e2;
    }

    .admin-ukuran-edit .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 45px;
        padding: 12px 20px;
        border: 1px solid transparent;
        border-radius: 11px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 750;
        text-decoration: none;
        cursor: pointer;
        transition: all .25s ease;
    }

    .admin-ukuran-edit .btn-save {
        background: var(--pink);
        color: white;
        box-shadow: 0 4px 12px rgba(184,137,141,.17);
    }

    .admin-ukuran-edit .btn-save:hover {
        transform: translateY(-2px);
        background: var(--pink-dark);
        color: white;
        box-shadow: 0 7px 16px rgba(150,105,110,.2);
    }

    .admin-ukuran-edit .btn-back {
        border-color: #e6d7d2;
        background: white;
        color: #76585b;
    }

    .admin-ukuran-edit .btn-back:hover {
        transform: translateY(-2px);
        border-color: #d7b9b6;
        background: #faf3f0;
        color: var(--pink-dark);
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

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .admin-ukuran-edit .edit-banner {
            padding: 27px;
        }

        .admin-ukuran-edit .form-card {
            padding: 25px;
        }
    }

    @media (max-width: 600px) {
        .admin-ukuran-edit .edit-banner {
            min-height: 170px;
            padding: 22px;
            align-items: flex-start;
        }

        .admin-ukuran-edit .edit-banner h2 {
            font-size: 22px;
        }

        .admin-ukuran-edit .edit-banner p {
            font-size: 11px;
        }

        .admin-ukuran-edit .banner-icon {
            width: 57px;
            height: 57px;
            border-radius: 15px;
            font-size: 27px;
        }

        .admin-ukuran-edit .form-card {
            padding: 19px;
            border-radius: 16px;
        }

        .admin-ukuran-edit .form-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .admin-ukuran-edit .field.full {
            grid-column: auto;
        }

        .admin-ukuran-edit .form-heading h3 {
            font-size: 15px;
        }

        .admin-ukuran-edit .form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .admin-ukuran-edit .btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .admin-ukuran-edit *,
        .admin-ukuran-edit *::before,
        .admin-ukuran-edit *::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endsection

@section('content')
<div class="admin-ukuran-edit">

    {{-- BANNER --}}
    <div class="edit-banner">
        <div class="banner-decoration decoration-one"></div>
        <div class="banner-decoration decoration-two"></div>

        <div class="banner-content">
            <div class="banner-label">
                <span>✦</span>
                PENGELOLAAN DATA UKURAN
            </div>

            <h2>Edit Ukuran Pelanggan</h2>

            <p>
                Perbarui informasi ukuran tubuh pelanggan berdasarkan
                hasil pengukuran terbaru. Pastikan setiap data sudah
                sesuai agar hasil jahitan tetap akurat.
            </p>
        </div>

        <div class="banner-icon">
            ✂
        </div>
    </div>

    {{-- FORM CARD --}}
    <div class="form-card">

        <div class="form-heading">
            <div class="heading-icon">✎</div>

            <div>
                <h3>Formulir Edit Ukuran</h3>
                <p>
                    Periksa dan perbarui informasi pelanggan serta ukuran tubuh.
                </p>
            </div>
        </div>

        {{-- VALIDATION ERROR --}}
        @if ($errors->any())
            <div class="errors">
                <div class="errors-icon">⚠</div>

                <div>
                    <strong>Periksa kembali data yang dimasukkan.</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.ukuran.update', $ukuran->id_ukuran) }}"
              method="POST">

            @csrf
            @method('PUT')

            {{-- INFORMASI PELANGGAN --}}
            <div class="form-section">

                <div class="section-title">
                    <span class="section-icon">♙</span>
                    Informasi Pelanggan
                </div>

                <div class="form-grid">
                    <div class="field full">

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

                            @foreach ($pelanggan as $p)
                                <option
                                    value="{{ $p->id_user }}"
                                    {{ old('id_user', $ukuran->id_user) == $p->id_user ? 'selected' : '' }}
                                >
                                    {{ $p->nama }}
                                </option>
                            @endforeach
                        </select>

                        @error('id_user')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                        <div class="field-hint">
                            <span>ⓘ</span>
                            Pilih pelanggan yang sesuai dengan data pengukuran ini.
                        </div>

                    </div>
                </div>
            </div>

            {{-- DETAIL UKURAN --}}
            <div class="form-section">

                <div class="section-title">
                    <span class="section-icon">📏</span>
                    Detail Ukuran Tubuh
                </div>

                <div class="form-grid">

                    <div class="field">
                        <label for="panjang_baju">Panjang Baju</label>

                        <div class="input-wrapper input-unit">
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

                    <div class="field">
                        <label for="lebar_bahu">Lebar Bahu</label>

                        <div class="input-wrapper input-unit">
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

                    <div class="field">
                        <label for="lingkar_dada">Lingkar Dada</label>

                        <div class="input-wrapper input-unit">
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

                    <div class="field">
                        <label for="lingkar_pinggang">Lingkar Pinggang</label>

                        <div class="input-wrapper input-unit">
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

                    <div class="field">
                        <label for="lingkar_lengan">Lingkar Lengan</label>

                        <div class="input-wrapper input-unit">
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

                    <div class="field">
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
                            <span>ⓘ</span>
                            Masukkan tanggal pengukuran terakhir.
                        </div>
                    </div>

                </div>
            </div>

            {{-- NOTICE --}}
            <div class="measurement-notice">
                <div class="notice-icon">ⓘ</div>

                <div>
                    <strong>Perhatikan sebelum menyimpan</strong>

                    <p>
                        Pastikan seluruh ukuran sudah sesuai dengan hasil
                        pengukuran pelanggan. Semua ukuran menggunakan
                        satuan sentimeter (cm). Perubahan akan memperbarui
                        data ukuran yang sebelumnya tersimpan.
                    </p>
                </div>
            </div>

            {{-- ACTIONS --}}
            <div class="form-actions">

                <a href="{{ route('admin.ukuran.index') }}"
                   class="btn btn-back">
                    ← Kembali
                </a>

                <button type="submit" class="btn btn-save">
                    ✓ Simpan Perubahan
                </button>

            </div>

        </form>
    </div>
</div>
@endsection
