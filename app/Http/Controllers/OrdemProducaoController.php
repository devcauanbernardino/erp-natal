<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrdemProducao;

class OrdemProducaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ordens = OrdemProducao::with('carta.crianca')->oldest()->paginate(10)->withQueryString();
        return view('ordem-producao.index', compact('ordens'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OrdemProducao $ordemProducao)
    {
        $request->validate([
            'status' => 'required|in:fabricando,pronta',
        ]);

        $ordemProducao->update($request->only('status'));

        return redirect()->route('ordem-producao.index')->with('success', 'Status da ordem de produção atualizado com sucesso.');
    }
}
