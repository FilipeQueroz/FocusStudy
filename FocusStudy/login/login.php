<?php
// Tela de login
require '../config/inicio.php';
require '../config/tentativas.php';

if (isset($_SESSION['id_usuario'])) redirecionar('../dashboard/index.php');

$erro = '';

if (formulario_enviado()) {
    $senha   = (string) ($_POST['senha'] ?? ''); // sem trim: espaços fazem parte da senha
    $usuario = consultar("SELECT id, nome, senha FROM usuarios WHERE email = ?", post('email'))->fetch_assoc();
    $chaves  = tentativas_chaves($usuario['id'] ?? strtolower(post('email')));

    if (tentativas_bloqueado($chaves)) {
        $erro = "Muitas tentativas de login. Aguarde " . TENTATIVAS_JANELA . " minutos e tente de novo.";
    } elseif (!$usuario || !password_verify($senha, $usuario['senha'])) {
        // A mesma mensagem nos dois casos, para não revelar quais e-mails têm conta
        tentativas_registrar($chaves);
        $erro = "E-mail ou senha incorretos.";
    } else {
        tentativas_limpar($chaves);
        session_regenerate_id(true); // código de sessão novo, contra sequestro de sessão
        $_SESSION['usuario']    = $usuario['nome'];
        $_SESSION['id_usuario'] = $usuario['id'];
        redirecionar('../dashboard/index.php');
    }
}

topo('Login', false);
?>
<div class="card shadow col-md-5 mx-auto">
    <div class="card-body">
        <h2 class="text-center mb-4">FocusStudy</h2>
        <?php avisos($erro) ?>
        <form method="POST">
            <?= csrf_campo() ?>
            <?php
            campo('Email', 'email', post('email'), 'type="email" autocomplete="username" required');
            campo('Senha', 'senha', '', 'type="password" autocomplete="current-password" required');
            ?>
            <button type="submit" class="btn btn-success w-100">Entrar</button>
        </form>
        <div class="text-center mt-3"><a href="../usuarios/cadastrar.php">Criar conta</a></div>
    </div>
</div>
<?php rodape();
