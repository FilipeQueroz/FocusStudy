<?php
// Limita as tentativas de login com senha errada em uma janela de tempo.

const TENTATIVAS_CONTA  = 5;   // por conta, a partir do mesmo endereço
const TENTATIVAS_IP     = 30;  // por endereço, somando todas as contas
const TENTATIVAS_JANELA = 15;  // minutos

function tentativas_chaves($conta) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    return [
        'conta' => hash('sha256', "conta|$conta|$ip"),
        'ip'    => hash('sha256', "ip|$ip"),
    ];
}

function tentativas_preparar($conexao) {
    $conexao->query("CREATE TABLE IF NOT EXISTS tentativas_login (
        id        INT      AUTO_INCREMENT PRIMARY KEY,
        chave     CHAR(64) NOT NULL,
        criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX (chave, criado_em)
    )");
    $conexao->query("DELETE FROM tentativas_login WHERE criado_em < NOW() - INTERVAL 1 DAY");
}

function tentativas_total($conexao, $chave) {
    $minutos = TENTATIVAS_JANELA;
    $s = $conexao->prepare("SELECT COUNT(*) AS total FROM tentativas_login WHERE chave = ? AND criado_em > NOW() - INTERVAL ? MINUTE");
    $s->bind_param("si", $chave, $minutos);
    $s->execute();
    return $s->get_result()->fetch_assoc()['total'];
}

function tentativas_bloqueado($conexao, $chaves) {
    return tentativas_total($conexao, $chaves['conta']) >= TENTATIVAS_CONTA
        || tentativas_total($conexao, $chaves['ip'])    >= TENTATIVAS_IP;
}

function tentativas_registrar($conexao, $chaves) {
    $s = $conexao->prepare("INSERT INTO tentativas_login (chave) VALUES (?), (?)");
    $s->bind_param("ss", $chaves['conta'], $chaves['ip']);
    $s->execute();
}

function tentativas_limpar($conexao, $chaves) {
    $s = $conexao->prepare("DELETE FROM tentativas_login WHERE chave = ?");
    $s->bind_param("s", $chaves['conta']);
    $s->execute();
}
?>