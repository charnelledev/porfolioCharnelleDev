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
         Schema::create('abouts', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable(); // Exemple : "À propos de moi"
            $table->text('description')->nullable(); // Texte de présentation
            $table->string('profile_image')->nullable(); // Photo de profil
            $table->string('cv')->nullable(); // CV PDF
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};
