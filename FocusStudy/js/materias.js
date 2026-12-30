// O botão "Ver" mostra ou esconde a linha com as sessões da matéria
document.querySelectorAll('[data-sessoes]').forEach(botao => {
    const linha = document.getElementById('sessoes-' + botao.dataset.sessoes);
    botao.addEventListener('click', () => linha.classList.toggle('d-none'));
});
