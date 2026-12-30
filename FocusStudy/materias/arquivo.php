<?php
// Entrega o arquivo de uma matéria somente ao dono dela
include('../config/sessao.php');
include('../config/conexao.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

$id         = (int) ($_GET['id'] ?? 0);
$id_usuario = $_SESSION['id_usuario'];

$stmt = $conexao->prepare("SELECT conteudo FROM materias WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $id, $id_usuario);
$stmt->execute();
$materia = $stmt->get_result()->fetch_assoc();

$tipos    = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'pdf' => 'application/pdf'];
$nome     = basename($materia['conteudo'] ?? '');
$extensao = strtolower(pathinfo($nome, PATHINFO_EXTENSION));
$caminho  = __DIR__ . '/../uploads/' . $nome;

if ($nome === '' || !isset($tipos[$extensao]) || !is_file($caminho)) {
    http_response_code(404);
    header('Content-Type: text/html; charset=UTF-8');
    echo "Arquivo não encontrado. <a href='listar.php'>Voltar às matérias</a>";
    exit;
}

session_write_close();
header_remove('Content-Security-Policy'); // pode impedir o leitor de PDF do navegador
header('Content-Type: ' . $tipos[$extensao]);
header('Content-Length: ' . filesize($caminho));
header('Content-Disposition: inline; filename="materia-' . $id . '.' . $extensao . '"');
readfile($caminho);
exit;
?>