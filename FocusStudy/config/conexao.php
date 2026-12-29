<?php
date_default_timezone_set('America/Sao_Paulo');

// Configuração padrão do XAMPP
$host    = "localhost";
$usuario = "root";
$senha   = "";
$banco   = "focusstudy";

// Na hospedagem, os dados do banco ficam em conexao.local.php, que não vai para o GitHub
if (file_exists(__DIR__ . '/conexao.local.php')) {
    include(__DIR__ . '/conexao.local.php');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conexao = @new mysqli($host, $usuario, $senha, $banco);
    $conexao->set_charset("utf8mb4");
} catch (mysqli_sql_exception $erro) {
    // O detalhe vai para o log do servidor, não para o visitante
    error_log("FocusStudy: " . $erro->getMessage());
    http_response_code(500);
    header('Content-Type: text/html; charset=UTF-8');
    die("Erro de conexão com o banco de dados. Confira a configuração em config/conexao.php.");
}
?>