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
        Schema::create('formations', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('descripton');
            $table->json('objectifs');
            $table->string('but');
            $table->string('photo_link');
            $table->bigInteger('categorie_id');
            $table->string('langue')->default('fr');
            $table->json('enseignat_id');
            $table->integer('prix')->default(0);
            $table->integer('nombre_place')->nullable();
            $table->string('type')->default('online');
            $table->string('lieu')->nullable();
            $table->string('video_intro')->nullable();
            $table->string('proprio_type')->default('user');
            $table->bigInteger('user_id');
            $table->timestamp('debut')->nullable();
            $table->timestamp('fin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formations');
    }
};
