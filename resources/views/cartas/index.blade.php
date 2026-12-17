<x-layout title="Cartas">
    <x-hero imagem="cartas.png" titulo="Cartas" subtitulo="Os pedidos que chegaram ao Polo Norte" foco="center 55%">
        <a href="#" class="btn btn-alt">+ Nova carta</a>
    </x-hero>

    <div class="card overflow-x-auto">
        <table class="w-full text-left">
            <thead class="border-b border-line text-sm text-muted">
                <tr>
                    <th class="p-3">Criança</th>
                    <th class="p-3">Brinquedo</th>
                    <th class="p-3">Ano</th>
                    <th class="p-3">Status</th>
                    <th class="p-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cartas as $carta) 
                    <tr class="border-b border-line">
                         <td class="p-3">{{ $carta->crianca->nome ?? 'Criança' }}</td>
                         <td class="p-3">{{ $carta->brinquedo }}</td>
                         <td class="p-3">{{ $carta->ano }}</td>
                         <td class="p-3">
                             <x-status-carta :status="$carta->status" />
                         </td>
                         <td class="p-3 text-right">
                             <a href="{{ route('cartas.show', $carta) }}" class="btn-acao">
                                 {{-- Ícone de envelope aberto --}}
                                 <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                     <path d="M3 10.5 12 4l9 6.5V19a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="m3 10.5 9 6 9-6"/>
                                 </svg>
                                 Abrir
                             </a>
                         </td>
                     </tr>
                @empty
                <tr class="border-b border-line">
                    <td colspan="5" class="p-3 text-center">
                        <x-estado-vazio personagem="noel" pose="lendo-carta" titulo="Nenhuma carta ainda">
                            <p class="text-muted">Quando uma criança enviar uma carta, ela aparecerá aqui.</p>
                        </x-estado-vazio>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{-- Paginação --}}
        <div class="mt-4">
            {{ $cartas->links() }}
        </div>
    </div>
</x-layout>
