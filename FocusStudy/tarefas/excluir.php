<?php
// Exclusão de tarefa
require '../config/inicio.php';

$usuario = exigir_login();
$id      = (int) ($_GET['id'] ?? 0);
$voltar  = '../dashboard/index.php#tarefas';

$tarefa = consultar("
    SELECT t.titulo FROM tarefas t
    INNER JOIN materias m ON t.materia_id = m.id
    WHERE t.id = ? AND m.usuario_id = ?
", $id, $usuario)->fetch_assoc();
if (!$tarefa) redirecionar($voltar);

if (formulario_enviado()) {
    consultar("DELETE FROM tarefas WHERE id = ?", $id); // o dono já foi conferido acima
    redirecionar($voltar);
}

confirmar_exclusao('Excluir Tarefa', 'Tem certeza que deseja excluir <strong>' . e($tarefa['titulo']) . '</strong>?', $voltar);
