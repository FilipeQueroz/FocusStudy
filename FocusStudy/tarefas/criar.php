<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

$usuario_id = $_SESSION['id_usuario'];

// Buscar matérias do usuário
$materias_stmt = $conexao->prepare("SELECT id, nome FROM materias WHERE usuario_id = ? ORDER BY nome");
$materias_stmt->bind_param("i", $usuario_id);
$materias_stmt->execute();
$materias = $materias_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nova Tarefa - FocusStudy</title>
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

            <h3 class="mb-4">Nova Tarefa</h3>

            <?php if (!empty($_SESSION['aviso'])): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($_SESSION['aviso']) ?></div>
            <?php endif; unset($_SESSION['aviso']) ?>

            <form action="salvar.php" method="POST">
                <?= csrf_campo() ?>

                <div class="mb-3">
                    <label class="form-label">Matéria</label>
                    <select name="materia_id" class="form-select" required>
                        <option value="">Selecione uma matéria</option>
                        <?php while ($m = $materias->fetch_assoc()): ?>
                            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nome']) ?></option>
                        <?php endwhile ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control" maxlength="150" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prioridade</label>
                    <select name="prioridade" class="form-select">
                        <option value="baixa">Baixa</option>
                        <option value="media" selected>Média</option>
                        <option value="alta">Alta</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prazo (opcional)</label>
                    <input type="date" name="prazo" class="form-control">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Criar Tarefa</button>
                    <a href="../dashboard/index.php" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
