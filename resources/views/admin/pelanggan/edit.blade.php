
@extends('layouts.admin')

@section('title', 'Edit Pelanggan - JAITIN')
@section('page-title', 'Edit Pelanggan')
@section('page-description', 'Perbarui informasi dan data pelanggan JAITIN.')

@section('styles')
<style>
    .pelanggan-edit-page {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e8e6;
        --cream: #fffaf7;
        --text: #59464a;
        --muted: #927e80;
        --border: #eee2df;
        --shadow: 0 10px 30px rgba(120,85,88,.07);

        width: 100%;
        color: var(--text);
        padding-bottom: 35px;
        animation: pelangganFade .45s ease both;
    }

    .pelanggan-edit-page * {
        box-sizing: border-box;
    }

    @keyframes pelangganFade {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* HERO */
    .edit-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 22px;
        padding: 31px 34px;
        margin-bottom: 27px;
        border-radius: 21px;
        background: linear-gradient(115deg, #a9747b 0%, #b8898d 52%, #d6a9a4 100%);
        color: #fff;
        box-shadow: 0 10px 25px rgba(150,105,110,.15);
    }

    .edit-hero::before,
    .edit-hero::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 50%;
        pointer-events: none;
    }

    .edit-hero::before {
        width: 240px;
        height: 240px;
        right: 75px;
        top: -155px;
    }

    .edit-hero::after {
        width: 175px;
        height: 175px;
        right: -40px;
        bottom: -115px;
    }

    .edit-hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        margin-bottom: 13px;
        border-radius: 30px;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.22);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .8px;
    }

    .edit-hero-content h2 {
        margin: 0 0 9px;
        color: #fff;
        font-size: 24px;
        font-weight: 850;
        letter-spacing: -.4px;
    }

    .edit-hero-content p {
        max-width: 570px;
        margin: 0;
        color: rgba(255,255,255,.88);
        font-size: 13px;
        line-height: 1.8;
    }

    .edit-hero-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 72px;
        height: 72px;
        min-width: 72px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 21px;
        background: rgba(255,255,255,.16);
        color: #fff;
        font-size: 29px;
        animation: editFloat 4s ease-in-out infinite;
    }

    @keyframes editFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }

    /* FORM CARD */
    .form-box {
        width: 100%;
        max-width: 1050px;
        margin: 0 auto;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 21px;
        background: #fff;
        box-shadow: var(--shadow);
    }

    .form-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 25px 29px;
        border-bottom: 1px solid #f0e6e3;
        background: linear-gradient(120deg, #fffaf7, #fff);
    }

    .form-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .form-title-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 49px;
        height: 49px;
        min-width: 49px;
        border-radius: 15px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 20px;
    }

    .form-title h2 {
        margin: 0;
        color: var(--text);
        font-size: 17px;
        font-weight: 850;
    }

    .form-title p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .form-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 13px;
        border: 1px solid #f0dfdc;
        border-radius: 30px;
        background: #f9eeee;
        color: var(--pink-dark);
        font-size: 10px;
        font-weight: 850;
        white-space: nowrap;
    }

    .form-body {
        padding: 29px;
    }

    /* VALIDATION */
    .error {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 18px;
        margin-bottom: 25px;
        border: 1px solid #f3d4d2;
        border-radius: 13px;
        background: #fff1f0;
        color: #a34f55;
        font-size: 12px;
        line-height: 1.7;
    }

    .error > i {
        margin-top: 2px;
        font-size: 17px;
    }

    .error strong {
        display: block;
        margin-bottom: 5px;
    }

    .error ul {
        padding-left: 19px;
        margin: 0;
    }

    /* SECTION */
    .form-section + .form-section {
        margin-top: 34px;
    }

    .form-section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 16px;
        margin-bottom: 23px;
        border-bottom: 1px solid #f1e8e5;
    }

    .section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        min-width: 40px;
        border-radius: 13px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 16px;
    }

    .section-heading-text strong {
        display: block;
        color: #76575c;
        font-size: 12px;
        font-weight: 850;
        letter-spacing: .35px;
    }

    .section-heading-text small {
        display: block;
        margin-top: 4px;
        color: #a18d8e;
        font-size: 10px;
        line-height: 1.5;
    }

    /* GRID */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 23px 25px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        margin-bottom: 9px;
        color: #665156;
        font-size: 12px;
        font-weight: 750;
    }

    .required {
        margin-left: 3px;
        color: #d16f79;
    }

    .input-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        color: #b58c90;
        font-size: 14px;
        pointer-events: none;
        transition: color .2s ease;
    }

    .form-group input {
        display: block;
        width: 100%;
        height: 49px;
        padding: 12px 15px 12px 43px;
        border: 1px solid #eadedb;
        border-radius: 12px;
        outline: none;
        background: #fffdfc;
        color: #59464a;
        font-family: inherit;
        font-size: 12px;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .form-group input::placeholder {
        color: #b7a6a6;
    }

    .form-group input:hover {
        border-color: #d8b6b7;
        background: #fff;
    }

    .form-group input:focus {
        border-color: var(--pink);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(184,137,141,.12);
    }

    .form-group:focus-within .input-icon {
        color: var(--pink-dark);
    }

    .form-hint {
        margin-top: 7px;
        color: #aa9999;
        font-size: 10px;
        line-height: 1.6;
    }

    /* PASSWORD INFO */
    .password-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 18px;
        margin-top: 23px;
        border: 1px solid #f0e5dc;
        border-radius: 14px;
        background: linear-gradient(120deg, #fff8f4, #fffaf7);
        color: #8c7471;
        font-size: 11px;
        line-height: 1.8;
    }

    .password-note-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        min-width: 36px;
        border-radius: 11px;
        background: #f7e9e6;
        color: var(--pink-dark);
        font-size: 15px;
    }

    .password-note strong {
        display: block;
        margin-bottom: 3px;
        color: #805e61;
        font-size: 11px;
    }

    /* BUTTONS */
    .button-area {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding-top: 25px;
        margin-top: 32px;
        border-top: 1px solid #f1e8e5;
    }

    .button-note {
        color: #a18d8e;
        font-size: 10px;
        line-height: 1.6;
    }

    .button-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 11px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 45px;
        padding: 11px 20px;
        border: none;
        border-radius: 11px;
        text-decoration: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        transition: all .22s ease;
    }

    .btn-kembali {
        border: 1px solid #ebdfdc;
        background: #f7f1ef;
        color: #765f61;
    }

    .btn-kembali:hover {
        border-color: #d9c3bf;
        background: #eee2df;
        color: #59464a;
        transform: translateY(-2px);
    }

    .btn-simpan {
        background: linear-gradient(115deg, #a9747b, #b8898d);
        color: #fff;
        box-shadow: 0 5px 13px rgba(150,105,110,.18);
    }

    .btn-simpan:hover {
        background: linear-gradient(115deg, #96696e, #a9747b);
        color: #fff;
        box-shadow: 0 8px 18px rgba(150,105,110,.25);
        transform: translateY(-2px);
    }

    .btn:active {
        transform: scale(.98);
    }

    /* RESPONSIVE */
    @media (max-width: 850px) {
        .form-body {
            padding: 24px;
        }

        .form-grid {
            gap: 20px;
        }
    }

    @media (max-width: 650px) {
        .edit-hero {
            padding: 24px;
        }

        .edit-hero-content h2 {
            font-size: 21px;
        }

        .form-header {
            padding: 21px;
        }

        .form-body {
            padding: 21px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 19px;
        }

        .form-group.full {
            grid-column: auto;
        }

        .button-area {
            align-items: stretch;
            flex-direction: column;
        }

        .button-actions {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .edit-hero {
            padding: 21px;
            border-radius: 17px;
        }

        .edit-hero-content h2 {
            font-size: 19px;
        }

        .edit-hero-content p {
            font-size: 11px;
        }

        .edit-hero-icon {
            width: 51px;
            height: 51px;
            min-width: 51px;
            border-radius: 15px;
            font-size: 22px;
        }

        .form-header {
            align-items: flex-start;
            gap: 10px;
        }

        .form-title {
            gap: 10px;
        }

        .form-title-icon {
            width: 41px;
            height: 41px;
            min-width: 41px;
            font-size: 17px;
        }

        .form-title h2 {
            font-size: 15px;
        }

        .form-badge {
            padding: 7px 9px;
            font-size: 9px;
        }

        .button-actions {
            flex-direction: column-reverse;
        }

        .button-actions .btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .pelanggan-edit-page *,
        .pelanggan-edit-page *::before,
        .pelanggan-edit-page *::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endsection

@section('content')

<div class="pelanggan-edit-page">

    {{-- HERO --}}
    <div class="edit-hero">
        <div class="edit-hero-content">
            <div class="hero-label">
                <i class="fas fa-user-check"></i>
                PENGELOLAAN PELANGGAN
            </div>

            <h2>Perbarui Data Pelanggan</h2>

            <p>
                Pastikan informasi pelanggan selalu akurat dan terbaru.
                Perubahan data akan disimpan ke dalam sistem JAITIN.
            </p>
        </div>

        <div class="edit-hero-icon">
            <i class="fas fa-user-cog"></i>
        </div>
    </div>

    {{-- FORM CARD --}}
    <div class="form-box">

        <div class="form-header">
            <div class="form-title">
                <div class="form-title-icon">
                    <i class="fas fa-address-card"></i>
                </div>

                <div>
                    <h2>Informasi Pelanggan</h2>
                    <p>Periksa dan perbarui informasi pada formulir berikut.</p>
                </div>
            </div>

            <span class="form-badge">
                <i class="fas fa-edit"></i>
                MODE EDIT
            </span>
        </div>

        <div class="form-body">

            {{-- ERROR VALIDATION --}}
            @if ($errors->any())
                <div class="error">
                    <i class="fas fa-exclamation-circle"></i>

                    <div>
                        <strong>Periksa kembali data berikut:</strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form
                action="{{ route('admin.pelanggan.update', $pelanggan->id_user) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                {{-- IDENTITAS DAN KONTAK --}}
                <div class="form-section">

                    <div class="form-section-heading">
                        <div class="section-icon">
                            <i class="fas fa-user"></i>
                        </div>

                        <div class="section-heading-text">
                            <strong>IDENTITAS DAN KONTAK</strong>
                            <small>Informasi dasar dan kontak pelanggan.</small>
                        </div>
                    </div>

                    <div class="form-grid">

                        {{-- NAMA --}}
                        <div class="form-group full">
                            <label for="nama">
                                Nama Pelanggan
                                <span class="required">*</span>
                            </label>

                            <div class="input-wrapper">
                                <i class="fas fa-user input-icon"></i>

                                <input
                                    type="text"
                                    name="nama"
                                    id="nama"
                                    value="{{ old('nama', $pelanggan->nama) }}"
                                    placeholder="Masukkan nama lengkap pelanggan"
                                    autocomplete="name"
                                    required
                                >
                            </div>
                        </div>

                        {{-- EMAIL --}}
                        <div class="form-group">
                            <label for="email">
                                Email
                                <span class="required">*</span>
                            </label>

                            <div class="input-wrapper">
                                <i class="fas fa-envelope input-icon"></i>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email', $pelanggan->email) }}"
                                    placeholder="contoh@email.com"
                                    autocomplete="email"
                                    required
                                >
                            </div>

                            <span class="form-hint">
                                Gunakan alamat email yang masih aktif.
                            </span>
                        </div>

                        {{-- NOMOR HP --}}
                        <div class="form-group">
                            <label for="no_hp">Nomor Handphone</label>

                            <div class="input-wrapper">
                                <i class="fas fa-phone-alt input-icon"></i>

                                <input
                                    type="text"
                                    name="no_hp"
                                    id="no_hp"
                                    value="{{ old('no_hp', $pelanggan->no_hp) }}"
                                    placeholder="Masukkan nomor handphone"
                                    autocomplete="tel"
                                >
                            </div>

                            <span class="form-hint">
                                Masukkan nomor yang dapat dihubungi.
                            </span>
                        </div>

                    </div>
                </div>

                {{-- PASSWORD --}}
                <div class="form-section">

                    <div class="form-section-heading">
                        <div class="section-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>

                        <div class="section-heading-text">
                            <strong>PENGATURAN PASSWORD</strong>
                            <small>Kelola keamanan akun pelanggan.</small>
                        </div>
                    </div>

                    <div class="form-grid">

                        {{-- PASSWORD BARU --}}
                        <div class="form-group">
                            <label for="password">Password Baru</label>

                            <div class="input-wrapper">
                                <i class="fas fa-lock input-icon"></i>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    placeholder="Masukkan password baru"
                                    autocomplete="new-password"
                                >
                            </div>
                        </div>

                        {{-- KONFIRMASI PASSWORD --}}
                        <div class="form-group">
                            <label for="password_confirmation">
                                Konfirmasi Password
                            </label>

                            <div class="input-wrapper">
                                <i class="fas fa-shield-alt input-icon"></i>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    placeholder="Ulangi password baru"
                                    autocomplete="new-password"
                                >
                            </div>
                        </div>

                    </div>

                    <div class="password-note">
                        <div class="password-note-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>

                        <div>
                            <strong>Informasi password</strong>
                            Kosongkan kolom password jika tidak ingin mengubah password
                            pelanggan. Jika ingin menggantinya, isi password baru dan
                            konfirmasikan dengan benar.
                        </div>
                    </div>

                </div>

                {{-- BUTTON --}}
                <div class="button-area">

                    <span class="button-note">
                        <i class="fas fa-lock"></i>
                        Pastikan informasi pelanggan sudah benar sebelum disimpan.
                    </span>

                    <div class="button-actions">
                        <a
                            href="{{ route('admin.pelanggan.index') }}"
                            class="btn btn-kembali"
                        >
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-simpan">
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
