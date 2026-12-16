<?php

namespace App\Http\Controllers;

use App\Models\Crianca;
use App\Http\Requests\CriancaRequest;

class CriancaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Listar todas as crianças cadastradas, ordenadas por nome e me traz na variavel $criancas
        $criancas = Crianca::orderBy('nome')->get();
        return view('criancas.index', compact('criancas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('criancas.form', ['crianca'=> new Crianca()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CriancaRequest $request)
    {
        // Validar os dados recebidos do formulário
        $validatedData = $request->validated();
        // Criar uma nova criança com os dados validados
        Crianca::create($validatedData);
        // Redirecionar para a lista de crianças com uma mensagem de sucesso
        return redirect()->route('criancas.index')->with('success', 'Criança cadastrada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Crianca $crianca)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Crianca $crianca)
    {
        return view('criancas.form', compact('crianca'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CriancaRequest $request, Crianca $crianca)
    {
        // Validar os dados recebidos do formulário
        $validatedData = $request->validated();
        // Atualizar a criança com os dados validados
        $crianca->update($validatedData);
        // Redirecionar para a lista de crianças com uma mensagem de sucesso
        return redirect()->route('criancas.index')->with('success', 'Criança atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Crianca $crianca)
    {
        // Deletar a criança
        $crianca->delete();
        // Redirecionar para a lista de crianças com uma mensagem de sucesso
        return redirect()->route('criancas.index')->with('success', 'Criança deletada com sucesso!');
    }
}
