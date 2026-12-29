<?php
session_start();
include('../config/conexao.php');

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$stmt = $conexao->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$usuario = $stmt->get_result()->fetch_assoc();

if (!$usuario) {
    echo "Usuário não encontrado.";
    exit;
}

if (!password_verify($senha, $usuario['senha'])) {
    echo "Senha incorreta.";
    exit;
}

// Troca o código da sessão no login, contra sequestro de sessão
session_regenerate_id(true);

$_SESSION['usuario']    = $usuario['nome'];
$_SESSION['id_usuario'] = $usuario['id'];

header("Location: ../dashboard/index.php");
exit;
?>