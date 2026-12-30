<?php
include('../config/sessao.php');
include('../config/csrf.php');

if (isset($_SESSION['usuario'])) {
    header("Location: ../dashboard/index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - FocusStudy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="<?= recurso('css/estilo.css') ?>" rel="stylesheet">
    <script src="<?= recurso('js/https.js') ?>"></script>
</head>
<body class="bg-light">

<div class="container mt-3 mt-md-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body">

                    <h2 class="text-center mb-4">FocusStudy</h2>

                    <?php if (!empty($_SESSION['sucesso'])): ?>
                        <div class="alert alert-success" role="status"><?= htmlspecialchars($_SESSION['sucesso']) ?></div>
                    <?php endif; unset($_SESSION['sucesso']) ?>
                    <?php if (!empty($_SESSION['aviso'])): ?>
                        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($_SESSION['aviso']) ?></div>
                    <?php endif; unset($_SESSION['aviso']) ?>

                    <form action="autenticar.php" method="POST">
                        <?= csrf_campo() ?>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" autocomplete="username" required>
                        </div>
                        <div class="mb-3">
                            <label>Senha</label>
                            <input type="password" name="senha" class="form-control" autocomplete="current-password" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Entrar</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="../usuarios/cadastrar.php">Criar conta</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>