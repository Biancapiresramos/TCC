<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("
    SELECT p.id AS produto_id, p.nome, p.preco, p.preco_pix, p.imagem, c.quantidade
    FROM carrinho c
    JOIN produtos p ON c.produto_id = p.id
    WHERE c.usuario_id = ?
");
$stmt->execute([$usuario_id]);
$itens = $stmt->fetchAll();

$total = 0; // Total começa em 0
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Carrinho - BTCrochet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="carrinho-container">
    <div class="carrinho-header">🛒 Carrinho de Compras</div>

    <div class="mensagem-topo">
        Adicione mais produtos e consiga frete grátis! Produtos do mesmo vendedor podem ter benefícios.
    </div>

    <?php if ($itens): ?>
        <?php foreach ($itens as $item): 
            $subtotal_item = $item['preco'] * $item['quantidade'];
            
            // ===== LINHA CORRIGIDA (ESTAVA A FALTAR) =====
            $total += $subtotal_item;
            // =============================================
        ?>
        <div class="item">
            <img src="<?= htmlspecialchars($item['imagem']) ?>" alt="<?= htmlspecialchars($item['nome']) ?>">
            <div class="item-info">
                <h4><?= htmlspecialchars($item['nome']) ?></h4>
                
                <div class="quantidade-wrapper">
                    <div class="quantidade-container">
                        <a href="diminuir_produto.php?id=<?= $item['produto_id'] ?>" class="botao-qtd">-</a>
                        <span class="quantidade-texto"><?= $item['quantidade'] ?></span>
                        <a href="adicionar_produto.php?id=<?= $item['produto_id'] ?>" class="botao-qtd">+</a>
                    </div>
                    
                    <a href="remover_produto.php?id=<?= $item['produto_id'] ?>" class="botao-remover" onclick="return confirm('Tem certeza que deseja remover este item do carrinho?')">🗑 Remover</a>
                </div>
                
                <p class="item-subtotal">
                    Subtotal: R$ <?= number_format($subtotal_item, 2, ',', '.') ?>
                </p>

            </div>
        </div>
        <?php endforeach; ?>

        <div class="total">Total: R$ <?= number_format($total, 2, ',', '.') ?></div>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; border-top: 1px solid #eee; padding-top: 20px;">
            
            <a href="index.php" class="botao">&laquo; Voltar ao início</a>
            
            <form action="checkout.php" method="POST" style="margin: 0;">
                <button type="submit" class="botao-finalizar">Ir para Pagamento &raquo;</button>
            </form>
        </div>


    <?php else: ?>
        <p>Seu carrinho está vazio.</p>
        <br>
        <a href="index.php" class="botao">Voltar à loja</a>
    <?php endif; ?>
</div>

</body>
</html>