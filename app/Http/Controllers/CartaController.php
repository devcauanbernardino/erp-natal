<?php

namespace App\Http\Controllers;

use App\Models\Carta;
use Illuminate\Http\Request;
use App\Http\Requests\CartaRequest;
use App\Models\Crianca;

class CartaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cartas = Carta::with('crianca')->latest()->paginate(10)->withQueryString(); // Paginação de 10 por página
        $criancas = Crianca::orderBy('nome')->get(); // Obter todas as crianças para o filtro
        return view('cartas.index', compact('cartas', 'criancas'));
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
    public function store(CartaRequest $cartaRequest)
    {
        $carta = Carta::create($cartaRequest->validated());
        return redirect()->route('cartas.show', $carta)->with('success', 'Carta criada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Carta $carta)
    {
        return view('cartas.show', compact('carta'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Carta $carta)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Carta $carta)
    {
        $dados = $request->validate([
            'status' => 'required|in:recebida,em_analise,aprovada,recusada',
        ]);

        $carta->update($dados);

        if ($carta->status === 'aprovada') {
            // Se a carta for aprovada, criar uma ordem de produção
            $carta->ordemProducao()->firstOrCreate();
        } else {
            // Se a carta não for aprovada, deletar a ordem de produção associada, se existir
            if ($carta->ordemProducao) {
                $carta->ordemProducao->delete();
            }
        }
        
        return redirect()->route('cartas.show', $carta)->with('success', 'Status da carta atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carta $carta)
    {
        $carta->delete();
        return redirect()->route('cartas.index')->with('success', 'Carta deletada com sucesso.');
    }
}
