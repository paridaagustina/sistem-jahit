<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('status_pengerjaan', 'status_sebelumnya')) {
            Schema::table('status_pengerjaan', function (Blueprint $table) {
                $table->string('status_sebelumnya')->nullable()->after('id_user');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('status_pengerjaan', 'status_sebelumnya')) {
            Schema::table('status_pengerjaan', function (Blueprint $table) {
                $table->dropColumn('status_sebelumnya');
            });
        }
    }
};