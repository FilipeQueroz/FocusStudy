<?php
// Dados da conta e conquistas
require '../config/inicio.php';

$id      = exigir_login();
$usuario = consultar("SELECT nome, email, senha FROM usuarios WHERE id = ?", $id)->fetch_assoc();
$erro    = '';
if (!$usuario) redirecionar('../login/logout.php'); // conta apagada do banco com a pessoa ainda logada

if (formulario_enviado()) {
    $nova    = (string) ($_POST['senha'] ?? '');
    $hash    = $nova === '' ? $usuario['senha'] : password_hash($nova, PASSWORD_DEFAULT); // em branco, mantém a atual
    $usuario = ['nome' => post('nome'), 'email' => post('email')];

    // Sem senha nova, só o nome e o e-mail precisam ser conferidos
    $erro = usuario_erro($usuario['nome'], $usuario['email'], $nova === '' ? $hash : $nova) ?: usuario_gravar(
        "UPDATE usuarios SET nome = ?, email = ?, senha = ? WHERE id = ?",
        $usuario['nome'], $usuario['email'], $hash, $id
    );

    if (!$erro) {
        $_SESSION['usuario'] = $usuario['nome'];
        $_SESSION['sucesso'] = "Dados atualizados!";
        redirecionar('configuracoes.php');
    }
}

// Todas as conquistas, com a data em que este usuário ganhou cada uma (vazia se ainda não ganhou)
$conquistas = consultar("
    SELECT c.nome, c.descricao, MIN(uc.obtida_em) AS obtida_em
    FROM conquistas c
    LEFT JOIN usuario_conquistas uc ON uc.conquista_id = c.id AND uc.usuario_id = ?
    GROUP BY c.id, c.nome, c.descricao
    ORDER BY c.id
", $id)->fetch_all(MYSQLI_ASSOC);

topo('Configurações');
?>
<div class="card shadow-sm">
    <div class="card-body">
        <h4>Configurações da Conta</h4>
        <?php avisos($erro) ?>
        <form method="POST">
            <?= csrf_campo() ?>
            <?php
            campo('Nome', 'nome', $usuario['nome'], 'type="text" maxlength="100" required');
            campo('E-mail', 'email', $usuario['email'], 'type="email" maxlength="100" required');
            campo('Nova senha', 'senha', '', 'type="password" minlength="8" autocomplete="new-password" placeholder="Em branco, mantém a atual"');
            ?>
            <button class="btn btn-primary">Salvar</button>
            <a href="../dashboard/index.php" class="btn btn-secondary">Dashboard</a>
        </form>
    </div>
</div>

<div class="card mt-4 shadow-sm">
    <div class="card-body">
        <h4>Minhas Conquistas</h4>
        <p class="text-muted"><?= count(array_filter(array_column($conquistas, 'obtida_em'))) ?> de <?= count($conquistas) ?> desbloqueadas</p>

        <div class="row mt-3">
            <?php foreach ($conquistas as $c): ?>
            <div class="col-md-4 mb-3">
                <div class="card border <?= $c['obtida_em'] ? 'border-success bg-white' : 'bg-light' ?> h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icone-conquista rounded-circle <?= $c['obtida_em'] ? 'bg-success' : 'bg-secondary' ?>">🏆</div>
                        <div>
                            <strong><?= e($c['nome']) ?></strong>
                            <p class="text-muted mb-0 small"><?= e($c['descricao']) ?></p>
                            <?php if ($c['obtida_em']): ?>
                                <small class="text-success">Obtida em <?= date('d/m/Y', strtotime($c['obtida_em'])) ?></small>
                            <?php else: ?>
                                <small class="text-muted">Ainda não desbloqueada</small>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach ?>
        </div>
    </div>
</div>
<?php rodape();
