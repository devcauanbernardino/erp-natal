<x-layout title="Criança">
    <h1 class="text-berry mb-6 text-3xl">Criança</h1>

    <form method="POST" action="{{ route('criancas.store') }}" class="card max-w-xl" autocomplete="off">
        @csrf
        <x-field label="Nome" name="nome" autocomplete="off" />
        <x-field label="Data de nascimento" name="data_nascimento" type="date" autocomplete="off" />
        <x-field label="Cidade" name="cidade" autocomplete="off" />

        <div class="flex gap-4">
            <button type="submit" class="btn">Salvar</button>
            <a href="{{ route('criancas.index') }}" class="btn btn-alt">Cancelar</a>
        </div>
    </form>
</x-layout>
