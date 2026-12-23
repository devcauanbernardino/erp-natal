<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Crianca;
use App\Models\Carta;
use App\Models\OrdemProducao;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $numeros =[
            'criancas' => Crianca::count(),
            'cartas_recebidas' => Carta::where('status', 'recebida')->count(),
            'cartas_aprovadas' => Carta::where('status', 'aprovada')->count(),
            'em_producao' => OrdemProducao::where('status', '!=', 'pronta')->count(),
            'na_fila' => OrdemProducao::where('status', 'na_fila')->count(),
            'fabricando' => OrdemProducao::where('status', 'fabricando')->count(),
            'prontas' => OrdemProducao::where('status', 'pronta')->count(),
        ];

        return view('dashboard', compact('numeros'));
    }
}
