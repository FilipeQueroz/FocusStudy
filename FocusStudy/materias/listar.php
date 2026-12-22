<?php
session_start();
include('../config/conexao.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

$stmt = $conexao->prepare("SELECT * FROM materias WHERE usuario_id = ? ORDER BY nome");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Matérias - FocusStudy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">FocusStudy</span>
    <div>
        <span class="text-white me-3">Olá, <?= htmlspecialchars($_SESSION['usuario']) ?></span>
        <a href="../login/logout.php" class="btn btn-danger btn-sm">Sair</a>
    </div>
</nav>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h2>Matérias</h2>
        <div>
            <a href="../dashboard/index.php" class="btn btn-secondary">Dashboard</a>
            <a href="cadastrar.php"          class="btn btn-primary">Nova Matéria</a>
        </div>
    </div>

    <table class="table table-bordered bg-white">
        <tr>
            <th>Nome</th>
            <th>Suas Horas</th>
            <th>Arquivo</th>
            <th>Anotações de Sessão</th>
            <th>Ações</th>
        </tr>

        
        <?php while ($materia = $resultado->fetch_assoc()):

        //CONSULTA PARA HORAS DE SESSÕES E ANOTAÇÕES POR MATÉRIA
            $h = $conexao->prepare("
                SELECT ROUND(SUM(duracao_min) / 60, 1) AS total
                FROM sessoes_estudo
                WHERE materia_id = ? AND usuario_id = ?
            ");
            $h->bind_param("ii", $materia['id'], $id_usuario);
            $h->execute();
            $horas_sessoes = $h->get_result()->fetch_assoc()['total'] ?? 0;
            $horas_total   = round($materia['horas'] + $horas_sessoes, 1);

            $s = $conexao->prepare("
                SELECT data, duracao_min, anotacao
                FROM sessoes_estudo
                WHERE materia_id = ? AND usuario_id = ? AND anotacao != ''
                ORDER BY data DESC
            ");
            $s->bind_param("ii", $materia['id'], $id_usuario);
            $s->execute();
            $sessoes = $s->get_result();
        ?>

        <tr>
            <td><?= htmlspecialchars($materia['nome']) ?></td>
            <td><?= $horas_total ?>h</td>
            <td>
                <?php if ($materia['conteudo']): ?>
                    <a href="../uploads/<?= htmlspecialchars($materia['conteudo']) ?>" target="_blank" class="btn btn-success btn-sm">Abrir</a>
                <?php else: ?>
                    Sem arquivo
                <?php endif ?>
            </td>
            <td>
                <?php if ($sessoes->num_rows > 0): ?>
                    <button class="btn btn-outline-info btn-sm" onclick="toggleAnotacoes(<?= $materia['id'] ?>)">
                        Ver (<?= $sessoes->num_rows ?>)
                    </button>
                <?php else: ?>
                    <span class="text-muted">Sem anotações</span>
                <?php endif ?>
            </td>
            <td>
                <a href="excluir.php?id=<?= $materia['id'] ?>" class="btn btn-danger btn-sm">Excluir</a>
            </td>
        </tr>

        <?php if ($sessoes->num_rows > 0): ?>
        <tr id="anotacoes-<?= $materia['id'] ?>" class="d-none">
            <td colspan="5" class="p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Data</th>
                            <th>Duração</th>
                            <th>Anotação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($sessao = $sessoes->fetch_assoc()): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($sessao['data'])) ?></td>
                            <td><?= $sessao['duracao_min'] ?> min</td>
                            <td><?= htmlspecialchars($sessao['anotacao']) ?></td>
                        </tr>
                        <?php endwhile ?>
                    </tbody>
                </table>
            </td>
        </tr>
        <?php endif ?>

        <?php endwhile ?>
    </table>

</div>

<script>
function toggleAnotacoes(id) {
    document.getElementById('anotacoes-' + id).classList.toggle('d-none');
}
</script>

</body>
</html>