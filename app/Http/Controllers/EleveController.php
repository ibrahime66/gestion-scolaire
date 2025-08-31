<?php

namespace App\Http\Controllers;
use App\Models\Classe;

use Illuminate\Http\Request;
use App\Models\Eleve;

class EleveController extends Controller
{
    public function index()
    {
        $eleves = Eleve::with('classe')->get();
        return view('eleves.index', compact('eleves'));
        }
       public function create()
    {
        $classes = Classe::all();
        return view('eleves.create', compact('classes'));
    }
    public function edit(Eleve $eleve)
{
    $classes = Classe::all();
    return view('eleves.edit', compact('eleve', 'classes'));
}

public function update(Request $request, Eleve $eleve)
{
    $request->validate([
        'nom' => 'required',
        'prenom' => 'required',
        'date_naissance' => 'required|date',
        'classe_id' => 'required|exists:classes,id',
    ]);

    $eleve->update($request->all());

    return redirect()->route('eleves.index')->with('success', 'Élève mis à jour avec succès.');
}

public function destroy(Eleve $eleve)
{
    $eleve->delete();
    return redirect()->route('eleves.index')->with('success', 'Élève supprimé avec succès.');
}

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'date_naissance' => 'required|date',
            'classe_id' => 'required|exists:classes,id',
        ]);

        Eleve::create($request->all());

        return redirect()->route('eleves.index')->with('success', 'Élève ajouté avec succès.');
    }  
    //
}
