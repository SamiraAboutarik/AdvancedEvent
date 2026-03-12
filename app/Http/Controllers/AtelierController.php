<?php

namespace App\Http\Controllers;

use App\Models\Atelier;
use App\Models\Evenement;
use Illuminate\Http\Request;

class AtelierController extends Controller
{

    public function create()
    {
        $evenements = Evenement::all();
        return view('ateliers.create', compact('evenements'));
    }

    public function store(Request $request)
    {

        Atelier::create($request->all());

        return redirect()->back();
    }

}