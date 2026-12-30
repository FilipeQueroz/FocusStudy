<?php
// Partes de HTML usadas em mais de uma página.

// Prepara um texto para aparecer na página sem que códigos HTML dentro dele funcionem
function e($texto) {
    return htmlspecialchars((string) $texto);
}

// Endereço de um arquivo de css/ ou js/ com a versão dele, para o navegador
// não continuar usando uma cópia antiga depois de uma atualização
function recurso($caminho) {
    return "../$caminho?v=" . filemtime(__DIR__ . "/../$caminho");
}

// Início da página. Sem $barra, a página não mostra o nome do usuário nem o botão Sair.
function topo($titulo, $barra = true) { ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $titulo ?> - FocusStudy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="<?= recurso('css/estilo.css') ?>" rel="stylesheet">
    <script src="<?= recurso('js/https.js') ?>"></script>
</head>
<body class="bg-light">

<?php if ($barra): ?>
<nav class="navbar navbar-dark bg-dark px-3 px-md-4 flex-nowrap barra-topo">
    <span class="navbar-brand">FocusStudy</span>
    <div class="d-flex align-items-center gap-3">
        <span class="usuario text-white text-truncate">Olá, <?= e($_SESSION['usuario']) ?></span>
        <a href="../login/logout.php" class="btn btn-danger btn-sm">Sair</a>
    </div>
</nav>
<?php endif ?>

<div class="container mt-3 mt-md-5 mb-5">
<?php }

// Fim da página, com o arquivo de JavaScript dela, se houver
function rodape($script = '') { ?>
</div>
<?php if ($script): ?>
<script src="<?= recurso($script) ?>"></script>
<?php endif ?>
</body>
</html>
<?php }

// Mostra a mensagem de erro desta página ou a de sucesso deixada pela anterior
function avisos($erro = '') {
    $sucesso = $_SESSION['sucesso'] ?? '';
    unset($_SESSION['sucesso']); // aparece uma vez só

    if ($erro)    echo '<div class="alert alert-danger" role="alert">' . e($erro) . '</div>';
    if ($sucesso) echo '<div class="alert alert-success" role="status">' . e($sucesso) . '</div>';
}

// Abre um cartão centralizado com título, avisos e formulário
function formulario_inicio($titulo, $erro = '', $largura = 'col-md-6') { ?>
<div class="card shadow <?= $largura ?> mx-auto">
    <div class="card-body">
        <h3 class="mb-4"><?= $titulo ?></h3>
        <?php avisos($erro) ?>
        <form method="POST" enctype="multipart/form-data">
            <?= csrf_campo() ?>
<?php }

// Botões e fechamento do formulário. O Excluir só aparece quando há um endereço para ele.
function formulario_fim($voltar, $excluir = '') { ?>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="<?= $voltar ?>" class="btn btn-secondary">Cancelar</a>
                <?php if ($excluir): ?>
                    <a href="<?= $excluir ?>" class="btn btn-outline-danger ms-auto">Excluir</a>
                <?php endif ?>
            </div>
        </form>
    </div>
</div>
<?php }

// Campo de texto, número, data etc. $atributos completa o <input> (tipo, limites, required...)
function campo($rotulo, $nome, $valor, $atributos, $ajuda = '') { ?>
            <div class="mb-3">
                <label for="<?= $nome ?>" class="form-label"><?= $rotulo ?></label>
                <input name="<?= $nome ?>" id="<?= $nome ?>" class="form-control" value="<?= e($valor) ?>" <?= $atributos ?>>
                <?php if ($ajuda): ?><div class="form-text"><?= $ajuda ?></div><?php endif ?>
            </div>
<?php }

// Lista de opções, no formato [valor => texto], com a atual já selecionada
function seletor($rotulo, $nome, $opcoes, $atual) { ?>
            <div class="mb-3">
                <label for="<?= $nome ?>" class="form-label"><?= $rotulo ?></label>
                <select name="<?= $nome ?>" id="<?= $nome ?>" class="form-select" required>
                    <?php foreach ($opcoes as $valor => $texto): ?>
                        <option value="<?= $valor ?>" <?= $valor == $atual ? 'selected' : '' ?>><?= e($texto) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
<?php }

// Página que pede confirmação antes de excluir. $pergunta aceita HTML.
function confirmar_exclusao($titulo, $pergunta, $voltar) {
    topo($titulo, false) ?>
<div class="card shadow col-md-5 mx-auto">
    <div class="card-body text-center quebra-texto">
        <h4 class="mb-3"><?= $titulo ?></h4>
        <p><?= $pergunta ?></p>
        <form method="POST" class="d-flex justify-content-center gap-3 mt-4">
            <?= csrf_campo() ?>
            <a href="<?= $voltar ?>" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-danger">Sim, excluir</button>
        </form>
    </div>
</div>
<?php rodape();
}
