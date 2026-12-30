<?php
// Lista de matérias, com as sessões de estudo de cada uma
require '../config/inicio.php';

$usuario = exigir_login();
$aberta  = (int) ($_GET['sessoes'] ?? 0); // matéria que já começa com as sessões à mostra

$materias = consultar("SELECT id, nome, horas, conteudo FROM materias WHERE usuario_id = ? ORDER BY nome", $usuario);

// Busca todas as sessões de uma vez e separa por matéria: [id da matéria => [sessões]]
$sessoes = [];
foreach (consultar("SELECT * FROM sessoes_estudo WHERE usuario_id = ? ORDER BY data DESC, id DESC", $usuario) as $sessao) {
    $sessoes[$sessao['materia_id']][] = $sessao;
}

topo('Matérias');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="mb-0">Matérias</h2>
    <div class="d-flex gap-2">
        <a href="../dashboard/index.php" class="btn btn-secondary">Dashboard</a>
        <a href="editar.php" class="btn btn-primary">Nova Matéria</a>
    </div>
</div>

<!-- No celular, cada linha vira um cartão e usa o data-rotulo como título do dado -->
<table class="table table-bordered bg-white tabela-cartoes">
    <thead>
        <tr><th>Nome</th><th>Suas Horas</th><th>Arquivo</th><th>Sessões</th><th>Ações</th></tr>
    </thead>
    <tbody>
    <?php foreach ($materias as $materia):
        $id    = $materia['id'];
        $lista = $sessoes[$id] ?? [];
        // Horas digitadas no cadastro mais as sessões do cronômetro
        $total = $materia['horas'] * 60 + array_sum(array_column($lista, 'duracao_min'));
    ?>
        <tr>
            <td class="titulo-cartao quebra-texto"><?= e($materia['nome']) ?></td>
            <td data-rotulo="Suas horas"><?= tempo_texto($total) ?></td>
            <td data-rotulo="Arquivo">
                <?php if ($materia['conteudo']): ?>
                    <a href="arquivo.php?id=<?= $id ?>" target="_blank" class="btn btn-success btn-sm">Abrir</a>
                <?php else: ?>
                    Sem arquivo
                <?php endif ?>
            </td>
            <td data-rotulo="Sessões">
                <?php if ($lista): ?>
                    <button class="btn btn-outline-info btn-sm" data-sessoes="<?= $id ?>">Ver (<?= count($lista) ?>)</button>
                <?php else: ?>
                    <span class="text-muted">Sem sessões</span>
                <?php endif ?>
            </td>
            <td data-rotulo="Ações">
                <div class="d-flex gap-2">
                    <a href="editar.php?id=<?= $id ?>" class="btn btn-primary btn-sm">Editar</a>
                    <a href="excluir.php?id=<?= $id ?>" class="btn btn-danger btn-sm">Excluir</a>
                </div>
            </td>
        </tr>
        <?php if ($lista): ?>
        <!-- Linha escondida, que o botão "Ver" mostra ou esconde (js/materias.js) -->
        <tr id="sessoes-<?= $id ?>" class="linha-sessoes <?= $id == $aberta ? '' : 'd-none' ?>">
            <td colspan="5" class="p-0">
                <ul class="list-group list-group-flush">
                    <?php foreach ($lista as $sessao): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center gap-3">
                        <div class="quebra-texto">
                            <small class="text-muted"><?= date('d/m/Y', strtotime($sessao['data'])) ?> • <?= tempo_texto($sessao['duracao_min']) ?></small>
                            <div><?= nl2br(e($sessao['anotacao'])) ?></div>
                        </div>
                        <a href="../sessoes/editar.php?id=<?= $sessao['id'] ?>" class="btn btn-sm btn-outline-primary flex-shrink-0">Editar</a>
                    </li>
                    <?php endforeach ?>
                </ul>
            </td>
        </tr>
        <?php endif ?>
    <?php endforeach ?>
    </tbody>
</table>
<?php rodape('js/materias.js');
