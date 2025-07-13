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
        Schema::create('demandes_bons_pharmacie', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beneficiaire_id')->constrained('beneficiaires')->onDelete('cascade');
            $table->string('request_number')->unique(); // Tu avais oublié ce champ ! 
            $table->string('doctor_name')->nullable();
            $table->text('medical_reason');
            $table->string('prescription_file_path')->nullable();
            $table->decimal('estimated_amount', 10, 2)->nullable(); // Tu avais aussi oublié ce champ
            $table->string('status'); // Enum ou string selon ton choix
            $table->text('admin_notes')->nullable();
            $table->foreignId('processed_by_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes_bons_pharmacie');
    }
};
