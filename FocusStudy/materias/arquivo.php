<?php
// Entrega o arquivo de uma matéria somente ao dono dela
require '../config/inicio.php';
require '../config/upload.php';

$usuario = exigir_login();
$id      = (int) ($_GET['id'] ?? 0);
$materia = consultar("SELECT conteudo FROM materias WHERE id = ? AND usuario_id = ?", $id, $usuario)->fetch_assoc();

$nome     = basename($materia['conteudo'] ?? '');
$caminho  = UPLOAD_PASTA . $nome;
$extensao = strtolower(pathinfo($nome, PATHINFO_EXTENSION));
$tipo     = array_search($extensao === 'jpeg' ? 'jpg' : $extensao, UPLOAD_TIPOS, true);

if (!$tipo || !is_file($caminho)) {
    interromper(404, "Arquivo não encontrado. <a href='listar.php'>Voltar às matérias</a>");
}

session_write_close(); // libera as outras páginas enquanto o arquivo é enviado
header_remove('Content-Security-Policy'); // pode impedir o leitor de PDF do navegador
header("Content-Type: $tipo");
header('Content-Length: ' . filesize($caminho));
header("Content-Disposition: inline; filename=\"materia-$id.$extensao\"");
readfile($caminho);
