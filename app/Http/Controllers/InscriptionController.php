<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use App\Models\Participant;
use App\Models\Evenement;
use Illuminate\Http\Request;

class InscriptionController extends Controller
{

    public function create()
    {
        $participants = Participant::all();
        $evenements = Evenement::all();

        return view('inscriptions.create', compact('participants','evenements'));
    }

    public function store(Request $request)
    {

        Inscription::create($request->all());

        return redirect()->back();
    }

}