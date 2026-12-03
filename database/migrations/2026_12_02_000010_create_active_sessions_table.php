<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('active_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('current_url', 1024)->nullable();
            $table->string('referrer', 1024)->nullable();
            $table->unsignedInteger('page_views')->default(0);
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->timestamp('started_at');
            $table->timestamp('last_seen_at');
            $table->timestamps();

            $table->index('last_seen_at');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('active_sessions');
    }
};
