<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::latest()->paginate(5);
        return view('users.index', compact('users'))->with(request()->input('page'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar os dados
        $request->validate([
            'ID' => 'required|integer',
            'nome' => 'required|string|max:255',
            'email' => 'required|integer',
            'role' => 'required|string|max:255',
        ]);

        // Criar nova Disciplina na base de dados
        User::create($request->all());

        // Redirecionar com mensagem de sucesso
        return redirect()->route('users.index')
            ->with('success', 'utelizador criada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $users)
    {
        // Validar os dados
        $request->validate([
            'ID' => 'required|integer',
            'nome' => 'required|string|max:255',
            'email' => 'required|integer',
            'role' => 'required|string|max:255',
        ]);

        // Atualizar a Disciplina na base de dados
        $disciplina->update($request->all());

        // Redirecionar com mensagem de sucesso
        return redirect()->route('users.index')
            ->with('success', 'utelizador atualizada com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $users)
    {
        $users->delete();

        return redirect()->route('disciplinas.index')
            ->with('success', 'utelizador eliminada com sucesso.');
    }
}
