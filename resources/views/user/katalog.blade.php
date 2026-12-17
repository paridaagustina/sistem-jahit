
@extends('layouts.user')

@section('title', 'Katalog Model')

@section('content')

<style>
    .catalog-wrapper {
        max-width: 1350px;
        margin: 0 auto;
        padding: 30px 20px 60px;
        color: #352b2b;
    }

    .catalog-header {
        text-align: center;
        margin-bottom: 35px;
    }

    .catalog-header h1 {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 10px;
        color: #422d35;
    }

    .catalog-header p {
        color: #8b777d;
        font-size: 14px;
    }

    .catalog-total {
        display: inline-block;
        margin-top: 12px;
        padding: 8px 18px;
        border-radius: 30px;
        background: #f8e9ef;
        color: #a64d70;
        font-size: 13px;
        font-weight: 700;
    }

    .catalog-filter {
        background: #fff;
        padding: 22px;
        border-radius: 16px;
        box-shadow: 0 5px 25px rgba(0,0,0,.05);
        margin-bottom: 30px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1.3fr auto;
        gap: 15px;
        align-items: end;
    }

    .filter-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .filter-group select,
    .filter-group input {
        width: 100%;
        height: 45px;
        border: 1px solid #eadde2;
        border-radius: 9px;
        padding: 0 12px;
        outline: none;
        background: #fff;
        font-size: 13px;
    }

    .filter-group select:focus,
    .filter-group input:focus {
        border-color: #b85e80;
    }

    .btn-filter {
        height: 45px;
        padding: 0 22px;
        background: #a64d70;
        color: #fff;
        border: none;
        border-radius: 9px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-filter:hover {
        background: #883c5b;
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 45px;
        padding: 0 15px;
        border: 1px solid #eadde2;
        border-radius: 9px;
        text-decoration: none;
        color: #806b73;
        font-size: 13px;
        font-weight: 600;
    }

    .catalog-result {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .catalog-result h3 {
        font-size: 19px;
        font-weight: 800;
        margin: 0;
    }

    .catalog-result span {
        font-size: 13px;
        color: #927d85;
    }

    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    .catalog-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #f0e7ea;
        box-shadow: 0 5px 20px rgba(0,0,0,.045);
        transition: .25s ease;
    }

    .catalog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(0,0,0,.09);
    }

    .catalog-image {
        height: 270px;
        position: relative;
        overflow: hidden;
        background: #f8f0f3;
    }

    .catalog-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: .4s;
    }

    .catalog-card:hover .catalog-image img {
        transform: scale(1.05);
    }

    .catalog-category {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 6px 12px;
        background: rgba(255,255,255,.95);
        color: #a64d70;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
    }

    .catalog-info {
        padding: 17px;
    }

    .catalog-info .jenis {
        font-size: 11px;
        color: #b16b88;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .catalog-info h4 {
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 9px;
        color: #422d35;
    }

    .catalog-info p {
        color: #89777e;
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 60px;
    }

    .catalog-empty {
        text-align: center;
        padding: 65px 20px;
        background: #fff;
        border-radius: 15px;
        border: 1px dashed #e6ccd6;
    }

    .catalog-empty h4 {
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .catalog-empty p {
        color: #927d85;
        font-size: 13px;
    }

    .pagination {
        margin-top: 30px;
        justify-content: center;
    }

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
            padding: 20px 12px 40px;
        }

        .catalog-header h1 {
            font-size: 25px;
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
            font-size: 14px;
        }

        .catalog-info p {
            font-size: 11px;
        }

        .filter-grid {
            grid-template-columns: 1fr;
        }

        .catalog-result {
            align-items: flex-start;
            flex-direction: column;
            gap: 6px;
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

                <div style="display:flex; gap:7px;">
                    <button type="submit" class="btn-filter">
                        Cari
                    </button>

                    <a href="{{ route('user.katalog') }}"
                       class="btn-reset">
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
