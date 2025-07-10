<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicaments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class MedicamentsController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicaments::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom_commercial', 'like', "%{$search}%")
                    ->orWhere('dci_principe_actif', 'like', "%{$search}%")
                    ->orWhere('classe_therapeutique', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('classe_therapeutique', $request->category);
        }

        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->where('is_available', true);
            } elseif ($request->availability === 'out_of_stock') {
                $query->where('is_available', false);
            }
        }

        $medications = $query->orderBy('nom_commercial')->paginate(20);
        $categories = Medicaments::distinct()->pluck('classe_therapeutique')->filter()->sort();

        $stats = [
            'total' => Medicaments::count(),
            'available' => Medicaments::where('is_available', true)->count(),
            'out_of_stock' => Medicaments::where('is_available', false)->count(),
        ];

        return view('admin.medications.index', compact('medications', 'categories', 'stats'));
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
            $header = array_shift($csvData);
            $imported = 0;
            $errors = [];

            foreach ($csvData as $index => $row) {
                $data = array_combine($header, $row);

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
                    $errors[] = "Ligne " . ($index + 2) . ": " . implode(', ', $validator->errors()->all());
                    continue;
                }

                // Convertir les valeurs booléennes
                $data['requires_prescription'] = filter_var($data['requires_prescription'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $data['is_available'] = filter_var($data['is_available'] ?? true, FILTER_VALIDATE_BOOLEAN);

                try {
                    Medicaments::create($data);
                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Ligne " . ($index + 2) . ": Erreur lors de l'insertion - " . $e->getMessage();
                }
            }

            $message = "{$imported} médicaments importés avec succès.";
            if (!empty($errors)) {
                $message .= " " . count($errors) . " erreurs rencontrées.";
            }

            return redirect()->route('admin.medications.index')
                ->with('success', $message)
                ->with('import_errors', $errors);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'import CSV', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'import du fichier CSV: ' . $e->getMessage());
        }
    }
}
