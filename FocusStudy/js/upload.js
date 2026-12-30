// Confere o arquivo da matéria assim que ele é escolhido: primeiro o tipo, depois o tamanho.
// O servidor repete as verificações ao salvar.
const campoArquivo = document.getElementById('conteudo');
const erroArquivo  = document.getElementById('conteudo-erro');

function erroDoArquivo(arquivo) {
    const extensoes = campoArquivo.accept.split(',');
    const ponto     = arquivo.name.lastIndexOf('.');
    const extensao  = ponto > 0 ? arquivo.name.slice(ponto).toLowerCase() : '';

    if (!extensoes.includes(extensao)) {
        return campoArquivo.dataset.erroTipo;
    }
    if (arquivo.size > Number(campoArquivo.dataset.limite)) {
        return campoArquivo.dataset.erroTamanho;
    }
    return '';
}

function conferirArquivo() {
    const arquivo = campoArquivo.files[0];
    const erro    = arquivo ? erroDoArquivo(arquivo) : '';

    // Com uma mensagem definida, o navegador não envia o formulário
    campoArquivo.setCustomValidity(erro);
    campoArquivo.classList.toggle('is-invalid', erro !== '');
    erroArquivo.textContent = erro;
}

campoArquivo.addEventListener('change', conferirArquivo);
conferirArquivo();
