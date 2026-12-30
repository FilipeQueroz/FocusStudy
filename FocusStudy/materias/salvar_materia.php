<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

csrf_verificar();

//INCLUSÃO DE MATÉRIA
$nome       = $_POST['nome']  ?? '';
$horas      = $_POST['horas'] ?? 0;
$usuario_id = $_SESSION['id_usuario'];

$arquivo = "";
if (isset($_FILES['conteudo']) && $_FILES['conteudo']['error'] === 0) {
    // Tipo lido do conteúdo do arquivo; a extensão salva vem desta lista, nunca do nome enviado
    $extensoes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
    $tipo = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['conteudo']['tmp_name']);
    if (!isset($extensoes[$tipo])) {
        echo "<div class='alert alert-danger container mt-3'>Tipo de arquivo não permitido.</div>";
        exit;
    }
    $pasta = "../uploads/";
    if (!is_dir($pasta)) mkdir($pasta, 0777, true);
    $arquivo = time() . "_" . bin2hex(random_bytes(8)) . "." . $extensoes[$tipo];
    if (!move_uploaded_file($_FILES['conteudo']['tmp_name'], $pasta . $arquivo)) {
        echo "<div class='alert alert-danger container mt-3'>Não foi possível salvar o arquivo.</div>";
        exit;
    }
}

$stmt = $conexao->prepare("INSERT INTO materias (usuario_id, nome, horas, conteudo) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isis", $usuario_id, $nome, $horas, $arquivo);
$stmt->execute();

header("Location: listar.php");
exit;
?>