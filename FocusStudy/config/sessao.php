<?php
// Sessão do usuário, cabeçalhos de segurança e proteção dos formulários.

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';

ini_set('session.use_strict_mode', '1'); // recusa códigos de sessão inventados
session_set_cookie_params([
    'path'     => '/',
    'secure'   => $https,  // em HTTPS, o cookie nunca trafega sem criptografia
    'httponly' => true,    // o JavaScript não consegue ler o cookie
    'samesite' => 'Lax',   // outros sites não enviam o cookie em formulários
]);
session_start();

header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("Referrer-Policy: same-origin");
// Só aceita scripts do próprio site; o único endereço externo é o do Bootstrap
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; img-src 'self' data:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'");

// O navegador só considera este cabeçalho em HTTPS; depois disso, passa a usar sempre HTTPS
if (!preg_match('/^(localhost|127\.|\[::1\])/', $_SERVER['HTTP_HOST'] ?? '')) {
    header("Strict-Transport-Security: max-age=2592000");
}

function redirecionar($endereco) {
    header("Location: $endereco");
    exit;
}

// Encerra a página com um código de erro HTTP e uma mensagem (aceita HTML)
function interromper($codigo, $mensagem) {
    http_response_code($codigo);
    header('Content-Type: text/html; charset=UTF-8');
    exit($mensagem);
}

// Garante que há alguém logado e retorna o id dessa pessoa
function exigir_login() {
    if (!isset($_SESSION['id_usuario'])) redirecionar('../login/login.php');
    return $_SESSION['id_usuario'];
}

// Campo escondido com o código secreto da sessão, incluído em todo formulário.
// Outro site não conhece esse código, então não consegue agir no lugar do usuário (CSRF).
function csrf_campo() {
    $_SESSION['csrf_token'] = $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}

// Informa se um formulário foi enviado, e recusa os que não têm o código da sessão
function formulario_enviado() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return false;

    if (!hash_equals($_SESSION['csrf_token'] ?? random_bytes(32), post('csrf_token'))) {
        interromper(403, "Não foi possível confirmar esta ação. O formulário pode ter expirado ou o arquivo enviado
            é grande demais. <a href='../dashboard/index.php'>Voltar ao dashboard</a>");
    }
    return true;
}

// Para as páginas que só executam uma ação e não têm tela própria
function exigir_formulario() {
    if (!formulario_enviado()) interromper(403, "Esta ação só pode ser feita pelo sistema.");
}

// Texto enviado em um campo do formulário, sem espaços nas pontas
function post($campo) {
    $valor = $_POST[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';
}
