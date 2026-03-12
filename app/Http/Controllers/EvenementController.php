<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Expert;
use Illuminate\Http\Request;

class EvenementController extends Controller
{

    // afficher tous les evenements
public function index(Request $request)
{
    $experts = Expert::all();

    $evenements = Evenement::with('expert')
        ->when($request->expert_id, function ($query) use ($request) {
            $query->where('expert_id', $request->expert_id);
        })
        ->get();

    return view('evenements.index', compact('evenements','experts'));
}


    // afficher formulaire creation
    public function create()
    {
        $experts = Expert::all();

        return view('evenements.create', compact('experts'));
    }


    // enregistrer evenement
    public function store(Request $request)
    {

        $request->validate([
            'theme' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'description' => 'required|string',
            'cout_journalier' => 'required|numeric|min:0',
            'expert_id' => 'required|exists:experts,id'
        ]);

        Evenement::create($request->all());


        return redirect()->route('evenements.index')
                ->with('success','Evenement ajouté avec succès');
    }


    // afficher un evenement
    public function show($id)
    {
        $evenement = Evenement::with('expert','ateliers')->findOrFail($id);

        return view('evenements.show', compact('evenement'));
    }


    // formulaire modification
    public function edit($id)
    {
        $evenement = Evenement::findOrFail($id);
        $experts = Expert::all();

        return view('evenements.edit', compact('evenement','experts'));
    }


    // update evenement
    public function update(Request $request, $id)
    {

        $request->validate([
            'theme' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'description' => 'required|string',
            'cout_journalier' => 'required|numeric|min:0',
            'expert_id' => 'required|exists:experts,id'
        ]);

        $evenement = Evenement::findOrFail($id);

        $evenement->update($request->all());

        return redirect()->route('evenements.index')
                ->with('success','Evenement modifié avec succès');
    }


    // supprimer evenement
    public function destroy($id)
    {
        $evenement = Evenement::findOrFail($id);

        $evenement->delete();

        return redirect()->route('evenements.index')
                ->with('success','Evenement supprimé avec succès');
    }


}


