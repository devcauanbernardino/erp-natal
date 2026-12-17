{{-- Modal de confirmação de exclusão (um só por página, fica no layout).
     Qualquer formulário com o atributo data-confirmar-exclusao="Nome do item" abre este modal
     antes de enviar. A lógica de abrir/fechar fica em resources/js/app.js. --}}
<dialog id="modal-confirmacao" class="modal" aria-labelledby="modal-confirmacao-titulo">
    {{-- A caixa ocupa todo o <dialog>: clique fora dela cai no fundo e fecha o modal --}}
    <div class="modal-caixa">
        <div class="flex flex-col items-center text-center">
            <x-personagem nome="noel" pose="apagando" tamanho="md" class="-mt-2 mb-2" />

            <h2 id="modal-confirmacao-titulo" class="mb-2 text-2xl text-holly">Tem certeza?</h2>

            <p class="text-ink">
                Você vai excluir <strong data-modal-nome class="text-berry"></strong> da lista.
            </p>
            {{-- O formulário pode trocar este aviso com data-confirmar-aviso="..." --}}
            <p class="mt-1 text-sm text-muted" data-modal-aviso>Isso não pode ser desfeito.</p>
        </div>

        {{-- method="dialog": os botões só fecham o modal e informam a escolha (returnValue) --}}
        <form method="dialog" class="mt-6 flex justify-center gap-3">
            <button type="submit" value="cancelar" class="btn btn-alt" autofocus>Cancelar</button>
            <button type="submit" value="confirmar" class="btn">Sim, excluir</button>
        </form>
    </div>
</dialog>
