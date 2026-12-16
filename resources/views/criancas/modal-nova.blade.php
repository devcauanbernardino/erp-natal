{{-- Modal de cadastro de criança.
     Abre pelo botão "+ Nova criança" (atributo data-abrir-modal="modal-nova"); sem JavaScript,
     o botão continua levando para a página de cadastro. --}}
@php 
    $reabrirNova = ($errors->any()) && !old('crianca_id'); // Se houver erros de validação e o campo crianca_id estiver vazio, reabre o modal
@endphp
<dialog id="modal-nova" class="modal" aria-labelledby="modal-nova-titulo" @if ($reabrirNova)
    data-abrir-ao-carregar
@endif>
    <div class="modal-caixa">
        <div class="mb-5 flex items-center gap-3">
            <x-personagem nome="noel" pose="lendo-carta" tamanho="sm" />
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-berry">Lista do Papai Noel</p>
                <h2 id="modal-nova-titulo" class="text-2xl text-holly">Nova criança</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('criancas.store') }}" autocomplete="off">
            @csrf
            <x-field label="Nome" name="nome" id="nova_nome" autocomplete="off" />
            <x-field label="Data de nascimento" name="data_nascimento" id="nova_data_nascimento" type="date" autocomplete="off" />
            <x-field label="Cidade" name="cidade" id="nova_cidade" autocomplete="off" />

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" class="btn btn-alt" data-fechar-modal>Cancelar</button>
                <button type="submit" class="btn">Cadastrar</button>
            </div>
        </form>
    </div>
</dialog>
