<?php
include_once(__DIR__ . '/estatisticas.php');

function verificar_conquistas($conexao, $uid) {
    $q = fn($sql) => call_user_func(function() use ($conexao, $sql, $uid) {
        $s = $conexao->prepare($sql);
        $s->bind_param("i", $uid);
        $s->execute();
        return $s->get_result()->fetch_assoc()['total'] ?? 0;
    });

    $horas_sessoes  = $q("SELECT COALESCE(SUM(duracao_min) / 60, 0) AS total FROM sessoes_estudo WHERE usuario_id = ?");
    $horas_materias = $q("SELECT COALESCE(SUM(horas), 0) AS total FROM materias WHERE usuario_id = ?");
    $horas          = round($horas_sessoes + $horas_materias, 1);
    $sessoes   = $q("SELECT COUNT(*) as total FROM sessoes_estudo WHERE usuario_id = ?");
    $tarefas   = $q("SELECT COUNT(*) as total FROM tarefas t INNER JOIN materias m ON t.materia_id = m.id WHERE m.usuario_id = ? AND t.status = 'feita'");
    $anotacoes = $q("SELECT COUNT(*) as total FROM sessoes_estudo WHERE usuario_id = ? AND anotacao != ''");
    $meta      = $q("SELECT meta_horas_semana as total FROM usuarios WHERE id = ?");
    $semana    = minutos_da_semana($conexao, $uid) / 60;

    $ganhar = array_filter([
        1 => $sessoes  >= 1,
        2 => $horas    >= 5,
        3 => $horas    >= 20,
        4 => $tarefas  >= 1,
        5 => $anotacoes >= 5,
        6 => $meta > 0 && $semana >= $meta,
    ]);

    foreach (array_keys($ganhar) as $cid) {
        $s = $conexao->prepare("SELECT 1 FROM usuario_conquistas WHERE usuario_id = ? AND conquista_id = ?");
        $s->bind_param("ii", $uid, $cid);
        $s->execute();
        if ($s->get_result()->num_rows === 0) {
            $s = $conexao->prepare("INSERT INTO usuario_conquistas (usuario_id, conquista_id) VALUES (?, ?)");
            $s->bind_param("ii", $uid, $cid);
            $s->execute();
        }
    }
}
?>