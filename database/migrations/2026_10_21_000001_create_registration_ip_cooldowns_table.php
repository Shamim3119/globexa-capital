<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('registration_ip_cooldowns', function (Blueprint $table) {
            $table->string('ip_hash', 64)->primary();
            $table->timestamp('registered_at');
            $table->timestamp('expires_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_ip_cooldowns');
    }
};