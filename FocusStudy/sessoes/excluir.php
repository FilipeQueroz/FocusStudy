<?php
// Exclusão de uma sessão de estudo
require '../config/inicio.php';

$usuario = exigir_login();
$id      = (int) ($_GET['id'] ?? 0);

$sessao = consultar("
    SELECT s.materia_id, s.duracao_min, s.data, m.nome FROM sessoes_estudo s
    INNER JOIN materias m ON s.materia_id = m.id
    WHERE s.id = ? AND s.usuario_id = ?
", $id, $usuario)->fetch_assoc();
if (!$sessao) redirecionar('../materias/listar.php');

$voltar = '../materias/listar.php?sessoes=' . $sessao['materia_id'];

if (formulario_enviado()) {
    consultar("DELETE FROM sessoes_estudo WHERE id = ?", $id); // o dono já foi conferido acima
    redirecionar($voltar);
}

confirmar_exclusao(
    'Excluir Sessão',
    'Tem certeza que deseja excluir a sessão de <strong>' . tempo_texto($sessao['duracao_min']) . '</strong> de <strong>'
        . e($sessao['nome']) . '</strong>, em ' . date('d/m/Y', strtotime($sessao['data']))
        . '? A anotação e as horas dela também serão removidas.',
    $voltar
);
