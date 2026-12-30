<?php
// Regras dos dados de matérias e tarefas, usadas ao criar e ao editar.
// Retornam a mensagem de erro, ou um texto vazio quando está tudo certo.

function materia_erro($nome, $horas) {
    if ($nome === '') return "Informe o nome da matéria.";
    if (iconv_strlen($nome, 'UTF-8') > 100) return "O nome da matéria pode ter até 100 caracteres.";
    if (!ctype_digit($horas) || (int) $horas > 100000) return "Informe as horas com um número inteiro, a partir de 0.";
    return '';
}

function tarefa_erro($titulo, $prioridade, $prazo) {
    if ($titulo === '') return "Informe o título da tarefa.";
    if (iconv_strlen($titulo, 'UTF-8') > 150) return "O título pode ter até 150 caracteres.";
    if (!in_array($prioridade, ['baixa', 'media', 'alta'], true)) return "Escolha uma prioridade.";
    if ($prazo !== null && !data_valida($prazo)) return "Informe um prazo válido.";
    return '';
}

function data_valida($texto) {
    $data = DateTime::createFromFormat('!Y-m-d', $texto);
    return $data && $data->format('Y-m-d') === $texto;
}

function sessao_erro($duracao, $data, $anotacao) {
    if (!ctype_digit($duracao) || (int) $duracao < 1 || (int) $duracao > 1440) return "A duração deve ter de 1 a 1440 minutos (24 horas).";
    if (!data_valida($data)) return "Informe uma data válida.";
    if ($data > date('Y-m-d')) return "A data não pode estar no futuro.";
    if (strlen($anotacao) > 60000) return "A anotação é grande demais.";
    return '';
}

function materia_pertence($conexao, $materia_id, $usuario_id) {
    $s = $conexao->prepare("SELECT id FROM materias WHERE id = ? AND usuario_id = ?");
    $s->bind_param("ii", $materia_id, $usuario_id);
    $s->execute();
    return $s->get_result()->num_rows > 0;
}
?>