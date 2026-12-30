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

// Acima do post_max_size, o PHP descarta o formulário inteiro, inclusive o código CSRF
function upload_envio_descartado() {
    return $_SERVER['REQUEST_METHOD'] === 'POST' && !$_POST && !$_FILES && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0;
}

function upload_erro_descartado() {
    return "O arquivo não foi aceito. Envie um PDF, JPG, JPEG ou PNG de até " . upload_limite_texto() . ".";
}

// Confere e guarda o arquivo enviado. Retorna [nome salvo, mensagem de erro].
function upload_receber($envio) {
    $erro = $envio['error'] ?? UPLOAD_ERR_NO_FILE;

    if ($erro === UPLOAD_ERR_NO_FILE) {
        return ['', ''];
    }
    if ($erro === UPLOAD_ERR_INI_SIZE || $erro === UPLOAD_ERR_FORM_SIZE) {
        // O PHP descartou o arquivo pelo tamanho; o tipo só pode ser conferido pelo nome
        $extensao = strtolower(pathinfo($envio['name'], PATHINFO_EXTENSION));
        return ['', in_array($extensao, UPLOAD_EXTENSOES, true) ? upload_erro_tamanho() : UPLOAD_ERRO_TIPO];
    }
    if ($erro !== UPLOAD_ERR_OK) {
        return ['', "O envio do arquivo não foi concluído. Tente de novo."];
    }

    // Tipo lido do conteúdo do arquivo; a extensão salva vem desta lista, nunca do nome enviado
    $tipo = (new finfo(FILEINFO_MIME_TYPE))->file($envio['tmp_name']);
    if (!isset(UPLOAD_TIPOS[$tipo])) {
        return ['', UPLOAD_ERRO_TIPO];
    }
    if ($envio['size'] > upload_limite()) {
        return ['', upload_erro_tamanho()];
    }

    $pasta = __DIR__ . "/../uploads/";
    if (!is_dir($pasta)) mkdir($pasta, 0777, true);
    $arquivo = time() . "_" . bin2hex(random_bytes(8)) . "." . UPLOAD_TIPOS[$tipo];
    if (!move_uploaded_file($envio['tmp_name'], $pasta . $arquivo)) {
        return ['', "Não foi possível salvar o arquivo. Tente de novo."];
    }
    return [$arquivo, ''];
}

function upload_apagar($arquivo) {
    $arquivo = basename($arquivo ?? '');
    $caminho = __DIR__ . "/../uploads/" . $arquivo;
    if ($arquivo !== '' && is_file($caminho)) {
        unlink($caminho);
    }
}

// Campo de arquivo com a descrição e as mensagens usadas por js/upload.js
function upload_campo($rotulo) {
    ob_start(); ?>
                    <label for="conteudo"><?= $rotulo ?></label>
                    <input type="file" name="conteudo" id="conteudo" class="form-control"
                           accept=".<?= implode(',.', UPLOAD_EXTENSOES) ?>"
                           data-limite="<?= upload_limite() ?>"
                           data-erro-tipo="<?= htmlspecialchars(UPLOAD_ERRO_TIPO) ?>"
                           data-erro-tamanho="<?= htmlspecialchars(upload_erro_tamanho()) ?>"
                           aria-describedby="conteudo-erro conteudo-ajuda">
                    <div id="conteudo-erro" class="invalid-feedback" role="alert"></div>
                    <div id="conteudo-ajuda" class="form-text">
                        Tipos aceitos: PDF, JPG, JPEG e PNG. Tamanho máximo: <?= upload_limite_texto() ?>.
                    </div>
<?php
    return ob_get_clean();
}
?>