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
        Schema::create('medicaments', function (Blueprint $table) {
            $table->id();
            $table->string('classe_therapeutique')->nullable(); // Classe thérapeutique
            $table->string('sous_classe')->nullable(); // Sous-classe
            $table->string('dci_principe_actif')->nullable(); // DCI / Principe actif
            $table->string('dosage')->nullable(); // Dosage
            $table->string('forme_galenique')->nullable(); // Forme galénique
            $table->string('nom_commercial'); // Nom commercia
            $table->decimal('prix_maj', 10, 2); // Prix MAJ
            $table->decimal('tarif_ref_sen_csu', 10, 2)->nullable(); // Tarif référence SEN-CSU
            $table->decimal('taux_pec_sen_csu', 5, 2)->nullable(); // Taux PEC
            $table->integer('stock_quantity')->default(100); // ✅ Champ manquant ajouté
            $table->boolean('requires_prescription')->default(false); // Nécessite ordonnance
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            $table->index(['nom_commercial', 'sous_classe']);
            $table->index('classe_therapeutique');
            $table->index('is_available');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicaments');
    }
};
