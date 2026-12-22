<?php
session_start();
include('../config/conexao.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

//INCLUSÃO DE MATÉRIA
$nome       = $_POST['nome']  ?? '';
$horas      = $_POST['horas'] ?? 0;
$usuario_id = $_SESSION['id_usuario'];

$arquivo = "";
if (isset($_FILES['conteudo']) && $_FILES['conteudo']['error'] === 0) {
    $tipos_permitidos = ['image/jpeg', 'image/png', 'application/pdf'];
    if (!in_array($_FILES['conteudo']['type'], $tipos_permitidos)) {
        echo "<div class='alert alert-danger container mt-3'>Tipo de arquivo não permitido.</div>";
        exit;
    }
    $pasta = "../uploads/";
    if (!is_dir($pasta)) mkdir($pasta, 0777, true);
    $arquivo = time() . "_" . basename($_FILES['conteudo']['name']);
    move_uploaded_file($_FILES['conteudo']['tmp_name'], $pasta . $arquivo);
}

$stmt = $conexao->prepare("INSERT INTO materias (usuario_id, nome, horas, conteudo) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isis", $usuario_id, $nome, $horas, $arquivo);
$stmt->execute();

header("Location: listar.php");
exit;
?>