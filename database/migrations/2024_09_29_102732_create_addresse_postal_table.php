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
        Schema::create('adresse_postale', function (Blueprint $table) {
            $table->id();
            $table->string('numero_de_rue', 10);
            $table->string('nom_de_voie', 39);
            $table->string('complement_adresse', 39)->nullable();
            $table->string('code_postal', 5);
            $table->string('commune', 39);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adresses');
    }
};