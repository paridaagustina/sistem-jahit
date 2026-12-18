
@extends('layouts.user')

@section('title', 'Katalog Model')

@section('content')

<style>
    .catalog-wrapper {
        --catalog-primary: #b8898d;
        --catalog-dark: #96696e;
        --catalog-deep: #80575d;
        --catalog-soft: #f5e5e3;
        --catalog-cream: #fffaf5;
        --catalog-text: #493936;
        --catalog-muted: #927f7b;
        --catalog-border: #eadbd2;

        max-width: 1350px;
        margin: 0 auto;
        padding: 30px 20px 60px;
        color: var(--catalog-text);
        font-family: inherit;
    }

    .catalog-header {
        text-align: center;
        margin-bottom: 35px;
    }

    .catalog-header h1 {
        font-size: 32px;
        font-weight: 900;
        margin-bottom: 10px;
        color: var(--catalog-text);
        letter-spacing: -.7px;
    }

    .catalog-header p {
        color: var(--catalog-muted);
        font-size: 13px;
        line-height: 1.8;
    }

    .catalog-total {
        display: inline-block;
        margin-top: 12px;
        padding: 9px 19px;
        border: 1px solid #ead5d2;
        border-radius: 30px;
        background: var(--catalog-soft);
        color: var(--catalog-dark);
        font-size: 12px;
        font-weight: 800;
    }

    /* FILTER */

    .catalog-filter {
        background: #fff;
        padding: 24px;
        border: 1px solid var(--catalog-border);
        border-radius: 17px;
        box-shadow: 0 7px 25px rgba(73, 57, 54, .055);
        margin-bottom: 32px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1.3fr auto;
        gap: 15px;
        align-items: end;
    }

    .filter-group label {
        display: block;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 9px;
        color: var(--catalog-text);
    }

    .filter-group select,
    .filter-group input {
        width: 100%;
        height: 46px;
        border: 1px solid var(--catalog-border);
        border-radius: 10px;
        padding: 0 13px;
        outline: none;
        background: #fff;
        color: var(--catalog-text);
        font-family: inherit;
        font-size: 12px;
        transition: all .25s ease;
    }

    .filter-group select:focus,
    .filter-group input:focus {
        border-color: var(--catalog-primary);
        box-shadow: 0 0 0 3px rgba(184, 137, 141, .13);
    }

    .filter-group input::placeholder {
        color: #b5a4a0;
    }

    .filter-actions {
        display: flex;
        gap: 8px;
    }

    /* TOMBOL CARI */

    .btn-filter {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 46px;
        padding: 0 23px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, #96696e, #b8898d);
        color: #fff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 6px 15px rgba(150, 105, 110, .19);
        transition: all .25s ease;
    }

    .btn-filter:hover {
        background: linear-gradient(135deg, #80575d, #a9747b);
        box-shadow: 0 9px 20px rgba(150, 105, 110, .27);
        transform: translateY(-2px);
    }

    .btn-filter:active {
        transform: scale(.97);
    }

    /* TOMBOL RESET */

    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 46px;
        padding: 0 16px;
        border: 1px solid #e5d2cc;
        border-radius: 10px;
        text-decoration: none;
        background: #fffaf8;
        color: var(--catalog-dark);
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        transition: all .25s ease;
    }

    .btn-reset:hover {
        border-color: var(--catalog-primary);
        background: var(--catalog-soft);
        color: var(--catalog-deep);
        transform: translateY(-2px);
    }

    /* HASIL KATALOG */

    .catalog-result {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 21px;
    }

    .catalog-result h3 {
        font-size: 19px;
        font-weight: 900;
        margin: 0;
        color: var(--catalog-text);
    }

    .catalog-result span {
        font-size: 12px;
        color: var(--catalog-muted);
    }

    /* GRID KATALOG */

    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    .catalog-card {
        background: #fff;
        border-radius: 17px;
        overflow: hidden;
        border: 1px solid var(--catalog-border);
        box-shadow: 0 5px 20px rgba(73, 57, 54, .045);
        transition: transform .3s ease, box-shadow .3s ease;
        animation: catalogFadeUp .6s ease both;
    }

    .catalog-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 14px 30px rgba(73, 57, 54, .11);
    }

    .catalog-image {
        height: 270px;
        position: relative;
        overflow: hidden;
        background: var(--catalog-soft);
    }

    .catalog-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .catalog-card:hover .catalog-image img {
        transform: scale(1.07);
    }

    .catalog-category {
        position: absolute;
        top: 13px;
        left: 13px;
        padding: 7px 13px;
        background: rgba(255, 250, 245, .96);
        color: var(--catalog-dark);
        border: 1px solid rgba(234, 219, 210, .8);
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        box-shadow: 0 3px 10px rgba(73, 57, 54, .06);
    }

    .catalog-info {
        padding: 18px;
    }

    .catalog-info .jenis {
        font-size: 10px;
        color: var(--catalog-dark);
        font-weight: 800;
        letter-spacing: .8px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .catalog-info h4 {
        font-size: 15px;
        font-weight: 900;
        margin: 0 0 9px;
        color: var(--catalog-text);
    }

    .catalog-info p {
        color: var(--catalog-muted);
        font-size: 11px;
        line-height: 1.8;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 59px;
    }

    /* KATALOG KOSONG */

    .catalog-empty {
        text-align: center;
        padding: 65px 20px;
        background: #fff;
        border-radius: 17px;
        border: 1px dashed #d9b9b6;
    }

    .catalog-empty h4 {
        font-size: 19px;
        font-weight: 900;
        margin-bottom: 9px;
        color: var(--catalog-text);
    }

    .catalog-empty p {
        color: var(--catalog-muted);
        font-size: 12px;
        margin-bottom: 20px;
    }

    /* PAGINATION */

    .catalog-wrapper .pagination {
        margin-top: 30px;
        justify-content: center;
        gap: 5px;
    }

    .catalog-wrapper .pagination .page-link {
        border-radius: 8px;
        border-color: var(--catalog-border);
        color: var(--catalog-dark);
        font-size: 12px;
    }

    .catalog-wrapper .pagination .page-item.active .page-link {
        border-color: var(--catalog-dark);
        background: var(--catalog-dark);
        color: #fff;
    }

    .catalog-wrapper .pagination .page-link:hover {
        background: var(--catalog-soft);
        color: var(--catalog-deep);
    }

    /* ANIMASI */

    @keyframes catalogFadeUp {
        from {
            opacity: 0;
            transform: translateY(16px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* RESPONSIVE */

    @media(max-width: 1000px) {
        .catalog-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .filter-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 650px) {
        .catalog-wrapper {
            padding: 22px 12px 40px;
        }

        .catalog-header h1 {
            font-size: 25px;
        }

        .catalog-header p {
            font-size: 12px;
        }

        .catalog-filter {
            padding: 17px;
        }

        .catalog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .catalog-image {
            height: 190px;
        }

        .catalog-info {
            padding: 12px;
        }

        .catalog-info h4 {
            font-size: 13px;
        }

        .catalog-info p {
            font-size: 10px;
        }

        .filter-grid {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .filter-actions {
            width: 100%;
        }

        .filter-actions button,
        .filter-actions a {
            flex: 1;
        }

        .catalog-result {
            align-items: flex-start;
            flex-direction: column;
            gap: 6px;
        }
    }

    @media(max-width: 380px) {
        .catalog-grid {
            grid-template-columns: 1fr;
        }

        .catalog-image {
            height: 240px;
        }
    }

    @media(prefers-reduced-motion: reduce) {
        .catalog-wrapper *,
        .catalog-wrapper *::before,
        .catalog-wrapper *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>

<div class="catalog-wrapper">

    {{-- HEADER --}}
    <div class="catalog-header">
        <h1>Katalog Model Pakaian</h1>

        <p>
            Temukan inspirasi model pakaian dan pilih desain
            sesuai keinginan Anda.
        </p>

        <div class="catalog-total">
            {{ $totalModel }} Model Tersedia
        </div>
    </div>

    {{-- FILTER --}}
    <div class="catalog-filter">

        <form action="{{ route('user.katalog') }}" method="GET">

            <div class="filter-grid">

                <div class="filter-group">
                    <label>Kategori Model</label>

                    <select name="kategori" id="kategori">
                        <option value="">Semua Kategori</option>

                        @foreach($kategoriList as $key => $nama)
                            @if($kategoriTersedia->contains($key))
                                <option value="{{ $key }}"
                                    {{ request('kategori') == $key ? 'selected' : '' }}>
                                    {{ $nama }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Jenis Model</label>

                    <select name="jenis" id="jenis">
                        <option value="">Semua Jenis</option>

                        @foreach($jenisModel as $jenis)
                            <option value="{{ $jenis }}"
                                {{ request('jenis') == $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Cari Model</label>

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama model..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-filter">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Cari
                    </button>

                    <a href="{{ route('user.katalog') }}"
                       class="btn-reset">
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset
                    </a>
                </div>

            </div>

        </form>

    </div>

    {{-- HASIL KATALOG --}}
    <div class="catalog-result">

        <h3>
            Koleksi Model
        </h3>

        <span>
            Menampilkan {{ $referensiModels->count() }}
            dari {{ $referensiModels->total() }} model
        </span>

    </div>

    @if($referensiModels->count() > 0)

        <div class="catalog-grid">

            @foreach($referensiModels as $model)

                <div class="catalog-card">

                    <div class="catalog-image">

                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($model->foto) }}"
                            alt="{{ $model->nama_model }}"
                            loading="lazy"
                            onerror="this.style.display='none'"
                        >

                        <span class="catalog-category">
                            {{ $kategoriList[$model->kategori] ?? ucfirst($model->kategori) }}
                        </span>

                    </div>

                    <div class="catalog-info">

                        <div class="jenis">
                            {{ $model->jenis_model }}
                        </div>

                        <h4>
                            {{ $model->nama_model }}
                        </h4>

                        <p>
                            {{ $model->deskripsi ?: 'Belum ada deskripsi untuk model ini.' }}
                        </p>

                    </div>

                </div>

            @endforeach

        </div>

        {{-- PAGINATION --}}
        <div>
            {{ $referensiModels->links() }}
        </div>

    @else

        <div class="catalog-empty">

            <h4>Model Belum Tersedia</h4>

            <p>
                Belum ada model yang sesuai dengan kategori
                atau pencarian Anda.
            </p>

            <a href="{{ route('user.katalog') }}"
               class="btn-reset">
                Tampilkan Semua Model
            </a>

        </div>

    @endif

</div>

{{-- FILTER JENIS BERDASARKAN KATEGORI --}}
<script>
    document.getElementById('kategori').addEventListener('change', function () {
        document.getElementById('jenis').value = '';
        this.form.submit();
    });
</script>

@endsection
