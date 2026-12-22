<?php
session_start();
include('../config/conexao.php');
include('../config/conquistas.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

$usuario_id = $_SESSION['id_usuario'];
$tarefa_id  = $_GET['id'] ?? null;
$concluir   = $_GET['concluir'] ?? false;

if (!$tarefa_id) {
    header("Location: ../dashboard/index.php");
    exit;
}

$validacao = $conexao->prepare("
    SELECT t.id FROM tarefas t
    INNER JOIN materias m ON t.materia_id = m.id
    WHERE t.id = ? AND m.usuario_id = ?
");
$validacao->bind_param("ii", $tarefa_id, $usuario_id);
$validacao->execute();

if ($validacao->get_result()->num_rows === 0) {
    header("Location: ../dashboard/index.php");
    exit;
}

if ($concluir) {
    $stmt = $conexao->prepare("UPDATE tarefas SET status = 'feita' WHERE id = ?");
    $stmt->bind_param("i", $tarefa_id);
    $stmt->execute();
    
    verificar_conquistas($conexao, $usuario_id);
}

header("Location: ../dashboard/index.php");
exit;
?>
