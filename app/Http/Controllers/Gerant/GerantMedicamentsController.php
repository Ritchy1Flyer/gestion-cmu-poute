<?php

namespace App\Http\Controllers\Gerant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GerantMedicamentsController extends Controller
{
    public function index()
    {
        return view('gerant.medicament.index');
    }
}
