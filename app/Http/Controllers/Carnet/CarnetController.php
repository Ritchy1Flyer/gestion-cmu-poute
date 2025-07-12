<?php

namespace App\Http\Controllers\Carnet;

use App\Enums\Profil;
use App\Http\Controllers\Controller;
use App\Models\Adherent;
use App\Models\AdherentPrincipal;
use App\Models\Beneficiaire;
use App\Models\Carnet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CarnetController extends Controller
{

    public function index()
    {
        return view('gerant.adherents.carnet.index',);
    }


    public function show($id)
    {
        $carnet = Carnet::with(['adherent.user'])->findOrFail($id);
        $adherents = Beneficiaire::with('user')->where('carnet_id', $carnet->id)->get();
        $nombreAdherents = $adherents->count();

        return view('gerant.adherents.carnet.show', compact('carnet', 'adherents', 'nombreAdherents'));
    }

    public function showbeneficiaire($id)
    {
        $beneficiaire = Beneficiaire::with([
            'user',
            'carnet',
            'cotisations',
            'documents'
        ])->findOrFail($id);

        //dd($beneficiaire);

        return view('gerant.adherents.carnet.components.beneficiaires.show', compact('beneficiaire'));
    }
}
