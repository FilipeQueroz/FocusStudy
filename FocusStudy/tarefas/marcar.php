<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');
include('../config/conquistas.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

csrf_verificar();

$usuario_id = $_SESSION['id_usuario'];
$tarefa_id  = $_POST['id'] ?? null;
$status     = ($_POST['status'] ?? '') === 'pendente' ? 'pendente' : 'feita';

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

$stmt = $conexao->prepare("UPDATE tarefas SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $tarefa_id);
$stmt->execute();

verificar_conquistas($conexao, $usuario_id);

header("Location: ../dashboard/index.php#tarefas");
exit;
?>
