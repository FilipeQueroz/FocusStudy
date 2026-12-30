<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');
include('../config/upload.php');
include('../config/validacao.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

function recusar($mensagem) {
    $_SESSION['aviso'] = $mensagem;
    header("Location: cadastrar.php");
    exit;
}

if (upload_envio_descartado()) recusar(upload_erro_descartado());

csrf_verificar();

//INCLUSÃO DE MATÉRIA
$nome       = trim((string) ($_POST['nome']  ?? ''));
$horas      = trim((string) ($_POST['horas'] ?? ''));
$usuario_id = $_SESSION['id_usuario'];

if ($erro = materia_erro($nome, $horas)) recusar($erro);

[$arquivo, $erro] = upload_receber($_FILES['conteudo'] ?? []);
if ($erro) recusar($erro);

$stmt = $conexao->prepare("INSERT INTO materias (usuario_id, nome, horas, conteudo) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isis", $usuario_id, $nome, $horas, $arquivo);
$stmt->execute();

header("Location: listar.php");
exit;
?>