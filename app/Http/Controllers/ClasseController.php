<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classe;

class ClasseController extends Controller
{
    public function index()
    {
        $classes = Classe::with('enseignant')->get(); // Charge aussi les données de l'enseignant
        return view('classes.index', compact('classes'));
    }
    public function create()
    {
        $enseignants = Enseignant::all();
        return view('classes.create', compact('enseignants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_classe' => 'required|unique:classes,nom_classe',
            'enseignant_id' => 'nullable|exists:enseignants,id',
        ]);

        Classe::create($request->all());

        return redirect()->route('classes.index')->with('success', 'Classe ajoutée avec succès.');
    }

    public function edit(Classe $classe)
    {
        $enseignants = Enseignant::all();
        return view('classes.edit', compact('classe', 'enseignants'));
    }

    public function update(Request $request, Classe $classe)
    {
        $request->validate([
            'nom_classe' => 'required|unique:classes,nom_classe,' . $classe->id,
            'enseignant_id' => 'nullable|exists:enseignants,id',
        ]);

        $classe->update($request->all());

        return redirect()->route('classes.index')->with('success', 'Classe mise à jour avec succès.');
    }

    public function destroy(Classe $classe)
    {
        $classe->delete();

        return redirect()->route('classes.index')->with('success', 'Classe supprimée avec succès.');
    }
    //
}
