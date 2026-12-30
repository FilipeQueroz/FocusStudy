<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

$confirmado = $_SERVER['REQUEST_METHOD'] === 'POST';
$id         = (int) ($confirmado ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
$usuario_id = $_SESSION['id_usuario'];

if ($confirmado) csrf_verificar();

$stmt = $conexao->prepare("
    SELECT t.titulo FROM tarefas t
    INNER JOIN materias m ON t.materia_id = m.id
    WHERE t.id = ? AND m.usuario_id = ?
");
$stmt->bind_param("ii", $id, $usuario_id);
$stmt->execute();
$tarefa = $stmt->get_result()->fetch_assoc();

if (!$tarefa) {
    header("Location: ../dashboard/index.php");
    exit;
}

$voltar = "../dashboard/index.php#tarefas";

if ($confirmado) {
    // O dono já foi conferido na consulta acima
    $stmt = $conexao->prepare("DELETE FROM tarefas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: $voltar");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Excluir Tarefa - FocusStudy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="<?= recurso('css/estilo.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-3 mt-md-5 mb-5">
    <div class="card shadow col-md-5 mx-auto">
        <div class="card-body text-center quebra-texto">

            <h4 class="mb-3">Excluir Tarefa</h4>
            <p>Tem certeza que deseja excluir <strong><?= htmlspecialchars($tarefa['titulo']) ?></strong>?</p>

            <div class="d-flex justify-content-center gap-3 mt-4">
                <a href="<?= $voltar ?>" class="btn btn-secondary">Cancelar</a>
                <form action="excluir.php" method="POST">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button type="submit" class="btn btn-danger">Sim, excluir</button>
                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>
