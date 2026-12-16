{{-- Modal de edição de criança (um só para a lista inteira).
     O botão "Editar" de cada linha guarda os dados da criança em atributos data-*;
     ao clicar, o JavaScript (resources/js/app.js) copia esses dados para os campos e abre o modal. --}}

@php 
    $reabrirModal = ($errors->any()) && old('crianca_id'); // Se houver erros de validação e o campo crianca_id estiver preenchido, reabre o modal

    $urlAtualizar = old('crianca_id') ? route('criancas.update', old('crianca_id')) : '#'; // Define a URL de atualização com base no ID da criança
@endphp
<dialog id="modal-editar" class="modal" aria-labelledby="modal-editar-titulo" @if ($reabrirModal)
    data-abrir-ao-carregar
@endif>
    <div class="modal-caixa">
        <div class="mb-5 flex items-center gap-3">
            <x-personagem nome="mamae-noel" pose="prancheta" tamanho="sm" />
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-berry">Lista do Papai Noel</p>
                <h2 id="modal-editar-titulo" class="text-2xl text-holly">Editar criança</h2>
            </div>
        </div>

        {{-- O action fica "#": o JavaScript troca pelo endereço da criança clicada --}}
        <form method="POST" action="{{ $urlAtualizar }}" data-form-editar autocomplete="off">
                @csrf
                @method('PUT')
                <input type="hidden" name="crianca_id" value="{{ old('crianca_id') }}" />
                <x-field label="Nome" name="nome" autocomplete="off" />
                <x-field label="Data de nascimento" name="data_nascimento" type="date" autocomplete="off" />
                <x-field label="Cidade" name="cidade" autocomplete="off" />

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" class="btn btn-alt" data-fechar-modal>Cancelar</button>
                <button type="submit" class="btn">Salvar</button>
            </div>
        </form>
    </div>
</dialog>
