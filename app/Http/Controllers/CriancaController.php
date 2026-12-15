<?php

namespace App\Http\Controllers;

use App\Models\Crianca;
use Illuminate\Http\Request;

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
        return view('criancas.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar os dados recebidos do formulário
        $validatedData = $request->validate([
            'nome' => 'required|string|max:255',
            'data_nascimento' => 'required|date',
            'cidade' => 'required|string|max:255',
        ]);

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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Crianca $crianca)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Crianca $crianca)
    {
        //
    }
}
