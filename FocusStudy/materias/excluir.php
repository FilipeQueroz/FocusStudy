<?php
// Exclusão de matéria, com as sessões e tarefas dela
require '../config/inicio.php';
require '../config/upload.php';

$dados   = [(int) ($_GET['id'] ?? 0), exigir_login()];
$materia = consultar("SELECT nome, conteudo FROM materias WHERE id = ? AND usuario_id = ?", ...$dados)->fetch_assoc();
if (!$materia) redirecionar('listar.php');

if (formulario_enviado()) {
    // O banco apaga as sessões e tarefas junto (ON DELETE CASCADE)
    consultar("DELETE FROM materias WHERE id = ? AND usuario_id = ?", ...$dados);
    upload_apagar($materia['conteudo']);
    redirecionar('listar.php');
}

confirmar_exclusao('Excluir Matéria', 'Tem certeza que deseja excluir <strong>' . e($materia['nome']) . '</strong>?', 'listar.php');
