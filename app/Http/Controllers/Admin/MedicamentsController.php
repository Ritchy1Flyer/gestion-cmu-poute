<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicaments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class MedicamentsController extends Controller
{
    // public function index(Request $request)
    // {
    //     $query = Medicaments::query();

    //     if ($request->filled('search')) {
    //         $search = $request->search;
    //         $query->where(function ($q) use ($search) {
    //             $q->where('nom_commercial', 'like', "%{$search}%")
    //                 ->orWhere('dci_principe_actif', 'like', "%{$search}%")
    //                 ->orWhere('classe_therapeutique', 'like', "%{$search}%");
    //         });
    //     }

    //     if ($request->filled('category')) {
    //         $query->where('classe_therapeutique', $request->category);
    //     }

    //     if ($request->filled('availability')) {
    //         if ($request->availability === 'available') {
    //             $query->where('is_available', true);
    //         } elseif ($request->availability === 'out_of_stock') {
    //             $query->where('is_available', false);
    //         }
    //     }

    //     $medications = $query->orderBy('nom_commercial')->paginate(20);
    //     $categories = Medicaments::distinct()->pluck('classe_therapeutique')->filter()->sort();

    //     $stats = [
    //         'total' => Medicaments::count(),
    //         'available' => Medicaments::where('is_available', true)->count(),
    //         'out_of_stock' => Medicaments::where('is_available', false)->count(),
    //     ];

    //     return view('admin.medications.index', compact('medications', 'categories', 'stats'));
    // }



    public function index()
    {
        // La logique est maintenant gérée par le composant Livewire
        return view('admin.medications.index');
    }

    public function create()
    {
        return view('admin.medications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_commercial' => 'required|string|max:255',
            'dci_principe_actif' => 'nullable|string|max:255',
            'dosage' => 'nullable|string|max:100',
            'forme_galenique' => 'required|string|max:100',
            'prix_maj' => 'nullable|numeric|min:0',
            'requires_prescription' => 'boolean',
            'is_available' => 'boolean',
            'classe_therapeutique' => 'nullable|string|max:100',
            'sous_classe' => 'nullable|string|max:100',
            'tarif_ref_sen_csu' => 'nullable|numeric|min:0',
            'taux_pec_sen_csu' => 'nullable|numeric|min:0|max:100',
        ]);

        Medicaments::create($validated);

        return redirect()->route('admin.medications.index')
            ->with('success', 'Médicament ajouté avec succès.');
    }

    public function show(Medicaments $medication)
    {
        return view('admin.medications.show', compact('medication'));
    }

    public function edit(Medicaments $medication)
    {
        return view('admin.medications.edit', compact('medication'));
    }

    public function update(Request $request, Medicaments $medication)
    {
        $validated = $request->validate([
            'nom_commercial' => 'required|string|max:255',
            'dci_principe_actif' => 'nullable|string|max:255',
            'dosage' => 'nullable|string|max:100',
            'forme_galenique' => 'required|string|max:100',
            'prix_maj' => 'nullable|numeric|min:0',
            'requires_prescription' => 'boolean',
            'is_available' => 'boolean',
            'classe_therapeutique' => 'nullable|string|max:100',
            'sous_classe' => 'nullable|string|max:100',
            'tarif_ref_sen_csu' => 'nullable|numeric|min:0',
            'taux_pec_sen_csu' => 'nullable|numeric|min:0|max:100',
        ]);

        $medication->update($validated);

        return redirect()->route('admin.medications.index')
            ->with('success', 'Médicament mis à jour avec succès.');
    }

    public function destroy(Medicaments $medication)
    {
        try {
            $medication->delete();
            return redirect()->route('admin.medications.index')
                ->with('success', 'Médicament supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('admin.medications.index')
                ->with('error', 'Impossible de supprimer ce médicament car il est utilisé dans des demandes.');
        }
    }

    public function import()
    {
        return view('admin.medications.import');
    }


    public function processImport(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048'
        ]);

        try {
            $file = $request->file('csv_file');
            $csvData = array_map('str_getcsv', file($file->getRealPath()));

            // Vérifier que le fichier n'est pas vide
            if (empty($csvData)) {
                return redirect()->back()->with('error', 'Le fichier CSV est vide.');
            }

            $header = array_shift($csvData);

            // Vérifier que l'en-tête existe
            if (empty($header)) {
                return redirect()->back()->with('error', 'L\'en-tête du fichier CSV est manquant.');
            }

            // Nettoyer l'en-tête (supprimer les espaces et caractères invisibles)
            $header = array_map('trim', $header);
            $headerCount = count($header);

            $imported = 0;
            $errors = [];
            $skipped = 0;

            foreach ($csvData as $index => $row) {
                $lineNumber = $index + 2; // +2 car on a supprimé l'en-tête et les index commencent à 0

                // Ignorer les lignes vides
                if (empty(array_filter($row))) {
                    $skipped++;
                    continue;
                }

                // Nettoyer les données de la ligne
                $row = array_map('trim', $row);
                $rowCount = count($row);

                // Vérifier que le nombre de colonnes correspond
                if ($rowCount !== $headerCount) {
                    $errors[] = [
                        'line' => $lineNumber,
                        'message' => "Nombre de colonnes incorrect. Attendu: {$headerCount}, trouvé: {$rowCount}. Colonnes: [" . implode(', ', $row) . "]"
                    ];
                    continue;
                }

                try {
                    // Combiner l'en-tête avec les données de la ligne
                    $data = array_combine($header, $row);

                    // Vérifier que la combinaison a réussi
                    if ($data === false) {
                        $errors[] = [
                            'line' => $lineNumber,
                            'message' => "Impossible de combiner les données avec l'en-tête"
                        ];
                        continue;
                    }
                } catch (\Exception $e) {
                    $errors[] = [
                        'line' => $lineNumber,
                        'message' => "Erreur lors de la combinaison des données: " . $e->getMessage()
                    ];
                    continue;
                }

                // Validation des données
                $validator = Validator::make($data, [
                    'nom_commercial' => 'required|string|max:255',
                    'dci_principe_actif' => 'nullable|string|max:255',
                    'dosage' => 'nullable|string|max:100',
                    'forme_galenique' => 'required|string|max:100',
                    'prix_maj' => 'nullable|numeric|min:0',
                    'requires_prescription' => 'nullable|boolean',
                    'is_available' => 'nullable|boolean',
                    'classe_therapeutique' => 'nullable|string|max:100',
                    'sous_classe' => 'nullable|string|max:100',
                    'tarif_ref_sen_csu' => 'nullable|numeric|min:0',
                    'taux_pec_sen_csu' => 'nullable|numeric|min:0|max:100',
                ]);

                if ($validator->fails()) {
                    $errors[] = [
                        'line' => $lineNumber,
                        'message' => "Erreurs de validation: " . implode(', ', $validator->errors()->all())
                    ];
                    continue;
                }

                // Convertir les valeurs booléennes
                $data['requires_prescription'] = filter_var($data['requires_prescription'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $data['is_available'] = filter_var($data['is_available'] ?? true, FILTER_VALIDATE_BOOLEAN);

                // Convertir les valeurs numériques vides en null
                $numericFields = ['prix_maj', 'tarif_ref_sen_csu', 'taux_pec_sen_csu'];
                foreach ($numericFields as $field) {
                    if (isset($data[$field]) && $data[$field] === '') {
                        $data[$field] = null;
                    }
                }

                try {
                    Medicaments::create($data);
                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = [
                        'line' => $lineNumber,
                        'message' => "Erreur lors de l'insertion en base de données: " . $e->getMessage()
                    ];
                }
            }

            // Préparer les résultats
            $results = [
                'success' => $imported,
                'errors' => count($errors),
                'skipped' => $skipped,
                'total' => count($csvData),
                'error_details' => $errors
            ];

            $message = "{$imported} médicaments importés avec succès.";
            if ($skipped > 0) {
                $message .= " {$skipped} lignes vides ignorées.";
            }
            if (!empty($errors)) {
                $message .= " " . count($errors) . " erreurs rencontrées.";
            }

            return redirect()->route('admin.medications.index')
                ->with('success', $message)
                ->with('import_results', $results);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'import CSV', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()->with('error', 'Erreur lors de l\'import du fichier CSV: ' . $e->getMessage());
        }
    }

    // Méthode pour télécharger un modèle CSV
    public function downloadTemplate()
    {
        $headers = [
            'nom_commercial',
            'dci_principe_actif',
            'classe_therapeutique',
            'sous_classe',
            'dosage',
            'forme_galenique',
            'prix_maj',
            'tarif_ref_sen_csu',
            'taux_pec_sen_csu',
            'is_available',
            'requires_prescription'
        ];

        $sampleData = [
            [
                'Paracétamol',
                'Acétaminophène',
                'Analgésiques',
                'Antipyrétique',
                '500mg',
                'Comprimé',
                '2.50',
                '2.20',
                '90',
                '1',
                '0'
            ],
            [
                'Amoxicilline',
                'Amoxicilline',
                'Antibiotiques',
                'Pénicilline',
                '250mg',
                'Gélule',
                '8.75',
                '7.50',
                '85',
                '1',
                '1'
            ]
        ];

        $filename = 'modele_import_medicaments.csv';

        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // Ajouter l'en-tête
        fputcsv($handle, $headers);

        // Ajouter les données d'exemple
        foreach ($sampleData as $row) {
            fputcsv($handle, $row);
        }

        fclose($handle);
        exit;
    }
}
