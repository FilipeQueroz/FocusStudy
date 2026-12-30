<?php
include('../config/sessao.php');
include('../config/conexao.php');
include('../config/csrf.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit;
}

$id      = $_SESSION['id_usuario'];
$sucesso = false;
$aviso   = '';

//ALTERAÇÃO DE DADOS DO USUÁRIO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $nome  = $_POST['nome']  ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if ($senha !== '' && strlen($senha) < 8) {
        $aviso = "A nova senha precisa ter pelo menos 8 caracteres.";
    } elseif ($senha !== '') {
        $stmt = $conexao->prepare("UPDATE usuarios SET nome = ?, email = ?, senha = ? WHERE id = ?");
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt->bind_param("sssi", $nome, $email, $hash, $id);
    } else {
        $stmt = $conexao->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nome, $email, $id);
    }

    if ($aviso === '') {
        try {
            $stmt->execute();
            $_SESSION['usuario'] = $nome;
            $sucesso = true;
        } catch (mysqli_sql_exception $erro) {
            // 1062: o e-mail é único na tabela
            $aviso = $erro->getCode() === 1062 ? "Este e-mail já está em uso." : "Não foi possível salvar. Confira os dados.";
        }
    }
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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Configurações - FocusStudy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="<?= recurso('css/estilo.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-3 px-md-4 flex-nowrap barra-topo">
    <span class="navbar-brand">FocusStudy</span>
    <div class="d-flex align-items-center gap-3">
        <span class="usuario text-white text-truncate">Olá, <?= htmlspecialchars($_SESSION['usuario']) ?></span>
        <a href="../login/logout.php" class="btn btn-danger btn-sm">Sair</a>
    </div>
</nav>

<div class="container mt-3 mt-md-5 mb-5">

    <div class="card shadow-sm">
        <div class="card-body">
            <h4>Configurações da Conta</h4>

            <?php if ($sucesso): ?>
                <div class="alert alert-success">Dados atualizados!</div>
            <?php elseif ($aviso !== ''): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($aviso) ?></div>
            <?php endif ?>

            <form method="POST">
                <?= csrf_campo() ?>
                <input type="text"     name="nome"  class="form-control mb-3" maxlength="100" aria-label="Nome" value="<?= htmlspecialchars($usuario['nome']) ?>"  required>
                <input type="email"    name="email" class="form-control mb-3" maxlength="100" aria-label="E-mail" value="<?= htmlspecialchars($usuario['email']) ?>" required>
                <input type="password" name="senha" class="form-control mb-3" minlength="8" autocomplete="new-password" placeholder="Nova senha (em branco, mantém a atual)">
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