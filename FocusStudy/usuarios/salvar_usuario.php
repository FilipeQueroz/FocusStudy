<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');

csrf_verificar();

function recusar($mensagem) {
    $_SESSION['aviso'] = $mensagem;
    header("Location: cadastrar.php");
    exit;
}

$nome  = trim((string) ($_POST['nome']  ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$senha = (string) ($_POST['senha'] ?? '');

if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    recusar("Preencha o nome e um e-mail válido.");
}

if (strlen($senha) < 8) {
    recusar("A senha precisa ter pelo menos 8 caracteres.");
}

$hash = password_hash($senha, PASSWORD_DEFAULT);

try {
    $stmt = $conexao->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nome, $email, $hash);
    $stmt->execute();
} catch (mysqli_sql_exception $erro) {
    // 1062: o e-mail é único na tabela
    recusar($erro->getCode() === 1062 ? "Este e-mail já está cadastrado." : "Não foi possível criar a conta. Confira os dados.");
}

$_SESSION['sucesso'] = "Conta criada! Entre com seu e-mail e senha.";
header("Location: ../login/login.php");
exit;
?>