// Mostra ou esconde as anotações de cada matéria
function toggleAnotacoes(id) {
    document.getElementById('anotacoes-' + id).classList.toggle('d-none');
}

document.querySelectorAll('[data-anotacoes]').forEach(botao => {
    botao.addEventListener('click', () => toggleAnotacoes(botao.dataset.anotacoes));
});
