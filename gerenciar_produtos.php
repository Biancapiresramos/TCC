<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    die("⛔ Acesso restrito ao administrador.");
}

$stmt = $pdo->query("SELECT * FROM produtos");
$produtos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-R">
<title>Gerenciar Produtos</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="painel">
    <h2>📦 Gerenciar Produtos</h2>

    <div style="margin-bottom: 20px; display: flex; justify-content: space-between;">
        <a href="index.php" class="botao" style="background-color: #778366;">&laquo; Voltar ao Início</a>
        <a href="cadastrar_produto.php" class="botao" style="background-color: #5e6c52;">+ Adicionar Novo Produto</a>
    </div>

    <?php if (isset($_GET['cadastro']) && $_GET['cadastro'] === 'sucesso'): ?>
        <p style="color:green; text-align:center; background: #e0ffe0; padding: 10px; border-radius: 5px; margin-bottom:15px;">
            ✅ Produto cadastrado com sucesso!
        </p>
    <?php endif; ?>
     <?php if (isset($_GET['edicao']) && $_GET['edicao'] === 'sucesso'): ?>
        <p style="color:green; text-align:center; background: #e0ffe0; padding: 10px; border-radius: 5px; margin-bottom:15px;">
            ✅ Produto atualizado com sucesso!
        </p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Imagem</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Categoria</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($produtos as $p): ?>
            <tr>
                <td><img src="<?= htmlspecialchars($p['imagem']) ?>" width="60"></td>
                <td><?= htmlspecialchars($p['nome']) ?></td>
                <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                <td><?= htmlspecialchars($p['categoria']) ?></td>
                <td class="acoes">
                    <a href="editar_produto.php?id=<?= $p['id'] ?>" class="editar">✏️ Editar</a> |
                    <a href="excluir_produto.php?id=<?= $p['id'] ?>" class="excluir" onclick="return confirm('Excluir este produto?')">🗑 Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>