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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('job')->nullable();
            $table->string('fb_link')->nullable();
            $table->string('twt_link')->nullable();
            $table->string('insta_link')->nullable();
            $table->string('lin_link')->nullable();
            $table->string('pays');
            $table->string('apropos')->nullable();
            $table->string('type_de_compte')->default('student');
            $table->string('prenom');
            $table->string('email')->nullable()->unique();
            $table->string('phone')->unique();
            $table->timestamp('phone_verified_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->json('centre_interet')->nullable();
            $table->string('ville')->nullable();
            $table->string('adresse');
            $table->string('sexe');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
