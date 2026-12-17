<x-layout title="Carta de {{ $carta->crianca->nome ?? 'Criança' }}">
    <div class="mb-6">
        <a href="{{ route('cartas.index') }}" class="btn btn-alt">← Voltar</a>
    </div>

    <x-carta-papel :carta="$carta" />
</x-layout>
