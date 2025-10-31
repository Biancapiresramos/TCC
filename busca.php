<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'conexao.php';

$termo = $_GET['q'] ?? '';

// ESTA LINHA É A IMPORTANTE: Tem de ser "SELECT *"
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE nome LIKE ? OR categoria LIKE ?");
$stmt->execute(["%$termo%", "%$termo%"]);
$resultados = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Busca por '<?= htmlspecialchars($termo) ?>' - BTCrochet</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

<header>
    <div class="logo">BT <span>crochet</span></div>

    <form class="busca" method="GET" action="busca.php">
        <input type="text" name="q" value="<?= htmlspecialchars($termo) ?>" placeholder="Buscar produto...">
        <button type="submit" class="botao">Buscar</button>
    </form>

    <div class="icones">
        <?php
        if (isset($_SESSION['usuario_id'])) {
            $stmt_user = $pdo->prepare("SELECT nome FROM usuarios WHERE id = ?");
            $stmt_user->execute([$_SESSION['usuario_id']]);
            $usuario = $stmt_user->fetch();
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
    <h2>Resultados da busca por "<?= htmlspecialchars($termo) ?>"</h2>
    
    <div class="produtos"> 
        
        <?php if (count($resultados) > 0): ?>
            <?php foreach ($resultados as $produto): ?>
                <div class="produto">
                    <img src="<?= htmlspecialchars($produto['imagem']) ?>" alt="<?= htmlspecialchars($produto['nome']) ?>">
                    <h3><?= htmlspecialchars($produto['nome']) ?></h3>
                    <p>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></p>
                    <a href="adicionar_produto.php?id=<?= $produto['id'] ?>" class="botao">Adicionar ao carrinho</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhum produto encontrado para "<?= htmlspecialchars($termo) ?>".</p>
        <?php endif; ?>

    </div>
</main>

</body>
</html>