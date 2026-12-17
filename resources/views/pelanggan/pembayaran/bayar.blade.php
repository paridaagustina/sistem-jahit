
@extends('layouts.pelanggan')

@section('title', 'Pembayaran Pesanan - JAITIN')
@section('page-title', 'Pembayaran Pesanan')
@section('page-description', 'Selesaikan pembayaran pesanan jahitan Anda dengan aman.')

@section('styles')
<style>
    .pay-page {
        --pink: #b8898d;
        --pink-dark: #96696e;
        --pink-deep: #80575d;
        --pink-soft: #f5e5e3;
        --cream: #fffaf5;
        --ink: #493936;
        --muted: #927f7b;
        --border: #eadbd2;

        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
        padding-bottom: 30px;
        color: var(--ink);
        animation: payEnter .6s ease both;
    }

    .pay-page *,
    .pay-page *::before,
    .pay-page *::after {
        box-sizing: border-box;
    }

    @keyframes payEnter {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes payFloat {
        0%, 100% {
            transform: translateY(0) rotate(0);
        }
        50% {
            transform: translateY(-8px) rotate(5deg);
        }
    }

    @keyframes payFadeUp {
        from {
            opacity: 0;
            transform: translateY(17px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* HERO BANNER */
    .pay-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 22px;
        min-height: 175px;
        padding: 30px 34px;
        margin-bottom: 27px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 23px;
        background: linear-gradient(
            115deg,
            #a9747b 0%,
            #b8898d 52%,
            #d6a9a4 100%
        );
        box-shadow: 0 12px 30px rgba(113,75,68,.14);
        animation: payFadeUp .6s ease both;
    }

    .pay-hero::before,
    .pay-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .pay-hero::before {
        width: 250px;
        height: 250px;
        right: 5%;
        top: -150px;
        background: rgba(255,255,255,.12);
    }

    .pay-hero::after {
        width: 180px;
        height: 180px;
        right: 24%;
        bottom: -125px;
        background: rgba(255,255,255,.10);
    }

    .pay-hero-content {
        position: relative;
        z-index: 2;
        max-width: 620px;
    }

    .pay-hero-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        margin-bottom: 13px;
        border: 1px solid rgba(255,255,255,.28);
        border-radius: 30px;
        background: rgba(255,255,255,.16);
        color: #fffaf5;
        font-size: .72rem;
        font-weight: 850;
        letter-spacing: .07em;
        backdrop-filter: blur(5px);
    }

    .pay-hero h2 {
        margin: 0;
        color: #fffaf5;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.3;
        text-shadow: 0 2px 8px rgba(80,45,48,.10);
    }

    .pay-hero p {
        max-width: 510px;
        margin: 10px 0 0;
        color: rgba(255,250,245,.91);
        font-size: .87rem;
        line-height: 1.8;
    }

    .pay-hero-art {
        position: relative;
        z-index: 2;
        display: grid;
        place-items: center;
        flex: 0 0 105px;
        width: 105px;
        height: 105px;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 29px;
        background: rgba(255,255,255,.18);
        box-shadow: 0 12px 28px rgba(85,52,54,.12);
        font-size: 3rem;
        backdrop-filter: blur(7px);
        animation: payFloat 4s ease-in-out infinite;
    }

    /* MAIN CARD */
    .pay-card {
        position: relative;
        max-width: 760px;
        margin: 0 auto;
        padding: 30px;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 22px;
        background: var(--cream);
        box-shadow: 0 10px 30px rgba(92,61,54,.06);
        animation: payFadeUp .7s ease both;
    }

    .pay-card-header {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-bottom: 22px;
        margin-bottom: 22px;
        border-bottom: 1px solid #f0e4dd;
    }

    .pay-icon {
        display: grid;
        place-items: center;
        flex: 0 0 58px;
        width: 58px;
        height: 58px;
        border: 1px solid #efd9d8;
        border-radius: 18px;
        background: var(--pink-soft);
        color: var(--pink-dark);
        font-size: 1.7rem;
        transition: transform .3s ease;
    }

    .pay-card:hover .pay-icon {
        transform: rotate(-7deg) scale(1.05);
    }

    .pay-card-header h3 {
        margin: 0 0 6px;
        color: #533e3c;
        font-size: 1.08rem;
        font-weight: 900;
    }

    .pay-card-header p {
        margin: 0;
        color: var(--muted);
        font-size: .8rem;
        line-height: 1.6;
    }

    /* DETAIL SECTION */
    .pay-section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 13px;
    }

    .pay-section-title h4 {
        margin: 0;
        color: #624946;
        font-size: .9rem;
        font-weight: 850;
    }

    .pay-secure-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border: 1px solid #d9e9d9;
        border-radius: 30px;
        background: #eff7ee;
        color: #4d7954;
        font-size: .68rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .pay-details {
        padding: 19px 20px;
        margin-bottom: 23px;
        border: 1px solid #eee0d9;
        border-radius: 15px;
        background: #fff;
    }

    .pay-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 13px 0;
        border-bottom: 1px solid #f2e9e4;
        font-size: .82rem;
    }

    .pay-row:first-child {
        padding-top: 2px;
    }

    .pay-row:last-child {
        padding-bottom: 2px;
        border-bottom: 0;
    }

    .pay-label {
        color: #806e69;
    }

    .pay-value {
        max-width: 60%;
        color: #604943;
        font-weight: 750;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .pay-total-row {
        margin-top: 5px;
        padding-top: 17px;
        border-top: 1px dashed #e7d6cf;
    }

    .pay-total-row .pay-label {
        color: #624946;
        font-weight: 850;
    }

    .pay-total {
        color: var(--pink-dark);
        font-size: 1.35rem;
        font-weight: 900;
    }

    /* PAYMENT INFO */
    .pay-info {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 17px;
        margin-bottom: 23px;
        border: 1px solid #eadbd2;
        border-radius: 13px;
        background: #faf2ed;
        color: #80675e;
        font-size: .77rem;
        line-height: 1.8;
    }

    .pay-info-icon {
        flex: 0 0 auto;
        font-size: 1.1rem;
    }

    /* BUTTONS */
    .pay-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 11px;
    }

    .pay-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 47px;
        padding: 12px 20px;
        border: 0;
        border-radius: 12px;
        font-family: inherit;
        font-size: .82rem;
        font-weight: 850;
        text-decoration: none;
        cursor: pointer;
        transition: transform .25s ease, background .25s ease, box-shadow .25s ease;
    }

    .pay-btn:hover {
        transform: translateY(-3px);
    }

    .pay-btn-primary {
        flex: 1;
        color: #fff;
        background: linear-gradient(135deg, #b8898d, #a9787d);
        box-shadow: 0 6px 15px rgba(184,137,141,.22);
    }

    .pay-btn-primary:hover {
        background: linear-gradient(135deg, #a9787d, #96696e);
        box-shadow: 0 9px 20px rgba(150,105,110,.25);
    }

    .pay-btn-primary:active {
        transform: scale(.98);
    }

    .pay-btn-secondary {
        color: #765d57;
        background: #f3e9e4;
        border: 1px solid #eadbd2;
    }

    .pay-btn-secondary:hover {
        background: #eadbd4;
    }

    .pay-note {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin: 20px 0 0;
        color: #96817a;
        font-size: .74rem;
        line-height: 1.8;
    }

    .pay-note-icon {
        flex: 0 0 auto;
        color: var(--pink-dark);
    }

    /* RESPONSIVE */
    @media (max-width: 760px) {
        .pay-hero {
            min-height: 155px;
            padding: 25px;
        }

        .pay-hero-art {
            flex-basis: 85px;
            width: 85px;
            height: 85px;
            border-radius: 24px;
            font-size: 2.5rem;
        }

        .pay-card {
            padding: 25px;
        }
    }

    @media (max-width: 600px) {
        .pay-hero {
            padding: 22px 18px;
            border-radius: 18px;
        }

        .pay-hero h2 {
            font-size: 1.35rem;
        }

        .pay-hero p {
            font-size: .8rem;
        }

        .pay-hero-art {
            flex-basis: 62px;
            width: 62px;
            height: 62px;
            border-radius: 18px;
            font-size: 1.8rem;
        }

        .pay-card {
            padding: 19px;
            border-radius: 17px;
        }

        .pay-card-header {
            align-items: flex-start;
            gap: 12px;
        }

        .pay-icon {
            flex-basis: 49px;
            width: 49px;
            height: 49px;
            border-radius: 15px;
            font-size: 1.45rem;
        }

        .pay-section-title {
            align-items: flex-start;
            flex-direction: column;
        }

        .pay-row {
            align-items: flex-start;
            gap: 10px;
            font-size: .77rem;
        }

        .pay-value {
            max-width: 58%;
        }

        .pay-total {
            font-size: 1.15rem;
        }

        .pay-actions {
            flex-direction: column;
        }

        .pay-btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .pay-page *,
        .pay-page *::before,
        .pay-page *::after {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endsection

@section('content')
<div class="pay-page">

    {{-- HERO BANNER --}}
    <div class="pay-hero">
        <div class="pay-hero-content">
            <div class="pay-hero-label">
                <span>✦</span> JAITIN SECURE PAYMENT
            </div>

            <h2>Pembayaran Pesanan 💳</h2>

            <p>
                Satu langkah lagi untuk menyelesaikan pesanan jahitanmu.
                Periksa kembali detail pembayaran sebelum melanjutkan transaksi.
            </p>
        </div>

        <div class="pay-hero-art" aria-hidden="true">
            💳
        </div>
    </div>

    {{-- PAYMENT CARD --}}
    <div class="pay-card">

        <div class="pay-card-header">
            <div class="pay-icon" aria-hidden="true">🧾</div>
            <div>
                <h3>Konfirmasi Pembayaran</h3>
                <p>Pastikan informasi pesanan dan jumlah pembayaran sudah benar.</p>
            </div>
        </div>

        <div class="pay-section-title">
            <h4>Rincian Transaksi</h4>

            <span class="pay-secure-badge">
                <span>✓</span> Pembayaran Aman
            </span>
        </div>

        <div class="pay-details">

            <div class="pay-row">
                <span class="pay-label">Nomor pesanan</span>
                <span class="pay-value">#{{ $pesanan->id_pesanan }}</span>
            </div>

            <div class="pay-row">
                <span class="pay-label">Jenis pakaian</span>
                <span class="pay-value">{{ $pesanan->jenis_pakaian ?? '-' }}</span>
            </div>

            <div class="pay-row">
                <span class="pay-label">Jenis pembayaran</span>
                <span class="pay-value">
                    {{ $jumlahBayar < (float) ($pesanan->total_harga ?? 0) ? 'Uang muka (DP)' : 'Pelunasan' }}
                </span>
            </div>

            <div class="pay-row">
                <span class="pay-label">ID transaksi</span>
                <span class="pay-value">{{ $orderId }}</span>
            </div>

            <div class="pay-row pay-total-row">
                <span class="pay-label">Total yang dibayar</span>
                <span class="pay-value pay-total">
                    Rp {{ number_format($jumlahBayar, 0, ',', '.') }}
                </span>
            </div>

        </div>

        <div class="pay-info">
            <span class="pay-info-icon" aria-hidden="true">💡</span>
            <div>
                <strong>Informasi pembayaran</strong><br>
                Setelah menekan tombol Bayar Sekarang, kamu akan diarahkan
                ke halaman pembayaran Midtrans untuk memilih metode pembayaran
                yang tersedia.
            </div>
        </div>

        <div class="pay-actions">

            <button
                type="button"
                id="btn-bayar"
                class="pay-btn pay-btn-primary"
            >
                Bayar Sekarang <span>→</span>
            </button>

            <a
                href="{{ route('pelanggan.pesanan.index') }}"
                class="pay-btn pay-btn-secondary"
            >
                ← Kembali ke Pesanan
            </a>

        </div>

        <p class="pay-note">
            <span class="pay-note-icon" aria-hidden="true">🔒</span>
            <span>
                Pembayaran diproses melalui Midtrans. Status transaksi akan
                diperbarui setelah sistem menerima konfirmasi pembayaran
                dari penyedia layanan.
            </span>
        </p>

    </div>
</div>
@endsection

@section('scripts')
@if($isProduction)
    <script src="https://app.midtrans.com/snap/snap.js"
        data-client-key="{{ $clientKey }}"></script>
@else
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ $clientKey }}"></script>
@endif

<script>
    document.getElementById('btn-bayar').addEventListener('click', function () {
        if (typeof window.snap === 'undefined') {
            alert('Layanan pembayaran belum tersedia. Silakan coba kembali.');
            return;
        }

        window.snap.pay(@json($snapToken), {
            onSuccess: function () {
                window.location.href = @json(route('pelanggan.pembayaran.index'));
            },
            onPending: function () {
                window.location.href = @json(route('pelanggan.pembayaran.index'));
            },
            onError: function () {
                alert('Pembayaran gagal diproses. Silakan coba kembali.');
            },
            onClose: function () {
                // Popup ditutup tanpa menyelesaikan pembayaran.
                // Pelanggan tetap berada di halaman pembayaran.
            }
        });
    });
</script>
@endsection
