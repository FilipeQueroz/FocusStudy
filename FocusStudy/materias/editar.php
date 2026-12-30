<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');
include('../config/upload.php');
include('../config/validacao.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

$id         = (int) ($_GET['id'] ?? 0);
$usuario_id = $_SESSION['id_usuario'];

$stmt = $conexao->prepare("SELECT nome, horas, conteudo FROM materias WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $id, $usuario_id);
$stmt->execute();
$materia = $stmt->get_result()->fetch_assoc();

if (!$materia) {
    header("Location: listar.php");
    exit;
}

$nome  = $materia['nome'];
$horas = $materia['horas'];
$erro  = '';

//ALTERAÇÃO DE MATÉRIA
if (upload_envio_descartado()) {
    $erro = upload_erro_descartado();
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();

    $nome    = trim((string) ($_POST['nome']  ?? ''));
    $horas   = trim((string) ($_POST['horas'] ?? ''));
    $erro    = materia_erro($nome, $horas);
    $arquivo = '';

    if (!$erro) {
        [$arquivo, $erro] = upload_receber($_FILES['conteudo'] ?? []);
    }

    if (!$erro) {
        $trocar   = $arquivo !== '' || isset($_POST['remover_arquivo']);
        $conteudo = $trocar ? $arquivo : $materia['conteudo'];

        $stmt = $conexao->prepare("UPDATE materias SET nome = ?, horas = ?, conteudo = ? WHERE id = ? AND usuario_id = ?");
        $stmt->bind_param("sisii", $nome, $horas, $conteudo, $id, $usuario_id);
        $stmt->execute();

        if ($trocar) upload_apagar($materia['conteudo']);

        header("Location: listar.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Matéria - FocusStudy</title>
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

            <h3 class="mb-4">Editar Matéria</h3>

            <?php if ($erro): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erro) ?></div>
            <?php endif ?>

            <form action="editar.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_campo() ?>

                <div class="mb-3">
                    <label for="nome">Nome da Matéria</label>
                    <input type="text" name="nome" id="nome" class="form-control" maxlength="100" value="<?= htmlspecialchars($nome) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="horas">Horas já estudadas</label>
                    <input type="number" name="horas" id="horas" class="form-control" min="0" max="100000" value="<?= htmlspecialchars($horas) ?>"
                           aria-describedby="horas-ajuda" required>
                    <div id="horas-ajuda" class="form-text">As sessões do cronômetro são somadas a este valor.</div>
                </div>

                <div class="mb-3">
<?= upload_campo($materia['conteudo'] ? 'Trocar o arquivo (opcional)' : 'Arquivo (opcional)') ?>
                </div>

                <?php if ($materia['conteudo']): ?>
                <div class="form-check mb-3">
                    <input type="checkbox" name="remover_arquivo" id="remover_arquivo" value="1" class="form-check-input">
                    <label for="remover_arquivo" class="form-check-label">Remover o <a href="arquivo.php?id=<?= $id ?>" target="_blank">arquivo atual</a></label>
                </div>
                <?php endif ?>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Salvar</button>
                    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>

        </div>
    </div>
</div>

<script src="<?= recurso('js/upload.js') ?>"></script>

</body>
</html>
