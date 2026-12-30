<?php
// Conclui uma tarefa ou, com status=pendente, reabre
require '../config/inicio.php';

$usuario = exigir_login();
exigir_formulario();

// A ligação com a matéria garante que só o dono altere a tarefa
consultar("
    UPDATE tarefas t INNER JOIN materias m ON t.materia_id = m.id
    SET t.status = ?
    WHERE t.id = ? AND m.usuario_id = ?
", post('status') === 'pendente' ? 'pendente' : 'feita', (int) post('id'), $usuario);

verificar_conquistas($usuario);
redirecionar('../dashboard/index.php#tarefas');
