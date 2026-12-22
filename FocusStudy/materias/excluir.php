<?php
session_start();
include('../config/conexao.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

$id         = $_GET['id']       ?? null;
$confirmado = $_GET['confirmar'] ?? false;
$id_usuario = $_SESSION['id_usuario'];

if (!$id) {
    header("Location: listar.php");
    exit;
}

if ($confirmado) {
    $stmt = $conexao->prepare("DELETE FROM materias WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id, $id_usuario);
    $stmt->execute();
    header("Location: listar.php");
    exit;
}

$stmt = $conexao->prepare("SELECT nome FROM materias WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $id, $id_usuario);
$stmt->execute();
$materia = $stmt->get_result()->fetch_assoc();

if (!$materia) {
    header("Location: listar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Excluir Matéria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow col-md-5 mx-auto">
        <div class="card-body text-center">

            <h4 class="mb-3">Excluir Matéria</h4>
            <p>Tem certeza que deseja excluir <strong><?= htmlspecialchars($materia['nome']) ?></strong>?</p>

            <div class="d-flex justify-content-center gap-3 mt-4">
                <a href="listar.php"                              class="btn btn-secondary">Cancelar</a>
                <a href="excluir.php?id=<?= (int) $id ?>&confirmar=1"  class="btn btn-danger">Sim, excluir</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>