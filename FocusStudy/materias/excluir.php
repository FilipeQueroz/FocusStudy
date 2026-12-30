<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

$confirmado = $_SERVER['REQUEST_METHOD'] === 'POST';
$id         = $confirmado ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null);
$id_usuario = $_SESSION['id_usuario'];

if (!$id) {
    header("Location: listar.php");
    exit;
}

if ($confirmado) {
    csrf_verificar();
    $stmt = $conexao->prepare("SELECT conteudo FROM materias WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id, $id_usuario);
    $stmt->execute();
    $arquivo = basename($stmt->get_result()->fetch_assoc()['conteudo'] ?? '');

    $stmt = $conexao->prepare("DELETE FROM materias WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id, $id_usuario);
    $stmt->execute();

    // O arquivo da matéria é apagado junto com ela
    if ($arquivo !== '' && is_file("../uploads/$arquivo")) {
        unlink("../uploads/$arquivo");
    }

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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Excluir Matéria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="../css/estilo.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-3 mt-md-5 mb-5">
    <div class="card shadow col-md-5 mx-auto">
        <div class="card-body text-center quebra-texto">

            <h4 class="mb-3">Excluir Matéria</h4>
            <p>Tem certeza que deseja excluir <strong><?= htmlspecialchars($materia['nome']) ?></strong>?</p>

            <div class="d-flex justify-content-center gap-3 mt-4">
                <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                <form action="excluir.php" method="POST">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="id" value="<?= (int) $id ?>">
                    <button type="submit" class="btn btn-danger">Sim, excluir</button>
                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>