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
        Schema::create('exercice_programme', function (Blueprint $table){
            $table->id();
            $table->integer('duree');
            $table->foreignId('programme_id')->constrained('programmes');
            $table->foreignId('exercice_id')->constrained('exercices');
        });
    }

    /**
     * Reverse the migrations. ocucou lesmai
     */
    public function down(): void
    {
        Schema::dropIfExists('exercice_programme');
    }
};
