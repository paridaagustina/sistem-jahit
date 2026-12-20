<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan fitur revisi
        Schema::table('revisi', function (Blueprint $table) {
            $table->string('status_revisi')->default('Menunggu');
            $table->string('alasan_revisi')->nullable();
            $table->string('foto_sebelum')->nullable();
            $table->string('foto_sesudah')->nullable();
            $table->string('konfirmasi_pelanggan')->default('Menunggu');
            $table->dateTime('tanggal_konfirmasi')->nullable();
            $table->dateTime('notifikasi_mendekati_terkirim_at')->nullable();
            $table->dateTime('notifikasi_terlambat_terkirim_at')->nullable();
        });

        // Membuat tabel riwayat perubahan revisi
        Schema::create('riwayat_perubahan_revisi', function (Blueprint $table) {
            $table->bigIncrements('id_riwayat');

            // BIGINT UNSIGNED sesuai tabel revisi
            $table->unsignedBigInteger('id_revisi');

            // BIGINT UNSIGNED sesuai tabel users
            $table->unsignedBigInteger('id_user')->nullable();

            $table->string('aksi');
            $table->json('detail_perubahan')->nullable();
            $table->timestamp('created_at')->useCurrent();

            // Foreign key revisi
            $table->foreign('id_revisi')
                ->references('id_revisi')
                ->on('revisi')
                ->cascadeOnDelete();

            // Foreign key users
            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->nullOnDelete();
        });
    }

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
