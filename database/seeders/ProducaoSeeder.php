<?php

namespace Database\Seeders;

use App\Models\Carta;
use App\Models\OrdemProducao;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Dados fictícios para ver a oficina em movimento: muda o status de algumas
 * cartas "recebida" e cria as ordens de produção das aprovadas.
 *
 * Rodar: php artisan db:seed --class=ProducaoSeeder
 */
class ProducaoSeeder extends Seeder
{
    public function run(): void
    {
        // Já foi populado: não repete
        if (OrdemProducao::count() >= 12) {
            return;
        }

        $duendes = User::where('role', 'duende')->pluck('id');

        // Só mexe em cartas que ainda esperam decisão
        $cartas = Carta::where('status', 'recebida')->oldest('id')->take(20)->get()->shuffle();

        $cartas->splice(0, 5)->each->update(['status' => 'em_analise']);
        $cartas->splice(0, 3)->each->update(['status' => 'recusada']);

        // O que sobrou (12) é aprovado e vira ordem: 5 na fila, 3 fabricando, 4 prontas
        $status = ['na_fila', 'na_fila', 'na_fila', 'na_fila', 'na_fila',
            'fabricando', 'fabricando', 'fabricando',
            'pronta', 'pronta', 'pronta', 'pronta'];

        foreach ($cartas->values() as $i => $carta) {
            $carta->update(['status' => 'aprovada']);

            // As prontas chegaram antes; as da fila são as mais recentes
            $chegou = now()->subHours(($i + 1) * 5);

            $ordem = $carta->ordemProducao()->firstOrCreate();
            $ordem->forceFill([
                'status' => $status[$i],
                'duende_id' => $status[$i] === 'na_fila' ? null : $duendes->random(),
                'concluida_em' => $status[$i] === 'pronta' ? $chegou->copy()->addHours(4) : null,
                'created_at' => $chegou,
            ])->save();
        }
    }
}
