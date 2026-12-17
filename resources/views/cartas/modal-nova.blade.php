{{-- Modal de cadastro de carta.
     Abre pelo botão "Nova carta" (atributo data-abrir-modal="modal-nova-carta").
     Toda carta nova nasce com o status "recebida" (default da migration), então não há campo de status. --}}
@php
    $reabrirNova = $errors->any();
@endphp
<dialog id="modal-nova-carta" class="modal" aria-labelledby="modal-nova-carta-titulo" @if ($reabrirNova) data-abrir-ao-carregar @endif>
    <div class="modal-caixa">
        <div class="mb-5 flex items-center gap-3">
            <x-personagem nome="noel" pose="lendo-carta" tamanho="sm" />
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-berry">Correio do Polo Norte</p>
                <h2 id="modal-nova-carta-titulo" class="text-2xl text-holly">Nova carta</h2>
            </div>
        </div>
        <form method="POST" action="{{ route('cartas.store') }}" autocomplete="off">
            @csrf
            <div class="mb-5">
                <label for="nova_crianca_id" class="mb-1.5 block text-sm font-semibold text-ink">Criança</label>
                <select id="nova_crianca_id" name="crianca_id"
                        @error('crianca_id') aria-invalid="true" aria-describedby="nova_crianca_id-erro" @enderror
                        @class(['input', 'input-erro' => $errors->has('crianca_id')])>
                    <option value="">Escolha a criança...</option>
                    @foreach ($criancas as $crianca)
                        <option value="{{ $crianca->id }}" @if (old('crianca_id') == $crianca->id) selected @endif>{{ $crianca->nome }}</option>
                    @endforeach
                </select>
                @error('crianca_id')
                    <p id="nova_crianca_id-erro" class="mt-1.5 text-sm font-semibold text-berry">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-x-4 sm:grid-cols-[1fr_8rem]">
                <x-field label="Brinquedo pedido" name="brinquedo" id="nova_brinquedo" />
                {{-- data-padrao: ao abrir o modal, o ano volta a ser o ano atual em vez de ficar vazio --}}
                <x-field label="Ano" name="ano" id="nova_ano" type="number" inputmode="numeric"
                         :value="date('Y')" data-padrao="{{ date('Y') }}" />
            </div>

            {{-- A mensagem é opcional --}}
            <div class="mb-5">
                <label for="nova_mensagem" class="mb-1.5 block text-sm font-semibold text-ink">
                    Mensagem <span class="font-normal text-muted">(opcional)</span>
                </label>
                <textarea id="nova_mensagem" name="mensagem" rows="4" maxlength="2000"
                          placeholder="Querido Papai Noel, ..."
                          @error('mensagem') aria-invalid="true" aria-describedby="nova_mensagem-erro" @enderror
                          @class(['input', 'input-erro' => $errors->has('mensagem')])>{{ old('mensagem') }}</textarea>
                @error('mensagem')
                    <p id="nova_mensagem-erro" class="mt-1.5 text-sm font-semibold text-berry">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" class="btn btn-alt" data-fechar-modal>Cancelar</button>
                <button type="submit" class="btn">Enviar carta</button>
            </div>
        </form>
    </div>
</dialog>
