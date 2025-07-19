<?php

use App\Enums\Prestations\NaturePrestation;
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
        Schema::create('attestation_soins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->onDelete('cascade');
            //$naturePrestation = array_column(NaturePrestation::cases(), 'value');
            $table->string('naturePrestation');
            $table->decimal('montants', 10, 2)->nullable();
            $table->decimal('partMs', 5, 2);
            $table->decimal('partBeneficiaire', 5, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attestation_soins');
    }
};
