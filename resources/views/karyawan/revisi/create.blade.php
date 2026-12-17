@extends('layouts.karyawan')

@section('title', 'Tambah Revisi - JAITIN')
@section('page-title', 'Tambah Revisi')
@section('page-description', 'Tambahkan data revisi untuk pesanan pelanggan.')

@push('styles')
<style>
    .revisi-create {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-soft: #f8eeeb;
        --cream: #fffaf6;
        --text: #493936;
        --muted: #927f7b;
        --border: #eee1dc;
        --white: #fff;

        color: var(--text);
        max-width: 1100px;
        margin: 0 auto;
        animation: revisiFade .5s ease both;
    }

    .revisi-create *,
    .revisi-create *::before,
    .revisi-create *::after {
        box-sizing: border-box;
    }

    @keyframes revisiFade {
        from { opacity: 0; transform: translateY(14px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* HERO */
    .revisi-create .revisi-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 30px 34px;
        margin-bottom: 24px;
        border-radius: 22px;
        color: #fff;
        background: linear-gradient(120deg, #96696e, #b8898d 60%, #d4aeb0);
        box-shadow: 0 12px 28px rgba(150,105,110,.17);
    }

    .revisi-create .revisi-hero::before,
    .revisi-create .revisi-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.09);
        pointer-events: none;
    }

    .revisi-create .revisi-hero::before {
        width: 210px;
        height: 210px;
        right: 90px;
        top: -130px;
    }

    .revisi-create .revisi-hero::after {
        width: 150px;
        height: 150px;
        right: -30px;
        bottom: -95px;
    }

    .revisi-create .hero-content {
        position: relative;
        z-index: 1;
    }

    .revisi-create .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        margin-bottom: 13px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .revisi-create .hero-title {
        margin: 0;
        color: #fff;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .revisi-create .hero-description {
        max-width: 560px;
        margin: 9px 0 0;
        color: rgba(255,255,255,.86);
        font-size: 13px;
        line-height: 1.7;
    }

    .revisi-create .hero-illustration {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 86px;
        height: 86px;
        flex-shrink: 0;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 25px;
        background: rgba(255,255,255,.15);
        transform: rotate(5deg);
    }

    .revisi-create .hero-illustration span {
        font-size: 45px;
        color: #fff;
    }

    /* STEP */
    .revisi-create .step-card {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 12px;
        margin-bottom: 22px;
    }

    .revisi-create .step-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px;
        border: 1px solid var(--border);
        border-radius: 15px;
        background: #fff;
        transition: .25s ease;
    }

    .revisi-create .step-item:hover {
        transform: translateY(-3px);
        border-color: #d8b5b7;
        box-shadow: 0 8px 18px rgba(99,65,65,.06);
    }

    .revisi-create .step-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border-radius: 11px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 14px;
        font-weight: 800;
    }

    .revisi-create .step-text strong {
        display: block;
        font-size: 12px;
        font-weight: 750;
    }

    .revisi-create .step-text small {
        display: block;
        margin-top: 4px;
        color: var(--muted);
        font-size: 10px;
    }

    /* FORM CARD */
    .revisi-create .form-card {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 9px 28px rgba(99,65,65,.055);
    }

    .revisi-create .card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 23px 28px;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(120deg, #fffaf7, #f9eeee);
    }

    .revisi-create .header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 15px;
        background: #f2dfe1;
        color: var(--pink-dark);
    }

    .revisi-create .header-icon span {
        font-size: 26px;
    }

    .revisi-create .card-heading {
        margin: 0;
        color: var(--text);
        font-size: 17px;
        font-weight: 800;
    }

    .revisi-create .card-subheading {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .revisi-create .form-body {
        padding: 28px;
    }

    /* NOTICE */
    .revisi-create .notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        margin-bottom: 28px;
        border: 1px solid #ead8d9;
        border-radius: 13px;
        background: #fff8f8;
        color: #795b60;
        font-size: 12px;
        line-height: 1.8;
    }

    .revisi-create .notice-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #f3e2e3;
        color: var(--pink-dark);
    }

    .revisi-create .notice-icon span {
        font-size: 19px;
    }

    /* SECTION */
    .revisi-create .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 20px;
        color: var(--pink-dark);
        font-size: 14px;
        font-weight: 800;
    }

    .revisi-create .section-title span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 33px;
        height: 33px;
        border-radius: 10px;
        background: var(--pink-soft);
        font-size: 19px;
    }

    .revisi-create .form-group {
        min-width: 0;
        margin-bottom: 22px;
    }

    .revisi-create .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0,1fr));
        gap: 20px;
    }

    .revisi-create .form-label {
        display: block;
        margin-bottom: 9px;
        color: var(--text);
        font-size: 12px;
        font-weight: 750;
    }

    .revisi-create .required {
        color: #c05e69;
    }

    .revisi-create .input-wrap {
        position: relative;
    }

    .revisi-create .input-icon {
        position: absolute;
        z-index: 1;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: #a48b8c;
        font-size: 19px;
        pointer-events: none;
    }

    .revisi-create .form-control {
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
        font-size: 12px;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .revisi-create .input-wrap .form-control {
        padding-left: 43px;
    }

    .revisi-create .form-control:hover {
        border-color: #d8b5b7;
    }

    .revisi-create .form-control:focus {
        border-color: var(--pink);
        background: #fffdfc;
        box-shadow: 0 0 0 4px rgba(184,137,141,.13);
    }

    .revisi-create textarea.form-control {
        min-height: 135px;
        padding: 14px;
        resize: vertical;
        line-height: 1.8;
    }

    .revisi-create .form-control::placeholder {
        color: #b4a5a2;
    }

    .revisi-create .field-hint {
        margin: 7px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .revisi-create .error-message {
        display: flex;
        align-items: flex-start;
        gap: 5px;
        margin-top: 7px;
        color: #b5414c;
        font-size: 11px;
        line-height: 1.5;
    }

    .revisi-create .error-message span:first-child {
        font-size: 16px;
    }

    .revisi-create .form-divider {
        height: 1px;
        margin: 8px 0 25px;
        border: 0;
        background: var(--border);
    }

    /* UPLOAD */
    .revisi-create .upload-box {
        padding: 15px;
        border: 1px dashed #d9bfc0;
        border-radius: 13px;
        background: #fffaf9;
        transition: .2s ease;
    }

    .revisi-create .upload-box:hover {
        border-color: var(--pink);
        background: #fff7f6;
    }

    .revisi-create input[type="file"].form-control {
        min-height: auto;
        padding: 9px;
        background: #fff;
        font-size: 11px;
    }

    .revisi-create input[type="file"]::file-selector-button {
        padding: 8px 12px;
        margin-right: 10px;
        border: 0;
        border-radius: 8px;
        background: #f3e4e3;
        color: #80575d;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .revisi-create .file-preview {
        display: none;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
        color: #68866f;
        font-size: 11px;
        word-break: break-word;
    }

    .revisi-create .file-preview.show {
        display: flex;
    }

    .revisi-create .file-preview span {
        font-size: 17px;
    }

    /* ACTIONS */
    .revisi-create .form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 8px;
    }

    .revisi-create .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 45px;
        padding: 12px 21px;
        border: 1px solid transparent;
        border-radius: 11px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 750;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .revisi-create .btn span {
        font-size: 19px;
    }

    .revisi-create .btn-primary {
        background: linear-gradient(120deg, #b8898d, #96696e);
        color: #fff;
        box-shadow: 0 5px 13px rgba(150,105,110,.2);
    }

    .revisi-create .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(150,105,110,.27);
    }

    .revisi-create .btn-secondary {
        border-color: var(--border);
        background: #fff;
        color: #765e5e;
    }

    .revisi-create .btn-secondary:hover {
        border-color: #d8b5b7;
        background: #fbf4f1;
        transform: translateY(-2px);
    }

    .revisi-create .btn:active {
        transform: scale(.98);
    }

    @media (max-width: 760px) {
        .revisi-create .revisi-hero {
            padding: 25px;
        }

        .revisi-create .step-card {
            grid-template-columns: 1fr;
        }

        .revisi-create .form-body {
            padding: 22px;
        }
    }

    @media (max-width: 540px) {
        .revisi-create .revisi-hero {
            padding: 22px;
        }

        .revisi-create .hero-title {
            font-size: 21px;
        }

        .revisi-create .hero-illustration {
            width: 60px;
            height: 60px;
            border-radius: 18px;
        }

        .revisi-create .hero-illustration span {
            font-size: 32px;
        }

        .revisi-create .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .revisi-create .card-header,
        .revisi-create .form-body {
            padding: 19px;
        }

        .revisi-create .form-actions {
            flex-direction: column-reverse;
        }

        .revisi-create .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="revisi-create">

    {{-- HERO --}}
    <div class="revisi-hero">
        <div class="hero-content">
            <div class="hero-label">
                <span class="material-symbols-rounded">edit_note</span>
                MANAJEMEN REVISI JAITIN
            </div>
            <h2 class="hero-title">Tambah Revisi Pesanan</h2>
            <p class="hero-description">
                Catat setiap perubahan pesanan pelanggan dengan detail agar proses
                perbaikan pakaian dapat dipantau dan dikelola dengan mudah.
            </p>
        </div>

        <div class="hero-illustration">
            <span class="material-symbols-rounded">design_services</span>
        </div>
    </div>

    {{-- STEP --}}
    <div class="step-card">
        <div class="step-item">
            <div class="step-number">01</div>
            <div class="step-text">
                <strong>Informasi Pesanan</strong>
                <small>Pilih pesanan pelanggan</small>
            </div>
        </div>

        <div class="step-item">
            <div class="step-number">02</div>
            <div class="step-text">
                <strong>Detail Revisi</strong>
                <small>Lengkapi informasi perubahan</small>
            </div>
        </div>

        <div class="step-item">
            <div class="step-number">03</div>
            <div class="step-text">
                <strong>Dokumentasi</strong>
                <small>Tambahkan foto pendukung</small>
            </div>
        </div>
    </div>

    {{-- FORM --}}
    <div class="form-card">

        <div class="card-header">
            <div class="header-icon">
                <span class="material-symbols-rounded">assignment_add</span>
            </div>
            <div>
                <h2 class="card-heading">Formulir Data Revisi</h2>
                <p class="card-subheading">
                    Isi seluruh informasi yang diperlukan pada formulir berikut.
                </p>
            </div>
        </div>

        <div class="form-body">

            <div class="notice">
                <div class="notice-icon">
                    <span class="material-symbols-rounded">info</span>
                </div>
                <div>
                    <strong>Perhatikan sebelum menyimpan.</strong><br>
                    Pastikan pesanan yang dipilih sudah benar. Tuliskan keterangan
                    revisi secara jelas agar karyawan dapat memahami perubahan yang
                    diminta pelanggan.
                </div>
            </div>

            <form action="{{ route('karyawan.revisi.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                {{-- INFORMASI PESANAN --}}
                <h3 class="section-title">
                    <span class="material-symbols-rounded">receipt_long</span>
                    Informasi Pesanan
                </h3>

                <div class="form-group">
                    <label class="form-label" for="id_pesanan">
                        Pesanan <span class="required">*</span>
                    </label>

                    <div class="input-wrap">
                        <span class="material-symbols-rounded input-icon">apparel</span>
                        <select class="form-control"
                                name="id_pesanan"
                                id="id_pesanan"
                                required>
                            <option value="">-- Pilih Pesanan --</option>
                            @foreach($pesanan as $item)
                                <option value="{{ $item->id_pesanan }}"
                                    {{ old('id_pesanan') == $item->id_pesanan ? 'selected' : '' }}>
                                    #{{ $item->id_pesanan }}
                                    - {{ $item->user->nama ?? 'Pelanggan' }}
                                    - {{ $item->jenis_pakaian ?? 'Pesanan' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @error('id_pesanan')
                        <div class="error-message">
                            <span class="material-symbols-rounded">error</span>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <hr class="form-divider">

                {{-- DETAIL REVISI --}}
                <h3 class="section-title">
                    <span class="material-symbols-rounded">description</span>
                    Detail Revisi
                </h3>

                <div class="form-group">
                    <label class="form-label" for="keterangan">
                        Keterangan Revisi <span class="required">*</span>
                    </label>

                    <textarea class="form-control"
                              name="keterangan"
                              id="keterangan"
                              placeholder="Contoh: Perkecil bagian pinggang atau pendekkan panjang lengan..."
                              required>{{ old('keterangan') }}</textarea>

                    <p class="field-hint">
                        Jelaskan bagian pakaian yang perlu diperbaiki dan perubahan
                        yang diminta pelanggan.
                    </p>

                    @error('keterangan')
                        <div class="error-message">
                            <span class="material-symbols-rounded">error</span>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="alasan_revisi">
                            Kategori Alasan Revisi
                        </label>

                        <div class="input-wrap">
                            <span class="material-symbols-rounded input-icon">category</span>
                            <select class="form-control"
                                    name="alasan_revisi"
                                    id="alasan_revisi">
                                <option value="">-- Pilih Alasan --</option>
                                @foreach(['Ukuran', 'Jahitan', 'Model', 'Permintaan Pelanggan', 'Lainnya'] as $alasan)
                                    <option value="{{ $alasan }}"
                                        {{ old('alasan_revisi') == $alasan ? 'selected' : '' }}>
                                        {{ $alasan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @error('alasan_revisi')
                            <div class="error-message">
                                <span class="material-symbols-rounded">error</span>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="status_revisi">
                            Status Pengerjaan Revisi
                        </label>

                        <div class="input-wrap">
                            <span class="material-symbols-rounded input-icon">pending_actions</span>
                            <select class="form-control"
                                    name="status_revisi"
                                    id="status_revisi">
                                @foreach(['Menunggu', 'Sedang Dikerjakan', 'Selesai'] as $status)
                                    <option value="{{ $status }}"
                                        {{ old('status_revisi', 'Menunggu') == $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @error('status_revisi')
                            <div class="error-message">
                                <span class="material-symbols-rounded">error</span>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="tanggal_revisi">
                            Tanggal Revisi <span class="required">*</span>
                        </label>

                        <div class="input-wrap">
                            <span class="material-symbols-rounded input-icon">calendar_month</span>
                            <input class="form-control"
                                   type="datetime-local"
                                   name="tanggal_revisi"
                                   id="tanggal_revisi"
                                   value="{{ old('tanggal_revisi', now()->format('Y-m-d\TH:i')) }}"
                                   required>
                        </div>

                        @error('tanggal_revisi')
                            <div class="error-message">
                                <span class="material-symbols-rounded">error</span>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="batas_waktu_revisi">
                            Batas Waktu Revisi <span class="required">*</span>
                        </label>

                        <div class="input-wrap">
                            <span class="material-symbols-rounded input-icon">event</span>
                            <input class="form-control"
                                   type="date"
                                   name="batas_waktu_revisi"
                                   id="batas_waktu_revisi"
                                   value="{{ old('batas_waktu_revisi') }}"
                                   required>
                        </div>

                        <p class="field-hint">
                            Tentukan tanggal target penyelesaian revisi.
                        </p>

                        @error('batas_waktu_revisi')
                            <div class="error-message">
                                <span class="material-symbols-rounded">error</span>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="biaya_revisi">
                        Biaya Tambahan Revisi (Rp)
                    </label>

                    <div class="input-wrap">
                        <span class="material-symbols-rounded input-icon">payments</span>
                        <input class="form-control"
                               type="number"
                               name="biaya_revisi"
                               id="biaya_revisi"
                               min="0"
                               step="0.01"
                               value="{{ old('biaya_revisi', 0) }}"
                               placeholder="0">
                    </div>

                    <p class="field-hint">
                        Isi 0 jika tidak ada biaya tambahan.
                    </p>

                    @error('biaya_revisi')
                        <div class="error-message">
                            <span class="material-symbols-rounded">error</span>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <hr class="form-divider">

                {{-- DOKUMENTASI --}}
                <h3 class="section-title">
                    <span class="material-symbols-rounded">photo_library</span>
                    Dokumentasi Revisi
                </h3>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="foto_sebelum">
                            Foto Sebelum Revisi
                        </label>

                        <div class="upload-box">
                            <input class="form-control"
                                   type="file"
                                   name="foto_sebelum"
                                   id="foto_sebelum"
                                   accept="image/jpeg,image/png,image/webp">

                            <div class="file-preview" id="preview-sebelum">
                                <span class="material-symbols-rounded">check_circle</span>
                                <span class="file-name"></span>
                            </div>

                            <p class="field-hint">
                                Foto kondisi pakaian sebelum diperbaiki. JPG, PNG,
                                atau WEBP, maksimal 2 MB.
                            </p>
                        </div>

                        @error('foto_sebelum')
                            <div class="error-message">
                                <span class="material-symbols-rounded">error</span>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="foto_sesudah">
                            Foto Sesudah Revisi
                        </label>

                        <div class="upload-box">
                            <input class="form-control"
                                   type="file"
                                   name="foto_sesudah"
                                   id="foto_sesudah"
                                   accept="image/jpeg,image/png,image/webp">

                            <div class="file-preview" id="preview-sesudah">
                                <span class="material-symbols-rounded">check_circle</span>
                                <span class="file-name"></span>
                            </div>

                            <p class="field-hint">
                                Foto hasil setelah revisi selesai. JPG, PNG,
                                atau WEBP, maksimal 2 MB.
                            </p>
                        </div>

                        @error('foto_sesudah')
                            <div class="error-message">
                                <span class="material-symbols-rounded">error</span>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                </div>

                <hr class="form-divider">

                {{-- BUTTON --}}
                <div class="form-actions">
                    <a href="{{ route('karyawan.revisi.index') }}"
                       class="btn btn-secondary">
                        <span class="material-symbols-rounded">arrow_back</span>
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <span class="material-symbols-rounded">save</span>
                        Simpan Revisi
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function setupFilePreview(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);

        if (!input || !preview) return;

        input.addEventListener('change', function () {
            const file = this.files[0];
            const name = preview.querySelector('.file-name');

            if (!file) {
                preview.classList.remove('show');
                name.textContent = '';
                return;
            }

            name.textContent = file.name;
            preview.classList.add('show');
        });
    }

    setupFilePreview('foto_sebelum', 'preview-sebelum');
    setupFilePreview('foto_sesudah', 'preview-sesudah');
});
</script>
@endsection