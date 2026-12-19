
@extends('layouts.admin')

@section('title', 'Data Revisi - JAITIN')
@section('page-title', 'Data Revisi')
@section('page-description', 'Kelola riwayat revisi dan perubahan pada pesanan jahit pelanggan.')

@section('styles')
<style>
    .revision-page {
        --rose: #b8898d;
        --rose-dark: #96696e;
        --rose-deep: #80575d;
        --rose-soft: #f7ebeb;
        --rose-pale: #fcf5f3;
        --cream: #fffaf5;
        --brown: #493936;
        --muted: #927f7b;
        --border: #eadbd2;

        color: var(--brown);
        padding-bottom: 30px;
    }

    .revision-page * {
        box-sizing: border-box;
    }

    /* HEADER */

    .revision-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 27px 30px;
        margin-bottom: 24px;
        border-radius: 20px;
        background: linear-gradient(120deg, #b8898d, #96696e);
        color: #fff;
        box-shadow: 0 10px 25px rgba(150, 105, 110, .16);
    }

    .revision-hero::after {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        right: 8%;
        top: -125px;
        border: 35px solid rgba(255,255,255,.09);
        border-radius: 50%;
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        color: rgba(255,255,255,.8);
    }

    .hero-content h2 {
        margin: 0;
        font-size: 25px;
        font-weight: 800;
        color: #fff;
    }

    .hero-content p {
        margin: 8px 0 0;
        max-width: 550px;
        font-size: 13px;
        line-height: 1.7;
        color: rgba(255,255,255,.85);
    }

    .hero-icon {
        position: relative;
        z-index: 1;
        width: 66px;
        height: 66px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 20px;
        background: rgba(255,255,255,.14);
        font-size: 29px;
    }

    /* ORDER INFORMATION */

    .section-card {
        background: var(--cream);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 23px;
        margin-bottom: 22px;
        box-shadow: 0 5px 18px rgba(91, 65, 57, .045);
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 19px;
    }

    .section-heading-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #edf3fc;
        color: #537bb2;
        font-size: 18px;
    }

    .section-heading h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: var(--brown);
    }

    .section-heading p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 12px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        padding: 16px;
        border: 1px solid #f0e5de;
        border-radius: 14px;
        background: #fff;
        transition: .2s ease;
    }

    .info-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(91,65,57,.06);
    }

    .info-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 17px;
    }

    .info-icon.customer {
        background: #edf3fc;
        color: #527bb4;
    }

    .info-icon.clothing {
        background: #f3edfa;
        color: #9270b6;
    }

    .info-icon.status {
        background: #eaf5ee;
        color: #4e9368;
    }

    .info-label {
        margin-bottom: 5px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
    }

    .info-value {
        color: var(--brown);
        font-size: 14px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    /* TABLE CARD */

    .table-card {
        overflow: hidden;
        background: var(--cream);
        border: 1px solid var(--border);
        border-radius: 18px;
        box-shadow: 0 5px 18px rgba(91,65,57,.045);
    }

    .table-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 22px 24px;
        border-bottom: 1px solid #f0e5de;
    }

    .table-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .table-title-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 13px;
        background: #f8edf0;
        color: #b16d7b;
        font-size: 18px;
    }

    .table-title h3 {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: var(--brown);
    }

    .table-title p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 12px;
    }

    .table-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 9px;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 10px 15px;
        border: none;
        border-radius: 10px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s ease;
        cursor: pointer;
    }

    .btn-back {
        color: #69534c;
        background: #f1e6df;
    }

    .btn-back:hover {
        color: #493936;
        background: #e7d6ca;
        transform: translateY(-1px);
    }

    .btn-add {
        color: #fff;
        background: linear-gradient(135deg, var(--rose), var(--rose-dark));
        box-shadow: 0 4px 10px rgba(150,105,110,.16);
    }

    .btn-add:hover {
        color: #fff;
        background: var(--rose-deep);
        transform: translateY(-1px);
    }

    /* ALERT */

    .revision-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin: 18px 22px 0;
        padding: 13px 15px;
        border-radius: 11px;
        font-size: 13px;
        line-height: 1.6;
    }

    .revision-alert.success {
        color: #39734d;
        background: #edf7ef;
        border: 1px solid #d2e9d7;
    }

    .revision-alert.error {
        color: #a24e54;
        background: #fff0f0;
        border: 1px solid #efd0d2;
    }

    .revision-alert i {
        margin-top: 2px;
    }

    /* TABLE */

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
        padding: 20px 22px 23px;
    }

    .revision-table {
        width: 100%;
        min-width: 950px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .revision-table thead th {
        padding: 14px 15px;
        background: #f4e8e2;
        color: #725650;
        border-top: 1px solid #eadbd2;
        border-bottom: 1px solid #eadbd2;
        text-align: left;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .45px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .revision-table thead th:first-child {
        border-left: 1px solid #eadbd2;
        border-radius: 10px 0 0 10px;
    }

    .revision-table thead th:last-child {
        border-right: 1px solid #eadbd2;
        border-radius: 0 10px 10px 0;
    }

    .revision-table tbody td {
        padding: 16px 15px;
        color: #66534e;
        border-bottom: 1px solid #f0e7e1;
        font-size: 12px;
        vertical-align: middle;
        line-height: 1.6;
    }

    .revision-table tbody tr {
        transition: background .2s ease;
    }

    .revision-table tbody tr:hover {
        background: #fcf5f1;
    }

    .revision-table tbody tr:last-child td {
        border-bottom: none;
    }

    .number-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 29px;
        height: 29px;
        border-radius: 9px;
        color: #95656c;
        background: #f7e9eb;
        font-size: 11px;
        font-weight: 800;
    }

    .date-cell {
        white-space: nowrap;
        font-weight: 600;
        color: #705b55;
    }

    .revision-description {
        display: block;
        max-width: 260px;
        color: #66534e;
        overflow-wrap: anywhere;
    }

    .price-cell {
        color: #39815b !important;
        font-weight: 800;
        white-space: nowrap;
    }

    .deadline-cell {
        white-space: nowrap;
    }

    .user-cell {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 120px;
        font-weight: 700;
    }

    .user-avatar {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 50%;
        color: #527bb4;
        background: #edf3fc;
        font-size: 12px;
    }

    /* ACTION BUTTONS */

    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-edit,
    .btn-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 10px;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
        white-space: nowrap;
    }

    .btn-edit {
        color: #527bb4;
        background: #edf3fc;
    }

    .btn-edit:hover {
        color: #fff;
        background: #527bb4;
        transform: translateY(-1px);
    }

    .btn-delete {
        color: #b45d62;
        background: #fbeded;
    }

    .btn-delete:hover {
        color: #fff;
        background: #b45d62;
        transform: translateY(-1px);
    }

    /* EMPTY */

    .empty-state {
        padding: 55px 20px !important;
        text-align: center;
    }

    .empty-icon {
        width: 66px;
        height: 66px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 20px;
        background: #f6ece9;
        color: #b8898d;
        font-size: 26px;
    }

    .empty-state h4 {
        margin: 0 0 7px;
        color: var(--brown);
        font-size: 15px;
        font-weight: 800;
    }

    .empty-state p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .table-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .table-actions {
            width: 100%;
        }
    }

    @media (max-width: 600px) {
        .revision-page {
            padding-bottom: 20px;
        }

        .revision-hero {
            padding: 22px 19px;
            border-radius: 15px;
        }

        .hero-content h2 {
            font-size: 21px;
        }

        .hero-content p {
            font-size: 12px;
        }

        .hero-icon {
            width: 49px;
            height: 49px;
            border-radius: 14px;
            font-size: 21px;
        }

        .section-card {
            padding: 17px;
        }

        .info-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .table-card {
            border-radius: 14px;
        }

        .table-card-header {
            padding: 17px;
        }

        .table-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .btn-action {
            width: 100%;
            padding: 10px 8px;
            font-size: 11px;
        }

        .revision-alert {
            margin-left: 14px;
            margin-right: 14px;
        }

        .table-wrapper {
            padding: 15px 14px 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .revision-page *,
        .revision-page *::before,
        .revision-page *::after {
            transition: none !important;
        }
    }
</style>
@endsection

@section('content')
<div class="revision-page">

    {{-- HERO --}}
    <section class="revision-hero">
        <div class="hero-content">
            <div class="hero-eyebrow">
                <i class="fas fa-scissors"></i>
                JAITIN MANAGEMENT
            </div>

            <h2>Riwayat Revisi Pesanan</h2>

            <p>
                Pantau dan kelola seluruh revisi pesanan jahit pelanggan
                secara terstruktur dalam satu halaman.
            </p>
        </div>

        <div class="hero-icon">
            <i class="fas fa-file-pen"></i>
        </div>
    </section>

    {{-- INFORMASI PESANAN --}}
    <section class="section-card">

        <div class="section-heading">
            <div class="section-heading-icon">
                <i class="fas fa-receipt"></i>
            </div>

            <div>
                <h3>Informasi Pesanan</h3>
                <p>Informasi utama pesanan yang sedang dikelola.</p>
            </div>
        </div>

        <div class="info-grid">

            <div class="info-item">
                <div class="info-icon customer">
                    <i class="fas fa-user"></i>
                </div>

                <div>
                    <div class="info-label">Nama Pelanggan</div>
                    <div class="info-value">
                        {{ $pesanan->user->nama ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon clothing">
                    <i class="fas fa-shirt"></i>
                </div>

                <div>
                    <div class="info-label">Jenis Pakaian</div>
                    <div class="info-value">
                        {{ $pesanan->jenis_pakaian ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon status">
                    <i class="fas fa-clipboard-check"></i>
                </div>

                <div>
                    <div class="info-label">Status Pesanan</div>
                    <div class="info-value">
                        {{ $pesanan->status ?? '-' }}
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- RIWAYAT REVISI --}}
    <section class="table-card">

        <div class="table-card-header">

            <div class="table-title">
                <div class="table-title-icon">
                    <i class="fas fa-clock-rotate-left"></i>
                </div>

                <div>
                    <h3>Riwayat Revisi</h3>
                    <p>Daftar revisi yang tercatat untuk pesanan ini.</p>
                </div>
            </div>

            <div class="table-actions">

                <a href="{{ route('admin.pesanan.index') }}"
                   class="btn-action btn-back">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>

                <a href="{{ route('admin.revisi.create', $pesanan->id_pesanan) }}"
                   class="btn-action btn-add">
                    <i class="fas fa-plus"></i>
                    Tambah Revisi
                </a>

            </div>
        </div>

        {{-- ALERT SUCCESS --}}
        @if(session('success'))
            <div class="revision-alert success">
                <i class="fas fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- ALERT ERROR --}}
        @if(session('error'))
            <div class="revision-alert error">
                <i class="fas fa-circle-exclamation"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="table-wrapper">

            <table class="revision-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal Revisi</th>
                        <th>Keterangan</th>
                        <th>Biaya Revisi</th>
                        <th>Batas Waktu</th>
                        <th>Pengguna</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($revisi as $item)

                        <tr>

                            <td>
                                <span class="number-badge">
                                    {{ $loop->iteration }}
                                </span>
                            </td>

                            <td class="date-cell">
                                <i class="far fa-calendar"
                                   style="color:#b8898d; margin-right:5px;"></i>

                                {{ $item->tanggal_revisi
                                    ? \Carbon\Carbon::parse($item->tanggal_revisi)->format('d-m-Y H:i')
                                    : '-'
                                }}
                            </td>

                            <td>
                                <span class="revision-description">
                                    {{ $item->keterangan ?? '-' }}
                                </span>
                            </td>

                            <td class="price-cell">
                                Rp {{ number_format(
                                    $item->biaya_revisi ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </td>

                            <td class="deadline-cell">
                                <i class="far fa-clock"
                                   style="color:#c28a43; margin-right:5px;"></i>

                                {{ $item->batas_waktu_revisi
                                    ? \Carbon\Carbon::parse($item->batas_waktu_revisi)->format('d-m-Y')
                                    : '-'
                                }}
                            </td>

                            <td>
                                <div class="user-cell">
                                    <span class="user-avatar">
                                        <i class="fas fa-user"></i>
                                    </span>

                                    <span>
                                        {{ $item->user->nama ?? '-' }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <div class="action-group">

                                    <a href="{{ route('admin.revisi.edit', $item->id_revisi) }}"
                                       class="btn-edit">
                                        <i class="fas fa-pen"></i>
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.revisi.destroy', $item->id_revisi) }}"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus revisi ini?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            <i class="fas fa-trash-can"></i>
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty-state">

                                <div class="empty-icon">
                                    <i class="fas fa-file-circle-question"></i>
                                </div>

                                <h4>Belum Ada Riwayat Revisi</h4>

                                <p>
                                    Belum ada data revisi yang tercatat untuk pesanan ini.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>
    </section>

</div>
@endsection
