import './bootstrap';

/*
 * Confirmação de exclusão
 * Formulários com data-confirmar-exclusao="Nome" não são enviados direto:
 * abrem o modal #modal-confirmacao e só seguem se a pessoa clicar em "Sim, excluir".
 */
document.addEventListener('submit', (evento) => {
    const formulario = evento.target;

    if (!formulario.matches('[data-confirmar-exclusao]')) return;

    const modal = document.getElementById('modal-confirmacao');
    if (!modal) return; // sem modal na página: deixa enviar normalmente

    evento.preventDefault();

    modal.querySelector('[data-modal-nome]').textContent = formulario.dataset.confirmarExclusao;
    // Aviso opcional do formulário (data-confirmar-aviso); sem ele, vale o texto padrão
    modal.querySelector('[data-modal-aviso]').textContent =
        formulario.dataset.confirmarAviso ?? 'Isso não pode ser desfeito.';
    modal.returnValue = '';
    modal.showModal();

    modal.addEventListener('close', () => {
        if (modal.returnValue === 'confirmar') {
            formulario.submit(); // submit() não dispara o evento de novo, então não reabre o modal
        }
    }, { once: true });
});

/*
 * Fundo claro / noturno
 * O botão [data-alternar-tema] troca a classe do <html> (tema-claro ↔ tema-escuro) e guarda a escolha.
 * Só a imagem de fundo muda (regras no fim de app.css).
 */
document.addEventListener('click', (evento) => {
    if (!evento.target.closest('[data-alternar-tema]')) return;

    const html = document.documentElement;
    const escuro = !html.classList.contains('tema-escuro');

    html.classList.toggle('tema-escuro', escuro);
    html.classList.toggle('tema-claro', !escuro);
    localStorage.setItem('tema', escuro ? 'escuro' : 'claro');
});

// Clicar fora da caixa (no fundo escurecido) fecha o modal, como "Cancelar"
document.addEventListener('click', (evento) => {
    const modal = evento.target;
    if (modal instanceof HTMLDialogElement && modal.open) {
        modal.close('cancelar');
    }
});

/*
 * Calendário próprio para os campos de data (input type="date" com a classe .input)
 * O calendário nativo do navegador não aceita CSS, então montamos um no estilo do sistema.
 * - O input original vira "hidden" e continua enviando a data no formato do banco (AAAA-MM-DD).
 * - Um input de texto visível mostra e aceita a data no formato brasileiro (dd/mm/aaaa).
 */
const MESES = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
const DIAS_SEMANA = ['D', 'S', 'T', 'Q', 'Q', 'S', 'S'];
const ICONE_CALENDARIO = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>';
const SETA = (d) => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true"><path d="${d}"/></svg>`;

const doisDigitos = (n) => String(n).padStart(2, '0');
const paraISO = (d) => `${d.getFullYear()}-${doisDigitos(d.getMonth() + 1)}-${doisDigitos(d.getDate())}`;
const paraBR = (d) => `${doisDigitos(d.getDate())}/${doisDigitos(d.getMonth() + 1)}/${d.getFullYear()}`;
const mesmoDia = (a, b) => a && b && a.toDateString() === b.toDateString();

function criarData(ano, mes, dia) {
    const d = new Date(ano, mes - 1, dia);
    // Recusa datas impossíveis, como 31/02
    return d.getFullYear() === ano && d.getMonth() === mes - 1 && d.getDate() === dia ? d : null;
}
const deISO = (texto) => {
    const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(texto || '');
    return m ? criarData(+m[1], +m[2], +m[3]) : null;
};
const deBR = (texto) => {
    const m = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(texto || '');
    return m ? criarData(+m[3], +m[2], +m[1]) : null;
};

function montarCalendario(original) {
    const visivel = document.createElement('input');
    visivel.type = 'text';
    visivel.inputMode = 'numeric';
    visivel.placeholder = 'dd/mm/aaaa';
    visivel.autocomplete = 'off';
    visivel.maxLength = 10;
    visivel.className = `${original.className} pr-12`;
    visivel.id = original.id;                       // o <label for="..."> passa a apontar para o campo visível
    ['aria-invalid', 'aria-describedby', 'required'].forEach((attr) => {
        if (original.hasAttribute(attr)) visivel.setAttribute(attr, original.getAttribute(attr));
    });
    original.removeAttribute('id');
    original.type = 'hidden';
    original.dataset.campoData = '';               // marca o campo escondido que guarda a data (AAAA-MM-DD)

    const botao = document.createElement('button');
    botao.type = 'button';
    botao.className = 'data-botao';
    botao.setAttribute('aria-label', 'Abrir calendário');
    botao.setAttribute('aria-expanded', 'false');
    botao.innerHTML = ICONE_CALENDARIO;

    const painel = document.createElement('div');
    painel.className = 'calendario';
    painel.hidden = true;
    painel.setAttribute('role', 'dialog');
    painel.setAttribute('aria-label', 'Escolher data');

    original.after(visivel, botao, painel);
    const caixa = original.parentElement;           // a div.relative do <x-field>

    let selecionada = deISO(original.value);
    let vista = new Date(selecionada || new Date());
    vista.setDate(1);
    if (selecionada) visivel.value = paraBR(selecionada);

    // Quando outro script muda o valor (ex.: o modal de edição), o campo visível acompanha
    original.addEventListener("change", () => {
        selecionada = deISO(original.value);
        visivel.value = selecionada ? paraBR(selecionada) : "";
        vista = new Date(selecionada || new Date());
        vista.setDate(1);
    });

    function definir(data) {
        selecionada = data;
        original.value = data ? paraISO(data) : '';
        visivel.value = data ? paraBR(data) : '';
    }

    function desenhar() {
        const anoAtual = new Date().getFullYear();
        const anos = [];
        for (let a = anoAtual + 1; a >= anoAtual - 100; a--) anos.push(a);

        const inicio = new Date(vista);
        inicio.setDate(1 - vista.getDay());         // começa no domingo da primeira semana
        const hoje = new Date();
        let dias = '';
        for (let i = 0; i < 42; i++) {
            const d = new Date(inicio);
            d.setDate(inicio.getDate() + i);
            const classes = ['calendario-dia'];
            if (d.getMonth() !== vista.getMonth()) classes.push('fora-do-mes');
            if (mesmoDia(d, hoje)) classes.push('hoje');
            if (mesmoDia(d, selecionada)) classes.push('selecionado');
            dias += `<button type="button" class="${classes.join(' ')}" data-dia="${paraISO(d)}"
                        aria-label="${d.getDate()} de ${MESES[d.getMonth()]} de ${d.getFullYear()}"
                        ${mesmoDia(d, selecionada) ? 'aria-pressed="true"' : ''}>${d.getDate()}</button>`;
        }

        painel.innerHTML = `
            <div class="calendario-topo">
                <button type="button" class="calendario-seta" data-acao="anterior" aria-label="Mês anterior">${SETA('M15 18l-6-6 6-6')}</button>
                <select class="calendario-select" data-acao="mes" aria-label="Mês">
                    ${MESES.map((m, i) => `<option value="${i}" ${i === vista.getMonth() ? 'selected' : ''}>${m}</option>`).join('')}
                </select>
                <select class="calendario-select" data-acao="ano" aria-label="Ano">
                    ${anos.map((a) => `<option value="${a}" ${a === vista.getFullYear() ? 'selected' : ''}>${a}</option>`).join('')}
                </select>
                <button type="button" class="calendario-seta" data-acao="proximo" aria-label="Próximo mês">${SETA('M9 18l6-6-6-6')}</button>
            </div>
            <div class="calendario-semana">${DIAS_SEMANA.map((d) => `<span>${d}</span>`).join('')}</div>
            <div class="calendario-grade">${dias}</div>
            <div class="calendario-rodape">
                <button type="button" class="calendario-link calendario-limpar" data-acao="limpar">Limpar</button>
                <button type="button" class="calendario-link" data-acao="hoje">Hoje</button>
            </div>`;
    }

    function abrir() {
        const digitada = deBR(visivel.value);
        if (digitada) { vista = new Date(digitada); vista.setDate(1); }
        desenhar();
        painel.hidden = false;
        botao.setAttribute('aria-expanded', 'true');
        // Se o calendário passar do fim da janela, rola a página até ele aparecer inteiro
        painel.scrollIntoView({ block: "nearest", behavior: "smooth" });
        (painel.querySelector('.selecionado') || painel.querySelector('.hoje:not(.fora-do-mes)') || painel.querySelector('.calendario-dia:not(.fora-do-mes)'))?.focus();
    }

    function fechar(devolverFoco = true) {
        if (painel.hidden) return;
        painel.hidden = true;
        botao.setAttribute('aria-expanded', 'false');
        if (devolverFoco) visivel.focus();
    }

    botao.addEventListener('click', () => (painel.hidden ? abrir() : fechar()));

    painel.addEventListener('click', (evento) => {
        const dia = evento.target.closest('[data-dia]');
        if (dia) { definir(deISO(dia.dataset.dia)); fechar(); return; }

        const acao = evento.target.closest('button[data-acao]')?.dataset.acao;
        if (acao === 'anterior') { vista.setMonth(vista.getMonth() - 1); desenhar(); painel.querySelector('[data-acao=anterior]').focus(); }
        if (acao === 'proximo') { vista.setMonth(vista.getMonth() + 1); desenhar(); painel.querySelector('[data-acao=proximo]').focus(); }
        if (acao === 'limpar') { definir(null); fechar(); }
        if (acao === 'hoje') { definir(new Date()); fechar(); }
    });

    painel.addEventListener('change', (evento) => {
        const acao = evento.target.dataset.acao;
        if (acao === 'mes') vista.setMonth(+evento.target.value);
        if (acao === 'ano') vista.setFullYear(+evento.target.value);
        desenhar();
        painel.querySelector(`[data-acao=${acao}]`)?.focus();
    });

    // Setas do teclado andam pelos dias; Esc fecha
    painel.addEventListener('keydown', (evento) => {
        if (evento.key === 'Escape') { evento.preventDefault(); fechar(); return; }
        const passos = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 }[evento.key];
        const atual = evento.target.closest('[data-dia]');
        if (!passos || !atual) return;
        evento.preventDefault();
        const destino = deISO(atual.dataset.dia);
        destino.setDate(destino.getDate() + passos);
        if (destino.getMonth() !== vista.getMonth()) { vista = new Date(destino); vista.setDate(1); desenhar(); }
        painel.querySelector(`[data-dia="${paraISO(destino)}"]`)?.focus();
    });

    // Digitando: coloca as barras sozinho (07062022 → 07/06/2022)
    visivel.addEventListener('input', () => {
        const n = visivel.value.replace(/\D/g, '').slice(0, 8);
        visivel.value = [n.slice(0, 2), n.slice(2, 4), n.slice(4)].filter(Boolean).join('/');
        const data = deBR(visivel.value);
        original.value = data ? paraISO(data) : '';
        selecionada = data;
    });
    visivel.addEventListener('keydown', (evento) => {
        if (evento.key === 'ArrowDown' && evento.altKey) { evento.preventDefault(); abrir(); }
        if (evento.key === 'Escape') fechar();
    });

    // Clicar fora fecha
    document.addEventListener('mousedown', (evento) => {
        if (!caixa.contains(evento.target)) fechar(false);
    });
}

document.querySelectorAll('input[type="date"].input').forEach(montarCalendario);

/*
 * Modal de edição de criança
 * O botão "Editar" precisa ter: data-editar-crianca, data-action (endereço do update)
 * e os dados da criança: data-nome, data-nascimento (AAAA-MM-DD) e data-cidade.
 * Sem esses dados (ou sem JavaScript), o botão continua sendo um link normal para a página de edição.
 */
document.addEventListener('click', (evento) => {
    const botao = evento.target.closest('[data-editar-crianca]');
    const modal = document.getElementById('modal-editar');
    const form = modal?.querySelector('[data-form-editar]');
    if (!botao || !form || !botao.dataset.action) return;

    evento.preventDefault();
    form.action = botao.dataset.action;
    limparErros(form);   // tira avisos que sobraram de outro formulário

    const valores = {
        nome: botao.dataset.nome,
        data_nascimento: botao.dataset.nascimento,
        cidade: botao.dataset.cidade,
        crianca_id: botao.dataset.id,
    };
    for (const [campo, valor] of Object.entries(valores)) {
        const input = form.querySelector(`[name="${campo}"]`);
        if (!input) continue;
        input.value = valor ?? '';
        input.dispatchEvent(new Event('change'));   // avisa o calendário para mostrar a data nova
    }

    modal.showModal();
});

// Botões com data-fechar-modal fecham o modal em que estão
document.addEventListener('click', (evento) => {
    const botao = evento.target.closest('[data-fechar-modal]');
    if (botao) botao.closest('dialog')?.close('cancelar');
});
/*
 * Botões/links com data-abrir-modal="id-do-modal" abrem aquele <dialog> (ex.: "+ Nova criança").
 * Ao abrir pelo clique, o formulário começa limpo: sem valores nem avisos que sobraram de
 * outro formulário da página (o old() e o $errors valem para todos os campos com o mesmo name).
 */
document.addEventListener('click', (evento) => {
    const botao = evento.target.closest('[data-abrir-modal]');
    const modal = botao && document.getElementById(botao.dataset.abrirModal);
    if (!modal) return;

    evento.preventDefault();
    const form = modal.querySelector('form');
    if (form) {
        // Campos de texto voltam ao valor padrão (data-padrao, ex.: o ano atual) ou ficam vazios;
        // selects voltam para a primeira opção ("Escolha...").
        form.querySelectorAll('input:not([type="hidden"]), input[data-campo-data], textarea').forEach((campo) => {
            campo.value = campo.dataset.padrao ?? '';
        });
        form.querySelectorAll('select').forEach((select) => { select.selectedIndex = 0; });
        form.querySelectorAll('input[data-campo-data]').forEach((input) => input.dispatchEvent(new Event('change')));
        limparErros(form);
    }
    modal.showModal();
    modal.querySelector('input:not([type="hidden"]), select, textarea')?.focus();
});

// Tira os avisos de erro (texto vermelho e borda) de um formulário
function limparErros(form) {
    form.querySelectorAll('[id$="-erro"]').forEach((aviso) => aviso.remove());
    form.querySelectorAll('.input-erro').forEach((campo) => campo.classList.remove('input-erro'));
    form.querySelectorAll('[aria-invalid]').forEach((campo) => campo.removeAttribute('aria-invalid'));
}


// Se a página voltou com erro de validação, o modal marcado com data-abrir-ao-carregar já abre sozinho
document.querySelectorAll('dialog[data-abrir-ao-carregar]').forEach((modal) => modal.showModal());
