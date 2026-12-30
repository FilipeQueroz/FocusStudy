// Cronômetro da sessão de estudo. O formulário tem três etapas: parado, contando e salvando.
const formulario = document.getElementById('cronometro');
const botao = nome => document.getElementById('btn-' + nome);
let segundos = 0;
let relogio  = null; // null enquanto o tempo está parado

// Mostra só os elementos da etapa atual e trava a matéria enquanto o tempo corre
function mudarEtapa(etapa) {
    formulario.querySelectorAll('[data-etapa]').forEach(elemento => {
        elemento.classList.toggle('d-none', elemento.dataset.etapa !== etapa);
    });
    formulario.materia_id.disabled = etapa !== 'parado';
}

// Liga ou desliga a contagem
function contar(ligar) {
    clearInterval(relogio);
    relogio = ligar ? setInterval(() => mostrarTempo(segundos + 1), 1000) : null;
    botao('pause').textContent = ligar ? 'Pausar' : 'Continuar';
}

function mostrarTempo(novo) {
    segundos = novo;
    const partes = [Math.floor(segundos / 60), segundos % 60];
    document.getElementById('tempo').textContent = partes.map(n => String(n).padStart(2, '0')).join(':');
}

// Sem matérias cadastradas, o cronômetro não existe na página
if (formulario) {
    botao('start').addEventListener('click', () => { mudarEtapa('contando'); contar(true); });
    botao('pause').addEventListener('click', () => contar(relogio === null));
    botao('stop').addEventListener('click', () => {
        contar(false);
        formulario.duracao_min.value = Math.max(1, Math.floor(segundos / 60)); // no mínimo 1 minuto
        mudarEtapa('salvando');
    });
    // Campos desativados não são enviados, então a matéria é liberada na hora de salvar
    formulario.addEventListener('submit', () => { formulario.materia_id.disabled = false; });
    botao('cancel').addEventListener('click', () => { mostrarTempo(0); mudarEtapa('parado'); });
}
