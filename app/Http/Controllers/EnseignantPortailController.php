<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Enseignant;

class EnseignantPortailController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $enseignant = $user->enseignant; // Récupère le modèle Enseignant lié
        return view('portails.enseignant', compact('enseignant'));
    }
    //
}
