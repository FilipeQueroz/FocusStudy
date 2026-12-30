<?php
// Salva a sessão enviada pelo cronômetro do dashboard
require '../config/inicio.php';

$usuario = exigir_login();
exigir_formulario();

$materia = post('materia_id');
$hoje    = date('Y-m-d');

// Ignora sessões inválidas ou de matérias que não são do usuário
if (isset(materias_do_usuario($usuario)[$materia]) && !sessao_erro(post('duracao_min'), $hoje, post('anotacao'))) {
    consultar("INSERT INTO sessoes_estudo (materia_id, usuario_id, duracao_min, data, anotacao) VALUES (?, ?, ?, ?, ?)",
        $materia, $usuario, post('duracao_min'), $hoje, post('anotacao'));
    verificar_conquistas($usuario);
}

redirecionar('index.php');
