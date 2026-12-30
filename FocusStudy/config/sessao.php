<?php
// Inicia a sessão com cookies protegidos e envia os cabeçalhos de segurança.
// Deve ser o primeiro arquivo incluído em cada página.

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'path'     => '/',
    'secure'   => $https,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("Referrer-Policy: same-origin");
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; img-src 'self' data:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'");

// O navegador só considera este cabeçalho em HTTPS; depois disso, passa a usar sempre HTTPS
if (!preg_match('/^(localhost|127\.|\[::1\])/', $_SERVER['HTTP_HOST'] ?? '')) {
    header("Strict-Transport-Security: max-age=2592000");
}

// Endereço de um arquivo de css/ ou js/ com a versão dele, para o navegador
// não continuar usando uma cópia antiga depois de uma atualização
function recurso($caminho) {
    return "../$caminho?v=" . filemtime(__DIR__ . "/../$caminho");
}
?>