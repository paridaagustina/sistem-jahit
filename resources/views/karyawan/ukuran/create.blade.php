@extends('layouts.karyawan')

@section('title', 'Tambah Ukuran - JAITIN')
@section('page-title', 'Tambah Ukuran Pelanggan')
@section('page-description', 'Masukkan data ukuran pelanggan untuk kebutuhan jahitan.')

@push('styles')
<style>
    .ukuran-create {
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
        animation: ukuranFade .5s ease both;
    }

    .ukuran-create *,
    .ukuran-create *::before,
    .ukuran-create *::after {
        box-sizing: border-box;
    }

    @keyframes ukuranFade {
        from { opacity: 0; transform: translateY(14px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* HERO BANNER */
    .ukuran-create .ukuran-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 30px 34px;
        margin-bottom: 23px;
        border-radius: 22px;
        color: #fff;
        background: linear-gradient(120deg, #96696e, #b8898d 60%, #d4aeb0);
        box-shadow: 0 12px 28px rgba(150,105,110,.17);
    }

    .ukuran-create .ukuran-hero::before,
    .ukuran-create .ukuran-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.09);
        pointer-events: none;
    }

    .ukuran-create .ukuran-hero::before {
        width: 210px;
        height: 210px;
        right: 90px;
        top: -130px;
    }

    .ukuran-create .ukuran-hero::after {
        width: 150px;
        height: 150px;
        right: -30px;
        bottom: -95px;
    }

    .ukuran-create .hero-content {
        position: relative;
        z-index: 1;
    }

    .ukuran-create .hero-label {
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

    .ukuran-create .hero-title {
        margin: 0;
        color: #fff;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .ukuran-create .hero-description {
        max-width: 560px;
        margin: 9px 0 0;
        color: rgba(255,255,255,.86);
        font-size: 13px;
        line-height: 1.7;
    }

    .ukuran-create .hero-illustration {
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

    .ukuran-create .hero-illustration span {
        font-size: 45px;
        color: #fff;
    }

    /* STEP CARDS */
    .ukuran-create .step-card {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 12px;
        margin-bottom: 22px;
    }

    .ukuran-create .step-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px;
        border: 1px solid var(--border);
        border-radius: 15px;
        background: #fff;
        transition: .25s ease;
    }

    .ukuran-create .step-item:hover {
        transform: translateY(-3px);
        border-color: #d8b5b7;
        box-shadow: 0 8px 18px rgba(99,65,65,.06);
    }

    .ukuran-create .step-number {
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

    .ukuran-create .step-text strong {
        display: block;
        font-size: 12px;
        font-weight: 750;
    }

    .ukuran-create .step-text small {
        display: block;
        margin-top: 4px;
        color: var(--muted);
        font-size: 10px;
    }

    /* FORM CARD */
    .ukuran-create .form-card {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 9px 28px rgba(99,65,65,.055);
    }

    .ukuran-create .form-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 23px 28px;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(120deg, #fffaf7, #f9eeee);
    }

    .ukuran-create .heading-icon {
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

    .ukuran-create .heading-icon span {
        font-size: 26px;
    }

    .ukuran-create .form-heading h2 {
        margin: 0;
        color: var(--text);
        font-size: 17px;
        font-weight: 800;
    }

    .ukuran-create .form-heading p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .ukuran-create .form-body {
        padding: 28px;
    }

    /* INFO NOTICE */
    .ukuran-create .notice {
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

    .ukuran-create .notice-icon {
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

    .ukuran-create .notice-icon span {
        font-size: 19px;
    }

    /* SECTION */
    .ukuran-create .form-section {
        margin-top: 27px;
    }

    .ukuran-create .form-section:first-of-type {
        margin-top: 0;
    }

    .ukuran-create .form-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 20px;
        color: var(--pink-dark);
        font-size: 14px;
        font-weight: 800;
    }

    .ukuran-create .form-section-title span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: var(--pink-soft);
        font-size: 19px;
    }

    .ukuran-create .section-description {
        margin: -12px 0 18px 44px;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .ukuran-create .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0,1fr));
        gap: 20px;
    }

    .ukuran-create .form-group {
        min-width: 0;
        margin-bottom: 3px;
    }

    .ukuran-create .form-group.full-width {
        grid-column: 1 / -1;
    }

    .ukuran-create .form-label {
        display: block;
        margin-bottom: 9px;
        color: var(--text);
        font-size: 12px;
        font-weight: 750;
    }

    .ukuran-create .required {
        color: #c05e69;
        margin-left: 3px;
    }

    /* INPUT */
    .ukuran-create .input-wrap {
        position: relative;
    }

    .ukuran-create .input-icon {
        position: absolute;
        z-index: 1;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: #a48b8c;
        font-size: 19px;
        pointer-events: none;
    }

    .ukuran-create .input-unit {
        position: absolute;
        top: 50%;
        right: 14px;
        transform: translateY(-50%);
        color: #a48b8c;
        font-size: 11px;
        font-weight: 700;
        pointer-events: none;
    }

    .ukuran-create .form-control {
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

    .ukuran-create .input-wrap .form-control {
        padding-left: 43px;
    }

    .ukuran-create .input-wrap.has-unit .form-control {
        padding-right: 48px;
    }

    .ukuran-create .form-control:hover {
        border-color: #d8b5b7;
    }

    .ukuran-create .form-control:focus {
        border-color: var(--pink);
        background: #fffdfc;
        box-shadow: 0 0 0 4px rgba(184,137,141,.13);
    }

    .ukuran-create .form-control::placeholder {
        color: #b4a5a2;
    }

    .ukuran-create .form-control.is-invalid {
        border-color: #d98b91;
        background: #fffafa;
    }

    .ukuran-create .field-hint {
        margin: 7px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .ukuran-create .field-error {
        margin-top: 7px;
        color: #b5414c;
        font-size: 11px;
        line-height: 1.5;
    }

    /* ERROR ALERT */
    .ukuran-create .alert-error {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        margin-bottom: 25px;
        border: 1px solid #f0cccc;
        border-radius: 13px;
        background: #fff5f5;
        color: #a33d48;
        font-size: 12px;
        line-height: 1.7;
    }

    .ukuran-create .alert-error > span {
        font-size: 21px;
        flex-shrink: 0;
    }

    .ukuran-create .alert-error ul {
        margin: 7px 0 0 18px;
        padding: 0;
    }

    .ukuran-create .form-divider {
        height: 1px;
        margin: 26px 0;
        border: 0;
        background: var(--border);
    }

    /* ACTIONS */
    .ukuran-create .form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 23px;
        margin-top: 28px;
        border-top: 1px solid var(--border);
    }

    .ukuran-create .btn {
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

    .ukuran-create .btn span {
        font-size: 19px;
    }

    .ukuran-create .btn-primary {
        background: linear-gradient(120deg, #b8898d, #96696e);
        color: #fff;
        box-shadow: 0 5px 13px rgba(150,105,110,.2);
    }

    .ukuran-create .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(150,105,110,.27);
    }

    .ukuran-create .btn-secondary {
        border-color: var(--border);
        background: #fff;
        color: #765e5e;
    }

    .ukuran-create .btn-secondary:hover {
        border-color: #d8b5b7;
        background: #fbf4f1;
        transform: translateY(-2px);
    }

    .ukuran-create .btn:active {
        transform: scale(.98);
    }

    @media (max-width: 760px) {
        .ukuran-create .ukuran-hero {
            padding: 25px;
        }

        .ukuran-create .step-card {
            grid-template-columns: 1fr;
        }

        .ukuran-create .form-body {
            padding: 22px;
        }
    }

    @media (max-width: 540px) {
        .ukuran-create .ukuran-hero {
            padding: 22px;
        }

        .ukuran-create .hero-title {
            font-size: 21px;
        }

        .ukuran-create .hero-illustration {
            width: 60px;
            height: 60px;
            border-radius: 18px;
        }

        .ukuran-create .hero-illustration span {
            font-size: 32px;
        }

        .ukuran-create .form-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .ukuran-create .form-group.full-width {
            grid-column: auto;
        }

        .ukuran-create .form-heading,
        .ukuran-create .form-body {
            padding: 19px;
        }

        .ukuran-create .form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .ukuran-create .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="ukuran-create">

    {{-- HERO --}}
    <div class="ukuran-hero">
        <div class="hero-content">
            <div class="hero-label">
                <span class="material-symbols-rounded">straighten</span>
                MANAJEMEN UKURAN JAITIN
            </div>

            <h2 class="hero-title">Tambah Ukuran Pelanggan</h2>

            <p class="hero-description">
                Catat ukuran tubuh pelanggan dengan teliti untuk membantu
                menghasilkan pakaian yang nyaman dan sesuai kebutuhan.
            </p>
        </div>

        <div class="hero-illustration">
            <span class="material-symbols-rounded">straighten</span>
        </div>
    </div>

    {{-- STEP --}}
    <div class="step-card">
        <div class="step-item">
            <div class="step-number">01</div>
            <div class="step-text">
                <strong>Data Pelanggan</strong>
                <small>Pilih pelanggan yang sesuai</small>
            </div>
        </div>

        <div class="step-item">
            <div class="step-number">02</div>
            <div class="step-text">
                <strong>Ukuran Tubuh</strong>
                <small>Masukkan ukuran dalam cm</small>
            </div>
        </div>

        <div class="step-item">
            <div class="step-number">03</div>
            <div class="step-text">
                <strong>Simpan Data</strong>
                <small>Periksa kembali sebelum menyimpan</small>
            </div>
        </div>
    </div>

    {{-- FORM CARD --}}
    <div class="form-card">

        <div class="form-heading">
            <div class="heading-icon">
                <span class="material-symbols-rounded">straighten</span>
            </div>

            <div>
                <h2>Formulir Ukuran Pelanggan</h2>
                <p>Lengkapi informasi pelanggan dan ukuran tubuh dengan benar.</p>
            </div>
        </div>

        <div class="form-body">

            {{-- NOTICE --}}
            <div class="notice">
                <div class="notice-icon">
                    <span class="material-symbols-rounded">info</span>
                </div>

                <div>
                    <strong>Perhatikan sebelum mengisi.</strong><br>
                    Gunakan satuan sentimeter (cm) untuk seluruh ukuran tubuh.
                    Pastikan hasil pengukuran sudah sesuai agar tidak terjadi
                    kesalahan dalam proses pembuatan pakaian.
                </div>
            </div>

            {{-- ERROR --}}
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

            <form action="{{ route('karyawan.ukuran.store') }}" method="POST">
                @csrf

                {{-- INFORMASI PELANGGAN --}}
                <div class="form-section">
                    <div class="form-section-title">
                        <span class="material-symbols-rounded">person</span>
                        Informasi Pelanggan
                    </div>

                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label class="form-label" for="id_user">
                                Nama Pelanggan <span class="required">*</span>
                            </label>

                            <div class="input-wrap">
                                <span class="material-symbols-rounded input-icon">person_search</span>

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
                                            {{ old('id_user') == $item->id_user ? 'selected' : '' }}
                                        >
                                            {{ $item->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @error('id_user')
                                <div class="field-error">{{ $message }}</div>
                            @enderror

                            <p class="field-hint">
                                Pilih pelanggan yang akan dicatat ukuran tubuhnya.
                            </p>
                        </div>
                    </div>
                </div>

                <hr class="form-divider">

                {{-- UKURAN TUBUH --}}
                <div class="form-section">
                    <div class="form-section-title">
                        <span class="material-symbols-rounded">straighten</span>
                        Detail Ukuran Tubuh
                    </div>

                    <p class="section-description">
                        Masukkan hasil pengukuran dalam satuan sentimeter (cm).
                    </p>

                    <div class="form-grid">

                        <div class="form-group">
                            <label class="form-label" for="panjang_baju">
                                Panjang Baju
                            </label>

                            <div class="input-wrap has-unit">
                                <span class="material-symbols-rounded input-icon">apparel</span>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    name="panjang_baju"
                                    id="panjang_baju"
                                    class="form-control @error('panjang_baju') is-invalid @enderror"
                                    value="{{ old('panjang_baju') }}"
                                    placeholder="Contoh: 70"
                                >
                                <span class="input-unit">cm</span>
                            </div>

                            @error('panjang_baju')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="lebar_bahu">
                                Lebar Bahu
                            </label>

                            <div class="input-wrap has-unit">
                                <span class="material-symbols-rounded input-icon">accessibility</span>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    name="lebar_bahu"
                                    id="lebar_bahu"
                                    class="form-control @error('lebar_bahu') is-invalid @enderror"
                                    value="{{ old('lebar_bahu') }}"
                                    placeholder="Contoh: 42"
                                >
                                <span class="input-unit">cm</span>
                            </div>

                            @error('lebar_bahu')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="lingkar_dada">
                                Lingkar Dada
                            </label>

                            <div class="input-wrap has-unit">
                                <span class="material-symbols-rounded input-icon">accessibility_new</span>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    name="lingkar_dada"
                                    id="lingkar_dada"
                                    class="form-control @error('lingkar_dada') is-invalid @enderror"
                                    value="{{ old('lingkar_dada') }}"
                                    placeholder="Contoh: 92"
                                >
                                <span class="input-unit">cm</span>
                            </div>

                            @error('lingkar_dada')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="lingkar_pinggang">
                                Lingkar Pinggang
                            </label>

                            <div class="input-wrap has-unit">
                                <span class="material-symbols-rounded input-icon">straighten</span>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    name="lingkar_pinggang"
                                    id="lingkar_pinggang"
                                    class="form-control @error('lingkar_pinggang') is-invalid @enderror"
                                    value="{{ old('lingkar_pinggang') }}"
                                    placeholder="Contoh: 80"
                                >
                                <span class="input-unit">cm</span>
                            </div>

                            @error('lingkar_pinggang')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="lingkar_lengan">
                                Lingkar Lengan
                            </label>

                            <div class="input-wrap has-unit">
                                <span class="material-symbols-rounded input-icon">fitness_center</span>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    name="lingkar_lengan"
                                    id="lingkar_lengan"
                                    class="form-control @error('lingkar_lengan') is-invalid @enderror"
                                    value="{{ old('lingkar_lengan') }}"
                                    placeholder="Contoh: 30"
                                >
                                <span class="input-unit">cm</span>
                            </div>

                            @error('lingkar_lengan')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="tanggal">
                                Tanggal Pengukuran <span class="required">*</span>
                            </label>

                            <div class="input-wrap">
                                <span class="material-symbols-rounded input-icon">calendar_month</span>
                                <input
                                    type="date"
                                    name="tanggal"
                                    id="tanggal"
                                    class="form-control @error('tanggal') is-invalid @enderror"
                                    value="{{ old('tanggal', date('Y-m-d')) }}"
                                    required
                                >
                            </div>

                            @error('tanggal')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- ACTION --}}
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
                        Simpan Ukuran
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection