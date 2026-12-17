
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pesanan', 'tanggal_pengambilan')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->dateTime('tanggal_pengambilan')
                    ->nullable()
                    ->after('estimasi_selesai');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pesanan', 'tanggal_pengambilan')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->dropColumn('tanggal_pengambilan');
            });
        }
    }
};
