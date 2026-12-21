{{-- Cartão de resumo com um número grande (não é link).
     Uso: <x-numero :valor="20" rotulo="Crianças" detalhe="cadastradas" cor="holly">...ícone svg...</x-numero> --}}
@props(['valor' => null, 'rotulo', 'detalhe' => null, 'cor' => 'holly'])

<div {{ $attributes->merge(['class' => "card numero numero-{$cor}"]) }}>
    <span class="numero-icone" aria-hidden="true">{{ $slot }}</span>

    <div class="min-w-0">
        {{-- Enquanto o controller não manda o número, mostra um traço --}}
        <p class="numero-valor">{{ $valor ?? '—' }}</p>
        <p class="numero-rotulo">{{ $rotulo }}</p>
        @if ($detalhe)
            <p class="numero-detalhe">{{ $detalhe }}</p>
        @endif
    </div>
</div>
