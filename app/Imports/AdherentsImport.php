<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Adherent;
use App\Enums\Profil;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class AdherentsImport implements ToModel, WithHeadingRow, WithValidation, WithBatchInserts, WithChunkReading
{
    use Importable;

    public function model(array $row)
    {
        // Créer d'abord l'utilisateur
        $user = User::create([
            'nom' => $row['nom'],
            'prenom' => $row['prenom'],
            'email' => $row['email'],
            'profil' => Profil::ADHERENT,
            'date_naissance' => $this->parseDate($row['date_naissance']),
            'adresse' => $row['adresse'] ?? '',
            'telephone' => $row['telephone'] ?? '',
            'password' => Hash::make('password123'), // Mot de passe par défaut
        ]);

        // Créer l'adhérent
        return new Adherent([
            'user_id' => $user->id,
            'date_entree' => $this->parseDate($row['date_entree']),
            'numCni' => $row['num_cni'] ?? '',
            'lieu_naissance' => $row['lieu_naissance'] ?? '',
            'telephone' => $row['telephone'] ?? '',
        ]);
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'date_naissance' => 'required',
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
            // Excel date format
            return Carbon::createFromFormat('Y-m-d', '1900-01-01')->addDays($date - 2);
        }

        return Carbon::parse($date);
    }
}
