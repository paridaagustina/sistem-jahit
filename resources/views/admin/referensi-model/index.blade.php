
@extends('layouts.admin')

@section('title', 'Referensi Model - JAITIN')
@section('page-title', 'Referensi Model')
@section('page-description', 'Kelola katalog model dan layanan jahit JAITIN.')

@section('styles')
<style>
    .reference-page {
        --ref-primary: #b8898d;
        --ref-primary-dark: #96696e;
        --ref-primary-deep: #80575d;
        --ref-primary-light: #f5e5e3;
        --ref-cream: #fffaf5;
        --ref-border: #eadbd2;
        --ref-text: #493936;
        --ref-muted: #927f7b;
        --ref-shadow: 0 8px 26px rgba(103, 75, 66, .055);

        display: flex;
        flex-direction: column;
        gap: 28px;
        min-width: 0;
        padding-bottom: 12px;
        color: var(--ref-text);
        animation: refPageEnter .55s ease both;
    }

    .reference-page *,
    .reference-page *::before,
    .reference-page *::after {
        box-sizing: border-box;
    }

    .reference-page h2,
    .reference-page h3,
    .reference-page p {
        margin-top: 0;
    }

    @keyframes refPageEnter {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes refBannerEnter {
        from {
            opacity: 0;
            transform: translateY(16px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes refIconFloat {
        0%, 100% {
            transform: rotate(-5deg) translateY(0);
        }
        50% {
            transform: rotate(-2deg) translateY(-5px);
        }
    }

    @keyframes refCircleFloat {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-12px);
        }
    }

    @keyframes refCardEnter {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* BANNER */
    .reference-intro {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 30px 32px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 22px;
        background: linear-gradient(
            115deg,
            #a9747b 0%,
            #b8898d 52%,
            #d6a9a4 100%
        );
        color: #fffaf5;
        box-shadow: 0 12px 30px rgba(145, 100, 107, .13);
        animation: refBannerEnter .65s ease both;
    }

    .reference-intro::before,
    .reference-intro::after {
        position: absolute;
        content: "";
        pointer-events: none;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
    }

    .reference-intro::before {
        width: 240px;
        height: 240px;
        top: -145px;
        right: 100px;
        box-shadow:
            0 0 0 22px rgba(255,255,255,.035),
            0 0 0 48px rgba(255,255,255,.025);
        animation: refCircleFloat 7s ease-in-out infinite;
    }

    .reference-intro::after {
        width: 175px;
        height: 175px;
        right: -60px;
        bottom: -120px;
        background: rgba(255,255,255,.07);
        animation: refCircleFloat 8s ease-in-out infinite reverse;
    }

    .reference-intro-content {
        position: relative;
        z-index: 1;
        max-width: 720px;
    }

    .reference-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        color: #fffaf5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.1px;
    }

    .reference-intro h2 {
        margin-bottom: 9px;
        color: #fffaf5;
        font-family: inherit;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.3;
    }

    .reference-intro p {
        max-width: 610px;
        margin-bottom: 0;
        color: rgba(255,250,245,.91);
        font-family: inherit;
        font-size: .87rem;
        line-height: 1.8;
    }

    .reference-intro-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 88px;
        height: 88px;
        flex-shrink: 0;
        margin-right: 12px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 25px;
        background: rgba(255,255,255,.13);
        color: #fffaf5;
        font-size: 36px;
        animation: refIconFloat 4s ease-in-out infinite;
    }

    /* SHARED CARD */
    .reference-card {
        min-width: 0;
        padding: 28px;
        border: 1px solid var(--ref-border);
        border-radius: 20px;
        background: #fffdfb;
        box-shadow: var(--ref-shadow);
        animation: refCardEnter .65s ease both;
        animation-delay: .1s;
    }

    .reference-card-header {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 25px;
    }

    .reference-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 47px;
        height: 47px;
        flex-shrink: 0;
        border: 1px solid #eedcdd;
        border-radius: 14px;
        background: var(--ref-primary-light);
        color: var(--ref-primary-dark);
        font-size: 18px;
    }

    .reference-card-header h2 {
        margin-bottom: 5px;
        color: var(--ref-text);
        font-size: 17px;
        font-weight: 800;
        line-height: 1.45;
    }

    .reference-card-header p {
        margin-bottom: 0;
        color: var(--ref-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .reference-divider {
        height: 1px;
        margin: 0 0 25px;
        background: #f0e6e0;
    }

    /* FLASH MESSAGE */
    .form-message {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 20px;
        padding: 15px 17px;
        border: 1px solid;
        border-radius: 13px;
        font-size: 13px;
        line-height: 1.7;
    }

    .form-message > i {
        margin-top: 3px;
        flex-shrink: 0;
    }

    .form-success {
        border-color: #c9e7d1;
        background: #f0faf2;
        color: #286640;
    }

    .form-error-box {
        border-color: #f0caca;
        background: #fff4f3;
        color: #a53030;
    }

    .form-error-box ul {
        margin: 7px 0 0;
        padding-left: 19px;
    }

    /* FORM */
    .upload-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 23px 22px;
    }

    .upload-group {
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-width: 0;
    }

    .upload-group-full {
        grid-column: 1 / -1;
    }

    .upload-group label {
        color: #604b46;
        font-size: 12px;
        font-weight: 800;
    }

    .required-mark {
        color: #c46e78;
    }

    .upload-group input:not([type="file"]),
    .upload-group select,
    .upload-group textarea {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 44px;
        padding: 12px 14px;
        border: 1px solid #e8d9d2;
        border-radius: 11px;
        outline: none;
        background: #fff;
        color: var(--ref-text);
        font-family: inherit;
        font-size: 13px;
        line-height: 1.5;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .upload-group input::placeholder,
    .upload-group textarea::placeholder {
        color: #b3a29b;
    }

    .upload-group input:not([type="file"]):hover,
    .upload-group select:hover,
    .upload-group textarea:hover {
        border-color: #d6b9b6;
    }

    .upload-group input:not([type="file"]):focus,
    .upload-group select:focus,
    .upload-group textarea:focus {
        border-color: var(--ref-primary);
        background: #fffdfd;
        box-shadow: 0 0 0 4px rgba(184,137,141,.12);
    }

    .upload-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .upload-group small {
        color: var(--ref-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    /* FILE UPLOAD */
    .file-upload-box {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 160px;
        padding: 19px;
        overflow: hidden;
        border: 1px dashed #d8b9b8;
        border-radius: 14px;
        background: #fff9f7;
        text-align: center;
        transition: border-color .25s, background .25s, box-shadow .25s;
    }

    .file-upload-box:hover,
    .file-upload-box.is-dragging {
        border-color: var(--ref-primary);
        background: #fff0f0;
        box-shadow: 0 5px 16px rgba(184,137,141,.08);
    }

    .file-upload-box > i {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        border-radius: 13px;
        background: #f4e3e5;
        color: var(--ref-primary-dark);
        font-size: 19px;
    }

    .file-upload-title {
        color: #604b46;
        font-size: 12px;
        font-weight: 800;
    }

    .file-upload-caption {
        color: var(--ref-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .file-upload-box input[type="file"] {
        width: 100%;
        max-width: 100%;
        color: var(--ref-muted);
        font-family: inherit;
        font-size: 11px;
    }

    .file-preview {
        display: none;
        width: 100%;
        margin-top: 9px;
    }

    .file-preview.is-visible {
        display: block;
        animation: refCardEnter .3s ease both;
    }

    .file-preview img {
        display: block;
        width: 100%;
        max-height: 230px;
        border: 1px solid var(--ref-border);
        border-radius: 12px;
        background: #fff;
        object-fit: contain;
    }

    .file-preview-name {
        display: block;
        margin-top: 8px;
        overflow-wrap: anywhere;
        color: var(--ref-muted);
        font-size: 11px;
    }

    /* BUTTON */
    .reference-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 26px;
        padding-top: 23px;
        border-top: 1px solid #f0e6e0;
    }

    .upload-button,
    .category-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 44px;
        padding: 12px 19px;
        border: 1px solid transparent;
        border-radius: 11px;
        background: linear-gradient(135deg, #b8898d, #a7737a);
        color: #fff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
        transition: transform .22s ease, box-shadow .22s ease, background .22s ease;
    }

    .upload-button:hover,
    .category-button:hover {
        transform: translateY(-3px);
        background: linear-gradient(135deg, #a8757c, #91636b);
        color: #fff;
        box-shadow: 0 8px 19px rgba(145,100,107,.2);
    }

    .upload-button:active,
    .category-button:active {
        transform: translateY(-1px);
    }

    .upload-button:focus-visible,
    .category-button:focus-visible {
        outline: 3px solid rgba(184,137,141,.3);
        outline-offset: 3px;
    }

    /* CATEGORY */
    .category-section {
        animation: refCardEnter .7s ease both;
        animation-delay: .2s;
    }

    .category-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 19px;
    }

    .category-section-heading h2 {
        margin-bottom: 6px;
        color: var(--ref-text);
        font-size: 19px;
        font-weight: 900;
        letter-spacing: -.025em;
    }

    .category-section-heading p {
        margin-bottom: 0;
        color: var(--ref-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 19px;
    }

    .category-card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: 24px;
        overflow: hidden;
        border: 1px solid var(--ref-border);
        border-radius: 19px;
        background: #fffdfb;
        box-shadow: 0 5px 18px rgba(103,75,66,.035);
        transition: transform .28s ease, box-shadow .28s ease, border-color .28s ease;
    }

    .category-card:nth-child(1) {
        animation: refCardEnter .65s ease .25s both;
    }

    .category-card:nth-child(2) {
        animation: refCardEnter .65s ease .35s both;
    }

    .category-card:nth-child(3) {
        animation: refCardEnter .65s ease .45s both;
    }

    .category-card::after {
        position: absolute;
        right: -34px;
        bottom: -45px;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: var(--category-soft);
        content: "";
        opacity: .65;
        pointer-events: none;
        transition: transform .3s ease;
    }

    .category-card:hover {
        transform: translateY(-5px);
        border-color: #d9b9b6;
        box-shadow: 0 14px 29px rgba(103,75,66,.09);
    }

    .category-card:hover::after {
        transform: scale(1.2);
    }

    .category-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 19px;
    }

    .category-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 55px;
        height: 55px;
        flex-shrink: 0;
        border-radius: 16px;
        background: var(--category-soft);
        color: var(--category-color);
        font-size: 22px;
        transition: transform .25s ease;
    }

    .category-card:hover .category-icon {
        transform: rotate(-7deg) scale(1.06);
    }

    .category-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 28px;
        padding: 0 8px;
        border: 1px solid var(--category-soft);
        border-radius: 8px;
        background: var(--category-soft);
        color: var(--category-color);
        font-size: 10px;
        font-weight: 900;
    }

    .category-card h3 {
        position: relative;
        z-index: 1;
        margin-bottom: 10px;
        color: var(--ref-text);
        font-size: 16px;
        font-weight: 850;
    }

    .category-card p {
        position: relative;
        z-index: 1;
        flex: 1;
        margin-bottom: 23px;
        color: var(--ref-muted);
        font-size: 12px;
        line-height: 1.85;
    }

    .category-card .category-button {
        position: relative;
        z-index: 1;
        width: 100%;
        min-height: 43px;
    }

    .category-kebaya {
        --category-color: #a56d79;
        --category-soft: #f5e5e8;
    }

    .category-dress {
        --category-color: #ad8050;
        --category-soft: #f7ecdd;
    }

    .category-perbaikan {
        --category-color: #7e72a5;
        --category-soft: #eee9f7;
    }

    /* INFORMATION NOTE */
    .reference-note {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin: 0;
        padding: 18px 20px;
        border: 1px solid #eaded3;
        border-radius: 15px;
        background: #fbf4ee;
        color: #806e69;
        font-size: 12px;
        line-height: 1.85;
        animation: refCardEnter .7s ease .5s both;
    }

    .reference-note i {
        margin-top: 3px;
        color: var(--ref-primary-dark);
        font-size: 17px;
    }

    .reference-note strong {
        color: #6f5752;
        font-weight: 850;
    }

    /* RESPONSIVE */
    @media (max-width: 1100px) {
        .category-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .reference-page {
            gap: 22px;
        }

        .reference-intro {
            padding: 24px;
            border-radius: 19px;
        }

        .reference-intro-icon {
            width: 72px;
            height: 72px;
            margin-right: 0;
            border-radius: 20px;
            font-size: 29px;
        }

        .reference-card {
            padding: 22px;
            border-radius: 18px;
        }

        .category-grid {
            gap: 14px;
        }

        .category-card {
            padding: 19px;
        }
    }

    @media (max-width: 560px) {
        .reference-intro {
            padding: 22px 19px;
        }

        .reference-intro-icon {
            display: none;
        }

        .reference-intro h2 {
            font-size: 1.5rem;
        }

        .reference-intro p {
            font-size: .8rem;
        }

        .reference-card {
            padding: 18px;
        }

        .reference-card-header {
            gap: 11px;
            margin-bottom: 20px;
        }

        .reference-card-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
        }

        .upload-grid,
        .category-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .upload-group-full {
            grid-column: auto;
        }

        .reference-actions {
            flex-direction: column;
        }

        .upload-button {
            width: 100%;
        }

        .category-card {
            padding: 21px;
        }

        .category-section-heading h2 {
            font-size: 17px;
        }

        .reference-note {
            padding: 16px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .reference-page *,
        .reference-page *::before,
        .reference-page *::after {
            animation: none !important;
            transition: none !important;
            scroll-behavior: auto !important;
        }
    }
</style>
@endsection

@section('content')
<div class="reference-page">

    {{-- HEADER --}}
    <section class="reference-intro">
        <div class="reference-intro-content">
            <div class="reference-eyebrow">
                <i class="fa-solid fa-sparkles"></i>
                JAITIN ADMINISTRATION
            </div>

            <h2>Katalog Referensi Model</h2>

            <p>
                Kelola inspirasi model pakaian dan layanan jahit dalam satu tempat.
                Tambahkan foto referensi agar pelanggan lebih mudah menentukan
                model yang sesuai dengan keinginannya.
            </p>
        </div>

        <div class="reference-intro-icon" aria-hidden="true">
            <i class="fa-solid fa-shirt"></i>
        </div>
    </section>

    {{-- FORM TAMBAH REFERENSI --}}
    <section class="reference-card">
        <div class="reference-card-header">
            <div class="reference-card-icon">
                <i class="fa-solid fa-cloud-arrow-up"></i>
            </div>

            <div>
                <h2>Tambah Referensi Model</h2>
                <p>Lengkapi informasi model dan unggah foto sebagai inspirasi jahitan.</p>
            </div>
        </div>

        <div class="reference-divider"></div>

        @if (session('success'))
            <div class="form-message form-success" role="status">
                <i class="fa-solid fa-circle-check"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="form-message form-error-box" role="alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="form-message form-error-box" role="alert">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div>
                    <strong>Referensi belum berhasil disimpan.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form
            action="{{ route('admin.referensi-model.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="upload-grid">

                {{-- NAMA REFERENSI --}}
                <div class="upload-group">
                    <label for="nama_model">
                        Nama Referensi <span class="required-mark">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_model"
                        name="nama_model"
                        value="{{ old('nama_model') }}"
                        placeholder="Contoh: Kebaya Modern Model 1"
                        maxlength="255"
                        autocomplete="off"
                        required
                    >
                </div>

                {{-- KATEGORI UTAMA --}}
                <div class="upload-group">
                    <label for="kategori">
                        Kategori Utama <span class="required-mark">*</span>
                    </label>

                    <select id="kategori" name="kategori" required>
                        <option value="">Pilih kategori</option>

                        <option value="kebaya" @selected(old('kategori') === 'kebaya')>
                            Kebaya
                        </option>

                        <option value="dress" @selected(old('kategori') === 'dress')>
                            Dress
                        </option>

                        <option value="perbaikan" @selected(old('kategori') === 'perbaikan')>
                            Perbaikan Pakaian
                        </option>
                    </select>
                </div>

                {{-- JENIS MODEL: HANYA UNTUK KEBAYA DAN DRESS --}}
                <div class="upload-group" id="jenisModelGroup">
                    <label for="jenis_model">
                        Jenis Model <span class="required-mark">*</span>
                    </label>

                    <select id="jenis_model" name="jenis_model" required>
                        <option value="">Pilih kategori terlebih dahulu</option>
                    </select>

                    <small>
                        Pilihan jenis model menyesuaikan kategori utama.
                    </small>
                </div>

                {{-- NILAI OTOMATIS UNTUK PERBAIKAN PAKAIAN --}}
                <input
                    type="hidden"
                    id="jenis_model_perbaikan"
                    name="jenis_model"
                    value="Perbaikan Pakaian"
                    disabled
                >

                {{-- FOTO REFERENSI --}}
                <div class="upload-group">
                    <label for="foto">
                        Foto Referensi <span class="required-mark">*</span>
                    </label>

                    <div class="file-upload-box" id="fileUploadBox">
                        <i class="fa-regular fa-image"></i>

                        <div class="file-upload-title">
                            Pilih foto referensi
                        </div>

                        <div class="file-upload-caption">
                            JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </div>

                        <input
                            type="file"
                            id="foto"
                            name="foto"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            required
                        >

                        <div class="file-preview" id="filePreview">
                            <img
                                src=""
                                alt="Pratinjau foto referensi"
                                id="previewImage"
                            >

                            <span
                                class="file-preview-name"
                                id="filePreviewName"
                            ></span>
                        </div>
                    </div>
                </div>

                {{-- DESKRIPSI --}}
                <div class="upload-group upload-group-full">
                    <label for="deskripsi">
                        Deskripsi Model
                    </label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        maxlength="1000"
                        placeholder="Jelaskan detail model, potongan pakaian, bahan, atau inspirasi desain..."
                    >{{ old('deskripsi') }}</textarea>

                    <small>
                        Opsional. Maksimal 1.000 karakter.
                    </small>
                </div>

            </div>

            <input type="hidden" name="aktif" value="1">

            <div class="reference-actions">
                <button type="submit" class="upload-button">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Referensi Model
                </button>
            </div>
        </form>
    </section>

    {{-- KATEGORI REFERENSI --}}
    <section class="category-section">
        <div class="category-section-heading">
            <div>
                <h2>Kategori Referensi</h2>
                <p>Pilih kategori untuk mengelola koleksi foto model.</p>
            </div>
        </div>

        <div class="category-grid">

            {{-- KEBAYA --}}
            <article class="category-card category-kebaya">
                <div class="category-card-top">
                    <div class="category-icon">
                        <i class="fa-solid fa-person-dress"></i>
                    </div>

                    <span class="category-number">01</span>
                </div>

                <h3>Kebaya</h3>

                <p>
                    Kelola koleksi kebaya klasik, kebaya modern, dan kebaya
                    minimalis sebagai inspirasi model jahitan pelanggan.
                </p>

                <a
                    class="category-button"
                    href="{{ route('admin.referensi-model.kategori', ['kategori' => 'kebaya']) }}"
                >
                    <i class="fa-solid fa-images"></i>
                    Kelola Kebaya
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </article>

            {{-- DRESS --}}
            <article class="category-card category-dress">
                <div class="category-card-top">
                    <div class="category-icon">
                        <i class="fa-solid fa-person-dress"></i>
                    </div>

                    <span class="category-number">02</span>
                </div>

                <h3>Dress</h3>

                <p>
                    Kelola referensi dress pesta, formal, dan kasual beserta
                    koleksi model yang dapat dijadikan inspirasi.
                </p>

                <a
                    class="category-button"
                    href="{{ route('admin.referensi-model.kategori', ['kategori' => 'dress']) }}"
                >
                    <i class="fa-solid fa-images"></i>
                    Kelola Dress
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </article>

            {{-- PERBAIKAN PAKAIAN --}}
            <article class="category-card category-perbaikan">
                <div class="category-card-top">
                    <div class="category-icon">
                        <i class="fa-solid fa-scissors"></i>
                    </div>

                    <span class="category-number">03</span>
                </div>

                <h3>Perbaikan Pakaian</h3>

                <p>
                    Kelola seluruh foto referensi layanan perbaikan pakaian,
                    seperti mengecilkan, memendekkan, dan mengganti resleting
                    dalam satu galeri.
                </p>

                <a
                    class="category-button"
                    href="{{ route('admin.referensi-model.kategori', ['kategori' => 'perbaikan']) }}"
                >
                    <i class="fa-solid fa-images"></i>
                    Kelola Layanan
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </article>

        </div>
    </section>

    {{-- INFORMASI TAMBAHAN --}}
    <div class="reference-note">
        <i class="fa-solid fa-lightbulb"></i>

        <div>
            <strong>Tips pengelolaan katalog</strong><br>

            Kamu dapat menambahkan beberapa foto dengan kategori dan jenis
            model yang sama. Untuk Perbaikan Pakaian, seluruh foto referensi
            dikelompokkan dalam satu kategori galeri.
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | DATA JENIS MODEL
    |--------------------------------------------------------------------------
    | Kebaya dan Dress tetap memiliki pilihan jenis model.
    | Perbaikan Pakaian tidak menggunakan dropdown jenis model.
    */

    const jenisPerKategori = {
        kebaya: [
            {
                value: 'Kebaya Klasik',
                label: 'Kebaya Klasik'
            },
            {
                value: 'Kebaya Modern',
                label: 'Kebaya Modern'
            },
            {
                value: 'Kebaya Minimalis',
                label: 'Kebaya Minimalis'
            }
        ],

        dress: [
            {
                value: 'Dress Pesta',
                label: 'Dress Pesta'
            },
            {
                value: 'Dress Formal',
                label: 'Dress Formal'
            },
            {
                value: 'Dress Casual',
                label: 'Dress Casual'
            }
        ]
    };

    const kategoriSelect = document.getElementById('kategori');
    const jenisSelect = document.getElementById('jenis_model');
    const jenisModelGroup = document.getElementById('jenisModelGroup');
    const jenisPerbaikan = document.getElementById('jenis_model_perbaikan');

    const jenisLama = @json(old('jenis_model'));

    /*
    |--------------------------------------------------------------------------
    | PERBARUI JENIS MODEL BERDASARKAN KATEGORI
    |--------------------------------------------------------------------------
    */

    function perbaruiJenisModel() {
        const kategori = kategoriSelect.value;

        // Jika kategori Perbaikan Pakaian dipilih.
        if (kategori === 'perbaikan') {

            // Sembunyikan dropdown Jenis Model.
            jenisModelGroup.style.display = 'none';

            // Nonaktifkan dropdown agar tidak ikut terkirim.
            jenisSelect.disabled = true;
            jenisSelect.required = false;

            // Aktifkan input hidden dengan nilai otomatis.
            jenisPerbaikan.disabled = false;
            jenisPerbaikan.value = 'Perbaikan Pakaian';

            jenisSelect.replaceChildren();

            return;
        }

        // Jika kategori Kebaya atau Dress dipilih.
        jenisModelGroup.style.display = '';

        jenisSelect.disabled = false;
        jenisSelect.required = true;

        jenisPerbaikan.disabled = true;

        const daftarJenis = jenisPerKategori[kategori] || [];

        jenisSelect.replaceChildren();

        const pilihanAwal = document.createElement('option');

        pilihanAwal.value = '';

        pilihanAwal.textContent = daftarJenis.length
            ? 'Pilih jenis model'
            : 'Pilih kategori terlebih dahulu';

        jenisSelect.appendChild(pilihanAwal);

        daftarJenis.forEach(function (jenis) {
            const option = document.createElement('option');

            option.value = jenis.value;
            option.textContent = jenis.label;

            option.selected = jenis.value === jenisLama;

            jenisSelect.appendChild(option);
        });
    }

    kategoriSelect.addEventListener('change', function () {
        perbaruiJenisModel();
    });

    // Jalankan saat halaman pertama kali dibuka.
    perbaruiJenisModel();


    /*
    |--------------------------------------------------------------------------
    | PRATINJAU FOTO SEBELUM DIUNGGAH
    |--------------------------------------------------------------------------
    */

    const fotoInput = document.getElementById('foto');
    const previewBox = document.getElementById('filePreview');
    const previewImage = document.getElementById('previewImage');
    const previewName = document.getElementById('filePreviewName');
    const uploadBox = document.getElementById('fileUploadBox');

    let previewUrl = null;

    fotoInput.addEventListener('change', function () {

        const file = this.files && this.files[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (!file) {
            previewBox.classList.remove('is-visible');
            previewImage.removeAttribute('src');
            previewName.textContent = '';

            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        const maxSize = 2 * 1024 * 1024;

        // Validasi format foto.
        if (!allowedTypes.includes(file.type)) {

            alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');

            this.value = '';

            previewBox.classList.remove('is-visible');
            previewImage.removeAttribute('src');
            previewName.textContent = '';

            return;
        }

        // Validasi ukuran foto.
        if (file.size > maxSize) {

            alert('Ukuran foto maksimal 2 MB.');

            this.value = '';

            previewBox.classList.remove('is-visible');
            previewImage.removeAttribute('src');
            previewName.textContent = '';

            return;
        }

        // Tampilkan pratinjau.
        previewUrl = URL.createObjectURL(file);

        previewImage.src = previewUrl;
        previewName.textContent = file.name;

        previewBox.classList.add('is-visible');
    });


    /*
    |--------------------------------------------------------------------------
    | EFEK DRAG AND DROP
    |--------------------------------------------------------------------------
    */

    ['dragenter', 'dragover'].forEach(function (eventName) {

        uploadBox.addEventListener(eventName, function (event) {

            event.preventDefault();

            uploadBox.classList.add('is-dragging');

        });

    });

    ['dragleave', 'drop'].forEach(function (eventName) {

        uploadBox.addEventListener(eventName, function (event) {

            event.preventDefault();

            uploadBox.classList.remove('is-dragging');

        });

    });

});
</script>
@endsection
