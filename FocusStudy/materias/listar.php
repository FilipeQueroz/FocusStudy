<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/estatisticas.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];
$aberta     = (int) ($_GET['sessoes'] ?? 0); // matéria com a lista de sessões já aberta

$stmt = $conexao->prepare("SELECT * FROM materias WHERE usuario_id = ? ORDER BY nome");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Matérias - FocusStudy</title>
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

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="mb-0">Matérias</h2>
        <div class="d-flex gap-2">
            <a href="../dashboard/index.php" class="btn btn-secondary">Dashboard</a>
            <a href="cadastrar.php"          class="btn btn-primary">Nova Matéria</a>
        </div>
    </div>

    <table class="table table-bordered bg-white tabela-cartoes">
        <thead>
        <tr>
            <th>Nome</th>
            <th>Suas Horas</th>
            <th>Arquivo</th>
            <th>Sessões</th>
            <th>Ações</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($materia = $resultado->fetch_assoc()):

        //CONSULTA PARA HORAS DE SESSÕES E LISTA DE SESSÕES POR MATÉRIA
            $h = $conexao->prepare("
                SELECT COALESCE(SUM(duracao_min), 0) AS total
                FROM sessoes_estudo
                WHERE materia_id = ? AND usuario_id = ?
            ");
            $h->bind_param("ii", $materia['id'], $id_usuario);
            $h->execute();
            $min_sessoes = $h->get_result()->fetch_assoc()['total'];
            $tempo_total = tempo_texto($materia['horas'] * 60 + $min_sessoes);

            $s = $conexao->prepare("
                SELECT id, data, duracao_min, anotacao
                FROM sessoes_estudo
                WHERE materia_id = ? AND usuario_id = ?
                ORDER BY data DESC, id DESC
            ");
            $s->bind_param("ii", $materia['id'], $id_usuario);
            $s->execute();
            $sessoes = $s->get_result();
        ?>

        <tr>
            <td class="titulo-cartao quebra-texto"><?= htmlspecialchars($materia['nome']) ?></td>
            <td data-rotulo="Suas horas"><?= $tempo_total ?></td>
            <td data-rotulo="Arquivo">
                <?php if ($materia['conteudo']): ?>
                    <a href="arquivo.php?id=<?= $materia['id'] ?>" target="_blank" class="btn btn-success btn-sm">Abrir</a>
                <?php else: ?>
                    Sem arquivo
                <?php endif ?>
            </td>
            <td data-rotulo="Sessões">
                <?php if ($sessoes->num_rows > 0): ?>
                    <button class="btn btn-outline-info btn-sm" data-anotacoes="<?= $materia['id'] ?>">
                        Ver (<?= $sessoes->num_rows ?>)
                    </button>
                <?php else: ?>
                    <span class="text-muted">Sem sessões</span>
                <?php endif ?>
            </td>
            <td data-rotulo="Ações">
                <div class="d-flex gap-2">
                    <a href="editar.php?id=<?= $materia['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                    <a href="excluir.php?id=<?= $materia['id'] ?>" class="btn btn-danger btn-sm">Excluir</a>
                </div>
            </td>
        </tr>

        <?php if ($sessoes->num_rows > 0): ?>
        <tr id="anotacoes-<?= $materia['id'] ?>" class="linha-anotacoes <?= $materia['id'] == $aberta ? '' : 'd-none' ?>">
            <td colspan="5" class="p-0">
                <ul class="list-group list-group-flush">
                    <?php while ($sessao = $sessoes->fetch_assoc()): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center gap-3">
                        <div class="quebra-texto">
                            <small class="text-muted"><?= date('d/m/Y', strtotime($sessao['data'])) ?> • <?= tempo_texto($sessao['duracao_min']) ?></small>
                            <?php if ($sessao['anotacao'] != ''): ?>
                                <div><?= nl2br(htmlspecialchars($sessao['anotacao'])) ?></div>
                            <?php endif ?>
                        </div>
                        <a href="../sessoes/editar.php?id=<?= $sessao['id'] ?>" class="btn btn-sm btn-outline-primary flex-shrink-0">Editar</a>
                    </li>
                    <?php endwhile ?>
                </ul>
            </td>
        </tr>
        <?php endif ?>

        <?php endwhile ?>
        </tbody>
    </table>

</div>

<script src="<?= recurso('js/materias.js') ?>"></script>

</body>
</html>