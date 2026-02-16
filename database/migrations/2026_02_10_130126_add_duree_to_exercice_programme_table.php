<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exercice_programme', function (Blueprint $table) {
            // Durée en minutes pour l'exercice dans ce programme
            $table->integer('duree')->nullable()->after('programme_id');
        });
    }

    public function down(): void
    {
        Schema::table('exercice_programme', function (Blueprint $table) {
            $table->dropColumn('duree');
        });
    }
};
