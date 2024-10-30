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
        Schema::create('paragraphes', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('chapitre_id');
            $table->string('titre');
            $table->string('video');
            $table->string('texte');
            $table->string('exercice')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paragraphes');
    }
};
