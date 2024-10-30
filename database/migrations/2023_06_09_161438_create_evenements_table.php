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
        Schema::create('evenements', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('descrption');
            $table->string('cible');
            $table->string('video')->nullable();
            $table->string('audio')->nullable();
            $table->string('pdf')->nullable();
            $table->string('proprio_type');
            $table->bigInteger('proprio_id');
            $table->timestamp('debut');
            $table->timestamp('fin');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evenements');
    }
};
