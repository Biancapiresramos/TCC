<?php
session_start(); // DEVE VIR PRIMEIRO
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Expiração por inatividade (30 minutos)
$tempo_ativo = 1800; // segundos
if (isset($_SESSION['ultimo_acesso']) && time() - $_SESSION['ultimo_acesso'] > $tempo_ativo) {
    session_unset();
    session_destroy();
    header("Location: login.php?expirou=1");
    exit;
}
$_SESSION['ultimo_acesso'] = time(); // Atualiza o tempo

$stmt = $pdo->prepare("SELECT nome FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();

if (!$usuario) {
     // Se o usuário foi deletado ou algo deu errado
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Usuário - BTCrochet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php if (isset($_SESSION['admin']) && $_SESSION['admin'] === true): ?>
    <div class="admin-alert">
        🔒 Você está logado como <strong>administrador</strong>.
        <a href="gerenciar_produtos.php" class="botao-admin">Gerenciar Produtos</a>
        <a href="cadastrar_produto.php" class="botao-admin">+ Cadastrar Produto</a>
    </div>
<?php endif; ?>

<div class="form-container"> <h2>Área do Usuário</h2>
    <p>Olá, <strong><?= htmlspecialchars($usuario['nome']) ?></strong>! Você está logado no sistema.</p>
    <br>
    <p><a href="index.php" class="botao">Voltar à loja</a></p>
    <p style="margin-top: 15px;"><a href="logout.php">Sair da conta</a></p>
</div>

</body>
</html>