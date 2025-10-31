<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Limpar carrinho após "confirmar" o pagamento
$usuario_id = $_SESSION['usuario_id'];
$pdo->prepare("DELETE FROM carrinho WHERE usuario_id = ?")->execute([$usuario_id]);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Compra Finalizada</title>
    <link rel="stylesheet" href="style.css">
    </head>
<body>

<div class="finalizar-container">
    <h2>✅ Compra finalizada com sucesso!</h2>
    <p>Obrigado por comprar na <strong>BTCrochet</strong>. Seu pedido já está sendo preparado.</p>
    <br>
    <a href="index.php" class="botao">Voltar à loja</a>
</div>

</body>
</html>