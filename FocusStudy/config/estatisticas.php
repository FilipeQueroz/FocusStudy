<?php
// Horas de estudo do usuário e as conquistas que dependem delas.
// A semana vai de segunda a domingo e conta só as sessões cronometradas,
// porque as horas digitadas no cadastro da matéria não têm data.

// Segunda-feira da semana de uma data (por padrão, a de hoje)
function segunda_feira($data = 'today') {
    return date('Y-m-d', strtotime('monday this week', strtotime($data)));
}

// Números gerais do usuário. Os tempos são em minutos.
function resumo_do_usuario($usuario) {
    $resumo = consultar("
        SELECT u.meta_horas_semana AS meta,
               (SELECT COALESCE(SUM(horas), 0) * 60 FROM materias WHERE usuario_id = u.id)
                   + COALESCE(SUM(s.duracao_min), 0) AS total,
               COALESCE(SUM(IF(s.data >= ?, s.duracao_min, 0)), 0) AS semana,
               COUNT(s.id) AS sessoes,
               COUNT(DISTINCT s.materia_id) AS materias,
               COALESCE(SUM(s.anotacao <> ''), 0) AS anotacoes,
               (SELECT COUNT(*) FROM tarefas t INNER JOIN materias m ON t.materia_id = m.id
                WHERE m.usuario_id = u.id AND t.status = 'feita') AS tarefas_feitas
        FROM usuarios u
        LEFT JOIN sessoes_estudo s ON s.usuario_id = u.id
        WHERE u.id = ?
        GROUP BY u.id, u.meta_horas_semana
    ", segunda_feira(), $usuario)->fetch_assoc();

    // A conta foi apagada do banco com a pessoa ainda logada
    if (!$resumo) redirecionar('../login/logout.php');

    return array_map('intval', $resumo);
}

// Minutos nas últimas 8 semanas, da mais antiga para a atual: ['2026-12-28' => 120, ...]
function minutos_por_semana($usuario) {
    // Começa com todas zeradas, para as semanas sem estudo também aparecerem
    $semanas = [];
    for ($i = 7; $i >= 0; $i--) {
        $semanas[segunda_feira("-$i weeks")] = 0;
    }

    $dias = consultar("SELECT data, duracao_min FROM sessoes_estudo WHERE usuario_id = ? AND data >= ?",
        $usuario, array_key_first($semanas));
    foreach ($dias as $dia) {
        $semana = segunda_feira($dia['data']);
        if (isset($semanas[$semana])) $semanas[$semana] += $dia['duracao_min'];
    }
    return $semanas;
}

// Minutos por matéria, da maior para a menor, somando as horas do cadastro e as sessões
function minutos_por_materia($usuario) {
    $materias = consultar("
        SELECT m.nome, m.horas * 60 + COALESCE(SUM(s.duracao_min), 0) AS total
        FROM materias m
        LEFT JOIN sessoes_estudo s ON s.materia_id = m.id
        WHERE m.usuario_id = ?
        GROUP BY m.id, m.nome, m.horas
        HAVING total > 0
        ORDER BY total DESC, m.nome
    ", $usuario)->fetch_all(MYSQLI_ASSOC);

    // Com muitas matérias, as menores são somadas em "Outras"
    if (count($materias) > 8) {
        $outras   = array_sum(array_column(array_slice($materias, 7), 'total'));
        $materias = [...array_slice($materias, 0, 7), ['nome' => 'Outras', 'total' => $outras]];
    }
    return $materias;
}

// Minutos em texto: 45 => "45min", 60 => "1h", 90 => "1h 30min"
function tempo_texto($minutos) {
    $horas = intdiv((int) $minutos, 60);
    $resto = (int) $minutos % 60;
    if ($resto === 0) return "{$horas}h";
    return $horas > 0 ? "{$horas}h {$resto}min" : "{$resto}min";
}

// Entrega as conquistas que o usuário alcançou e ainda não tem
function verificar_conquistas($usuario) {
    $r = resumo_do_usuario($usuario);

    // Os números são os ids da tabela "conquistas"
    $alcancadas = array_keys(array_filter([
        1 => $r['sessoes'] >= 1,
        2 => $r['total'] >= 5 * 60,
        3 => $r['total'] >= 20 * 60,
        4 => $r['tarefas_feitas'] >= 1,
        5 => $r['anotacoes'] >= 5,
        6 => $r['meta'] > 0 && $r['semana'] >= $r['meta'] * 60,
    ]));

    $obtidas = consultar("SELECT conquista_id FROM usuario_conquistas WHERE usuario_id = ?", $usuario)->fetch_all();
    foreach (array_diff($alcancadas, array_column($obtidas, 0)) as $conquista) {
        consultar("INSERT INTO usuario_conquistas (usuario_id, conquista_id) VALUES (?, ?)", $usuario, $conquista);
    }
}
