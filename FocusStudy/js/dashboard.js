// Cronômetro da sessão de estudo
const el = id => document.getElementById(id);
let interval, seconds = 0, running = false;

function setVisible(ids, visible) {
    ids.forEach(id => el(id).classList.toggle('d-none', !visible));
}

function tick() { seconds++; updateDisplay(); }

function startTimer() {
    running = true;
    el('materia_select').disabled = true;
    setVisible(['btn-pause', 'btn-stop'], true);
    setVisible(['btn-start'], false);
    interval = setInterval(tick, 1000);
}

function pauseTimer() {
    running = !running;
    running ? (interval = setInterval(tick, 1000)) : clearInterval(interval);
    el('btn-pause').textContent = running ? 'Pausar' : 'Continuar';
}

function stopTimer() {
    clearInterval(interval);
    running = false;
    el('form_materia_id').value  = el('materia_select').value;
    el('form_duracao_min').value = Math.max(1, Math.floor(seconds / 60));
    setVisible(['btn-start', 'btn-pause', 'btn-stop'], false);
    setVisible(['session-form'], true);
}

function cancelSession() {
    seconds = 0; running = false;
    clearInterval(interval);
    updateDisplay();
    el('materia_select').disabled = false;
    el('btn-pause').textContent = 'Pausar';
    setVisible(['btn-start'], true);
    setVisible(['btn-pause', 'btn-stop', 'session-form'], false);
}

function updateDisplay() {
    const m = String(Math.floor(seconds / 60)).padStart(2, '0');
    const s = String(seconds % 60).padStart(2, '0');
    el('timer-display').textContent = `${m}:${s}`;
}

// Sem matérias cadastradas, o cronômetro não existe na página
if (el('btn-start')) {
    el('btn-start').addEventListener('click', startTimer);
    el('btn-pause').addEventListener('click', pauseTimer);
    el('btn-stop').addEventListener('click', stopTimer);
    el('btn-cancel').addEventListener('click', cancelSession);
}
