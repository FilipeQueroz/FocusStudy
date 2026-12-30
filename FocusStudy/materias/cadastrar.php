<?php
include('../config/sessao.php');
include('../config/csrf.php');
include('../config/upload.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nova Matéria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="<?= recurso('css/estilo.css') ?>" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-3 mt-md-5 mb-5">
    <div class="card shadow">
        <div class="card-body">

            <h2>Adicionar Matéria</h2>

            <?php if (!empty($_SESSION['aviso'])): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($_SESSION['aviso']) ?></div>
            <?php endif; unset($_SESSION['aviso']) ?>

            <form action="salvar_materia.php" method="POST" enctype="multipart/form-data">
                <?= csrf_campo() ?>

                <div class="mb-3">
                    <label for="nome">Nome da Matéria</label>
                    <input type="text" name="nome" id="nome" class="form-control" maxlength="100" required>
                </div>

                <div class="mb-3">
                    <label for="horas">Horas Estudadas</label>
                    <input type="number" name="horas" id="horas" class="form-control" min="0" max="100000" required>
                </div>

                <div class="mb-3">
<?= upload_campo('Arquivo (opcional)') ?>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-success">Salvar</button>
                    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>

        </div>
    </div>
</div>

<script src="<?= recurso('js/upload.js') ?>"></script>

</body>
</html>