<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $numeros =[
            'criancas' => \App\Models\Crianca::count(),
            'cartas_recebidas' => \App\Models\Carta::where('status', 'recebida')->count(),
            'cartas_aprovadas' => \App\Models\Carta::where('status', 'aprovada')->count(),
            'em_producao' => \App\Models\Carta::where('status', 'em_producao')->count(),
            'na_fila' => \App\Models\Carta::where('status', 'na_fila')->count(),
            'fabricando' => \App\Models\Carta::where('status', 'fabricando')->count(),
            'prontas' => \App\Models\Carta::where('status', 'prontas')->count(),
        ];

        return view('dashboard', compact('numeros'));
    }
}
