<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_conversations', function (Blueprint $table) {

            $table->id();

            $table->foreignId('client_id')
                ->unique()
                ->constrained('clients')
                ->cascadeOnDelete();

            $table->foreignId('assigned_admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('status', 20)
                ->default('open');

            $table->timestamp('last_message_at')
                ->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('last_message_at');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_conversations');
    }
};