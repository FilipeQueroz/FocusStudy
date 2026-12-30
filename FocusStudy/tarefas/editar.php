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

$stmt = $conexao->prepare("
    SELECT t.materia_id, t.titulo, t.prioridade, t.prazo FROM tarefas t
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

$erro = '';

//ALTERAÇÃO DE TAREFA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();

    $tarefa = [
        'materia_id' => (int) ($_POST['materia_id'] ?? 0),
        'titulo'     => trim((string) ($_POST['titulo'] ?? '')),
        'prioridade' => $_POST['prioridade'] ?? '',
        'prazo'      => ((string) ($_POST['prazo'] ?? '')) ?: null,
    ];

    $erro = materia_pertence($conexao, $tarefa['materia_id'], $usuario_id)
        ? tarefa_erro($tarefa['titulo'], $tarefa['prioridade'], $tarefa['prazo'])
        : "Escolha uma matéria.";

    if (!$erro) {
        // O dono da tarefa já foi conferido na consulta acima
        $stmt = $conexao->prepare("UPDATE tarefas SET materia_id = ?, titulo = ?, prioridade = ?, prazo = ? WHERE id = ?");
        $stmt->bind_param("isssi", $tarefa['materia_id'], $tarefa['titulo'], $tarefa['prioridade'], $tarefa['prazo'], $id);
        $stmt->execute();
        header("Location: ../dashboard/index.php#tarefas");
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
    <title>Editar Tarefa - FocusStudy</title>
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

            <h3 class="mb-4">Editar Tarefa</h3>

            <?php if ($erro): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erro) ?></div>
            <?php endif ?>

            <form action="editar.php?id=<?= $id ?>" method="POST">
                <?= csrf_campo() ?>

                <div class="mb-3">
                    <label for="materia_id" class="form-label">Matéria</label>
                    <select name="materia_id" id="materia_id" class="form-select" required>
                        <?php while ($m = $materias->fetch_assoc()): ?>
                            <option value="<?= $m['id'] ?>" <?= $m['id'] == $tarefa['materia_id'] ? 'selected' : '' ?>><?= htmlspecialchars($m['nome']) ?></option>
                        <?php endwhile ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" name="titulo" id="titulo" class="form-control" maxlength="150" value="<?= htmlspecialchars($tarefa['titulo']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="prioridade" class="form-label">Prioridade</label>
                    <select name="prioridade" id="prioridade" class="form-select">
                        <?php foreach (['baixa' => 'Baixa', 'media' => 'Média', 'alta' => 'Alta'] as $valor => $texto): ?>
                            <option value="<?= $valor ?>" <?= $valor === $tarefa['prioridade'] ? 'selected' : '' ?>><?= $texto ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="prazo" class="form-label">Prazo (opcional)</label>
                    <input type="date" name="prazo" id="prazo" class="form-control" value="<?= htmlspecialchars($tarefa['prazo'] ?? '') ?>">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <a href="../dashboard/index.php#tarefas" class="btn btn-secondary">Cancelar</a>
                    <a href="excluir.php?id=<?= $id ?>" class="btn btn-outline-danger ms-auto">Excluir</a>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
