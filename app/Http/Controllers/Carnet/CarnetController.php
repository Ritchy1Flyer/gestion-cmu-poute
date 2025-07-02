<?php

namespace App\Http\Controllers\Carnet;

use App\Enums\Profil;
use App\Http\Controllers\Controller;
use App\Models\Adherent;
use App\Models\AdherentPrincipal;
use App\Models\Carnet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CarnetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $carnets = Carnet::with('adherentPrincipal.user')->paginate(10); // eager loading
        return view('gerant.adherents.carnet.index', compact('carnets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //$gerant = auth()->user(); // le gérant connecté

    }


    /**
     * Display the specified resource.
     */

    public function show($id)
    {
        $carnet = Carnet::with(['adherentPrincipal.user'])->findOrFail($id);

        // Tous les adhérents simples liés à ce carnet
        $adherents = Adherent::with('user')
            ->where('carnet_id', $carnet->id)
            ->get();
        $nombreAdherents = $adherents->count();

        return view('gerant.adherents.carnet.infoCarnet', compact('carnet', 'adherents', 'nombreAdherents'));
    }

    // public function show(Carnet $id)
    // {
    //     $carnet = Carnet::with(['adherentPrincipal.user', 'adherentsSimples.user'])->findOrFail($id);
    //     return view('gerant.adherents.carnet.infoCarnet', compact('carnet'));
    // }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Carnet $carnet)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Carnet $carnet)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carnet $carnet)
    {
        //
    }
}
