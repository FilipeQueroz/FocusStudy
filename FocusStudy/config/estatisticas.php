<?php
// Cálculos das horas de estudo usados no dashboard e nas conquistas.
// A semana vai de segunda a domingo e conta só as sessões cronometradas,
// porque as horas digitadas no cadastro da matéria não têm data.

function semana_inicio($semanas_atras = 0) {
    return date('Y-m-d', strtotime('monday this week -' . (int) $semanas_atras . ' weeks'));
}

function minutos_da_semana($conexao, $usuario_id) {
    $inicio = semana_inicio();
    $s = $conexao->prepare("SELECT COALESCE(SUM(duracao_min), 0) AS total FROM sessoes_estudo WHERE usuario_id = ? AND data >= ?");
    $s->bind_param("is", $usuario_id, $inicio);
    $s->execute();
    return (int) $s->get_result()->fetch_assoc()['total'];
}

// Minutos por semana, da mais antiga para a atual: ['2026-12-28' => 120, ...]
function minutos_por_semana($conexao, $usuario_id, $quantidade = 8) {
    $semanas = [];
    for ($i = $quantidade - 1; $i >= 0; $i--) {
        $semanas[semana_inicio($i)] = 0;
    }

    $inicio = array_key_first($semanas);
    $s = $conexao->prepare("SELECT data, SUM(duracao_min) AS total FROM sessoes_estudo WHERE usuario_id = ? AND data >= ? GROUP BY data");
    $s->bind_param("is", $usuario_id, $inicio);
    $s->execute();

    foreach ($s->get_result() as $dia) {
        $semana = date('Y-m-d', strtotime('monday this week', strtotime($dia['data'])));
        if (isset($semanas[$semana])) $semanas[$semana] += $dia['total'];
    }
    return $semanas;
}

// Minutos por matéria, somando cadastro e sessões; as que passam do limite viram "Outras"
function minutos_por_materia($conexao, $usuario_id, $limite = 7) {
    $s = $conexao->prepare("
        SELECT m.nome, m.horas * 60 + COALESCE(SUM(s.duracao_min), 0) AS total
        FROM materias m
        LEFT JOIN sessoes_estudo s ON s.materia_id = m.id
        WHERE m.usuario_id = ?
        GROUP BY m.id, m.nome, m.horas
        HAVING total > 0
        ORDER BY total DESC, m.nome
    ");
    $s->bind_param("i", $usuario_id);
    $s->execute();
    $materias = $s->get_result()->fetch_all(MYSQLI_ASSOC);

    if (count($materias) > $limite + 1) {
        $outras   = array_sum(array_column(array_slice($materias, $limite), 'total'));
        $materias = array_slice($materias, 0, $limite);
        $materias[] = ['nome' => 'Outras', 'total' => $outras];
    }
    return $materias;
}

function tempo_texto($minutos) {
    $horas = intdiv((int) $minutos, 60);
    $resto = (int) $minutos % 60;
    if ($horas === 0 && $resto > 0) return "{$resto}min";
    return $resto > 0 ? "{$horas}h {$resto}min" : "{$horas}h";
}
?>