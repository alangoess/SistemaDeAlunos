<?php

namespace App\Http\Controllers;
use App\Models\Escola;

use Illuminate\Http\Request;
use Inertia\Inertia;

class EscolaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $escola = Escola::all();
        return response()->json($escola);
        return Inertia::render('Cadastros/Index', [
            'escola' => $escola
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
            "nome" => "required",
        ]);

        $escola = Escola::create([
            "nome" => $request->nome,
        ]);

        return response()->json($escola);
        return redirect()->route('escola.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
