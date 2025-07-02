<?php

namespace App\Http\Controllers\Paiement;

use App\Http\Controllers\Controller;
use App\Models\Cotisation;
use Illuminate\Http\Request;
use App\Enums\Cotisations\EnumTypeCotisation;
use App\Enums\Cotisations\PeriodiciteCotisation;
use App\Models\Adherent;

class CotisationController extends Controller
{
    public function index()
    {
        $peridicites = PeriodiciteCotisation::cases();
        $adherents = Adherent::with(['user', 'cotisations'])->get();
        return view('gerant.adherents.cotisation.index', compact('peridicites', 'adherents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'       => 'required|exists:users,id',
            'periodicite'   => 'required|in:' . implode(',', array_column(PeriodiciteCotisation::cases(), 'value')),
            'montant'       => 'required|numeric|min:0',
        ]);

        $adherent = Adherent::where('user_id', $validated['user_id'])->first();


        if (!$adherent) {
            return back()->withErrors(['user_id' => 'Aucun adhérent trouvé pour cet utilisateur.']);
        }

        $validated['code_beneficiaire'] = $adherent->code_beneficiaire;
        $validated['carnet_id'] = $adherent->carnet_id;
        $validated['date_paiement'] = now();
        $validated['typePaiement'] = EnumTypeCotisation::Gerant->value;
        $validated['status'] = $validated['status'] ?? 'payé';

        Cotisation::create($validated);
        return redirect()->back()->with('success', 'Cotisation enregistrée avec succès.');
    }
}
