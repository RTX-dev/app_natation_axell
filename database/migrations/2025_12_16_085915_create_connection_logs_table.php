<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('connection_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('ip_address', 45);
            $table->text('user_agent')->nullable();
            $table->timestamp('connected_at');
            $table->timestamps();

            // Index pour accélérer les recherches
            $table->index('user_id');
            $table->index('connected_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('connection_logs');
    }
};