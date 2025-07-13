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
        Schema::create('lignes_demandes_bons_pharmacie', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_bon_pharmacie_id')->constrained('demandes_bons_pharmacie')->onDelete('cascade');
            $table->foreignId('medicament_id')->constrained('medicaments')->onDelete('cascade');
            $table->integer('quantite_demandee');
            $table->integer('quantite_approuvee')->nullable(); // ✅ Ajouté
            $table->decimal('prix_unitaire_au_moment_demande', 10, 2);
            $table->string('status'); // Enum possible
            $table->text('admin_notes')->nullable();
            $table->timestamp('processed_at')->nullable(); // ✅ Ajouté
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null'); // ✅ Ajouté
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lignes_demandes_bons_pharmacie');
    }
};
