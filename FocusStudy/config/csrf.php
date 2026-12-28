<?php
// Proteção contra CSRF: impede que outro site dispare ações com o usuário logado.
// Requer uma sessão já iniciada (session_start).

function csrf_campo() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}

// Interrompe a página se a requisição não for um POST vindo de um formulário do próprio sistema
function csrf_verificar() {
    $enviado = $_POST['csrf_token'] ?? '';
    $valido  = $_SERVER['REQUEST_METHOD'] === 'POST'
        && !empty($_SESSION['csrf_token'])
        && is_string($enviado)
        && hash_equals($_SESSION['csrf_token'], $enviado);

    if (!$valido) {
        http_response_code(403);
        header('Content-Type: text/html; charset=UTF-8');
        echo "Não foi possível confirmar esta ação. O formulário pode ter expirado ou o arquivo enviado é grande demais. ";
        echo "<a href='../dashboard/index.php'>Voltar ao dashboard</a>";
        exit;
    }
}
?>