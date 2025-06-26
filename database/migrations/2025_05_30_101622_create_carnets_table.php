<?php

use App\Enums\CarnetType;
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
        Schema::create('carnets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adherent_principal_id')->constrained('adherent_principals')->onDelete('cascade');
            $typeCarnet = array_column(CarnetType::cases(), 'value');
            $table->enum('type_carnet', $typeCarnet)->default(CarnetType::Famille->value);
            $table->string('numero_carnet');
            $table->date('date_creation');
            $table->date('date_expiration');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carnets');
    }
};
