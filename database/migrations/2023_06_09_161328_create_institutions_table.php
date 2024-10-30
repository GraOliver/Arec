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
        Schema::create('institutions', function (Blueprint $table) {
            $table->id();
            
            $table->string('name');
            $table->string('sigle');
            $table->timestamp('date_creation');
            $table->string('description');
            $table->bigInteger('type');
            $table->string('pays');
            $table->string('adresse');
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->timestamp('phone_verified_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('logo')->nullable();
            $table->string('ville');
            $table->string('fb_link')->nullable();
            $table->string('twt_link')->nullable();
            $table->string('insta_link')->nullable();
            $table->string('lin_link')->nullable();
            $table->longText('inscription_detail')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institutions');
    }
};
