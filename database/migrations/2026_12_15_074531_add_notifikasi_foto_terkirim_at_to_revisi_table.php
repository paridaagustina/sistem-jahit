
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasTable('revisi') &&
            !Schema::hasColumn('revisi', 'notifikasi_foto_terkirim_at')
        ) {
            Schema::table('revisi', function (Blueprint $table) {
                $table->dateTime('notifikasi_foto_terkirim_at')
                    ->nullable()
                    ->after('notifikasi_terlambat_terkirim_at');
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasTable('revisi') &&
            Schema::hasColumn('revisi', 'notifikasi_foto_terkirim_at')
        ) {
            Schema::table('revisi', function (Blueprint $table) {
                $table->dropColumn('notifikasi_foto_terkirim_at');
            });
        }
    }
};
