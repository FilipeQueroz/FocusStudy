<?php
include('../config/sessao.php');
include('../config/csrf.php');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro - FocusStudy</title>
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

                    <h2 class="text-center mb-4">Cadastro</h2>

                    <?php if (!empty($_SESSION['aviso'])): ?>
                        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($_SESSION['aviso']) ?></div>
                    <?php endif; unset($_SESSION['aviso']) ?>

                    <form action="salvar_usuario.php" method="POST">
                        <?= csrf_campo() ?>
                        <div class="mb-3">
                            <label>Nome</label>
                            <input type="text" name="nome" class="form-control" maxlength="100" autocomplete="name" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" maxlength="100" autocomplete="email" required>
                        </div>
                        <div class="mb-3">
                            <label>Senha</label>
                            <input type="password" name="senha" class="form-control" minlength="8" autocomplete="new-password" required>
                            <div class="form-text">Use pelo menos 8 caracteres.</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="../login/login.php">Já possui conta?</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>