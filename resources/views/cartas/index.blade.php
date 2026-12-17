<x-layout title="Cartas">
    <x-hero imagem="cartas.png" titulo="Cartas" subtitulo="Os pedidos que chegaram ao Polo Norte" foco="center 55%">
        <a href="#" class="btn btn-hero" data-abrir-modal="modal-nova-carta"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg> Nova carta</a>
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
                             <div class="flex justify-end gap-2">
                                 <a href="{{ route('cartas.show', $carta) }}" class="btn-acao">
                                     {{-- Ícone de envelope aberto --}}
                                     <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                         <path d="M3 10.5 12 4l9 6.5V19a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="m3 10.5 9 6 9-6"/>
                                     </svg>
                                     Abrir
                                 </a>

                                 {{-- data-confirmar-exclusao: abre o modal "Tem certeza?" antes de enviar --}}
                                 {{-- TODO (você): o action aponta para a rota que APAGA esta carta, e falta o @method com o verbo de apagar --}}
                                 <form action="{{ route('cartas.destroy', $carta) }}" method="POST"
                                       data-confirmar-exclusao="a carta de {{ $carta->crianca->nome ?? 'Criança' }}"
                                       data-confirmar-aviso="O pedido de {{ $carta->brinquedo }} sai da lista do Papai Noel. Isso não pode ser desfeito.">
                                     @csrf
                                     @method('DELETE')
                                     <button type="submit" class="btn-acao btn-acao-perigo">
                                         {{-- Ícone de lixeira --}}
                                         <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                             <path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                         </svg>
                                         Excluir
                                     </button>
                                 </form>
                             </div>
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

    {{-- Modal de cadastro (abre pelo botão "Nova carta") --}}
    @include('cartas.modal-nova')
</x-layout>
