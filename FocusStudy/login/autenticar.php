<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');
include('../config/tentativas.php');

csrf_verificar();

function recusar($mensagem) {
    $_SESSION['aviso'] = $mensagem;
    header("Location: login.php");
    exit;
}

$email = trim((string) ($_POST['email'] ?? ''));
$senha = (string) ($_POST['senha'] ?? '');

$stmt = $conexao->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$usuario = $stmt->get_result()->fetch_assoc();

tentativas_preparar($conexao);
$chaves = tentativas_chaves($usuario['id'] ?? strtolower($email));

if (tentativas_bloqueado($conexao, $chaves)) {
    recusar("Muitas tentativas de login. Aguarde " . TENTATIVAS_JANELA . " minutos e tente de novo.");
}

// A mesma mensagem nos dois casos, para não revelar quais e-mails têm conta
if (!$usuario || !password_verify($senha, $usuario['senha'])) {
    tentativas_registrar($conexao, $chaves);
    recusar("E-mail ou senha incorretos.");
}

tentativas_limpar($conexao, $chaves);

// Troca o código da sessão no login, contra sequestro de sessão
session_regenerate_id(true);

$_SESSION['usuario']    = $usuario['nome'];
$_SESSION['id_usuario'] = $usuario['id'];

header("Location: ../dashboard/index.php");
exit;
?>