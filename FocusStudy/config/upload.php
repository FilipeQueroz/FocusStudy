<?php
// Regras e gravação dos arquivos das matérias.

const UPLOAD_EXTENSOES = ['pdf', 'jpg', 'jpeg', 'png'];
const UPLOAD_TIPOS     = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
const UPLOAD_LIMITE    = 10 * 1024 * 1024; // 10 MB
const UPLOAD_PASTA     = __DIR__ . '/../uploads/';
const UPLOAD_ERRO_TIPO = "Tipo de arquivo não aceito. Envie um arquivo PDF, JPG, JPEG ou PNG.";

// O menor valor, em bytes, entre o limite do sistema e os do servidor (php.ini)
function upload_limite() {
    $limites = [UPLOAD_LIMITE];
    // O envio inteiro (post_max_size) inclui os outros campos do formulário, por isso a folga
    foreach (['upload_max_filesize' => 0, 'post_max_size' => 64 * 1024] as $opcao => $folga) {
        // Converte valores como "8M" para bytes; 0 significa sem limite
        $valor = ini_get($opcao);
        $fator = ['K' => 1024, 'M' => 1024 ** 2, 'G' => 1024 ** 3][strtoupper(substr($valor, -1))] ?? 1;
        if ((int) $valor > 0) $limites[] = (int) $valor * $fator - $folga;
    }
    return max(0, min($limites));
}

function upload_limite_texto() {
    // Arredonda para baixo, com uma casa: 1,9 MB
    return str_replace('.', ',', floor(upload_limite() / 1024 ** 2 * 10) / 10) . " MB";
}

function upload_erro_tamanho() {
    return "Arquivo grande demais. O tamanho máximo é " . upload_limite_texto() . ".";
}

// Acima do post_max_size, o PHP descarta o formulário inteiro, inclusive o código CSRF
function upload_envio_descartado() {
    return $_SERVER['REQUEST_METHOD'] === 'POST' && !$_POST && !$_FILES && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0;
}

// Confere e guarda o arquivo enviado. Retorna [nome salvo, mensagem de erro].
function upload_receber($envio) {
    $codigo = $envio['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($codigo === UPLOAD_ERR_NO_FILE) return ['', ''];

    if ($codigo === UPLOAD_ERR_INI_SIZE) {
        // O PHP descartou o arquivo pelo tamanho; o tipo só pode ser conferido pelo nome
        $extensao = strtolower(pathinfo($envio['name'], PATHINFO_EXTENSION));
        return ['', in_array($extensao, UPLOAD_EXTENSOES, true) ? upload_erro_tamanho() : UPLOAD_ERRO_TIPO];
    }
    if ($codigo !== UPLOAD_ERR_OK) return ['', "O envio do arquivo não foi concluído. Tente de novo."];

    // Tipo lido do conteúdo do arquivo; a extensão salva vem da lista, nunca do nome enviado
    $tipo = (new finfo(FILEINFO_MIME_TYPE))->file($envio['tmp_name']);
    if (!isset(UPLOAD_TIPOS[$tipo])) return ['', UPLOAD_ERRO_TIPO];
    if ($envio['size'] > upload_limite()) return ['', upload_erro_tamanho()];

    // O nome aleatório evita repetições e não revela o nome original
    $arquivo = time() . "_" . bin2hex(random_bytes(8)) . "." . UPLOAD_TIPOS[$tipo];
    if (!is_dir(UPLOAD_PASTA)) mkdir(UPLOAD_PASTA, 0777, true);
    if (!move_uploaded_file($envio['tmp_name'], UPLOAD_PASTA . $arquivo)) {
        return ['', "Não foi possível salvar o arquivo. Tente de novo."];
    }
    return [$arquivo, ''];
}

function upload_apagar($arquivo) {
    // basename() impede que o nome aponte para fora da pasta de arquivos
    $caminho = UPLOAD_PASTA . basename($arquivo);
    if ($arquivo && is_file($caminho)) unlink($caminho);
}

// Campo de arquivo. Os atributos data-* são lidos por js/upload.js, que avisa antes do envio.
function upload_campo($rotulo) { ?>
            <div class="mb-3">
                <label for="conteudo" class="form-label"><?= $rotulo ?></label>
                <input type="file" name="conteudo" id="conteudo" class="form-control"
                       accept=".<?= implode(',.', UPLOAD_EXTENSOES) ?>"
                       data-limite="<?= upload_limite() ?>"
                       data-erro-tipo="<?= UPLOAD_ERRO_TIPO ?>"
                       data-erro-tamanho="<?= upload_erro_tamanho() ?>"
                       aria-describedby="conteudo-erro conteudo-ajuda">
                <div id="conteudo-erro" class="invalid-feedback" role="alert"></div>
                <div id="conteudo-ajuda" class="form-text">
                    Tipos aceitos: PDF, JPG, JPEG e PNG. Tamanho máximo: <?= upload_limite_texto() ?>.
                </div>
            </div>
<?php }
