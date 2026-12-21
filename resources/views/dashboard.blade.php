@php
    $usuario = auth()->user();
@endphp
<x-layout title="Início">
    {{-- Boas-vindas --}}
    <section class="card mb-8 flex flex-col items-center gap-6 md:flex-row">
        <x-personagem :nome="$usuario->personagem" pose="acenando" tamanho="lg" />
        <div>
            <p class="font-semibold uppercase tracking-[0.2em] text-berry text-xs">Bem-vindo de volta</p>
            <h1 class="mb-2 text-4xl">Ho ho ho! {{ $usuario->name }}</h1>
            <p class="text-muted">Veja como anda a oficina hoje.</p>
        </div>
    </section>

    {{-- Resumo da oficina: só números, a navegação fica no menu do topo.
         TODO (você): os valores vêm de um array $numeros mandado pelo controller. --}}
    <h2 class="titulo-secao">A oficina em números</h2>

    @if (in_array($usuario->role, ['noel', 'mamae_noel']))
        {{-- Papai Noel e Mamãe Noel: crianças, cartas e produção --}}
        <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-numero :valor="$numeros['criancas'] ?? null" rotulo="Crianças" detalhe="cadastradas" cor="holly">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><circle cx="17.5" cy="9" r="2.5"/><path d="M16 14.2a5 5 0 0 1 6 4.8"/></svg>
            </x-numero>

            <x-numero :valor="$numeros['cartas_recebidas'] ?? null" rotulo="Cartas" detalhe="esperando decisão" cor="gold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/></svg>
            </x-numero>

            <x-numero :valor="$numeros['cartas_aprovadas'] ?? null" rotulo="Aprovadas" detalhe="pedidos aceitos" cor="holly">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8 12.5 2.8 2.8L16.5 9.5"/></svg>
            </x-numero>

            <x-numero :valor="$numeros['em_producao'] ?? null" rotulo="Em produção" detalhe="na oficina dos duendes" cor="berry">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="10" width="18" height="11" rx="1.5"/><path d="M12 10v11M3 14h18"/><path d="M12 10c-1.5-3.5-5.5-4-5.5-1.5S10 10 12 10Zm0 0c1.5-3.5 5.5-4 5.5-1.5S14 10 12 10Z"/></svg>
            </x-numero>
        </div>
    @else
        {{-- Duende: só o que é da produção --}}
        <div class="mb-8 grid gap-4 sm:grid-cols-3">
            <x-numero :valor="$numeros['na_fila'] ?? null" rotulo="Na fila" detalhe="esperando um duende" cor="gold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </x-numero>

            <x-numero :valor="$numeros['fabricando'] ?? null" rotulo="Fabricando" detalhe="na bancada agora" cor="berry">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3.5 17.5a1.4 1.4 0 0 0 2 2l5.8-5.8a4 4 0 0 0 5.4-5.4l-2.4 2.4-2-2 2.4-2.4Z"/></svg>
            </x-numero>

            <x-numero :valor="$numeros['prontas'] ?? null" rotulo="Prontas" detalhe="presentes embrulhados" cor="holly">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="10" width="18" height="11" rx="1.5"/><path d="M12 10v11M3 14h18"/><path d="M12 10c-1.5-3.5-5.5-4-5.5-1.5S10 10 12 10Zm0 0c1.5-3.5 5.5-4 5.5-1.5S14 10 12 10Z"/></svg>
            </x-numero>
        </div>
    @endif
</x-layout>
