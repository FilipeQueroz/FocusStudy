<?php
// Regras dos dados enviados. As funções *_erro retornam a mensagem
// do primeiro problema encontrado, ou um texto vazio quando está tudo certo.

// Prioridades das tarefas: valor no banco => [texto, cor do Bootstrap]
const PRIORIDADES = [
    'baixa' => ['Baixa', 'info'],
    'media' => ['Média', 'warning'],
    'alta'  => ['Alta', 'danger'],
];

function usuario_erro($nome, $email, $senha) {
    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) return "Preencha o nome e um e-mail válido.";
    if (strlen($senha) < 8) return "A senha precisa ter pelo menos 8 caracteres.";
    return '';
}

function materia_erro($nome, $horas) {
    if ($nome === '') return "Informe o nome da matéria.";
    if (iconv_strlen($nome, 'UTF-8') > 100) return "O nome da matéria pode ter até 100 caracteres.";
    if (!ctype_digit($horas) || $horas > 100000) return "Informe as horas com um número inteiro, a partir de 0.";
    return '';
}

function tarefa_erro($titulo, $prioridade, $prazo) {
    if ($titulo === '') return "Informe o título da tarefa.";
    if (iconv_strlen($titulo, 'UTF-8') > 150) return "O título pode ter até 150 caracteres.";
    if (!isset(PRIORIDADES[$prioridade])) return "Escolha uma prioridade.";
    if ($prazo !== '' && !data_valida($prazo)) return "Informe um prazo válido.";
    return '';
}

function sessao_erro($duracao, $data, $anotacao) {
    if (!ctype_digit($duracao) || $duracao < 1 || $duracao > 1440) return "A duração deve ter de 1 a 1440 minutos (24 horas).";
    if (!data_valida($data)) return "Informe uma data válida.";
    if ($data > date('Y-m-d')) return "A data não pode estar no futuro.";
    if (strlen($anotacao) > 60000) return "A anotação é grande demais.";
    return '';
}

// Recusa datas que não existem, como 2027-02-31
function data_valida($texto) {
    $data = DateTime::createFromFormat('!Y-m-d', $texto);
    return $data && $data->format('Y-m-d') === $texto;
}

// Grava os dados de um usuário e retorna a mensagem de erro, se houver
function usuario_gravar($sql, ...$valores) {
    try {
        consultar($sql, ...$valores);
        return '';
    } catch (mysqli_sql_exception $erro) {
        // 1062: o e-mail é único na tabela
        return $erro->getCode() === 1062 ? "Este e-mail já está em uso." : "Não foi possível salvar. Confira os dados.";
    }
}

// Matérias do usuário no formato [id => nome], usado também para conferir se uma matéria é dele
function materias_do_usuario($usuario) {
    $materias = consultar("SELECT id, nome FROM materias WHERE usuario_id = ? ORDER BY nome", $usuario);
    return array_column($materias->fetch_all(MYSQLI_ASSOC), 'nome', 'id');
}
