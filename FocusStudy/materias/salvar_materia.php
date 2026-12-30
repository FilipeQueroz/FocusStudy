<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');
include('../config/upload.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

function recusar($mensagem) {
    $_SESSION['aviso'] = $mensagem;
    header("Location: cadastrar.php");
    exit;
}

// Acima do post_max_size, o PHP descarta o formulário inteiro, inclusive o código CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$_POST && !$_FILES && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    recusar("O arquivo não foi aceito. Envie um PDF, JPG, JPEG ou PNG de até " . upload_limite_texto() . ".");
}

csrf_verificar();

//INCLUSÃO DE MATÉRIA
$nome       = $_POST['nome']  ?? '';
$horas      = $_POST['horas'] ?? 0;
$usuario_id = $_SESSION['id_usuario'];

$envio = $_FILES['conteudo'] ?? ['error' => UPLOAD_ERR_NO_FILE];

$arquivo = "";
if ($envio['error'] === UPLOAD_ERR_INI_SIZE || $envio['error'] === UPLOAD_ERR_FORM_SIZE) {
    // O PHP descartou o arquivo pelo tamanho; o tipo só pode ser conferido pelo nome
    $extensao = strtolower(pathinfo($envio['name'], PATHINFO_EXTENSION));
    recusar(in_array($extensao, UPLOAD_EXTENSOES, true) ? upload_erro_tamanho() : UPLOAD_ERRO_TIPO);
} elseif ($envio['error'] === UPLOAD_ERR_OK) {
    // Tipo lido do conteúdo do arquivo; a extensão salva vem desta lista, nunca do nome enviado
    $tipo = (new finfo(FILEINFO_MIME_TYPE))->file($envio['tmp_name']);
    if (!isset(UPLOAD_TIPOS[$tipo])) {
        recusar(UPLOAD_ERRO_TIPO);
    }
    if ($envio['size'] > upload_limite()) {
        recusar(upload_erro_tamanho());
    }
    $pasta = "../uploads/";
    if (!is_dir($pasta)) mkdir($pasta, 0777, true);
    $arquivo = time() . "_" . bin2hex(random_bytes(8)) . "." . UPLOAD_TIPOS[$tipo];
    if (!move_uploaded_file($envio['tmp_name'], $pasta . $arquivo)) {
        recusar("Não foi possível salvar o arquivo. Tente de novo.");
    }
} elseif ($envio['error'] !== UPLOAD_ERR_NO_FILE) {
    recusar("O envio do arquivo não foi concluído. Tente de novo.");
}

$stmt = $conexao->prepare("INSERT INTO materias (usuario_id, nome, horas, conteudo) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isis", $usuario_id, $nome, $horas, $arquivo);
$stmt->execute();

header("Location: listar.php");
exit;
?>