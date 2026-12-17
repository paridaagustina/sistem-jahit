
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ukuran', function (Blueprint $table) {
            $table->timestamp('tanggal_diperbarui')
                ->nullable()
                ->after('tanggal');
        });
    }

    public function down(): void
    {
        Schema::table('ukuran', function (Blueprint $table) {
            $table->dropColumn('tanggal_diperbarui');
        });
    }
};
