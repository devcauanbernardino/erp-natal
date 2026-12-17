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
            Meu pedido: <span class="carta-pedido-brinquedo">{{ $carta->brinquedo }}</span> 🎁
        </p>

        <p class="carta-assinatura">
            Com carinho,<br>
            <span class="carta-assinatura-nome">{{ $carta->crianca?->nome }}</span> ♥
        </p>
    </div>
</article>
