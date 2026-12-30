<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

csrf_verificar();

$usuario_id = $_SESSION['id_usuario'];
$materia_id = $_POST['materia_id'] ?? null;
$titulo     = $_POST['titulo'] ?? '';
$prioridade = $_POST['prioridade'] ?? 'media';
$prazo      = ($_POST['prazo'] ?? '') ?: null;

if (!$materia_id || !$titulo) {
    header("Location: criar.php");
    exit;
}


$validacao = $conexao->prepare("SELECT id FROM materias WHERE id = ? AND usuario_id = ?");
$validacao->bind_param("ii", $materia_id, $usuario_id);
$validacao->execute();

if ($validacao->get_result()->num_rows === 0) {
    header("Location: criar.php");
    exit;
}

// Inserir tarefa
$stmt = $conexao->prepare("INSERT INTO tarefas (materia_id, titulo, prioridade, prazo) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $materia_id, $titulo, $prioridade, $prazo);
$stmt->execute();

header("Location: ../dashboard/index.php");
exit;
?>
