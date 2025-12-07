<?php

namespace App\Http\Controllers;

use App\Models\Disciplina;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DisciplinaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $disciplinas = Disciplina::latest()->paginate(5);
        return view('disciplinas.index', compact('disciplinas'))->with(request()->input('page'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('disciplinas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar os dados
        $request->validate([
            'codigo' => 'required|integer',
            'nome' => 'required|string|max:255',
            'carga_horaria' => 'required|integer',
            'tipo' => 'required|string|max:255',
        ]);

        // Criar nova Disciplina na base de dados
        Disciplina::create($request->all());

        // Redirecionar com mensagem de sucesso
        return redirect()->route('disciplinas.index')
            ->with('success', 'Disciplina criada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Disciplina $disciplina)
    {
        return view('disciplinas.show', compact('disciplina'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Disciplina $disciplina)
    {
        return view('disciplinas.edit', compact('disciplina'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Disciplina $disciplina)
    {
        // Validar os dados
        $request->validate([
            'codigo' => 'required|integer',
            'nome' => 'required|string|max:255',
            'carga_horaria' => 'required|integer',
            'tipo' => 'required|string|max:255',
        ]);

        // Atualizar a Disciplina na base de dados
        $disciplina->update($request->all());

        // Redirecionar com mensagem de sucesso
        return redirect()->route('disciplinas.index')
            ->with('success', 'Disciplina atualizada com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Disciplina $disciplina)
    {
        $disciplina->delete();

        return redirect()->route('disciplinas.index')
            ->with('success', 'Disciplina eliminada com sucesso.');
    }
}
