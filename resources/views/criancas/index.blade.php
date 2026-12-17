<x-layout title="Crianças">
    <x-hero imagem="oficina.png" titulo="Crianças" subtitulo="Quem está na lista do Papai Noel" foco="center 60%">
        <a href="{{ route('criancas.create') }}" class="btn btn-hero" data-abrir-modal="modal-nova"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg> Nova criança</a>
    </x-hero>

    <div class="card overflow-x-auto">
        {{-- Busca por nome ou cidade (GET: o termo vai no endereço, ?busca=...) --}}
        <form method="GET" action="{{ route('criancas.index') }}" class="busca" role="search">
            <div class="busca-campo">
                <x-field label="Pesquisar" name="busca" icone="busca" value="{{ request('busca') }}" placeholder="Nome ou cidade" autocomplete="off" />
            </div>
            <button type="submit" class="btn">Buscar</button>
            @if (request('busca'))
                <a href="{{ route('criancas.index') }}" class="btn btn-alt">Limpar</a>
            @endif
        </form>
        <table class="w-full text-left">
            <thead class="border-b border-line text-sm text-muted">
                <tr>
                    <th class="p-3">Nome</th>
                    <th class="p-3">Nascimento</th>
                    <th class="p-3">Cidade</th>
                    <th class="p-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($criancas as $crianca)
                    <tr class="border-b border-line">
                        <td class="p-3">{{ $crianca->nome }}</td>
                        <td class="p-3">{{ $crianca->data_nascimento->format('d/m/Y') }}</td>
                        <td class="p-3">{{ $crianca->cidade }}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('criancas.edit', $crianca) }}" class="btn-acao" data-editar-crianca
                                   data-nome="{{ $crianca->nome }}"
                                   data-nascimento="{{ $crianca->data_nascimento->format('Y-m-d') }}"
                                   data-cidade="{{ $crianca->cidade }}"
                                   data-action="{{ route('criancas.update', $crianca) }}"
                                   data-id="{{ $crianca->id }}">
                                    {{-- Ícone de lápis --}}
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                        <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>
                                    </svg>
                                    Editar
                                </a>

                                {{-- data-confirmar-exclusao: abre o modal "Tem certeza?" antes de enviar --}}
                                <form action="{{ route('criancas.destroy', $crianca) }}" method="POST"
                                      data-confirmar-exclusao="{{ $crianca->nome }}"
                                      data-confirmar-aviso="As cartas e os pedidos ligados a esse cadastro também serão apagados. Isso não pode ser desfeito.">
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
                    <tr>
                        <td colspan="4" class="p-3 text-muted">
                            @if (request('busca'))
                                Nenhuma criança encontrada para “{{ request('busca') }}”.
                            @else
                                Nenhuma criança cadastrada.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{-- Paginação --}}
        <div class="mt-4">
            {{ $criancas->links() }}
        </div>
    </div>

    {{-- Modal de edição (abre pelo botão "Editar" de cada linha) --}}
    @include('criancas.modal-editar')

    {{-- Modal de cadastro (abre pelo botão "+ Nova criança") --}}
    @include('criancas.modal-nova')
</x-layout>
