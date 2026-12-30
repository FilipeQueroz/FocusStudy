<?php
// Limita as tentativas de login com senha errada em uma janela de tempo.

const TENTATIVAS_CONTA  = 5;   // por conta, a partir do mesmo endereço
const TENTATIVAS_IP     = 30;  // por endereço, somando todas as contas
const TENTATIVAS_JANELA = 15;  // minutos

// Identificam a conta e o endereço de internet sem guardar nenhum dos dois em texto puro
function tentativas_chaves($conta) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    return [hash('sha256', "conta|$conta|$ip"), hash('sha256', "ip|$ip")];
}

function tentativas_bloqueado($chaves) {
    // Cria a tabela em bancos feitos antes deste recurso e descarta os registros antigos
    consultar("CREATE TABLE IF NOT EXISTS tentativas_login (
        id        INT      AUTO_INCREMENT PRIMARY KEY,
        chave     CHAR(64) NOT NULL,
        criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX (chave, criado_em)
    )");
    consultar("DELETE FROM tentativas_login WHERE criado_em < NOW() - INTERVAL ? MINUTE", TENTATIVAS_JANELA);

    $contar = fn($chave) => consultar("SELECT COUNT(*) FROM tentativas_login WHERE chave = ?", $chave)->fetch_row()[0];
    return $contar($chaves[0]) >= TENTATIVAS_CONTA || $contar($chaves[1]) >= TENTATIVAS_IP;
}

function tentativas_registrar($chaves) {
    consultar("INSERT INTO tentativas_login (chave) VALUES (?), (?)", ...$chaves);
}

// Depois de um login certo, zera a contagem da conta
function tentativas_limpar($chaves) {
    consultar("DELETE FROM tentativas_login WHERE chave = ?", $chaves[0]);
}
