<?php

namespace App\Http\Controllers;

use App\Models\Escola;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with([
            'escola',
            'turma'
        ])->get();
        return Inertia::render('Cadastros/Index', [
            'users' => $users
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Cadastros/Create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

            $request->validate([
            "name" => "required",
            "email" => "required",
            "password" => "required",
            "escola_id" => "required",
            "turma_id" => "required",
        ]);

        $users = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => $request->password,
            "escola_id" => $request->escola_id,
            "turma_id" => $request->turma_id,
        ]);
        return redirect()->route('users.index');
        return response()->json($user);

        }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user = User::with([
            'escola',
            'turma'
        ])->find($user->id);
        return Inertia::render('Cadastros/Show', [
            'user' => $user
        ]);
        return response()->json($user);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
         return Inertia::render('Cadastros/Edit', [
            'user' => $user
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
            $request->validate([
            "name" => "required",
            "email" => "required",
            "password" => "required",
        ]);

        $user->update([
            "name" => $request->name,
            "email" => $request->email,
            "password" => $request->password,
        ]);

         return redirect()->route('users.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index');
    }
}
