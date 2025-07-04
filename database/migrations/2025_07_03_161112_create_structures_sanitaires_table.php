<?php

use App\Enums\Prestations\TypeStructureSanitaire;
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
        Schema::create('structures_sanitaires', function (Blueprint $table) {
            $table->id();
            $type = array_column(TypeStructureSanitaire::cases(), 'value');
            $table->enum('typeStructure', $type);
            $table->string('nomStructure');
            $table->string('adresse');
            $table->date('date_soins');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('structures_sanitaires');
    }
};
