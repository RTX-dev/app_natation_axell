<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exercices', function (Blueprint $table) {
            $table->integer('duree')->nullable()->after('description');
            $table->string('type_exercice', 100)->after('duree');
            $table->text('objectifs')->nullable()->after('type_exercice');
            $table->text('notes')->nullable()->after('objectifs');
        });
    }

    public function down(): void
    {
        Schema::table('exercices', function (Blueprint $table) {
            $table->dropColumn(['duree', 'type_exercice', 'objectifs', 'notes']);
        });
    }
};