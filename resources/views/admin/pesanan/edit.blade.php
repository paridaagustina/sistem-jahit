
@extends('layouts.admin')

@section('title', 'Edit Harga Pesanan - JAITIN')
@section('page-title', 'Edit Harga Pesanan')
@section('page-description', 'Perbarui total harga pesanan pelanggan.')

@section('styles')
<style>
    .edit-order-page {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e8e6;
        --cream: #fffaf7;
        --text: #59464a;
        --muted: #927e80;
        --border: #eee2df;

        display: flex;
        flex-direction: column;
        gap: 23px;
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        padding-bottom: 30px;
        color: var(--text);
    }

    .edit-order-page *,
    .edit-order-page *::before,
    .edit-order-page *::after {
        box-sizing: border-box;
    }

    /* Hero */
    .edit-order-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        overflow: hidden;
        padding: 30px 32px;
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

    .edit-order-hero::before {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        top: -125px;
        right: 100px;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
    }

    .edit-order-hero::after {
        content: "";
        position: absolute;
        width: 160px;
        height: 160px;
        right: -40px;
        bottom: -110px;
        border: 1px solid rgba(255,255,255,.17);
        border-radius: 50%;
    }

    .edit-order-hero-content {
        position: relative;
        z-index: 1;
    }

    .edit-order-hero-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        margin-bottom: 13px;
        border-radius: 30px;
        background: rgba(255,255,255,.16);
        color: #fff;
        font-size: 11px;
        font-weight: 650;
    }

    .edit-order-hero h2 {
        margin: 0 0 9px;
        color: #fff;
        font-size: 24px;
        font-weight: 750;
        letter-spacing: -.4px;
    }

    .edit-order-hero p {
        max-width: 600px;
        margin: 0;
        color: rgba(255,255,255,.88);
        font-size: 13px;
        line-height: 1.8;
    }

    .edit-order-hero-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 75px;
        height: 75px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 22px;
        background: rgba(255,255,255,.17);
        color: #fff;
        font-size: 30px;
        backdrop-filter: blur(5px);
    }

    /* Alerts */
    .edit-order-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 18px;
        border-radius: 12px;
        font-size: 12px;
        line-height: 1.8;
    }

    .edit-order-alert > i {
        margin-top: 2px;
        font-size: 16px;
    }

    .edit-order-alert.success {
        border: 1px solid #d5e8d4;
        background: #edf6ed;
        color: #426b47;
    }

    .edit-order-alert.error {
        border: 1px solid #f0d3d1;
        background: #fff3f2;
        color: #985052;
    }

    .edit-order-alert strong {
        display: block;
        margin-bottom: 4px;
    }

    .edit-order-alert ul {
        margin: 5px 0 0;
        padding-left: 18px;
    }

    /* Card */
    .edit-order-card {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 19px;
        background: var(--cream);
        box-shadow: 0 5px 22px rgba(100, 65, 65, .045);
    }

    .edit-order-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 23px 28px;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(135deg, #fffaf7, #fff5f2);
    }

    .edit-order-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 18px;
    }

    .edit-order-card-header h3 {
        margin: 0 0 5px;
        color: var(--text);
        font-size: 15px;
        font-weight: 750;
    }

    .edit-order-card-header p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .edit-order-card-body {
        padding: 28px;
    }

    /* Section heading */
    .edit-order-section-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        padding-bottom: 16px;
        margin-bottom: 22px;
        border-bottom: 1px solid var(--border);
    }

    .edit-order-section-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border-radius: 9px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 11px;
        font-weight: 800;
    }

    .edit-order-section-heading h4 {
        margin: 0 0 4px;
        color: var(--text);
        font-size: 14px;
        font-weight: 750;
    }

    .edit-order-section-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
    }

    /* Information grid */
    .edit-order-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 24px;
    }

    .edit-order-field {
        min-width: 0;
    }

    .edit-order-field label {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 9px;
        color: #765e60;
        font-size: 12px;
        font-weight: 700;
    }

    .edit-order-field label i {
        color: #b18e90;
        font-size: 12px;
    }

    .edit-order-value {
        display: flex;
        align-items: center;
        width: 100%;
        min-height: 46px;
        padding: 12px 14px;
        border: 1px solid #eee3de;
        border-radius: 11px;
        background: #faf5f1;
        color: #705b55;
        font-size: 13px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .edit-order-value.status {
        display: inline-flex;
        width: fit-content;
        min-height: 34px;
        padding: 8px 13px;
        border: 1px solid #ead9df;
        border-radius: 30px;
        background: #f7edf0;
        color: #936070;
        font-size: 11px;
        font-weight: 750;
    }

    .edit-order-value.status::before {
        content: "";
        width: 7px;
        height: 7px;
        flex-shrink: 0;
        margin-right: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    /* Price section */
    .edit-order-price-section {
        padding: 23px;
        margin-top: 30px;
        border: 1px solid #ead5d6;
        border-radius: 16px;
        background: linear-gradient(135deg, #fff7f4, #fff1ef);
    }

    .edit-order-price-heading {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
    }

    .edit-order-price-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 41px;
        height: 41px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #f2e1e0;
        color: var(--pink-dark);
        font-size: 17px;
    }

    .edit-order-price-heading h4 {
        margin: 0 0 5px;
        color: #79575a;
        font-size: 14px;
        font-weight: 800;
    }

    .edit-order-price-heading p {
        margin: 0;
        color: #927f7b;
        font-size: 11px;
        line-height: 1.6;
    }

    .edit-order-price-box label {
        display: block;
        margin-bottom: 9px;
        color: #79575a;
        font-size: 12px;
        font-weight: 750;
    }

    .edit-order-price-input {
        display: flex;
        align-items: stretch;
        overflow: hidden;
        min-height: 54px;
        border: 1px solid #ddc3bf;
        border-radius: 12px;
        background: #fff;
        transition: border-color .2s, box-shadow .2s;
    }

    .edit-order-price-input:focus-within {
        border-color: var(--pink);
        box-shadow: 0 0 0 4px rgba(184,137,141,.13);
    }

    .edit-order-price-prefix {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 58px;
        padding: 12px 15px;
        border-right: 1px solid #eee3de;
        background: #f8efea;
        color: var(--pink-dark);
        font-size: 14px;
        font-weight: 800;
    }

    .edit-order-price-input input {
        width: 100%;
        min-width: 0;
        padding: 13px 16px;
        border: 0;
        outline: none;
        background: transparent;
        color: var(--text);
        font-family: inherit;
        font-size: 17px;
        font-weight: 750;
    }

    .edit-order-price-input input::placeholder {
        color: #b7a5a3;
        font-size: 13px;
        font-weight: 400;
    }

    .edit-order-help {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin: 10px 0 0;
        color: #927f7b;
        font-size: 11px;
        line-height: 1.7;
    }

    .edit-order-help i {
        margin-top: 2px;
        color: var(--pink-dark);
    }

    /* Admin note */
    .edit-order-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 16px;
        margin-top: 17px;
        border: 1px solid #eee2df;
        border-radius: 12px;
        background: #fffaf7;
    }

    .edit-order-note i {
        margin-top: 2px;
        color: var(--pink-dark);
        font-size: 15px;
    }

    .edit-order-note p {
        margin: 0;
        color: #927e80;
        font-size: 11px;
        line-height: 1.7;
    }

    .edit-order-note strong {
        color: #76575b;
    }

    /* Actions */
    .edit-order-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 27px;
        padding-top: 22px;
        border-top: 1px solid var(--border);
    }

    .edit-order-required {
        color: var(--muted);
        font-size: 11px;
    }

    .edit-order-required span {
        color: #c45e68;
    }

    .edit-order-action-buttons {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .edit-order-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 11px 19px;
        border: 0;
        border-radius: 10px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 750;
        text-decoration: none;
        cursor: pointer;
        transition: all .22s ease;
    }

    .edit-order-btn.back {
        border: 1px solid #eadbd7;
        background: #f7eeeb;
        color: #765b5e;
    }

    .edit-order-btn.back:hover {
        transform: translateY(-2px);
        border-color: #d9c1bd;
        background: #eee0dc;
        color: var(--pink-deep);
    }

    .edit-order-btn.save {
        background: linear-gradient(135deg, #a9747b, #96696e);
        color: #fff;
        box-shadow: 0 4px 10px rgba(150, 105, 110, .16);
    }

    .edit-order-btn.save:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, #96696e, #80565b);
        box-shadow: 0 7px 15px rgba(128, 86, 91, .22);
    }

    .edit-order-btn:active {
        transform: scale(.98);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .edit-order-hero {
            padding: 25px;
        }

        .edit-order-card-header,
        .edit-order-card-body {
            padding: 22px;
        }

        .edit-order-price-section {
            padding: 19px;
        }
    }

    @media (max-width: 600px) {
        .edit-order-hero {
            padding: 22px;
            border-radius: 16px;
        }

        .edit-order-hero h2 {
            font-size: 20px;
        }

        .edit-order-hero p {
            font-size: 12px;
        }

        .edit-order-hero-icon {
            width: 49px;
            height: 49px;
            border-radius: 14px;
            font-size: 21px;
        }

        .edit-order-card-header,
        .edit-order-card-body {
            padding: 19px;
        }

        .edit-order-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .edit-order-price-section {
            padding: 17px;
            margin-top: 25px;
        }

        .edit-order-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .edit-order-required {
            text-align: left;
        }

        .edit-order-action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .edit-order-btn {
            width: 100%;
            padding: 11px 12px;
        }
    }

    @media (max-width: 380px) {
        .edit-order-hero-icon {
            display: none;
        }

        .edit-order-action-buttons {
            grid-template-columns: 1fr;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .edit-order-page *,
        .edit-order-page *::before,
        .edit-order-page *::after {
            transition: none !important;
        }
    }
</style>
@endsection

@section('content')
<div class="edit-order-page">

    {{-- Hero --}}
    <section class="edit-order-hero">
        <div class="edit-order-hero-content">
            <div class="edit-order-hero-label">
                <i class="fas fa-money-bill-wave"></i>
                Pengelolaan Harga
            </div>

            <h2>Edit Harga Pesanan</h2>

            <p>
                Perbarui total harga untuk pesanan
                <strong>#{{ $pesanan->id_pesanan }}</strong>.
                Admin hanya dapat mengubah total harga, sedangkan status
                pengerjaan dikelola oleh karyawan.
            </p>
        </div>

        <div class="edit-order-hero-icon" aria-hidden="true">
            <i class="fas fa-money-bill-wave"></i>
        </div>
    </section>

    {{-- Success Alert --}}
    @if (session('success'))
        <div class="edit-order-alert success" role="status">
            <i class="fas fa-circle-check"></i>
            <div>
                <strong>Berhasil!</strong>
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- Error Alert --}}
    @if ($errors->any())
        <div class="edit-order-alert error" role="alert">
            <i class="fas fa-triangle-exclamation"></i>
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

    {{-- Main Card --}}
    <section class="edit-order-card">

        <div class="edit-order-card-header">
            <div class="edit-order-card-icon">
                <i class="fas fa-receipt"></i>
            </div>

            <div>
                <h3>Informasi Pesanan</h3>
                <p>
                    Detail pesanan pelanggan sebagai referensi sebelum memperbarui harga.
                </p>
            </div>
        </div>

        <div class="edit-order-card-body">

            {{-- Informasi Pesanan --}}
            <div class="edit-order-section-heading">
                <div class="edit-order-section-number">01</div>
                <div>
                    <h4>Detail Pesanan</h4>
                    <p>Informasi pesanan yang sedang dikelola.</p>
                </div>
            </div>

            <div class="edit-order-grid">

                <div class="edit-order-field">
                    <label>
                        <i class="fas fa-hashtag"></i>
                        ID Pesanan
                    </label>
                    <div class="edit-order-value">
                        #{{ $pesanan->id_pesanan }}
                    </div>
                </div>

                <div class="edit-order-field">
                    <label>
                        <i class="fas fa-user"></i>
                        Pelanggan
                    </label>
                    <div class="edit-order-value">
                        {{ $pesanan->user->nama
                            ?? $pesanan->user->name
                            ?? 'Pelanggan' }}
                    </div>
                </div>

                <div class="edit-order-field">
                    <label>
                        <i class="fas fa-shirt"></i>
                        Jenis Pakaian
                    </label>
                    <div class="edit-order-value">
                        {{ $pesanan->jenis_pakaian ?? '-' }}
                    </div>
                </div>

                <div class="edit-order-field">
                    <label>
                        <i class="fas fa-boxes-stacked"></i>
                        Jumlah Pesanan
                    </label>
                    <div class="edit-order-value">
                        {{ $pesanan->jumlah ?? 0 }} pcs
                    </div>
                </div>

                <div class="edit-order-field">
                    <label>
                        <i class="fas fa-calendar-plus"></i>
                        Tanggal Pesan
                    </label>
                    <div class="edit-order-value">
                        {{ $pesanan->tanggal_pesan
                            ? \Carbon\Carbon::parse($pesanan->tanggal_pesan)->format('d-m-Y H:i')
                            : '-' }}
                    </div>
                </div>

                <div class="edit-order-field">
                    <label>
                        <i class="fas fa-calendar-check"></i>
                        Tanggal Harapan Selesai
                    </label>
                    <div class="edit-order-value">
                        {{ $pesanan->tanggal_harapan
                            ? \Carbon\Carbon::parse($pesanan->tanggal_harapan)->format('d-m-Y')
                            : '-' }}
                    </div>
                </div>

                <div class="edit-order-field">
                    <label>
                        <i class="fas fa-calendar-day"></i>
                        Estimasi Selesai
                    </label>
                    <div class="edit-order-value">
                        {{ $pesanan->estimasi_selesai
                            ? \Carbon\Carbon::parse($pesanan->estimasi_selesai)->format('d-m-Y')
                            : 'Belum ditentukan oleh karyawan' }}
                    </div>
                </div>

                <div class="edit-order-field">
                    <label>
                        <i class="fas fa-tasks"></i>
                        Status Pengerjaan
                    </label>
                    <div>
                        <span class="edit-order-value status">
                            {{ $pesanan->status_pengerjaan ?? 'Menunggu Produksi' }}
                        </span>
                    </div>
                </div>

            </div>

            {{-- Form Edit Harga --}}
            <form
                action="{{ route('admin.pesanan.update', $pesanan->id_pesanan) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="edit-order-price-section">

                    <div class="edit-order-price-heading">
                        <div class="edit-order-price-icon">
                            <i class="fas fa-wallet"></i>
                        </div>

                        <div>
                            <h4>Perbarui Total Harga</h4>
                            <p>
                                Masukkan nominal biaya keseluruhan pesanan pelanggan.
                            </p>
                        </div>
                    </div>

                    <div class="edit-order-price-box">
                        <label for="total_harga">
                            Total Harga Pesanan <span style="color:#c45e68;">*</span>
                        </label>

                        <div class="edit-order-price-input">
                            <span class="edit-order-price-prefix">Rp</span>

                            <input
                                type="number"
                                name="total_harga"
                                id="total_harga"
                                value="{{ old('total_harga', $pesanan->total_harga) }}"
                                min="0"
                                step="1"
                                placeholder="Masukkan total harga"
                                required
                                autofocus
                            >
                        </div>

                        <p class="edit-order-help">
                            <i class="fas fa-info-circle"></i>
                            Masukkan total biaya pesanan dalam rupiah tanpa tanda titik atau koma.
                        </p>
                    </div>

                    <div class="edit-order-note">
                        <i class="fas fa-lock"></i>
                        <p>
                            <strong>Batasan pengelolaan:</strong>
                            Halaman ini hanya digunakan untuk memperbarui total harga.
                            Informasi lain dan status pengerjaan tidak diubah melalui formulir ini.
                        </p>
                    </div>

                </div>

                {{-- Actions --}}
                <div class="edit-order-actions">

                    <div class="edit-order-required">
                        <span>*</span> Wajib diisi
                    </div>

                    <div class="edit-order-action-buttons">
                        <a
                            href="{{ route('admin.pesanan.index') }}"
                            class="edit-order-btn back"
                        >
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>

                        <button type="submit" class="edit-order-btn save">
                            <i class="fas fa-floppy-disk"></i>
                            Simpan Harga
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </section>

</div>
@endsection
