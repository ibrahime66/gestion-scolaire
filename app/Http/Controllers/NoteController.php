<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\Eleve;
use App\Models\Cours;


class NoteController extends Controller
{
public function create()
    {
        $eleves = Eleve::all();
        $cours = Cours::all();
        return view('notes.create', compact('eleves', 'cours'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
            'cours_id' => 'required|exists:cours,id',
            'note' => 'required|numeric|min:0|max:20',
        ]);

        Note::create($request->all());

        return redirect()->back()->with('success', 'Note ajoutée avec succès.');
    }
    //
}
