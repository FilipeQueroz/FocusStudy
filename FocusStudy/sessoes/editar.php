<?php
// Correção de uma sessão de estudo já salva
require '../config/inicio.php';

$usuario  = exigir_login();
$id       = (int) ($_GET['id'] ?? 0);
$materias = materias_do_usuario($usuario);
$lista    = '../materias/listar.php?sessoes='; // abre a lista com as sessões da matéria à mostra
$erro     = '';

$sessao = consultar("SELECT * FROM sessoes_estudo WHERE id = ? AND usuario_id = ?", $id, $usuario)->fetch_assoc();
if (!$sessao) redirecionar('../materias/listar.php');
$voltar = $lista . $sessao['materia_id'];

if (formulario_enviado()) {
    foreach (['materia_id', 'duracao_min', 'data', 'anotacao'] as $campo) {
        $sessao[$campo] = post($campo);
    }

    $erro = isset($materias[$sessao['materia_id']])
        ? sessao_erro($sessao['duracao_min'], $sessao['data'], $sessao['anotacao'])
        : "Escolha uma matéria.";

    if (!$erro) {
        consultar("UPDATE sessoes_estudo SET materia_id = ?, duracao_min = ?, data = ?, anotacao = ? WHERE id = ?",
            $sessao['materia_id'], $sessao['duracao_min'], $sessao['data'], $sessao['anotacao'], $id);
        redirecionar($lista . $sessao['materia_id']);
    }
}

topo('Editar Sessão');
formulario_inicio('Editar Sessão', $erro);
seletor('Matéria', 'materia_id', $materias, $sessao['materia_id']);
campo('Duração, em minutos', 'duracao_min', $sessao['duracao_min'], 'type="number" min="1" max="1440" required');
campo('Data', 'data', $sessao['data'], 'type="date" max="' . date('Y-m-d') . '" required');
?>
            <div class="mb-3">
                <label for="anotacao" class="form-label">Anotação (opcional)</label>
                <textarea name="anotacao" id="anotacao" class="form-control" rows="3"><?= e($sessao['anotacao']) ?></textarea>
            </div>
<?php
formulario_fim($voltar, "excluir.php?id=$id");
rodape();
