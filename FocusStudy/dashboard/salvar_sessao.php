<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');
include('../config/validacao.php');
include('../config/conquistas.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

csrf_verificar();

$usuario_id  = $_SESSION['id_usuario'];
$materia_id  = $_POST['materia_id']  ?? null;
$duracao_min = (string) ($_POST['duracao_min'] ?? '');
$anotacao    = trim((string) ($_POST['anotacao'] ?? ''));
$data        = date('Y-m-d');

if (!$materia_id || sessao_erro($duracao_min, $data, $anotacao)) {
    header("Location: index.php");
    exit;
}

$validMaterias = $conexao->prepare("SELECT id FROM materias WHERE id = ? AND usuario_id = ?");
$validMaterias->bind_param("ii", $materia_id, $usuario_id);
$validMaterias->execute();
if ($validMaterias->get_result()->num_rows === 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conexao->prepare("INSERT INTO sessoes_estudo (materia_id, usuario_id, duracao_min, data, anotacao) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iiiss", $materia_id, $usuario_id, $duracao_min, $data, $anotacao);
$stmt->execute();
 /** @see consquistas.php */
verificar_conquistas($conexao, $usuario_id);

header("Location: index.php");
exit;
?>