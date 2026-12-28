<?php
session_start();
include('../config/conexao.php');
include('../config/csrf.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

$id      = $_SESSION['id_usuario'];
$sucesso = false;

//ALTERAÇÃO DE DADOS DO USUÁRIO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $nome  = $_POST['nome']  ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if ($senha !== '') {
        $stmt = $conexao->prepare("UPDATE usuarios SET nome = ?, email = ?, senha = ? WHERE id = ?");
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt->bind_param("sssi", $nome, $email, $hash, $id);
    } else {
        $stmt = $conexao->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nome, $email, $id);
    }

    $stmt->execute();
    $_SESSION['usuario'] = $nome;
    $sucesso = true;
}

$usuario = $conexao->prepare("SELECT * FROM usuarios WHERE id = ?");
$usuario->bind_param("i", $id);
$usuario->execute();
$usuario = $usuario->get_result()->fetch_assoc();

$todas_conquistas = $conexao->query("SELECT * FROM conquistas ORDER BY id");

$minhas = $conexao->prepare("SELECT conquista_id, obtida_em FROM usuario_conquistas WHERE usuario_id = ?");
$minhas->bind_param("i", $id);
$minhas->execute();
$minhas_result = $minhas->get_result();

$obtidas = [];
while ($c = $minhas_result->fetch_assoc()) {
    $obtidas[$c['conquista_id']] = $c['obtida_em'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Configurações - FocusStudy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">FocusStudy</span>
    <div>
        <span class="text-white me-3">Olá, <?= htmlspecialchars($_SESSION['usuario']) ?></span>
        <a href="../login/logout.php" class="btn btn-danger btn-sm">Sair</a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow-sm">
        <div class="card-body">
            <h4>Configurações da Conta</h4>

            <?php if ($sucesso): ?>
                <div class="alert alert-success">Dados atualizados!</div>
            <?php endif ?>

            <form method="POST">
                <?= csrf_campo() ?>
                <input type="text"     name="nome"  class="form-control mb-3" value="<?= htmlspecialchars($usuario['nome']) ?>"  required>
                <input type="email"    name="email" class="form-control mb-3" value="<?= htmlspecialchars($usuario['email']) ?>" required>
                <input type="password" name="senha" class="form-control mb-3" placeholder="Nova senha (deixe em branco para manter)">
                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Salvar</button>
                    <a href="../dashboard/index.php" class="btn btn-secondary">Dashboard</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card mt-4 shadow-sm">
        <div class="card-body">
            <h4>Minhas Conquistas</h4>
            <p class="text-muted"><?= count($obtidas) ?> de <?= $todas_conquistas->num_rows ?> desbloqueadas</p>

            <div class="row mt-3">
                <?php while ($c = $todas_conquistas->fetch_assoc()):
                    $obtida   = isset($obtidas[$c['id']]);
                    $bg       = $obtida ? 'border-success bg-white' : 'bg-light';
                    $icone_bg = $obtida ? 'bg-success'              : 'bg-secondary';
                ?>
                <div class="col-md-4 mb-3">
                    <div class="card border <?= $bg ?> h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="rounded-circle <?= $icone_bg ?> text-white d-flex align-items-center
                                        justify-content-center" style="width:48px;height:48px;font-size:20px;flex-shrink:0">
                                🏆
                            </div>
                            <div>
                                <strong><?= $c['nome'] ?></strong>
                                <p class="text-muted mb-0" style="font-size:13px"><?= $c['descricao'] ?></p>
                                <?php if ($obtida): ?>
                                    <small class="text-success">
                                        Obtida em <?= date('d/m/Y', strtotime($obtidas[$c['id']])) ?>
                                    </small>
                                <?php else: ?>
                                    <small class="text-muted">Ainda não desbloqueada</small>
                                <?php endif ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile ?>
            </div>
        </div>
    </div>

</div>

</body>
</html>