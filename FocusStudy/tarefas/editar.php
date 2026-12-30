<?php
// Formulário de tarefa: com ?id= na URL, edita; sem id, cria uma nova
require '../config/inicio.php';

$usuario  = exigir_login();
$id       = (int) ($_GET['id'] ?? 0);
$materias = materias_do_usuario($usuario);
$tarefa   = ['materia_id' => '', 'titulo' => '', 'prioridade' => 'media', 'prazo' => ''];
$erro     = '';

if ($id) {
    // A tarefa não guarda o usuário: quem diz de quem ela é é a matéria
    $tarefa = consultar("
        SELECT t.* FROM tarefas t
        INNER JOIN materias m ON t.materia_id = m.id
        WHERE t.id = ? AND m.usuario_id = ?
    ", $id, $usuario)->fetch_assoc();
    if (!$tarefa) redirecionar('../dashboard/index.php');
}

if (formulario_enviado()) {
    foreach (['materia_id', 'titulo', 'prioridade', 'prazo'] as $campo) {
        $tarefa[$campo] = post($campo);
    }

    $erro = isset($materias[$tarefa['materia_id']])
        ? tarefa_erro($tarefa['titulo'], $tarefa['prioridade'], $tarefa['prazo'])
        : "Escolha uma matéria.";

    if (!$erro) {
        // Prazo em branco vai para o banco como NULL
        $dados = [$tarefa['materia_id'], $tarefa['titulo'], $tarefa['prioridade'], $tarefa['prazo'] ?: null];

        if ($id) {
            consultar("UPDATE tarefas SET materia_id = ?, titulo = ?, prioridade = ?, prazo = ? WHERE id = ?", ...[...$dados, $id]);
        } else {
            consultar("INSERT INTO tarefas (materia_id, titulo, prioridade, prazo) VALUES (?, ?, ?, ?)", ...$dados);
        }
        redirecionar('../dashboard/index.php#tarefas');
    }
}

// Em uma tarefa nova, a pessoa precisa escolher a matéria
if (!$id) $materias = ['' => 'Selecione uma matéria'] + $materias;

$titulo = $id ? 'Editar Tarefa' : 'Nova Tarefa';
topo($titulo);
formulario_inicio($titulo, $erro);
seletor('Matéria', 'materia_id', $materias, $tarefa['materia_id']);
campo('Título', 'titulo', $tarefa['titulo'], 'type="text" maxlength="150" required');
seletor('Prioridade', 'prioridade', array_map(fn($p) => $p[0], PRIORIDADES), $tarefa['prioridade']);
campo('Prazo (opcional)', 'prazo', $tarefa['prazo'], 'type="date"');
formulario_fim('../dashboard/index.php#tarefas', $id ? "excluir.php?id=$id" : '');
rodape();
