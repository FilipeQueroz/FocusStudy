<?php
// Acesso ao banco de dados.

// Abre a conexão na primeira consulta e reaproveita a mesma nas seguintes
function banco() {
    static $conexao;
    if ($conexao) return $conexao;

    // Configuração padrão do XAMPP
    $host    = "localhost";
    $usuario = "root";
    $senha   = "";
    $banco   = "focusstudy";

    // Na hospedagem, os dados acima são trocados por este arquivo, que não vai para o GitHub
    if (file_exists(__DIR__ . '/conexao.local.php')) {
        include __DIR__ . '/conexao.local.php';
    }

    // Faz os erros do banco virarem exceções, em qualquer versão do PHP
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $conexao = @new mysqli($host, $usuario, $senha, $banco);
        $conexao->set_charset("utf8mb4");
        return $conexao;
    } catch (mysqli_sql_exception $erro) {
        // O detalhe vai para o log do servidor, não para o visitante
        error_log("FocusStudy: " . $erro->getMessage());
        interromper(500, "Erro de conexão com o banco de dados. Confira a configuração em config/conexao.php.");
    }
}

// Executa um comando SQL. Cada "?" recebe um dos valores, enviado separado do
// comando, o que impede injeção de SQL. Em um SELECT, retorna o resultado.
function consultar($sql, ...$valores) {
    $comando = banco()->prepare($sql);
    if ($valores) {
        // "s" (texto) serve para todos: o MySQL converte para o tipo da coluna
        $comando->bind_param(str_repeat('s', count($valores)), ...$valores);
    }
    $comando->execute();
    return $comando->get_result();
}
