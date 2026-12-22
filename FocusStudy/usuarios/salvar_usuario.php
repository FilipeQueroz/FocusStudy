<?php
include('../config/conexao.php');

$nome  = $_POST['nome']  ?? '';
$email = $_POST['email'] ?? '';
$senha = password_hash($_POST['senha'] ?? '', PASSWORD_DEFAULT);

$check = $conexao->prepare("SELECT id FROM usuarios WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "<div class='alert alert-danger container mt-3'>Este e-mail já está cadastrado. <a href='../usuarios/cadastrar.php'>Voltar</a></div>";
    exit;
}

$stmt = $conexao->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nome, $email, $senha);

if ($stmt->execute()) {
    header("Location: ../login/login.php");
    exit;
} else {
    echo "Erro ao cadastrar usuário.";
}
?>