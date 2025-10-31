<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Precisamos calcular o total aqui para mostrar ao usuário
$stmt = $pdo->prepare("
    SELECT p.preco, c.quantidade
    FROM carrinho c
    JOIN produtos p ON c.produto_id = p.id
    WHERE c.usuario_id = ?
");
$stmt->execute([$usuario_id]);
$itens = $stmt->fetchAll();

$total = 0;
foreach ($itens as $item) {
    $total += $item['preco'] * $item['quantidade'];
}

if ($total == 0) {
    header("Location: carrinho.php");
    exit;
}

// Chave PIX Aleatória (simulada)
$chavePix = 'a1234b5c-67d8-90e1-f234-567g89h0i1j2';
$valorFormatado = number_format($total, 2, ',', '.');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pagamento PIX - BTCrochet</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        .checkout-container {
            max-width: 600px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
        }
        .pix-qr {
            width: 250px;
            height: 250px;
            margin: 15px auto;
            border: 1px solid #ddd;
            background: url('https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=<?= urlencode($chavePix) ?>') no-repeat center center;
        }
        .pix-copia-cola {
            font-family: 'Courier New', Courier, monospace;
            background: #f4f4f4;
            border: 1px dashed #ccc;
            padding: 10px;
            word-wrap: break-word;
            margin-bottom: 20px;
        }
        .total-pix {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
        }
        .aviso-pagamento {
            font-size: 0.9rem;
            color: #666;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2>Pagamento via PIX</h2>
    <p>Para finalizar sua compra, pague o valor abaixo:</p>
    
    <div class="total-pix">
        Total: R$ <?= $valorFormatado ?>
    </div>

    <p style="margin-top:15px;">1. Abra o app do seu banco e escaneie o QR Code:</p>
    <div class="pix-qr"></div>

    <p>2. Ou use o PIX Copia e Cola:</p>
    <div class="pix-copia-cola">
        <?= htmlspecialchars($chavePix) ?>
    </div>

    <form action="finalizar.php" method="POST">
        <button type="submit" class="botao-finalizar" style="float:none; width:100%; font-size: 1.2rem; padding: 15px;">
            Já paguei, confirmar pedido
        </button>
    </form>
</div>

</body>
</html>