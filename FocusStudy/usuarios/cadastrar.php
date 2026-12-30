<?php
// Criação de conta
require '../config/inicio.php';

$erro = '';

if (formulario_enviado()) {
    $senha = (string) ($_POST['senha'] ?? '');

    // Só tenta gravar se os dados estiverem certos. No banco fica apenas o hash da senha.
    $erro = usuario_erro(post('nome'), post('email'), $senha) ?: usuario_gravar(
        "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)",
        post('nome'), post('email'), password_hash($senha, PASSWORD_DEFAULT)
    );

    if (!$erro) {
        $_SESSION['sucesso'] = "Conta criada! Entre com seu e-mail e senha.";
        redirecionar('../login/login.php');
    }
}

topo('Cadastro', false);
?>
<div class="card shadow col-md-5 mx-auto">
    <div class="card-body">
        <h2 class="text-center mb-4">Cadastro</h2>
        <?php avisos($erro) ?>
        <form method="POST">
            <?= csrf_campo() ?>
            <?php
            campo('Nome', 'nome', post('nome'), 'type="text" maxlength="100" autocomplete="name" required');
            campo('Email', 'email', post('email'), 'type="email" maxlength="100" autocomplete="email" required');
            campo('Senha', 'senha', '', 'type="password" minlength="8" autocomplete="new-password" required', 'Use pelo menos 8 caracteres.');
            ?>
            <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
        </form>
        <div class="text-center mt-3"><a href="../login/login.php">Já possui conta?</a></div>
    </div>
</div>
<?php rodape();
