<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_attachments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('chat_message_id')
                ->constrained('chat_messages')
                ->cascadeOnDelete();

            $table->string('disk', 50)->default('local');

            $table->string('file_path', 1024);

            $table->string('original_name', 255);

            $table->string('mime_type', 150);

            $table->unsignedBigInteger('file_size');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_attachments');
    }
};