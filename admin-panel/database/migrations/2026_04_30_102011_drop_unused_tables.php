<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('password_resets');
        Schema::dropIfExists('password_resets_tokens');
        Schema::dropIfExists('personal_access_tokens');
        // Hapus sesi dan cache jika masih ada (opsional)
        if (Schema::hasTable('sessions')) {
            Schema::drop('sessions');
        }
        if (Schema::hasTable('cache')) {
            Schema::drop('cache');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
