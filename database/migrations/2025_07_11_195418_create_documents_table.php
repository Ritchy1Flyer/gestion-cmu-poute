<?php

use App\Enums\Prestations\NiveauPrestations;
use App\Enums\Prestations\TypeDocument;
use App\Enums\Prestations\TypePriseEnCharge;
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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('carnet_id')->constrained('carnets')->onDelete('cascade');
            $table->string('code_beneficiaire');
            $table->foreign('code_beneficiaire')->references('code_beneficiaire')->on('beneficiaires')->onDelete('cascade');
            $typeDocument = array_column(TypeDocument::cases(), 'value');
            $table->enum('typeDocument', $typeDocument);
            $table->foreignId('structure_sanitaire_id')->constrained('structures_sanitaires')->onDelete('cascade');
            $niveau = array_column(NiveauPrestations::cases(), 'value');
            $table->enum('niveauPrestation', $niveau);
            $priseEnCharge = array_column(TypePriseEnCharge::cases(), 'value');
            $table->enum('typePriseEnCharge', $priseEnCharge);
            $table->string('infos_supplementaire')->nullable();
            $table->date('date_emission');
            $table->date('date_expiration');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
