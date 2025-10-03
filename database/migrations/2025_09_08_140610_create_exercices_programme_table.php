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
        Schema::create('exercices_programme', function (Blueprint $table){
            $table->id();
            $table->integer('duree');
            $table->foreignId('programme_id')->constrained('programme');
            $table->foreignId('exercices_id')->constrained('exercices');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('exercices_programme');
    }
};
