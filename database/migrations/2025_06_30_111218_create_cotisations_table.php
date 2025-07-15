<?php

use App\Enums\Cotisations\EnumTypeCotisation;
use App\Enums\Cotisations\PeriodiciteCotisation;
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
        Schema::create('cotisations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('carnet_id')->constrained('carnets')->onDelete('cascade');
            $table->string('code_beneficiaire');
            $table->foreign('code_beneficiaire')->references('code_beneficiaire')->on('beneficiaires')->onDelete('cascade');
            $periode = array_column(PeriodiciteCotisation::cases(), 'value');
            $table->enum('periodicite', $periode);
            $typePaiement = array_column(EnumTypeCotisation::cases(), 'value');
            $table->enum('typePaiement', $typePaiement);
            $table->decimal('montant', 10, 2);
            $table->string('mode_paiement')->nullable();
            $table->string('reference_paiement')->nullable();
            $table->date('date_paiement');
            $table->date('date_expiration');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotisations');
    }
};
