
@extends('layouts.admin')

@section('title', 'Tambah Pelanggan')
@section('page-title', 'Tambah Pelanggan')
@section('page-description', 'Tambahkan data pelanggan baru ke dalam sistem.')

@section('styles')
<style>
    .customer-create-page {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e8e6;
        --cream: #fffaf7;
        --text: #59464a;
        --muted: #927e80;
        --border: #eee2df;

        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        padding-bottom: 30px;
        color: var(--text);
    }

    .customer-create-page *,
    .customer-create-page *::before,
    .customer-create-page *::after {
        box-sizing: border-box;
    }

    /* Breadcrumb */
    .customer-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 20px;
        color: var(--muted);
        font-size: 12px;
    }

    .customer-breadcrumb a {
        color: var(--pink-dark);
        text-decoration: none;
        transition: .2s;
    }

    .customer-breadcrumb a:hover {
        color: var(--pink-deep);
    }

    .customer-breadcrumb i {
        font-size: 10px;
        opacity: .7;
    }

    /* Hero */
    .customer-create-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        padding: 29px 32px;
        margin-bottom: 27px;
        border-radius: 20px;
        background: linear-gradient(
            115deg,
            #a9747b 0%,
            #b8898d 52%,
            #d6a9a4 100%
        );
        color: #fff;
        box-shadow: 0 9px 24px rgba(150, 105, 110, .16);
    }

    .customer-create-hero::before {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        right: 90px;
        top: -125px;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
    }

    .customer-create-hero::after {
        content: "";
        position: absolute;
        width: 155px;
        height: 155px;
        right: -35px;
        bottom: -100px;
        border: 1px solid rgba(255,255,255,.17);
        border-radius: 50%;
    }

    .customer-hero-content {
        position: relative;
        z-index: 1;
    }

    .customer-hero-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        margin-bottom: 13px;
        border-radius: 30px;
        background: rgba(255,255,255,.16);
        color: #fff;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .3px;
    }

    .customer-create-hero h2 {
        margin: 0 0 9px;
        color: #fff;
        font-size: 24px;
        font-weight: 750;
        letter-spacing: -.4px;
    }

    .customer-create-hero p {
        max-width: 550px;
        margin: 0;
        color: rgba(255,255,255,.87);
        font-size: 13px;
        line-height: 1.7;
    }

    .customer-hero-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 76px;
        height: 76px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 22px;
        background: rgba(255,255,255,.17);
        color: #fff;
        font-size: 32px;
        backdrop-filter: blur(5px);
    }

    /* Alert */
    .customer-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 18px;
        margin-bottom: 22px;
        border: 1px solid #f0cccc;
        border-radius: 13px;
        background: #fff3f2;
        color: #b94d55;
        font-size: 13px;
    }

    .customer-alert > i {
        margin-top: 2px;
        font-size: 17px;
    }

    .customer-alert strong {
        display: block;
        margin-bottom: 5px;
        font-size: 13px;
    }

    .customer-alert ul {
        margin: 5px 0 0 17px;
        padding: 0;
        line-height: 1.8;
    }

    /* Form card */
    .customer-create-card {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: var(--cream);
        box-shadow: 0 5px 22px rgba(100, 65, 65, .045);
    }

    .customer-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 23px 28px;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(135deg, #fffaf7, #fff5f2);
    }

    .customer-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        border-radius: 13px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 18px;
    }

    .customer-card-header h3 {
        margin: 0 0 5px;
        color: var(--text);
        font-size: 16px;
        font-weight: 750;
    }

    .customer-card-header p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .customer-card-body {
        padding: 28px;
    }

    /* Section */
    .customer-form-section {
        margin-bottom: 30px;
    }

    .customer-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        padding-bottom: 15px;
        margin-bottom: 21px;
        border-bottom: 1px solid var(--border);
    }

    .customer-section-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 29px;
        height: 29px;
        border-radius: 9px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 12px;
        font-weight: 750;
    }

    .customer-section-heading h4 {
        margin: 0 0 4px;
        color: var(--text);
        font-size: 14px;
        font-weight: 750;
    }

    .customer-section-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
    }

    /* Form grid */
    .customer-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px 25px;
    }

    .customer-form-group {
        display: flex;
        flex-direction: column;
        gap: 9px;
        min-width: 0;
    }

    .customer-form-group.full-width {
        grid-column: 1 / -1;
    }

    .customer-form-group label {
        color: #634c4e;
        font-size: 12px;
        font-weight: 700;
    }

    .customer-form-group label span {
        color: #c45e68;
    }

    .customer-input-wrapper {
        position: relative;
    }

    .customer-input-wrapper > i {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: #b18e90;
        font-size: 14px;
        pointer-events: none;
        transition: .2s;
    }

    .customer-form-group input {
        display: block;
        width: 100%;
        min-height: 46px;
        padding: 12px 14px 12px 42px;
        border: 1px solid #e8d8d4;
        border-radius: 11px;
        outline: none;
        background: #fff;
        color: var(--text);
        font-family: inherit;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .customer-form-group input::placeholder {
        color: #b7a5a3;
        font-size: 12px;
    }

    .customer-form-group input:hover {
        border-color: #d5b5b5;
    }

    .customer-form-group input:focus {
        border-color: var(--pink);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(184, 137, 141, .12);
    }

    .customer-input-wrapper:focus-within > i {
        color: var(--pink-dark);
    }

    .customer-form-group input.is-invalid {
        border-color: #dc6b73;
        background: #fffafa;
    }

    .customer-error {
        display: block;
        margin-top: -2px;
        color: #d3545d;
        font-size: 11px;
        line-height: 1.5;
    }

    .customer-form-note {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-top: 1px;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .customer-form-note i {
        margin-top: 2px;
        color: var(--pink-dark);
    }

    /* Password information */
    .customer-password-info {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        margin-top: 25px;
        border: 1px solid #eadbd7;
        border-radius: 12px;
        background: #faf1ee;
    }

    .customer-password-info > i {
        margin-top: 2px;
        color: var(--pink-dark);
        font-size: 16px;
    }

    .customer-password-info strong {
        display: block;
        margin-bottom: 4px;
        color: #76575b;
        font-size: 12px;
    }

    .customer-password-info p {
        margin: 0;
        color: #927d7e;
        font-size: 11px;
        line-height: 1.7;
    }

    /* Actions */
    .customer-form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding-top: 23px;
        margin-top: 28px;
        border-top: 1px solid var(--border);
    }

    .customer-required-note {
        color: var(--muted);
        font-size: 11px;
    }

    .customer-required-note span {
        color: #c45e68;
    }

    .customer-action-buttons {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .customer-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 43px;
        padding: 11px 19px;
        border: none;
        border-radius: 10px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all .22s ease;
    }

    .customer-btn-back {
        border: 1px solid #eadbd7;
        background: #f7eeeb;
        color: #765b5e;
    }

    .customer-btn-back:hover {
        transform: translateY(-2px);
        border-color: #d9c1bd;
        background: #eee0dc;
        color: var(--pink-deep);
    }

    .customer-btn-save {
        background: linear-gradient(135deg, #a9747b, #96696e);
        color: #fff;
        box-shadow: 0 4px 10px rgba(150, 105, 110, .16);
    }

    .customer-btn-save:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, #96696e, #80565b);
        box-shadow: 0 7px 15px rgba(128, 86, 91, .22);
        color: #fff;
    }

    .customer-btn:active {
        transform: scale(.98);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .customer-create-hero {
            padding: 25px;
        }

        .customer-create-hero h2 {
            font-size: 21px;
        }

        .customer-hero-icon {
            width: 62px;
            height: 62px;
            font-size: 26px;
        }

        .customer-card-header,
        .customer-card-body {
            padding: 22px;
        }
    }

    @media (max-width: 600px) {
        .customer-create-hero {
            padding: 22px;
            border-radius: 16px;
        }

        .customer-create-hero h2 {
            font-size: 19px;
        }

        .customer-create-hero p {
            font-size: 12px;
        }

        .customer-hero-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            font-size: 21px;
        }

        .customer-card-header {
            padding: 19px;
        }

        .customer-card-body {
            padding: 20px;
        }

        .customer-form-grid {
            grid-template-columns: 1fr;
            gap: 19px;
        }

        .customer-form-group.full-width {
            grid-column: auto;
        }

        .customer-form-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .customer-required-note {
            text-align: left;
        }

        .customer-action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .customer-btn {
            width: 100%;
            padding: 11px 12px;
        }
    }

    @media (max-width: 380px) {
        .customer-hero-icon {
            display: none;
        }

        .customer-action-buttons {
            grid-template-columns: 1fr;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .customer-create-page *,
        .customer-create-page *::before,
        .customer-create-page *::after {
            transition: none !important;
        }
    }
</style>
@endsection

@section('content')
<div class="customer-create-page">

    {{-- Breadcrumb --}}
    <div class="customer-breadcrumb">
        <a href="{{ route('admin.pelanggan.index') }}">
            <i class="fas fa-users"></i>
            Data Pelanggan
        </a>
        <i class="fas fa-chevron-right"></i>
        <span>Tambah Pelanggan</span>
    </div>

    {{-- Hero Banner --}}
    <div class="customer-create-hero">
        <div class="customer-hero-content">
            <div class="customer-hero-label">
                <i class="fas fa-user-plus"></i>
                Manajemen Pelanggan
            </div>

            <h2>Tambah Pelanggan Baru</h2>
            <p>
                Daftarkan pelanggan baru ke dalam sistem JAITIN.
                Lengkapi informasi identitas, kontak, dan akun login pelanggan.
            </p>
        </div>

        <div class="customer-hero-icon">
            <i class="fas fa-user-plus"></i>
        </div>
    </div>

    {{-- Validation Alert --}}
    @if ($errors->any())
        <div class="customer-alert">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                <strong>Data belum dapat disimpan.</strong>
                <span>Silakan periksa kembali informasi berikut:</span>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Form Card --}}
    <div class="customer-create-card">

        <div class="customer-card-header">
            <div class="customer-card-icon">
                <i class="fas fa-clipboard-list"></i>
            </div>

            <div>
                <h3>Formulir Pelanggan</h3>
                <p>Masukkan informasi pelanggan dengan benar dan lengkap.</p>
            </div>
        </div>

        <div class="customer-card-body">

            <form action="{{ route('admin.pelanggan.store') }}" method="POST">
                @csrf

                {{-- Informasi Identitas --}}
                <div class="customer-form-section">

                    <div class="customer-section-heading">
                        <div class="customer-section-number">01</div>
                        <div>
                            <h4>Informasi Identitas</h4>
                            <p>Informasi dasar dan kontak pelanggan.</p>
                        </div>
                    </div>

                    <div class="customer-form-grid">

                        {{-- Nama Pelanggan --}}
                        <div class="customer-form-group full-width">
                            <label for="nama">
                                Nama Lengkap Pelanggan <span>*</span>
                            </label>

                            <div class="customer-input-wrapper">
                                <i class="fas fa-user"></i>
                                <input
                                    type="text"
                                    id="nama"
                                    name="nama"
                                    value="{{ old('nama') }}"
                                    placeholder="Masukkan nama lengkap pelanggan"
                                    class="@error('nama') is-invalid @enderror"
                                    required
                                >
                            </div>

                            @error('nama')
                                <small class="customer-error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="customer-form-group">
                            <label for="email">
                                Alamat Email <span>*</span>
                            </label>

                            <div class="customer-input-wrapper">
                                <i class="fas fa-envelope"></i>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="contoh@email.com"
                                    class="@error('email') is-invalid @enderror"
                                    required
                                >
                            </div>

                            @error('email')
                                <small class="customer-error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Nomor HP --}}
                        <div class="customer-form-group">
                            <label for="no_hp">
                                Nomor Handphone <span>*</span>
                            </label>

                            <div class="customer-input-wrapper">
                                <i class="fas fa-phone-alt"></i>
                                <input
                                    type="text"
                                    id="no_hp"
                                    name="no_hp"
                                    value="{{ old('no_hp') }}"
                                    placeholder="Masukkan nomor HP"
                                    class="@error('no_hp') is-invalid @enderror"
                                    required
                                >
                            </div>

                            @error('no_hp')
                                <small class="customer-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Informasi Akun --}}
                <div class="customer-form-section">

                    <div class="customer-section-heading">
                        <div class="customer-section-number">02</div>
                        <div>
                            <h4>Informasi Akun</h4>
                            <p>Buat kredensial yang akan digunakan pelanggan untuk login.</p>
                        </div>
                    </div>

                    <div class="customer-form-grid">

                        {{-- Password --}}
                        <div class="customer-form-group">
                            <label for="password">
                                Password <span>*</span>
                            </label>

                            <div class="customer-input-wrapper">
                                <i class="fas fa-lock"></i>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Minimal 8 karakter"
                                    class="@error('password') is-invalid @enderror"
                                    required
                                >
                            </div>

                            @error('password')
                                <small class="customer-error">{{ $message }}</small>
                            @enderror

                            <small class="customer-form-note">
                                <i class="fas fa-info-circle"></i>
                                Password digunakan pelanggan untuk masuk ke sistem.
                            </small>
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="customer-form-group">
                            <label for="password_confirmation">
                                Konfirmasi Password <span>*</span>
                            </label>

                            <div class="customer-input-wrapper">
                                <i class="fas fa-shield-alt"></i>
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    placeholder="Masukkan ulang password"
                                    required
                                >
                            </div>

                            <small class="customer-form-note">
                                <i class="fas fa-check-circle"></i>
                                Pastikan konfirmasi password sama dengan password.
                            </small>
                        </div>

                    </div>

                    <div class="customer-password-info">
                        <i class="fas fa-shield-alt"></i>
                        <div>
                            <strong>Informasi Keamanan Akun</strong>
                            <p>
                                Pastikan password yang dibuat cukup kuat dan
                                sampaikan informasi login kepada pelanggan secara aman.
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="customer-form-actions">

                    <div class="customer-required-note">
                        <span>*</span> Wajib diisi
                    </div>

                    <div class="customer-action-buttons">
                        <a
                            href="{{ route('admin.pelanggan.index') }}"
                            class="customer-btn customer-btn-back"
                        >
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>

                        <button type="submit" class="customer-btn customer-btn-save">
                            <i class="fas fa-save"></i>
                            Simpan Pelanggan
                        </button>
                    </div>

                </div>

            </form>
        </div>
    </div>

</div>
@endsection
