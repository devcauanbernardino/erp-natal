<x-layout title="Produção">
    <x-hero imagem="duendes.png" titulo="Produção" subtitulo="A fila de brinquedos da oficina dos duendes" foco="center 45%" />

    @if ($ordens->isEmpty())
        <x-estado-vazio personagem="duende" pose="prancheta" titulo="Nenhum brinquedo na fila">
            Quando o Papai Noel aprovar uma carta, o pedido aparece aqui.
        </x-estado-vazio>
    @else
        <div class="card overflow-x-auto">
            <table class="w-full text-left">
                <thead class="border-b border-line text-sm text-muted">
                    <tr>
                        <th class="p-3">Brinquedo</th>
                        <th class="p-3">Para</th>
                        <th class="p-3">Chegou</th>
                        <th class="p-3">Status</th>
                        <th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ordens as $ordem)
                        <tr class="border-b border-line">
                            <td class="p-3">{{ $ordem->carta->brinquedo }}</td>
                            <td class="p-3">{{ $ordem->carta->crianca->nome }}</td>
                            <td class="p-3">{{ $ordem->created_at->diffForHumans() }}</td>
                            <td class="p-3"><x-status-ordem :status="$ordem->status" /></td>
                            <td class="p-3 text-right">
                                {{-- O botão clicado manda o próximo status: na fila > fabricando > pronta --}}
                                @if ($ordem->status !== 'pronta')
                                    <form method="POST" action="{{ route('ordem-producao.update', $ordem) }}">
                                        @csrf
                                        @method('PATCH')
                                        @if ($ordem->status === 'na_fila')
                                            <button type="submit" name="status" value="fabricando" class="btn-acao">Pegar ordem</button>
                                        @else
                                            <button type="submit" name="status" value="pronta" class="btn-acao">Marcar como pronta</button>
                                        @endif
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                {{ $ordens->links() }}
            </div>
        </div>
    @endif
</x-layout>
