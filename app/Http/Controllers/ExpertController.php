<?php

namespace App\Http\Controllers;

use App\Models\Expert;
use Illuminate\Http\Request;

class ExpertController extends Controller
{

    public function index()
    {
        $experts = Expert::all();
        return view('experts.index', compact('experts'));
    }

    public function create()
    {
        return view('experts.create');
    }

    public function store(Request $request)
    {
        Expert::create($request->all());

        return redirect()->route('experts.index');
    }

}