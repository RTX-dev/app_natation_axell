<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercices', function (Blueprint $table) {
            $table->id();
            $table->string('nom_programme', 255);
            $table->string('nom_athlete', 255);
            $table->integer('duree')->nullable();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->string('type_exercice', 100);
            $table->text('objectifs');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercices');
    }
};
