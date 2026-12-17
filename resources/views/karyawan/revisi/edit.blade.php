
@extends('layouts.karyawan')

@section('title', 'Edit Revisi - JAITIN')
@section('page-title', 'Edit Revisi')
@section('page-description', 'Perbarui data revisi pesanan pelanggan.')

@push('styles')
<style>
    .revisi-edit {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-soft: #f8eeeb;
        --cream: #fffaf6;
        --text: #493936;
        --muted: #927f7b;
        --border: #f0e2df;
        color: var(--text);
        max-width: 1050px;
        margin: 0 auto;
        animation: revisiFade .5s ease;
    }

    .revisi-edit *,
    .revisi-edit *::before,
    .revisi-edit *::after {
        box-sizing: border-box;
    }

    @keyframes revisiFade {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .revisi-edit .form-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 22px;
        box-shadow: 0 12px 35px rgba(91, 60, 60, .07);
    }

    /* HEADER */
    .revisi-edit .card-header {
        position: relative;
        display: flex;
        align-items: center;
        gap: 18px;
        overflow: hidden;
        padding: 30px;
        background: linear-gradient(120deg, #fff9f5 0%, #f7e9e8 55%, #f4e3e2 100%);
        border-bottom: 1px solid var(--border);
    }

    .revisi-edit .card-header::before,
    .revisi-edit .card-header::after {
        position: absolute;
        content: "";
        border-radius: 50%;
        pointer-events: none;
        background: rgba(184, 137, 141, .10);
    }

    .revisi-edit .card-header::before {
        width: 190px;
        height: 190px;
        right: 35px;
        top: -115px;
    }

    .revisi-edit .card-header::after {
        width: 120px;
        height: 120px;
        right: 150px;
        bottom: -85px;
    }

    .revisi-edit .header-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 58px;
        height: 58px;
        border-radius: 18px;
        color: #fff;
        background: linear-gradient(145deg, #c99b9e, #96696e);
        box-shadow: 0 8px 18px rgba(150, 105, 110, .22);
    }

    .revisi-edit .header-icon .material-symbols-rounded {
        font-size: 30px;
    }

    .revisi-edit .header-content {
        position: relative;
        z-index: 1;
    }

    .revisi-edit .header-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .revisi-edit .card-heading {
        margin: 0;
        color: var(--text);
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .revisi-edit .card-subheading {
        margin: 7px 0 0;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .revisi-edit .form-body {
        padding: 30px;
    }

    /* SECTION */
    .revisi-edit .section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0 0 19px;
    }

    .revisi-edit .section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        border-radius: 12px;
        background: var(--pink-soft);
        color: var(--pink-dark);
    }

    .revisi-edit .section-icon .material-symbols-rounded {
        font-size: 21px;
    }

    .revisi-edit .section-title {
        margin: 0;
        color: var(--text);
        font-size: 14px;
        font-weight: 800;
    }

    .revisi-edit .section-description {
        margin: 3px 0 0;
        color: var(--muted);
        font-size: 11px;
    }

    /* ORDER INFORMATION */
    .revisi-edit .order-info {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 29px;
    }

    .revisi-edit .info-item {
        min-width: 0;
        padding: 18px;
        border: 1px solid #f0e4e0;
        border-radius: 15px;
        background: linear-gradient(145deg, #fffdfb, #fff8f5);
        transition: transform .25s, box-shadow .25s, border-color .25s;
    }

    .revisi-edit .info-item:hover {
        transform: translateY(-3px);
        border-color: #dfc1c2;
        box-shadow: 0 8px 18px rgba(120, 80, 80, .07);
    }

    .revisi-edit .info-label {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
    }

    .revisi-edit .info-label .material-symbols-rounded {
        color: var(--pink);
        font-size: 18px;
    }

    .revisi-edit .info-value {
        overflow-wrap: anywhere;
        color: var(--text);
        font-size: 14px;
        font-weight: 800;
    }

    .revisi-edit .order-number {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 8px;
        background: #f3e2e2;
        color: var(--pink-dark);
        font-size: 13px;
        font-weight: 800;
    }

    /* FORM */
    .revisi-edit .form-group {
        min-width: 0;
        margin-bottom: 22px;
    }

    .revisi-edit .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .revisi-edit .form-label {
        display: block;
        margin-bottom: 9px;
        color: var(--text);
        font-size: 12px;
        font-weight: 800;
    }

    .revisi-edit .required {
        color: #c05e69;
    }

    .revisi-edit .input-wrap {
        position: relative;
    }

    .revisi-edit .input-icon {
        position: absolute;
        z-index: 1;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: #ad898b;
        font-size: 19px;
        pointer-events: none;
    }

    .revisi-edit .form-control {
        display: block;
        width: 100%;
        min-height: 47px;
        padding: 12px 14px;
        border: 1px solid #e9ddda;
        border-radius: 11px;
        outline: none;
        background: #fff;
        color: var(--text);
        font-family: inherit;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .revisi-edit .input-wrap .form-control {
        padding-left: 43px;
    }

    .revisi-edit select.form-control {
        cursor: pointer;
    }

    .revisi-edit textarea.form-control {
        min-height: 125px;
        resize: vertical;
        line-height: 1.7;
    }

    .revisi-edit .form-control:focus {
        border-color: var(--pink);
        background: #fffdfc;
        box-shadow: 0 0 0 4px rgba(184, 137, 141, .12);
    }

    .revisi-edit .form-control::placeholder {
        color: #b7a8a5;
    }

    .revisi-edit .field-hint {
        margin: 8px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .revisi-edit .error-message {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 8px;
        color: #b5414c;
        font-size: 11px;
        line-height: 1.5;
    }

    .revisi-edit .error-message .material-symbols-rounded {
        flex-shrink: 0;
        font-size: 16px;
    }

    .revisi-edit .form-divider {
        height: 1px;
        margin: 28px 0;
        border: 0;
        background: linear-gradient(to right, transparent, #eadbd7 15%, #eadbd7 85%, transparent);
    }

    /* UPLOAD */
    .revisi-edit .upload-box {
        height: 100%;
        padding: 17px;
        border: 1px dashed #d9bfc0;
        border-radius: 15px;
        background: #fffaf8;
        transition: border-color .2s, background .2s;
    }

    .revisi-edit .upload-box:hover {
        border-color: var(--pink);
        background: #fff6f4;
    }

    .revisi-edit .upload-title {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 13px;
        color: var(--pink-dark);
        font-size: 12px;
        font-weight: 800;
    }

    .revisi-edit .upload-title .material-symbols-rounded {
        font-size: 19px;
    }

    .revisi-edit .photo-preview {
        display: block;
        width: 100%;
        height: 175px;
        object-fit: cover;
        margin-bottom: 13px;
        border: 1px solid #ead8d9;
        border-radius: 12px;
        background: #fff;
        transition: transform .25s;
    }

    .revisi-edit .photo-preview:hover {
        transform: scale(1.015);
    }

    .revisi-edit .empty-photo {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 145px;
        margin-bottom: 13px;
        padding: 15px;
        border-radius: 11px;
        background: #fff;
        color: var(--muted);
        font-size: 11px;
        text-align: center;
    }

    .revisi-edit .empty-photo .material-symbols-rounded {
        color: #c6a3a4;
        font-size: 32px;
    }

    .revisi-edit input[type="file"].form-control {
        min-height: auto;
        padding: 9px;
        background: #fff;
        font-size: 11px;
    }

    .revisi-edit input[type="file"]::file-selector-button {
        margin-right: 9px;
        padding: 7px 10px;
        border: 0;
        border-radius: 7px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    /* CONFIRMATION */
    .revisi-edit .confirmation-info {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 17px;
        border: 1px solid #eadbdc;
        border-radius: 13px;
        background: linear-gradient(120deg, #fff9f8, #fff4f2);
        color: #795b60;
        font-size: 12px;
        line-height: 1.8;
    }

    .revisi-edit .confirmation-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 35px;
        height: 35px;
        border-radius: 10px;
        background: #f2dfe1;
        color: var(--pink-dark);
    }

    .revisi-edit .confirmation-icon .material-symbols-rounded {
        font-size: 20px;
    }

    .revisi-edit .confirmation-info strong {
        color: var(--pink-dark);
    }

    /* BUTTONS */
    .revisi-edit .form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 4px;
    }

    .revisi-edit .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 46px;
        padding: 12px 20px;
        border: 1px solid transparent;
        border-radius: 11px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: all .22s ease;
    }

    .revisi-edit .btn .material-symbols-rounded {
        font-size: 19px;
    }

    .revisi-edit .btn-primary {
        background: linear-gradient(135deg, #bd9094, #96696e);
        color: #fff;
        box-shadow: 0 6px 15px rgba(150, 105, 110, .22);
    }

    .revisi-edit .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 9px 20px rgba(150, 105, 110, .3);
        color: #fff;
    }

    .revisi-edit .btn-secondary {
        border-color: #eadbd7;
        background: #fff;
        color: #765e5e;
    }

    .revisi-edit .btn-secondary:hover {
        transform: translateY(-2px);
        background: #fbf3f0;
        border-color: #d9bfc0;
        color: var(--pink-dark);
    }

    .revisi-edit .btn:focus-visible {
        outline: 3px solid rgba(184, 137, 141, .25);
        outline-offset: 3px;
    }

    @media (max-width: 760px) {
        .revisi-edit .order-info {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .revisi-edit .card-header {
            padding: 23px 20px;
        }

        .revisi-edit .form-body {
            padding: 21px 18px;
        }

        .revisi-edit .card-heading {
            font-size: 18px;
        }

        .revisi-edit .order-info,
        .revisi-edit .form-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 13px;
        }

        .revisi-edit .form-group {
            margin-bottom: 18px;
        }

        .revisi-edit .form-actions {
            flex-direction: column-reverse;
        }

        .revisi-edit .btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .revisi-edit *,
        .revisi-edit *::before,
        .revisi-edit *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>
@endpush

@section('content')
<div class="revisi-edit">
    <div class="form-card">

        {{-- HEADER --}}
        <div class="card-header">
            <div class="header-icon">
                <span class="material-symbols-rounded">edit_note</span>
            </div>

            <div class="header-content">
                <div class="header-eyebrow">
                    <span class="material-symbols-rounded" style="font-size:15px;">edit</span>
                    JAITIN MANAGEMENT
                </div>
                <h2 class="card-heading">Perbarui Data Revisi</h2>
                <p class="card-subheading">
                    Periksa informasi pesanan dan sesuaikan detail revisi pelanggan.
                </p>
            </div>
        </div>

        <div class="form-body">

            {{-- INFORMASI PESANAN --}}
            <div class="section-heading">
                <div class="section-icon">
                    <span class="material-symbols-rounded">receipt_long</span>
                </div>
                <div>
                    <h3 class="section-title">Informasi Pesanan</h3>
                    <p class="section-description">Ringkasan pesanan yang sedang direvisi.</p>
                </div>
            </div>

            <div class="order-info">
                <div class="info-item">
                    <div class="info-label">
                        <span class="material-symbols-rounded">person</span>
                        Pelanggan
                    </div>
                    <div class="info-value">
                        {{ $revisi->pesanan->user->nama ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <span class="material-symbols-rounded">apparel</span>
                        Jenis Pakaian
                    </div>
                    <div class="info-value">
                        {{ $revisi->pesanan->jenis_pakaian ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <span class="material-symbols-rounded">tag</span>
                        Nomor Pesanan
                    </div>
                    <div class="info-value">
                        <span class="order-number">#{{ $revisi->id_pesanan }}</span>
                    </div>
                </div>
            </div>

            <hr class="form-divider">

            <form action="{{ route('karyawan.revisi.update', $revisi->id_revisi) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- DETAIL REVISI --}}
                <div class="section-heading">
                    <div class="section-icon">
                        <span class="material-symbols-rounded">description</span>
                    </div>
                    <div>
                        <h3 class="section-title">Detail Revisi</h3>
                        <p class="section-description">Perbarui informasi dan status pengerjaan revisi.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="id_pesanan">
                        Pesanan <span class="required">*</span>
                    </label>

                    <div class="input-wrap">
                        <span class="material-symbols-rounded input-icon">receipt_long</span>
                        <select class="form-control"
                                name="id_pesanan"
                                id="id_pesanan"
                                required>
                            @foreach($pesanan as $item)
                                <option value="{{ $item->id_pesanan }}"
                                    {{ old('id_pesanan', $revisi->id_pesanan) == $item->id_pesanan ? 'selected' : '' }}>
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

                <div class="form-group">
                    <label class="form-label" for="keterangan">
                        Keterangan Revisi <span class="required">*</span>
                    </label>

                    <textarea class="form-control"
                              name="keterangan"
                              id="keterangan"
                              placeholder="Jelaskan bagian pakaian yang perlu diperbaiki..."
                              required>{{ old('keterangan', $revisi->keterangan) }}</textarea>

                    @error('keterangan')
                        <div class="error-message">
                            <span class="material-symbols-rounded">error</span>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="alasan_revisi">Kategori Alasan Revisi</label>
                        <div class="input-wrap">
                            <span class="material-symbols-rounded input-icon">category</span>
                            <select class="form-control" name="alasan_revisi" id="alasan_revisi">
                                <option value="">-- Pilih Alasan --</option>
                                @foreach(['Ukuran', 'Jahitan', 'Model', 'Permintaan Pelanggan', 'Lainnya'] as $alasan)
                                    <option value="{{ $alasan }}"
                                        {{ old('alasan_revisi', $revisi->alasan_revisi) == $alasan ? 'selected' : '' }}>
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
                        <label class="form-label" for="status_revisi">Status Pengerjaan Revisi</label>
                        <div class="input-wrap">
                            <span class="material-symbols-rounded input-icon">pending_actions</span>
                            <select class="form-control" name="status_revisi" id="status_revisi">
                                @foreach(['Menunggu', 'Sedang Dikerjakan', 'Selesai'] as $status)
                                    <option value="{{ $status }}"
                                        {{ old('status_revisi', $revisi->status_revisi ?? 'Menunggu') == $status ? 'selected' : '' }}>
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
                                   value="{{ old('tanggal_revisi', $revisi->tanggal_revisi ? \Carbon\Carbon::parse($revisi->tanggal_revisi)->format('Y-m-d\TH:i') : '') }}"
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
                                   value="{{ old('batas_waktu_revisi', $revisi->batas_waktu_revisi ? \Carbon\Carbon::parse($revisi->batas_waktu_revisi)->format('Y-m-d') : '') }}"
                                   required>
                        </div>
                        <p class="field-hint">Tentukan target penyelesaian revisi.</p>
                        @error('batas_waktu_revisi')
                            <div class="error-message">
                                <span class="material-symbols-rounded">error</span>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="biaya_revisi">Biaya Tambahan Revisi (Rp)</label>
                    <div class="input-wrap">
                        <span class="material-symbols-rounded input-icon">payments</span>
                        <input class="form-control"
                               type="number"
                               name="biaya_revisi"
                               id="biaya_revisi"
                               min="0"
                               step="0.01"
                               value="{{ old('biaya_revisi', $revisi->biaya_revisi ?? 0) }}"
                               placeholder="0">
                    </div>
                    <p class="field-hint">Isi 0 jika tidak ada biaya tambahan.</p>
                    @error('biaya_revisi')
                        <div class="error-message">
                            <span class="material-symbols-rounded">error</span>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <hr class="form-divider">

                {{-- DOKUMENTASI --}}
                <div class="section-heading">
                    <div class="section-icon">
                        <span class="material-symbols-rounded">photo_library</span>
                    </div>
                    <div>
                        <h3 class="section-title">Dokumentasi Revisi</h3>
                        <p class="section-description">Kelola foto kondisi sebelum dan sesudah revisi.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="foto_sebelum">Foto Sebelum Revisi</label>
                        <div class="upload-box">
                            <div class="upload-title">
                                <span class="material-symbols-rounded">image</span>
                                Kondisi Sebelum
                            </div>

                            @if($revisi->foto_sebelum)
                                <img class="photo-preview"
                                     src="{{ asset('storage/' . $revisi->foto_sebelum) }}"
                                     alt="Foto sebelum revisi">
                            @else
                                <div class="empty-photo">
                                    <span class="material-symbols-rounded">add_photo_alternate</span>
                                    <span>Belum ada foto sebelum revisi.</span>
                                </div>
                            @endif

                            <input class="form-control"
                                   type="file"
                                   name="foto_sebelum"
                                   id="foto_sebelum"
                                   accept="image/jpeg,image/png,image/webp">
                            <p class="field-hint">Pilih foto baru jika ingin mengganti foto lama. Maksimal 2 MB.</p>
                        </div>
                        @error('foto_sebelum')
                            <div class="error-message">
                                <span class="material-symbols-rounded">error</span>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="foto_sesudah">Foto Sesudah Revisi</label>
                        <div class="upload-box">
                            <div class="upload-title">
                                <span class="material-symbols-rounded">add_photo_alternate</span>
                                Kondisi Sesudah
                            </div>

                            @if($revisi->foto_sesudah)
                                <img class="photo-preview"
                                     src="{{ asset('storage/' . $revisi->foto_sesudah) }}"
                                     alt="Foto sesudah revisi">
                            @else
                                <div class="empty-photo">
                                    <span class="material-symbols-rounded">add_photo_alternate</span>
                                    <span>Belum ada foto sesudah revisi.</span>
                                </div>
                            @endif

                            <input class="form-control"
                                   type="file"
                                   name="foto_sesudah"
                                   id="foto_sesudah"
                                   accept="image/jpeg,image/png,image/webp">
                            <p class="field-hint">Unggah foto hasil revisi. Maksimal 2 MB.</p>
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

                {{-- KONFIRMASI --}}
                <div class="section-heading">
                    <div class="section-icon">
                        <span class="material-symbols-rounded">verified</span>
                    </div>
                    <div>
                        <h3 class="section-title">Konfirmasi Pelanggan</h3>
                        <p class="section-description">Informasi persetujuan revisi dari pelanggan.</p>
                    </div>
                </div>

                <div class="confirmation-info">
                    <div class="confirmation-icon">
                        <span class="material-symbols-rounded">info</span>
                    </div>
                    <div>
                        Status konfirmasi pelanggan saat ini:
                        <strong>{{ $revisi->konfirmasi_pelanggan ?? 'Menunggu' }}</strong>.
                        <br>
                        Konfirmasi ini akan diperbarui melalui halaman pelanggan.
                    </div>
                </div>

                <hr class="form-divider">

                {{-- ACTIONS --}}
                <div class="form-actions">
                    <a href="{{ route('karyawan.revisi.index') }}" class="btn btn-secondary">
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
</div>
@endsection
