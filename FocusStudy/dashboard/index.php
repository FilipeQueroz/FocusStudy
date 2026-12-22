<?php
//SESSION E CONSULTAS INICIAIS
session_start();
include('../config/conexao.php');
include('../config/conquistas.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

$id = $_SESSION['id_usuario'];

//ALTERAÇÃO DE META DE HORAS SEMANAIS

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $meta = $_POST['meta_horas'] ?? 0;
    $s = $conexao->prepare("UPDATE usuarios SET meta_horas_semana = ? WHERE id = ?");
    $s->bind_param("ii", $meta, $id);
    $s->execute();
}

verificar_conquistas($conexao, $id);

function query_single($conexao, $sql, $types = "", ...$params) {
    $s = $conexao->prepare($sql);
    if ($types !== "") $s->bind_param($types, ...$params);
    $s->execute();
    return $s->get_result()->fetch_assoc();
}

$total_materias = query_single($conexao,
    "SELECT COUNT(DISTINCT materia_id) AS total
     FROM sessoes_estudo
     WHERE usuario_id = ?",
    "i", $id
);


$horas_manuais = query_single($conexao,
    "SELECT COALESCE(SUM(horas), 0) AS total FROM materias WHERE usuario_id = ?",
    "i", $id
);


$mins_sessoes = query_single($conexao,
    "SELECT COALESCE(SUM(duracao_min), 0) AS total
     FROM sessoes_estudo
     WHERE usuario_id = ?",
    "i", $id
);


$usuario = query_single($conexao,
    "SELECT meta_horas_semana FROM usuarios WHERE id = ?",
    "i", $id
);

$materias_stmt = $conexao->prepare("SELECT id, nome FROM materias WHERE usuario_id = ? ORDER BY nome");
$materias_stmt->bind_param("i", $id);
$materias_stmt->execute();
$materias = $materias_stmt->get_result();

$tarefas_stmt = $conexao->prepare("
    SELECT t.id, t.titulo, t.status, t.prioridade, t.prazo, m.nome as materia_nome
    FROM tarefas t
    INNER JOIN materias m ON t.materia_id = m.id
    WHERE m.usuario_id = ? AND t.status = 'pendente'
    ORDER BY t.prazo ASC, t.prioridade DESC
");
$tarefas_stmt->bind_param("i", $id);
$tarefas_stmt->execute();
$tarefas = $tarefas_stmt->get_result();

$total_minutos = ($horas_manuais['total'] * 60) + $mins_sessoes['total'];
$horas_display = floor($total_minutos / 60);
$mins_display  = $total_minutos % 60;

$meta          = $usuario['meta_horas_semana'] ?? 0;
$horas_total   = $total_minutos / 60;
$progresso     = $meta > 0 ? min(100, round(($horas_total / $meta) * 100)) : 0;

$tempo_display = $mins_display > 0 ? "{$horas_display}h {$mins_display}min" : "{$horas_display}h";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - FocusStudy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">FocusStudy</span>
    <div>
        <span class="text-white me-3">Olá, <?= htmlspecialchars($_SESSION['usuario']) ?></span>
        <a href="../login/logout.php" class="btn btn-danger btn-sm">Sair</a>
    </div>
</nav>

<div class="container mt-5">

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm"><div class="card-body">
                <h5>Total de Horas</h5>
                <h2><?= $tempo_display ?></h2>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm"><div class="card-body">
                <h5>Matérias Estudadas</h5>
                <h2><?= $total_materias['total'] ?></h2>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm"><div class="card-body">
                <h5>Meta de Horas</h5>
                <h2><?= $meta ?>h</h2>
            </div></div>
        </div>
    </div>

    <div class="card shadow-sm mt-4"><div class="card-body">
        <h5>Progresso da Meta</h5>
        <div class="progress" style="height:25px">
            <div class="progress-bar bg-success" style="width:<?= $progresso ?>%"><?= $progresso ?>%</div>
        </div>
        <small class="text-muted"><?= $tempo_display ?> de <?= $meta ?>h</small>
    </div></div>

    <div class="card shadow-sm mt-4"><div class="card-body">
        <h5>Definir Meta de Horas</h5>
        <form method="POST" class="d-flex gap-2 mt-2">
            <input type="number" name="meta_horas" class="form-control w-auto" style="min-width:0"
                   placeholder="Ex: 20" value="<?= $meta ?>" min="1" required>
            <button class="btn btn-primary">Salvar</button>
        </form>
    </div></div>

    <div class="card shadow-sm mt-4"><div class="card-body">
        <h4>Bem-vindo ao FocusStudy</h4>
        <p>Sistema de controle de estudos e produtividade.</p>
        <div class="d-flex gap-3 mt-3">
            <a href="../materias/listar.php"        class="btn btn-primary">Matérias</a>
            <a href="../usuarios/configuracoes.php" class="btn btn-dark">Configurações</a>
        </div>
    </div></div>

    <div class="card shadow-sm mt-4"><div class="card-body">
        <h4>Sessão de Estudo</h4>

        <?php if ($materias->num_rows === 0): ?>
            <p class="text-muted mt-3">Nenhuma matéria cadastrada. <a href="../materias/cadastrar.php">Cadastrar agora</a></p>
        <?php else: ?>

        <div class="mb-3 mt-3">
            <label>Matéria</label>
            <select id="materia_select" class="form-select">
                <?php while ($m = $materias->fetch_assoc()): ?>
                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nome']) ?></option>
                <?php endwhile ?>
            </select>
        </div>

        <div class="text-center my-4">
            <h1 id="timer-display" class="display-3 fw-bold">00:00</h1>
            <small class="text-muted">min : seg</small>
        </div>

        <div class="d-flex gap-2 justify-content-center">
            <button id="btn-start" class="btn btn-success"        onclick="startTimer()">Iniciar</button>
            <button id="btn-pause" class="btn btn-warning d-none" onclick="pauseTimer()">Pausar</button>
            <button id="btn-stop"  class="btn btn-danger  d-none" onclick="stopTimer()">Finalizar</button>
        </div>

        <form id="session-form" class="d-none mt-4" action="salvar_sessao.php" method="POST">
            <input type="hidden" name="materia_id"  id="form_materia_id">
            <input type="hidden" name="duracao_min" id="form_duracao_min">
            <div class="mb-3">
                <label>Anotação (opcional)</label>
                <textarea name="anotacao" class="form-control" rows="3"
                          placeholder="O que você estudou nessa sessão?"></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Salvar Sessão</button>
                <button type="button" class="btn btn-secondary" onclick="cancelSession()">Cancelar</button>
            </div>
        </form>

        <?php endif ?>
    </div></div>

    <div class="card shadow-sm mt-4"><div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Tarefas</h4>
            <a href="../tarefas/criar.php" class="btn btn-primary btn-sm">+ Nova Tarefa</a>
        </div>

        <?php if ($tarefas->num_rows > 0): ?>
            <div class="list-group mt-3">
                <?php while ($tarefa = $tarefas->fetch_assoc()): 
                    $prioridade_cor = [
                        'baixa' => 'info',
                        'media' => 'warning',
                        'alta' => 'danger'
                    ][$tarefa['prioridade']] ?? 'secondary';
                    
                    $prazo_display = $tarefa['prazo'] ? date('d/m/Y', strtotime($tarefa['prazo'])) : 'Sem prazo';
                ?>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1"><?= htmlspecialchars($tarefa['titulo']) ?></h6>
                        <small class="text-muted"><?= htmlspecialchars($tarefa['materia_nome']) ?> • <?= $prazo_display ?></small>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        <span class="badge bg-<?= $prioridade_cor ?>"><?= ucfirst($tarefa['prioridade']) ?></span>
                        <a href="../tarefas/marcar.php?id=<?= $tarefa['id'] ?>&concluir=1" class="btn btn-sm btn-success">✓</a>
                    </div>
                </div>
                <?php endwhile ?>
            </div>
        <?php else: ?>
            <p class="text-muted mt-3">Nenhuma tarefa pendente.</p>
        <?php endif ?>
    </div></div>

</div>

<script>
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
    setVisible(['btn-start'], true);
    setVisible(['btn-pause', 'btn-stop', 'session-form'], false);
}

function updateDisplay() {
    const m = String(Math.floor(seconds / 60)).padStart(2, '0');
    const s = String(seconds % 60).padStart(2, '0');
    el('timer-display').textContent = `${m}:${s}`;
}
</script>

</body>
</html>