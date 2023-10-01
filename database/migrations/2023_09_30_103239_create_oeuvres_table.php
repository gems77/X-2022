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
        Schema::create('oeuvres', function (Blueprint $table) {
            $table->id("idOeuvres");
            $table->String("nom");
            $table->String("description");
            $table->date("annee")->nullable();
            $table->unsignedBigInteger("idArtiste")->nullable();
            $table->unsignedBigInteger("idCategorie");
            $table->foreign("idArtiste")->references("idArtistes")->on("artistes");
            $table->foreign("idCategorie")->references("idCategorie")->on("categories");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oeuvres');
    }
};
