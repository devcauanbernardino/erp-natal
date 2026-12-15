<x-layout title="Crianças">
    <x-hero imagem="oficina.png" titulo="Crianças" subtitulo="Quem está na lista do Papai Noel" foco="center 60%">
        <a href="{{ route('criancas.create') }}" class="btn btn-alt">+ Nova criança</a>
    </x-hero>

    <div class="card overflow-x-auto">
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
                        <td class="p-3 text-right">
                            <a href="" class="btn-acao">
                                {{-- Ícone de lápis --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                    <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>
                                </svg>
                                Editar
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-3 text-muted">Nenhuma criança cadastrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>
