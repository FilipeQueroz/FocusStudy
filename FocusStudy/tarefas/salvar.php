<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');
include('../config/validacao.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

csrf_verificar();

function recusar($mensagem) {
    $_SESSION['aviso'] = $mensagem;
    header("Location: criar.php");
    exit;
}

$usuario_id = $_SESSION['id_usuario'];
$materia_id = (int) ($_POST['materia_id'] ?? 0);
$titulo     = trim((string) ($_POST['titulo'] ?? ''));
$prioridade = $_POST['prioridade'] ?? 'media';
$prazo      = ((string) ($_POST['prazo'] ?? '')) ?: null;

if (!materia_pertence($conexao, $materia_id, $usuario_id)) recusar("Escolha uma matéria.");
if ($erro = tarefa_erro($titulo, $prioridade, $prazo)) recusar($erro);

// Inserir tarefa
$stmt = $conexao->prepare("INSERT INTO tarefas (materia_id, titulo, prioridade, prazo) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $materia_id, $titulo, $prioridade, $prazo);
$stmt->execute();

header("Location: ../dashboard/index.php");
exit;
?>
