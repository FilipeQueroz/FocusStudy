<?php
// Formulário de matéria: com ?id= na URL, edita; sem id, cadastra uma nova
require '../config/inicio.php';
require '../config/upload.php';

$usuario = exigir_login();
$id      = (int) ($_GET['id'] ?? 0);
$materia = ['nome' => '', 'horas' => '', 'conteudo' => ''];
$erro    = '';

if ($id) {
    // A busca pelo dono impede abrir a matéria de outra pessoa trocando o id
    $materia = consultar("SELECT nome, horas, conteudo FROM materias WHERE id = ? AND usuario_id = ?", $id, $usuario)->fetch_assoc();
    if (!$materia) redirecionar('listar.php');
}

if (upload_envio_descartado()) {
    $erro = "O arquivo não foi aceito. Envie um PDF, JPG, JPEG ou PNG de até " . upload_limite_texto() . ".";
} elseif (formulario_enviado()) {
    $anterior         = $materia['conteudo'];
    $materia['nome']  = post('nome');
    $materia['horas'] = post('horas');

    // O arquivo só é recebido depois que os outros dados estiverem certos
    $novo = '';
    $erro = materia_erro($materia['nome'], $materia['horas']);
    if (!$erro) [$novo, $erro] = upload_receber($_FILES['conteudo'] ?? []);

    if (!$erro) {
        // Um arquivo novo ou a opção de remover substituem o anterior
        $trocar = $novo !== '' || post('remover_arquivo') !== '';
        $dados  = [$materia['nome'], $materia['horas'], $trocar ? $novo : $anterior, $usuario];

        if ($id) {
            consultar("UPDATE materias SET nome = ?, horas = ?, conteudo = ? WHERE usuario_id = ? AND id = ?", ...[...$dados, $id]);
        } else {
            consultar("INSERT INTO materias (nome, horas, conteudo, usuario_id) VALUES (?, ?, ?, ?)", ...$dados);
        }

        if ($trocar) upload_apagar($anterior);
        redirecionar('listar.php');
    }
}

$titulo = $id ? 'Editar Matéria' : 'Nova Matéria';
topo($titulo);
formulario_inicio($titulo, $erro);
campo('Nome da Matéria', 'nome', $materia['nome'], 'type="text" maxlength="100" required');
campo('Horas já estudadas', 'horas', $materia['horas'], 'type="number" min="0" max="100000" required',
    'As sessões do cronômetro são somadas a este valor.');
upload_campo($materia['conteudo'] ? 'Trocar o arquivo (opcional)' : 'Arquivo (opcional)');

if ($materia['conteudo']): ?>
            <div class="form-check mb-3">
                <input type="checkbox" name="remover_arquivo" id="remover_arquivo" value="1" class="form-check-input">
                <label for="remover_arquivo" class="form-check-label">Remover o <a href="arquivo.php?id=<?= $id ?>" target="_blank">arquivo atual</a></label>
            </div>
<?php endif;

formulario_fim('listar.php');
rodape('js/upload.js');
