<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Eleve;
use App\Models\Note;

class ElevePortailController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $eleve = $user->eleve; // Récupère le modèle Eleve lié
        $notes = Note::with('cours')->where('eleve_id', $eleve->id)->get();
        return view('portails.eleve', compact('eleve', 'notes'));
    }
    //
}
