<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    die("⛔ Acesso negado. Apenas administradores podem acessar esta página.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $categoria = $_POST['categoria'];
    $imagem = '';

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $nome_arquivo = basename($_FILES['imagem']['name']);
        $caminho = 'imagens/' . uniqid() . '-' . $nome_arquivo;
        $tipo = mime_content_type($_FILES['imagem']['tmp_name']);
        if (strpos($tipo, 'image/') === 0) {
            move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho);
            $imagem = $caminho;
        } else {
            echo "❌ Arquivo inválido.";
            exit;
        }
    }

    // Comando SQL atualizado (sem preco_pix)
    $stmt = $pdo->prepare("INSERT INTO produtos (nome, preco, categoria, imagem) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nome, $preco, $categoria, $imagem]);

    header("Location: gerenciar_produtos.php?cadastro=sucesso");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <h2>Cadastrar Produto</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Nome do produto:</label>
        <input type="text" name="nome" required>

        <label>Preço (PIX):</label>
        <input type="number" step="0.01" name="preco" required>

        <label>Categoria:</label>
        <select name="categoria" required>
            <option value="">-- selecione --</option>
            <option value="acessorios">Acessórios</option>
            <option value="chaveiros">Chaveiros</option>
            <option value="bolsas">Bolsas</option>
            <option value="croppeds">Croppeds</option>
            <option value="decoração">Decoração</option>
            <option value="tapetes">Tapetes</option>
        </select>

        <label>Imagem:</label>
        <input type="file" name="imagem" accept="image/*" required>

        <button type="submit">Cadastrar Produto</button>
    </form>
</div>
</body>
</html>