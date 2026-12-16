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
    modal.returnValue = '';
    modal.showModal();

    modal.addEventListener('close', () => {
        if (modal.returnValue === 'confirmar') {
            formulario.submit(); // submit() não dispara o evento de novo, então não reabre o modal
        }
    }, { once: true });
});

// Clicar fora da caixa (no fundo escurecido) fecha o modal, como "Cancelar"
document.addEventListener('click', (evento) => {
    const modal = evento.target;
    if (modal instanceof HTMLDialogElement && modal.open) {
        modal.close('cancelar');
    }
});
