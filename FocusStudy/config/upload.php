<?php
// Regras dos arquivos das matérias, usadas no formulário e na gravação

const UPLOAD_EXTENSOES  = ['pdf', 'jpg', 'jpeg', 'png'];
const UPLOAD_TIPOS      = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
const UPLOAD_LIMITE     = 10 * 1024 * 1024;
const UPLOAD_ERRO_TIPO  = "Tipo de arquivo não aceito. Envie um arquivo PDF, JPG, JPEG ou PNG.";

// Converte valores do php.ini, como "8M", para bytes
function upload_ini_bytes($opcao) {
    $valor = trim((string) ini_get($opcao));
    $fator = ['k' => 1024, 'm' => 1024 ** 2, 'g' => 1024 ** 3][strtolower(substr($valor, -1))] ?? 1;
    return (int) $valor * $fator;
}

// O menor valor entre o limite do sistema e os do servidor
function upload_limite() {
    $limites = [UPLOAD_LIMITE];
    if (($arquivo = upload_ini_bytes('upload_max_filesize')) > 0) $limites[] = $arquivo;
    // O envio inteiro inclui os outros campos do formulário, por isso a folga
    if (($envio = upload_ini_bytes('post_max_size')) > 0) $limites[] = $envio - 64 * 1024;
    return max(0, min($limites));
}

function upload_limite_texto() {
    $mb = floor(upload_limite() / 1024 / 1024 * 10) / 10;
    return str_replace('.', ',', (string) $mb) . " MB";
}

function upload_erro_tamanho() {
    return "Arquivo grande demais. O tamanho máximo é " . upload_limite_texto() . ".";
}
?>