<x-layout title="Carta de {{ $carta->crianca->nome ?? 'Criança' }}">
    <div class="mb-6">
        <a href="{{ route('cartas.index') }}" class="link-voltar"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg> Voltar para as cartas</a>
    </div>

    <x-carta-papel :carta="$carta" />
    <form action="{{ route('cartas.update', $carta) }}" method="POST" class="card carta-decisao">
        @csrf
        @method('PATCH')

        <div class="carta-decisao-campo">
            <label for="status" class="mb-1.5 block text-sm font-semibold text-ink">Decisão do Papai Noel</label>
            <select name="status" id="status" class="input @error('status') input-erro @enderror">
                <option value="recebida" {{ $carta->status === 'recebida' ? 'selected' : '' }}>Recebida</option>
                <option value="em_analise" {{ $carta->status === 'em_analise' ? 'selected' : '' }}>Em análise</option>
                <option value="aprovada" {{ $carta->status === 'aprovada' ? 'selected' : '' }}>Aprovada</option>
                <option value="recusada" {{ $carta->status === 'recusada' ? 'selected' : '' }}>Recusada</option>
            </select>
            @error('status')
                <p class="mt-1.5 text-sm font-semibold text-berry">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn">Salvar</button>
    </form>
</x-layout>
