<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\Profil;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index():View
    {
         // Récupérer tous les profils sauf ceux interdits
        $allowedProfils = array_filter(Profil::cases(), function ($profil) {
            return !in_array($profil, [
                Profil::Default ,
                Profil::AdherantPrincipal,
                Profil::Eleve
            ]);
        });
        return view('dashbord', compact('allowedProfils'));
    }
}
