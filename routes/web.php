
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\KaryawanDashboardController;
use App\Http\Controllers\PelangganDashboardController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PelangganPesananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\AdminPembayaranController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RevisiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UkuranController;
use App\Http\Controllers\PelangganUkuranController;
use App\Http\Controllers\KaryawanRevisiController;
use App\Http\Controllers\KaryawanStatusPengerjaanController;
use App\Http\Controllers\AdminUkuranController;
use App\Http\Controllers\AdminReferensiModelController;
use App\Http\Controllers\AdminStatusPengerjaanController;
use App\Http\Controllers\PelangganPengambilanController;

/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::get('/login', [
    AuthController::class,
    'showLogin',
])->name('login');

Route::post('/login', [
    AuthController::class,
    'login',
])->name('login.process');

Route::get('/register', [
    AuthController::class,
    'showRegister',
])->name('register');

Route::post('/register', [
    AuthController::class,
    'register',
])->name('register.process');

/*
|--------------------------------------------------------------------------
| GOOGLE SSO
|--------------------------------------------------------------------------
*/

Route::get('/auth/google', [
    AuthController::class,
    'redirectToGoogle',
])->name('google.redirect');

Route::get('/auth/google/callback', [
    AuthController::class,
    'handleGoogleCallback',
])->name('google.callback');

Route::post('/logout', [
    AuthController::class,
    'logout',
])->name('logout');

/*
|--------------------------------------------------------------------------
| MIDTRANS WEBHOOK
|--------------------------------------------------------------------------
*/

Route::post('/midtrans/webhook', [
    MidtransWebhookController::class,
    'handle',
])->name('midtrans.webhook');

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::view('/', 'user.beranda')
    ->name('user.beranda');

Route::view('/katalog-model', 'user.katalog')
    ->name('user.katalog');

Route::view('/layanan-jahit', 'user.layanan')
    ->name('user.layanan');

Route::view('/cara-pemesanan', 'user.carapemesanan')
    ->name('user.carapemesanan');

Route::view('/tentang-kami', 'user.tentang_kami')
    ->name('user.tentang_kami');

Route::view('/kontak', 'user.kontak')
    ->name('user.kontak');

/*
|--------------------------------------------------------------------------
| DASHBOARD DAN FITUR PENGGUNA LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | TES KIRIM ULANG WHATSAPP
    |--------------------------------------------------------------------------
    */

    Route::get('/test-whatsapp/{orderId}', [
        MidtransWebhookController::class,
        'kirimUlangWhatsApp',
    ])->name('test.whatsapp');

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/dashboard', [
        AdminDashboardController::class,
        'index',
    ])->name('admin.dashboard');

    Route::get('/dashboard', [
        PelangganDashboardController::class,
        'index',
    ])->name('dashboard');

    Route::get('/karyawan/dashboard', [
        KaryawanDashboardController::class,
        'index',
    ])->name('karyawan.dashboard');

    /*
    |--------------------------------------------------------------------------
    | PESANAN ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/pesanan', [
        PesananController::class,
        'index',
    ])->name('admin.pesanan.index');

    Route::get('/admin/pesanan/create', [
        PesananController::class,
        'create',
    ])->name('admin.pesanan.create');

    Route::post('/admin/pesanan', [
        PesananController::class,
        'store',
    ])->name('admin.pesanan.store');

    Route::get('/admin/pesanan/{id}/edit', [
        PesananController::class,
        'edit',
    ])->name('admin.pesanan.edit');

    Route::put('/admin/pesanan/{id}', [
        PesananController::class,
        'update',
    ])->name('admin.pesanan.update');

    Route::delete('/admin/pesanan/{id}', [
        PesananController::class,
        'destroy',
    ])->name('admin.pesanan.destroy');

    /*
    |--------------------------------------------------------------------------
    | REFERENSI MODEL PELANGGAN
    |--------------------------------------------------------------------------
    */

    Route::get('/referensi-model-pelanggan', [
        PesananController::class,
        'indexReferensiPelanggan',
    ])->name('pelanggan.referensi-model.index');

    Route::get('/referensi-model-pelanggan/{kategori}', [
        PesananController::class,
        'kategoriReferensiPelanggan',
    ])->whereIn('kategori', [
        'kebaya',
        'dress',
        'perbaikan',
    ])->name('pelanggan.referensi-model.kategori');

    Route::get('/referensi-model-pelanggan/{kategori}/{jenis}', [
        PesananController::class,
        'galeriReferensiPelanggan',
    ])->whereIn('kategori', [
        'kebaya',
        'dress',
        'perbaikan',
    ])->name('pelanggan.referensi-model.galeri');

    /*
    |--------------------------------------------------------------------------
    | PESAN JASA JAHIT PELANGGAN
    |--------------------------------------------------------------------------
    */

    Route::get('/pesan-jasa-jahit', [
        PesananController::class,
        'createPelanggan',
    ])->name('pelanggan.pesanan.create');

    Route::post('/pesan-jasa-jahit', [
        PesananController::class,
        'storePelanggan',
    ])->name('pelanggan.pesanan.store');

    /*
    |--------------------------------------------------------------------------
    | PESANAN SAYA
    |--------------------------------------------------------------------------
    */

    Route::get('/pesanan-saya', [
        PelangganPesananController::class,
        'index',
    ])->name('pelanggan.pesanan.index');

    /*
    |--------------------------------------------------------------------------
    | FITUR PELANGGAN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:pelanggan')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | PEMBAYARAN PELANGGAN
        |--------------------------------------------------------------------------
        */

        Route::get('/pembayaran-saya', [
            PembayaranController::class,
            'indexPelanggan',
        ])->name('pelanggan.pembayaran.index');

        Route::get('/pesanan-saya/{id}/bayar', [
            PaymentController::class,
            'pay',
        ])->name('pelanggan.pembayaran.pay');

        /*
        |--------------------------------------------------------------------------
        | PENGAMBILAN PESANAN PELANGGAN
        |--------------------------------------------------------------------------
        */

        Route::get('/pengambilan', [
            PelangganPengambilanController::class,
            'index',
        ])->name('pelanggan.pengambilan.index');

        /*
        |--------------------------------------------------------------------------
        | UKURAN PELANGGAN
        |--------------------------------------------------------------------------
        */

        // Halaman daftar ukuran
        Route::get('/ukuran-saya', [
            PelangganUkuranController::class,
            'index',
        ])->name('pelanggan.ukuran.index');

        // Halaman form tambah ukuran
        Route::get('/ukuran-saya/create', [
            PelangganUkuranController::class,
            'create',
        ])->name('pelanggan.ukuran.create');

        // Proses simpan ukuran baru
        Route::post('/ukuran-saya', [
            PelangganUkuranController::class,
            'store',
        ])->name('pelanggan.ukuran.store');

        // Halaman form edit ukuran
        Route::get('/ukuran-saya/{id}/edit', [
            PelangganUkuranController::class,
            'edit',
        ])->whereNumber('id')->name('pelanggan.ukuran.edit');

        // Proses perbarui ukuran
        Route::put('/ukuran-saya/{id}', [
            PelangganUkuranController::class,
            'update',
        ])->whereNumber('id')->name('pelanggan.ukuran.update');

        // Proses hapus ukuran
        Route::delete('/ukuran-saya/{id}', [
            PelangganUkuranController::class,
            'destroy',
        ])->whereNumber('id')->name('pelanggan.ukuran.destroy');

        /*
        |--------------------------------------------------------------------------
        | REVISI PELANGGAN
        |--------------------------------------------------------------------------
        */

        Route::get('/revisi-saya', [
            RevisiController::class,
            'riwayatPelanggan',
        ])->name('pelanggan.revisi.index');
    });

    /*
    |--------------------------------------------------------------------------
    | DATA PELANGGAN ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/pelanggan', [
        PelangganController::class,
        'index',
    ])->name('admin.pelanggan.index');

    Route::get('/admin/pelanggan/create', [
        PelangganController::class,
        'create',
    ])->name('admin.pelanggan.create');

    Route::post('/admin/pelanggan', [
        PelangganController::class,
        'store',
    ])->name('admin.pelanggan.store');

    Route::get('/admin/pelanggan/{id}/edit', [
        PelangganController::class,
        'edit',
    ])->name('admin.pelanggan.edit');

    Route::put('/admin/pelanggan/{id}', [
        PelangganController::class,
        'update',
    ])->name('admin.pelanggan.update');

    Route::delete('/admin/pelanggan/{id}', [
        PelangganController::class,
        'destroy',
    ])->name('admin.pelanggan.destroy');

    /*
    |--------------------------------------------------------------------------
    | REVISI PESANAN ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/pesanan/{id}/revisi', [
        RevisiController::class,
        'index',
    ])->name('admin.revisi.index');

    Route::get('/admin/pesanan/{id}/revisi/create', [
        RevisiController::class,
        'create',
    ])->name('admin.revisi.create');

    Route::post('/admin/pesanan/{id}/revisi', [
        RevisiController::class,
        'store',
    ])->name('admin.revisi.store');

    Route::get('/admin/revisi/{id}/edit', [
        RevisiController::class,
        'edit',
    ])->name('admin.revisi.edit');

    Route::put('/admin/revisi/{id}', [
        RevisiController::class,
        'update',
    ])->name('admin.revisi.update');

    Route::delete('/admin/revisi/{id}', [
        RevisiController::class,
        'destroy',
    ])->name('admin.revisi.destroy');

    /*
    |--------------------------------------------------------------------------
    | LAPORAN ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/laporan', [
        LaporanController::class,
        'index',
    ])->name('admin.laporan.index');

    Route::get('/admin/laporan/pdf', [
        LaporanController::class,
        'exportPdf',
    ])->name('admin.laporan.pdf');

    Route::get('/admin/laporan/excel', [
        LaporanController::class,
        'exportExcel',
    ])->name('admin.laporan.excel');

    /*
    |--------------------------------------------------------------------------
    | PEMBAYARAN ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/pembayaran', [
        AdminPembayaranController::class,
        'index',
    ])->name('admin.pembayaran.index');

    /*
    |--------------------------------------------------------------------------
    | FITUR KARYAWAN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:karyawan')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | UKURAN KARYAWAN
        |--------------------------------------------------------------------------
        */

        Route::prefix('/karyawan/ukuran')
            ->name('karyawan.ukuran.')
            ->group(function () {

                // Daftar ukuran pelanggan
                Route::get('/', [
                    UkuranController::class,
                    'index',
                ])->name('index');

                // Form tambah ukuran
                Route::get('/create', [
                    UkuranController::class,
                    'create',
                ])->name('create');

                // Simpan ukuran baru
                Route::post('/', [
                    UkuranController::class,
                    'store',
                ])->name('store');

                // Export Excel
                Route::get('/export/excel', [
                    UkuranController::class,
                    'exportExcel',
                ])->name('export.excel');

                // Export PDF
                Route::get('/export/pdf', [
                    UkuranController::class,
                    'exportPdf',
                ])->name('export.pdf');

                // Detail ukuran pelanggan
                Route::get('/{id}', [
                    UkuranController::class,
                    'show',
                ])->whereNumber('id')->name('show');

                // Riwayat perubahan ukuran
                Route::get('/{id}/riwayat', [
                    UkuranController::class,
                    'riwayat',
                ])->whereNumber('id')->name('riwayat');

                // Form edit ukuran
                Route::get('/{id}/edit', [
                    UkuranController::class,
                    'edit',
                ])->whereNumber('id')->name('edit');

                // Simpan perubahan ukuran
                Route::put('/{id}', [
                    UkuranController::class,
                    'update',
                ])->whereNumber('id')->name('update');
            });

        /*
        |--------------------------------------------------------------------------
        | REVISI KARYAWAN
        |--------------------------------------------------------------------------
        */

        Route::get('/karyawan/revisi', [
            KaryawanRevisiController::class,
            'index',
        ])->name('karyawan.revisi.index');

        Route::get('/karyawan/revisi/create', [
            KaryawanRevisiController::class,
            'create',
        ])->name('karyawan.revisi.create');

        Route::post('/karyawan/revisi', [
            KaryawanRevisiController::class,
            'store',
        ])->name('karyawan.revisi.store');

        Route::get('/karyawan/revisi/{id}/edit', [
            KaryawanRevisiController::class,
            'edit',
        ])->name('karyawan.revisi.edit');

        Route::put('/karyawan/revisi/{id}', [
            KaryawanRevisiController::class,
            'update',
        ])->name('karyawan.revisi.update');

        Route::delete('/karyawan/revisi/{id}', [
            KaryawanRevisiController::class,
            'destroy',
        ])->name('karyawan.revisi.destroy');

        /*
        |--------------------------------------------------------------------------
        | STATUS PENGERJAAN KARYAWAN
        |--------------------------------------------------------------------------
        */

        Route::get('/karyawan/pengerjaan', [
            KaryawanStatusPengerjaanController::class,
            'index',
        ])->name('karyawan.pengerjaan.index');

        Route::get('/karyawan/pengerjaan/export/excel', [
            KaryawanStatusPengerjaanController::class,
            'exportExcel',
        ])->name('karyawan.pengerjaan.export.excel');

        Route::put('/karyawan/pengerjaan/{id}', [
            KaryawanStatusPengerjaanController::class,
            'update',
        ])->whereNumber('id')->name('karyawan.pengerjaan.update');

        Route::patch('/karyawan/pengerjaan/{id}', [
            KaryawanStatusPengerjaanController::class,
            'update',
        ])->whereNumber('id')->name('karyawan.pengerjaan.patch');
    });

    /*
    |--------------------------------------------------------------------------
    | UKURAN ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/ukuran', [
        AdminUkuranController::class,
        'index',
    ])->name('admin.ukuran.index');

    Route::get('/admin/ukuran/create', [
        AdminUkuranController::class,
        'create',
    ])->name('admin.ukuran.create');

    Route::post('/admin/ukuran', [
        AdminUkuranController::class,
        'store',
    ])->name('admin.ukuran.store');

    Route::get('/admin/ukuran/{id}', [
        AdminUkuranController::class,
        'show',
    ])->name('admin.ukuran.show');

    Route::get('/admin/ukuran/{id}/edit', [
        AdminUkuranController::class,
        'edit',
    ])->name('admin.ukuran.edit');

    Route::put('/admin/ukuran/{id}', [
        AdminUkuranController::class,
        'update',
    ])->name('admin.ukuran.update');

    Route::delete('/admin/ukuran/{id}', [
        AdminUkuranController::class,
        'destroy',
    ])->name('admin.ukuran.destroy');

    Route::get('/admin/ukuran/export/excel', [
        AdminUkuranController::class,
        'exportExcel',
    ])->name('admin.ukuran.export.excel');

    Route::get('/admin/ukuran/export/pdf', [
        AdminUkuranController::class,
        'exportPdf',
    ])->name('admin.ukuran.export.pdf');

    /*
    |--------------------------------------------------------------------------
    | REFERENSI MODEL ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/referensi-model', [
        AdminReferensiModelController::class,
        'index',
    ])->name('admin.referensi-model.index');

    Route::post('/admin/referensi-model', [
        AdminReferensiModelController::class,
        'store',
    ])->name('admin.referensi-model.store');

    Route::get('/admin/referensi-model/{kategori}', [
        AdminReferensiModelController::class,
        'kategori',
    ])->whereIn('kategori', [
        'kebaya',
        'dress',
        'perbaikan',
    ])->name('admin.referensi-model.kategori');

    Route::get('/admin/referensi-model/{kategori}/jenis/{jenis}', [
        AdminReferensiModelController::class,
        'jenis',
    ])->whereIn('kategori', [
        'kebaya',
        'dress',
        'perbaikan',
    ])->name('admin.referensi-model.jenis');

    Route::put('/admin/referensi-model/{referensiModel}', [
        AdminReferensiModelController::class,
        'update',
    ])->name('admin.referensi-model.update');

    Route::delete('/admin/referensi-model/{referensiModel}', [
        AdminReferensiModelController::class,
        'destroy',
    ])->name('admin.referensi-model.destroy');

    /*
    |--------------------------------------------------------------------------
    | STATUS PENGERJAAN ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/status-pengerjaan', [
        AdminStatusPengerjaanController::class,
        'index',
    ])->name('admin.status-pengerjaan.index');

    Route::put('/admin/status-pengerjaan/{id}', [
        AdminStatusPengerjaanController::class,
        'update',
    ])->name('admin.status-pengerjaan.update');
});
