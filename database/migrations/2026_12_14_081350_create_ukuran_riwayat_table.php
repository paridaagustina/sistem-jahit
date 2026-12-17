
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukuran_riwayat', function (Blueprint $table) {
            $table->id('id_riwayat');

            // Mengikuti tipe data INT pada tabel ukuran.
            $table->integer('id_ukuran')->nullable();

            // Mengikuti tipe data INT pada tabel users.
            $table->integer('id_user')->nullable();

            $table->string('aksi', 50);

            $table->json('data_sebelum')->nullable();
            $table->json('data_sesudah')->nullable();

            $table->timestamps();

            $table->foreign('id_ukuran')
                ->references('id_ukuran')
                ->on('ukuran')
                ->nullOnDelete();

            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukuran_riwayat');
    }
};
