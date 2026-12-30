<?php
// Painel: resumo das horas, meta semanal, cronômetro, tarefas e gráficos
require '../config/inicio.php';

$usuario = exigir_login();

// Alteração da meta semanal. Uma semana tem 168 horas.
if (formulario_enviado()) {
    $meta = max(1, min(168, (int) post('meta_horas')));
    consultar("UPDATE usuarios SET meta_horas_semana = ? WHERE id = ?", $meta, $usuario);
}

verificar_conquistas($usuario);

$resumo    = resumo_do_usuario($usuario);
$meta      = $resumo['meta'];
$progresso = $meta ? min(100, intdiv($resumo['semana'] * 100, $meta * 60)) : 0;
$materias  = materias_do_usuario($usuario);

// Tarefas separadas pela situação. As sem prazo ficam no fim da lista.
$tarefas = ['pendente' => [], 'feita' => []];
$todas   = consultar("
    SELECT t.*, m.nome AS materia FROM tarefas t
    INNER JOIN materias m ON t.materia_id = m.id
    WHERE m.usuario_id = ?
    ORDER BY t.prazo IS NULL, t.prazo, t.prioridade DESC
", $usuario);
foreach ($todas as $tarefa) {
    $tarefas[$tarefa['status']][] = $tarefa;
}

// Dados dos gráficos. A maior barra ocupa a altura (ou largura) toda, e as outras são proporcionais.
$por_semana    = minutos_por_semana($usuario);
$por_materia   = minutos_por_materia($usuario);
$maior_semana  = max($por_semana);
$escala_semana = max($maior_semana, $meta * 60, 1);
$maior_materia = $por_materia[0]['total'] ?? 1;

topo('Dashboard');
?>
<!-- Números gerais: [título, valor, largura no celular] -->
<div class="row g-3 mb-4">
    <?php foreach ([
        ['Total de Horas', tempo_texto($resumo['total']), 'col-12'],
        ['Matérias Estudadas', $resumo['materias'], 'col-6'],
        ['Nesta Semana', tempo_texto($resumo['semana']), 'col-6'],
    ] as [$titulo, $valor, $largura]): ?>
    <div class="<?= $largura ?> col-md-4">
        <div class="card shadow-sm h-100"><div class="card-body">
            <h5><?= $titulo ?></h5>
            <h2><?= $valor ?></h2>
        </div></div>
    </div>
    <?php endforeach ?>
</div>

<!-- Meta semanal -->
<div class="card shadow-sm mt-4"><div class="card-body">
    <h5>Progresso da Meta Semanal</h5>
    <div class="progress" style="height:25px" role="progressbar" aria-label="Progresso da meta semanal"
         aria-valuenow="<?= $progresso ?>" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar bg-success" style="width:<?= $progresso ?>%"><?= $progresso ?>%</div>
    </div>
    <small class="text-muted">
        <?= $meta
            ? tempo_texto($resumo['semana']) . " de {$meta}h nesta semana (segunda a domingo), contando as sessões do cronômetro."
            : 'Defina abaixo quantas horas você quer estudar por semana.' ?>
    </small>
</div></div>

<div class="card shadow-sm mt-4"><div class="card-body">
    <h5>Definir Meta Semanal</h5>
    <form method="POST" class="d-flex gap-2 mt-2">
        <?= csrf_campo() ?>
        <input type="number" name="meta_horas" class="form-control w-auto" placeholder="Horas" value="<?= $meta ?: '' ?>"
               min="1" max="168" aria-label="Meta de horas por semana" required>
        <button class="btn btn-primary">Salvar</button>
    </form>
</div></div>

<div class="card shadow-sm mt-4"><div class="card-body">
    <h4>Bem-vindo ao FocusStudy</h4>
    <p>Sistema de controle de estudos e produtividade.</p>
    <div class="d-flex gap-3 mt-3">
        <a href="../materias/listar.php" class="btn btn-primary">Matérias</a>
        <a href="../usuarios/configuracoes.php" class="btn btn-dark">Configurações</a>
    </div>
</div></div>

<!-- Cronômetro: js/dashboard.js controla o tempo e mostra os botões de cada etapa -->
<div class="card shadow-sm mt-4"><div class="card-body">
    <h4>Sessão de Estudo</h4>
    <?php if (!$materias): ?>
        <p class="text-muted mt-3">Nenhuma matéria cadastrada. <a href="../materias/editar.php">Cadastrar agora</a></p>
    <?php else: ?>
        <form id="cronometro" action="salvar_sessao.php" method="POST">
            <?= csrf_campo() ?>
            <input type="hidden" name="duracao_min">
            <?php seletor('Matéria', 'materia_id', $materias, '') ?>

            <div class="text-center my-4">
                <h1 id="tempo" class="display-3 fw-bold">00:00</h1>
                <small class="text-muted">min : seg</small>
            </div>

            <div class="d-flex gap-2 justify-content-center">
                <button type="button" id="btn-start" data-etapa="parado" class="btn btn-success">Iniciar</button>
                <button type="button" id="btn-pause" data-etapa="contando" class="btn btn-warning d-none">Pausar</button>
                <button type="button" id="btn-stop" data-etapa="contando" class="btn btn-danger d-none">Finalizar</button>
            </div>

            <div data-etapa="salvando" class="d-none mt-4">
                <label for="anotacao">Anotação (opcional)</label>
                <textarea name="anotacao" id="anotacao" class="form-control mb-3" rows="3" placeholder="O que você estudou nessa sessão?"></textarea>
                <button type="submit" class="btn btn-primary">Salvar Sessão</button>
                <button type="button" id="btn-cancel" class="btn btn-secondary">Cancelar</button>
            </div>
        </form>
    <?php endif ?>
</div></div>

<div class="card shadow-sm mt-4" id="tarefas"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Tarefas</h4>
        <a href="../tarefas/editar.php" class="btn btn-primary btn-sm">+ Nova Tarefa</a>
    </div>

    <?php if (!$tarefas['pendente']): ?>
        <p class="text-muted mt-3">Nenhuma tarefa pendente.</p>
    <?php endif ?>
    <div class="list-group mt-3">
        <?php foreach ($tarefas['pendente'] as $t):
            [$prioridade, $cor] = PRIORIDADES[$t['prioridade']];
        ?>
        <div class="list-group-item d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 gap-sm-3">
            <div class="quebra-texto">
                <h6 class="mb-1"><?= e($t['titulo']) ?></h6>
                <small class="text-muted"><?= e($t['materia']) ?> • <?= $t['prazo'] ? date('d/m/Y', strtotime($t['prazo'])) : 'Sem prazo' ?></small>
            </div>
            <form action="../tarefas/marcar.php" method="POST" class="d-flex justify-content-end gap-2 align-items-center flex-shrink-0">
                <?= csrf_campo() ?>
                <span class="badge bg-<?= $cor ?>"><?= $prioridade ?></span>
                <a href="../tarefas/editar.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                <button name="id" value="<?= $t['id'] ?>" class="btn btn-sm btn-success" aria-label="Concluir tarefa">✓</button>
            </form>
        </div>
        <?php endforeach ?>
    </div>

    <?php if ($tarefas['feita']): ?>
    <details class="mt-3">
        <summary>Concluídas (<?= count($tarefas['feita']) ?>)</summary>
        <div class="list-group mt-2">
            <?php foreach ($tarefas['feita'] as $t): ?>
            <div class="list-group-item d-flex justify-content-between align-items-center gap-3">
                <div class="quebra-texto text-muted">
                    <h6 class="mb-1"><?= e($t['titulo']) ?></h6>
                    <small><?= e($t['materia']) ?></small>
                </div>
                <form action="../tarefas/marcar.php" method="POST" class="d-flex gap-2 flex-shrink-0">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="status" value="pendente">
                    <button name="id" value="<?= $t['id'] ?>" class="btn btn-sm btn-outline-secondary">Reabrir</button>
                    <a href="../tarefas/excluir.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-danger">Excluir</a>
                </form>
            </div>
            <?php endforeach ?>
        </div>
    </details>
    <?php endif ?>
</div></div>

<div class="card shadow-sm mt-4" id="graficos"><div class="card-body">
    <h4>Horas de Estudo</h4>
    <div class="row g-4 mt-0">

        <!-- Colunas: o CSS calcula a altura a partir de --altura, que vai de 0 a 1 -->
        <div class="col-lg-6">
            <h6>Por semana</h6>
            <?php if (!$maior_semana): ?>
                <p class="text-muted">Salve uma sessão de estudo para ver as últimas 8 semanas aqui.</p>
            <?php else: ?>
                <p class="text-muted small mb-2">
                    Sessões do cronômetro nas últimas 8 semanas.
                    <?= $meta ? "A linha tracejada é a sua meta atual, de {$meta}h." : '' ?>
                </p>
                <div class="grafico-semanas">
                    <?php if ($meta): ?>
                        <div class="linha-meta" style="--altura:<?= round($meta * 60 / $escala_semana, 4) ?>"></div>
                    <?php endif ?>
                    <ol>
                        <?php foreach ($por_semana as $inicio => $minutos):
                            $atual = $inicio === segunda_feira();
                            $dia   = date('d/m', strtotime($inicio));
                            $dica  = ($atual ? 'Esta semana' : "Semana de $dia") . ': ' . tempo_texto($minutos);
                        ?>
                        <li tabindex="0" data-dica="<?= $dica ?>">
                            <span class="visually-hidden"><?= $dica ?></span>
                            <span class="area" aria-hidden="true">
                                <?php if ($minutos && ($atual || $minutos === $maior_semana)): // só a maior e a atual mostram o valor ?>
                                    <span class="valor <?= $minutos < $maior_semana ? 'valor-atual' : '' ?>"><?= tempo_texto($minutos) ?></span>
                                <?php endif ?>
                                <span class="barra" style="--altura:<?= round($minutos / $escala_semana, 4) ?>"></span>
                            </span>
                            <span class="rotulo" aria-hidden="true"><?= $atual ? 'Atual' : $dia ?></span>
                        </li>
                        <?php endforeach ?>
                    </ol>
                </div>
            <?php endif ?>
        </div>

        <!-- Barras horizontais -->
        <div class="col-lg-6">
            <h6>Por matéria</h6>
            <p class="text-muted small mb-2">
                <?= $por_materia ? 'Total de cada matéria, com as horas do cadastro e as sessões.' : 'As horas de cada matéria aparecem aqui.' ?>
            </p>
            <ul class="grafico-materias">
                <?php foreach ($por_materia as $m): ?>
                <li>
                    <span class="quebra-texto"><?= e($m['nome']) ?></span>
                    <strong><?= tempo_texto($m['total']) ?></strong>
                    <span class="barra" style="width:<?= max(1, round($m['total'] / $maior_materia * 100, 1)) ?>%"></span>
                </li>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
</div></div>
<?php rodape('js/dashboard.js');
