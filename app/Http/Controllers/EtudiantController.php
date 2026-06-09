<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    // Afficher la liste des étudiants
    public function index()
    {
        $etudiants = Etudiant::all();
        return view('etudiants.index', compact('etudiants'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        return view('etudiants.create');
    }

    // Enregistrer un nouvel étudiant
    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'email'     => 'required|email|unique:etudiants',
            'telephone' => 'required|string|max:20',
            'filiere'   => 'required|string|max:255',
            'niveau'    => 'required|integer|min:1|max:5',
        ]);

        // Créer l'étudiant
        Etudiant::create($request->all());

        return redirect()->route('etudiants.index')
                         ->with('success', 'Étudiant ajouté avec succès !');
    }

    // Afficher un étudiant
    public function show(Etudiant $etudiant)
    {
        return view('etudiants.show', compact('etudiant'));
    }

    // Afficher le formulaire de modification
    public function edit(Etudiant $etudiant)
    {
        return view('etudiants.edit', compact('etudiant'));
    }

    // Mettre à jour un étudiant
    public function update(Request $request, Etudiant $etudiant)
    {
        $request->validate([
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'email'     => 'required|email|unique:etudiants,email,'.$etudiant->id,
            'telephone' => 'required|string|max:20',
            'filiere'   => 'required|string|max:255',
            'niveau'    => 'required|integer|min:1|max:5',
        ]);

        $etudiant->update($request->all());

        return redirect()->route('etudiants.index')
                         ->with('success', 'Étudiant modifié avec succès !');
    }

    // Supprimer un étudiant
    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();

        return redirect()->route('etudiants.index')
                         ->with('success', 'Étudiant supprimé !');
    }
}