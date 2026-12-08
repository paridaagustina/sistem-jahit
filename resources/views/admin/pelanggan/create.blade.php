@extends('layouts.admin')

@section('title', 'Tambah Pelanggan')
@section('page-title', 'Tambah Pelanggan')
@section('page-description', 'Tambahkan data pelanggan baru ke dalam sistem.')

@section('styles')
<style>
    .customer-create-wrapper {
        max-width: 900px;
        margin: 0 auto;
    }

    .customer-create-card {
        background: #fffaf5;
        border: 1px solid #eadbd6;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(100, 65, 65, 0.05);
    }

    .customer-create-heading {
        margin-bottom: 25px;
        padding-bottom: 18px;
        border-bottom: 1px solid #eadbd6;
    }

    .customer-create-heading h3 {
        color: #5e4548;
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .customer-create-heading p {
        color: #927d7e;
        font-size: 13px;
        margin: 0;
    }

    .customer-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .customer-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .customer-form-group.full-width {
        grid-column: 1 / -1;
    }

    .customer-form-group label {
        color: #634c4e;
        font-size: 13px;
        font-weight: 600;
    }

    .customer-form-group label span {
        color: #c45e68;
    }

    .customer-form-group input {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        border: 1px solid #e3ceca;
        border-radius: 9px;
        background: #fff;
        color: #5e4548;
        font-size: 14px;
        outline: none;
        transition: 0.2s;
    }

    .customer-form-group input:focus {
        border-color: #b8898d;
        box-shadow: 0 0 0 3px rgba(184, 137, 141, 0.15);
    }

    .customer-form-group input::placeholder {
        color: #b7a5a3;
    }

    .customer-form-group input.is-invalid {
        border-color: #dc6b73;
    }

    .customer-error {
        color: #d3545d;
        font-size: 12px;
        margin-top: -3px;
    }

    .customer-form-note {
        color: #927d7e;
        font-size: 12px;
        margin-top: 2px;
    }

    .customer-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #eadbd6;
    }

    .customer-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .customer-btn-back {
        background: #f1e5e1;
        color: #765b5e;
    }

    .customer-btn-back:hover {
        background: #e8d7d2;
        color: #63494c;
    }

    .customer-btn-save {
        background: #96696e;
        color: #fff;
    }

    .customer-btn-save:hover {
        background: #80565b;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(128, 86, 91, 0.2);
    }

    .customer-alert {
        background: #fff0f0;
        color: #bd454d;
        border: 1px solid #f2cccc;
        border-radius: 9px;
        padding: 13px 16px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    @media (max-width: 650px) {
        .customer-create-card {
            padding: 20px;
        }

        .customer-form-grid {
            grid-template-columns: 1fr;
        }

        .customer-form-group.full-width {
            grid-column: auto;
        }

        .customer-form-actions {
            flex-direction: column-reverse;
        }

        .customer-btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<div class="customer-create-wrapper">

    @if ($errors->any())
        <div class="customer-alert">
            <strong>Terjadi kesalahan!</strong>
            <ul style="margin: 8px 0 0 18px; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="customer-create-card">

        <div class="customer-create-heading">
            <h3>Form Tambah Pelanggan</h3>
            <p>Lengkapi informasi pelanggan di bawah ini.</p>
        </div>

        <form action="{{ route('admin.pelanggan.store') }}" method="POST">
            @csrf

            <div class="customer-form-grid">

                {{-- Nama Pelanggan --}}
                <div class="customer-form-group full-width">
                    <label for="nama">Nama Pelanggan <span>*</span></label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap pelanggan"
                        class="@error('nama') is-invalid @enderror"
                        required
                    >
                    @error('nama')
                        <small class="customer-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="customer-form-group">
                    <label for="email">Email <span>*</span></label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com"
                        class="@error('email') is-invalid @enderror"
                        required
                    >
                    @error('email')
                        <small class="customer-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Nomor HP --}}
                <div class="customer-form-group">
                    <label for="no_hp">Nomor HP <span>*</span></label>
                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        value="{{ old('no_hp') }}"
                        placeholder="Masukkan nomor HP"
                        class="@error('no_hp') is-invalid @enderror"
                        required
                    >
                    @error('no_hp')
                        <small class="customer-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="customer-form-group">
                    <label for="password">Password <span>*</span></label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        class="@error('password') is-invalid @enderror"
                        required
                    >
                    @error('password')
                        <small class="customer-error">{{ $message }}</small>
                    @enderror
                    <small class="customer-form-note">
                        Password digunakan pelanggan untuk login.
                    </small>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="customer-form-group">
                    <label for="password_confirmation">Konfirmasi Password <span>*</span></label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        required
                    >
                </div>

            </div>

            <div class="customer-form-actions">
                <a href="{{ route('admin.pelanggan.index') }}" class="customer-btn customer-btn-back">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>

                <button type="submit" class="customer-btn customer-btn-save">
                    <i class="fas fa-save"></i>
                    Simpan Pelanggan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection