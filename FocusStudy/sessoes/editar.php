<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');
include('../config/validacao.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

$id         = (int) ($_GET['id'] ?? 0);
$usuario_id = $_SESSION['id_usuario'];

$stmt = $conexao->prepare("SELECT materia_id, duracao_min, data, anotacao FROM sessoes_estudo WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $id, $usuario_id);
$stmt->execute();
$sessao = $stmt->get_result()->fetch_assoc();

if (!$sessao) {
    header("Location: ../materias/listar.php");
    exit;
}

$voltar = "../materias/listar.php?sessoes=" . $sessao['materia_id'];
$erro   = '';

//ALTERAÇÃO DE SESSÃO DE ESTUDO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();

    $sessao = [
        'materia_id'  => (int) ($_POST['materia_id'] ?? 0),
        'duracao_min' => trim((string) ($_POST['duracao_min'] ?? '')),
        'data'        => (string) ($_POST['data'] ?? ''),
        'anotacao'    => trim((string) ($_POST['anotacao'] ?? '')),
    ];

    $erro = materia_pertence($conexao, $sessao['materia_id'], $usuario_id)
        ? sessao_erro($sessao['duracao_min'], $sessao['data'], $sessao['anotacao'])
        : "Escolha uma matéria.";

    if (!$erro) {
        $stmt = $conexao->prepare("UPDATE sessoes_estudo SET materia_id = ?, duracao_min = ?, data = ?, anotacao = ? WHERE id = ? AND usuario_id = ?");
        $stmt->bind_param("iissii", $sessao['materia_id'], $sessao['duracao_min'], $sessao['data'], $sessao['anotacao'], $id, $usuario_id);
        $stmt->execute();
        header("Location: ../materias/listar.php?sessoes=" . $sessao['materia_id']);
        exit;
    }
}

$materias = $conexao->prepare("SELECT id, nome FROM materias WHERE usuario_id = ? ORDER BY nome");
$materias->bind_param("i", $usuario_id);
$materias->execute();
$materias = $materias->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Sessão - FocusStudy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="<?= recurso('css/estilo.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-3 px-md-4 flex-nowrap barra-topo">
    <span class="navbar-brand">FocusStudy</span>
    <div class="d-flex align-items-center gap-3">
        <span class="usuario text-white text-truncate">Olá, <?= htmlspecialchars($_SESSION['usuario']) ?></span>
        <a href="../login/logout.php" class="btn btn-danger btn-sm">Sair</a>
    </div>
</nav>

<div class="container mt-3 mt-md-5 mb-5">
    <div class="card shadow col-md-6 mx-auto">
        <div class="card-body">

            <h3 class="mb-4">Editar Sessão</h3>

            <?php if ($erro): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erro) ?></div>
            <?php endif ?>

            <form action="editar.php?id=<?= $id ?>" method="POST">
                <?= csrf_campo() ?>

                <div class="mb-3">
                    <label for="materia_id" class="form-label">Matéria</label>
                    <select name="materia_id" id="materia_id" class="form-select" required>
                        <?php while ($m = $materias->fetch_assoc()): ?>
                            <option value="<?= $m['id'] ?>" <?= $m['id'] == $sessao['materia_id'] ? 'selected' : '' ?>><?= htmlspecialchars($m['nome']) ?></option>
                        <?php endwhile ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="duracao_min" class="form-label">Duração, em minutos</label>
                    <input type="number" name="duracao_min" id="duracao_min" class="form-control" min="1" max="1440" value="<?= htmlspecialchars($sessao['duracao_min']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="data" class="form-label">Data</label>
                    <input type="date" name="data" id="data" class="form-control" max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($sessao['data']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="anotacao" class="form-label">Anotação (opcional)</label>
                    <textarea name="anotacao" id="anotacao" class="form-control" rows="3"><?= htmlspecialchars($sessao['anotacao'] ?? '') ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <a href="<?= $voltar ?>" class="btn btn-secondary">Cancelar</a>
                    <a href="excluir.php?id=<?= $id ?>" class="btn btn-outline-danger ms-auto">Excluir</a>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
