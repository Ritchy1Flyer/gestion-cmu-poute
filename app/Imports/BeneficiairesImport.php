<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Beneficiaire;
use App\Models\Carnet;
use App\Enums\Profil;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class BeneficiairesImport implements ToModel, WithHeadingRow, WithValidation, WithBatchInserts, WithChunkReading
{
    use Importable;

    public function model(array $row)
    {
        // Créer d'abord l'utilisateur
        $user = User::create([
            'nom' => $row['nom'],
            'prenom' => $row['prenom'],
            'email' => $row['email'],
            'profil' => Profil::BENEFICIAIRE,
            'date_naissance' => $this->parseDate($row['date_naissance']),
            'adresse' => $row['adresse'] ?? '',
            'telephone' => $row['telephone'] ?? '',
            'password' => Hash::make('password123'),
        ]);

        // Trouver le carnet
        $carnet = Carnet::where('numero_carnet', $row['numero_carnet'])->first();

        if (!$carnet) {
            throw new \Exception("Carnet {$row['numero_carnet']} non trouvé");
        }

        // Créer le bénéficiaire
        return new Beneficiaire([
            'user_id' => $user->id,
            'carnet_id' => $carnet->id,
            'date_entree' => $this->parseDate($row['date_entree']),
            'code_beneficiaire' => $row['code_beneficiaire'],
            'lieu_naissance' => $row['lieu_naissance'] ?? '',
        ]);
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'numero_carnet' => 'required|exists:carnets,numero_carnet',
            'code_beneficiaire' => 'required|unique:beneficiaires,code_beneficiaire',
            'date_entree' => 'required',
        ];
    }

    public function batchSize(): int
    {
        return 100;
    }

    public function chunkSize(): int
    {
        return 100;
    }

    private function parseDate($date)
    {
        if (is_numeric($date)) {
            return Carbon::createFromFormat('Y-m-d', '1900-01-01')->addDays($date - 2);
        }

        return Carbon::parse($date);
    }
}
