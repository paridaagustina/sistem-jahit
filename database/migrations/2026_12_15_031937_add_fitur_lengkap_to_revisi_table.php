
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | MENAMBAHKAN KOLOM FITUR REVISI
        |--------------------------------------------------------------------------
        */

        Schema::table('revisi', function (Blueprint $table) {

            // Status pengerjaan revisi
            $table->string('status_revisi')
                ->default('Menunggu');

            // Kategori atau alasan revisi
            $table->string('alasan_revisi')
                ->nullable();

            // Foto kondisi sebelum revisi
            $table->string('foto_sebelum')
                ->nullable();

            // Foto kondisi setelah revisi
            $table->string('foto_sesudah')
                ->nullable();

            // Status konfirmasi pelanggan
            $table->string('konfirmasi_pelanggan')
                ->default('Menunggu');

            // Waktu pelanggan melakukan konfirmasi
            $table->dateTime('tanggal_konfirmasi')
                ->nullable();

            // Penanda notifikasi mendekati batas waktu
            $table->dateTime('notifikasi_mendekati_terkirim_at')
                ->nullable();

            // Penanda notifikasi keterlambatan
            $table->dateTime('notifikasi_terlambat_terkirim_at')
                ->nullable();
        });


        /*
        |--------------------------------------------------------------------------
        | MEMBUAT TABEL RIWAYAT PERUBAHAN REVISI
        |--------------------------------------------------------------------------
        */

        Schema::create('riwayat_perubahan_revisi', function (Blueprint $table) {

            $table->bigIncrements('id_riwayat');

            // Mengikuti tipe int pada revisi.id_revisi
            $table->integer('id_revisi');

            // Mengikuti tipe int pada users.id_user
            $table->integer('id_user')->nullable();

            // Jenis aktivitas yang dilakukan
            $table->string('aksi');

            // Detail perubahan dalam format JSON
            $table->json('detail_perubahan')->nullable();

            // Waktu perubahan dilakukan
            $table->timestamp('created_at')->useCurrent();


            // Relasi ke tabel revisi
            $table->foreign('id_revisi')
                ->references('id_revisi')
                ->on('revisi')
                ->cascadeOnDelete();


            // Relasi ke tabel users
            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->nullOnDelete();
        });
    }


    /*
    |--------------------------------------------------------------------------
    | MENGEMBALIKAN STRUKTUR SEBELUM MIGRATION
    |--------------------------------------------------------------------------
    */

    public function down(): void
    {
        Schema::dropIfExists('riwayat_perubahan_revisi');

        Schema::table('revisi', function (Blueprint $table) {

            $table->dropColumn([
                'status_revisi',
                'alasan_revisi',
                'foto_sebelum',
                'foto_sesudah',
                'konfirmasi_pelanggan',
                'tanggal_konfirmasi',
                'notifikasi_mendekati_terkirim_at',
                'notifikasi_terlambat_terkirim_at',
            ]);

        });
    }
};
