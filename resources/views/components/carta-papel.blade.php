{{-- Uma carta aberta, escrita sobre a imagem do papel (estilos .carta-papel em app.css).
     Uso: <x-carta-papel :carta="$carta" />
     Precisa da criança da carta ($carta->crianca): no controller, prefira Carta::with('crianca').
     A imagem vem em duas partes (cores em JPG + transparência em PNG) para ficar leve. --}}
@props(['carta'])

<article {{ $attributes->merge(['class' => 'carta-papel']) }}
         style="--carta-papel: url('{{ asset('images/carta-papel.jpg') }}'); --carta-mascara: url('{{ asset('images/carta-papel-mascara.png') }}');"
         aria-label="Carta de {{ $carta->crianca?->nome }}">
    <div class="carta-folha">
        {{-- Carimbo do Correio do Polo Norte --}}
        <div class="carta-carimbo" aria-hidden="true">
            <span class="carta-carimbo-topo">Correio do</span>
            <span class="carta-carimbo-meio">Polo Norte</span>
            <span class="carta-carimbo-ano">{{ $carta->ano }}</span>
        </div>

        <p class="carta-data">{{ $carta->crianca?->cidade }}, {{ $carta->created_at?->translatedFormat('d \d\e F') }}</p>

        <p class="carta-texto">{{ $carta->mensagem ?: 'Querido Papai Noel, ...' }}</p>

        <p class="carta-pedido">
            Meu pedido: <span class="carta-pedido-brinquedo">{{ $carta->brinquedo }}</span>
            {{-- Presentinho "desenhado à caneta" pela criança, no lugar do emoji --}}
            <svg class="carta-pedido-desenho" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.2 10.3h15.4l-.3 3.1H4.6z"/><path d="M5.3 13.5l.4 6.6h12.6l.5-6.7"/><path d="M12 10.4v9.6"/><path d="M12 10.2c-1.6-3.4-5.2-4.3-5.6-2.3-.3 1.7 3 2.3 5.6 2.3z"/><path d="M12 10.2c1.4-3.3 5-4.4 5.5-2.4.4 1.6-2.9 2.4-5.5 2.4z"/></svg>
        </p>

        <p class="carta-assinatura">
            Com carinho,<br>
            <span class="carta-assinatura-nome">{{ $carta->crianca?->nome }}</span> ♥
        </p>
    </div>
</article>
