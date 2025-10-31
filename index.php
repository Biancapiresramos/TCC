<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'conexao.php';

$stmt = $pdo->query("SELECT * FROM produtos");
$produtos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>BTCrochet</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> 

</head>
<body>
<?php if (isset($_SESSION['admin']) && $_SESSION['admin'] === true): ?>
    <div class="admin-alert">
        🔒 Você está logado como <strong>administrador</strong>.
        <a href="cadastrar_produto.php" class="botao-admin">+ Cadastrar Produto</a>
         <a href="gerenciar_produtos.php" class="botao-admin">+ Gerenciar Produto</a>
    </div>
<?php endif; ?>


<header>
    <div class="logo">BT <span>crochet</span></div>
    
    <form class="busca" method="GET" action="busca.php">
        <input type="text" name="q" placeholder="Buscar produto...">
        <button type="submit" class="botao">Buscar</button>
    </form>
    
    <div class="icones">
        <?php
        if (isset($_SESSION['usuario_id'])) {
            $stmt = $pdo->prepare("SELECT nome FROM usuarios WHERE id = ?");
            $stmt->execute([$_SESSION['usuario_id']]);
            $usuario = $stmt->fetch();

            if ($usuario) {
                echo "Olá, <strong>" . htmlspecialchars($usuario['nome']) . "</strong> | ";
                echo "<a href='painel.php'>Painel</a> | <a href='carrinho.php'>Carrinho</a> | <a href='logout.php'>Sair</a>";
            }
        } else {
            echo "<a href='login.php'>Entrar</a> | <a href='cadastro.php'>Cadastrar</a>";
        }
        ?>
    </div>
</header>

<nav class="menu-principal">
  <ul>
    <li><a href="index.php">Início</a></li>
    <li><a href="produtos.php">Ver todos</a></li>
    <li><a href="busca.php?q=acessorios">Acessórios</a></li>
    <li><a href="busca.php?q=chaveiros">Chaveiros</a></li>
    <li><a href="busca.php?q=bolsas">Bolsas</a></li>
    <li><a href="busca.php?q=croppeds">Croppeds</a></li>
    <li><a href="busca.php?q=decoração">Decoração</a></li>
    <li><a href="busca.php?q=tapetes">Tapetes</a></li>
  </ul>
</nav>

<main>
    <div class="produtos">
        
        <?php foreach ($produtos as $produto): ?>
            
            <div class="produto">
                <img src="<?= htmlspecialchars($produto['imagem']) ?>" alt="<?= htmlspecialchars($produto['nome']) ?>">
                <h3><?= htmlspecialchars($produto['nome']) ?></h3>
                <p>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></p>
                <a href="adicionar_produto.php?id=<?= $produto['id'] ?>" class="botao">Adicionar ao carrinho</a>
            </div>

        <?php endforeach; ?>

    </div>
</main>

</body>
</html>