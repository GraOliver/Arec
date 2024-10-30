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
        Schema::create('bibliotheques', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('descripton');
            $table->string('photo');
            $table->string('langue')->default('fr');
            $table->json('cible')->nullable();
            $table->integer('prix')->default(0);
            $table->string('video')->nullable();
            $table->string('pdf')->nullable();
            $table->string('proprio_type');
            $table->string('acces_type');
            $table->boolean('telechargeable')->default(true);
            $table->bigInteger('proprio_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bibliotheques');
    }
};
