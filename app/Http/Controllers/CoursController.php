<?php

namespace App\Http\Controllers;
use App\Models\Enseignant;

use Illuminate\Http\Request;
use App\Models\Cours;

class CoursController extends Controller
{
 public function index()
    {
        $cours = Cours::with('enseignant')->get();
        return view('cours.index', compact('cours'));
    }

    public function create()
    {
        $enseignants = Enseignant::all();
        return view('cours.create', compact('enseignants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_cours' => 'required',
            'enseignant_id' => 'required|exists:enseignants,id',
        ]);

        Cours::create($request->all());

        return redirect()->route('cours.index')->with('success', 'Cours ajouté avec succès.');
    }

    public function edit(Cours $cour)
    {
        $enseignants = Enseignant::all();
        return view('cours.edit', compact('cour', 'enseignants'));
    }

    public function update(Request $request, Cours $cour)
    {
        $request->validate([
            'nom_cours' => 'required',
            'enseignant_id' => 'required|exists:enseignants,id',
        ]);

        $cour->update($request->all());

        return redirect()->route('cours.index')->with('success', 'Cours mis à jour avec succès.');
    }

    public function destroy(Cours $cour)
    {
        $cour->delete();
        return redirect()->route('cours.index')->with('success', 'Cours supprimé avec succès.');
    }
    //
}
