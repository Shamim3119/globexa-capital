<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->boolean('can_deposit')->default(true);
            $table->boolean('can_withdraw')->default(true);
            $table->boolean('can_investment')->default(true);
            $table->boolean('can_p2p')->default(true);
            $table->boolean('can_transfer')->default(true);
            $table->boolean('can_account')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'can_deposit',
                'can_withdraw',
                'can_investment',
                'can_p2p',
                'can_transfer',
                'can_account',
            ]);
        });
    }
};