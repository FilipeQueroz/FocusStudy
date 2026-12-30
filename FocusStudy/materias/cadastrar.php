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
    <link href="../css/estilo.css" rel="stylesheet">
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
                    <label>Nome da Matéria</label>
                    <input type="text" name="nome" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Horas Estudadas</label>
                    <input type="number" name="horas" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="conteudo">Arquivo (opcional)</label>
                    <input type="file" name="conteudo" id="conteudo" class="form-control"
                           accept=".<?= implode(',.', UPLOAD_EXTENSOES) ?>"
                           data-limite="<?= upload_limite() ?>"
                           data-erro-tipo="<?= htmlspecialchars(UPLOAD_ERRO_TIPO) ?>"
                           data-erro-tamanho="<?= htmlspecialchars(upload_erro_tamanho()) ?>"
                           aria-describedby="conteudo-erro conteudo-ajuda">
                    <div id="conteudo-erro" class="invalid-feedback" role="alert"></div>
                    <div id="conteudo-ajuda" class="form-text">
                        Tipos aceitos: PDF, JPG, JPEG e PNG. Tamanho máximo: <?= upload_limite_texto() ?>.
                    </div>
                </div>

                <button class="btn btn-success">Salvar</button>

            </form>

        </div>
    </div>
</div>

<script src="../js/upload.js"></script>

</body>
</html>