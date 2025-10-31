<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    die("⛔ Acesso restrito ao administrador.");
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID inválido.");
}

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch();

if (!$produto) {
    die("Produto não encontrado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    // $preco_pix foi removido
    $categoria = $_POST['categoria'];
    $imagem = $produto['imagem'];

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $tipo = mime_content_type($_FILES['imagem']['tmp_name']);
        if (strpos($tipo, 'image/') === 0) {
            $nome_arquivo = uniqid() . '-' . basename($_FILES['imagem']['name']);
            $caminho = 'imagens/' . $nome_arquivo;
            move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho);
            $imagem = $caminho;
        }
    }

    // Comando SQL atualizado (sem preco_pix)
    $stmt = $pdo->prepare("UPDATE produtos SET nome=?, preco=?, categoria=?, imagem=? WHERE id=?");
    $stmt->execute([$nome, $preco, $categoria, $imagem, $id]);

    header("Location: gerenciar_produtos.php?edicao=sucesso");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Produto</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
<h2>✏️ Editar Produto</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Nome:</label>
    <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>

    <label>Preço (PIX):</label>
    <input type="number" step="0.01" name="preco" value="<?= $produto['preco'] ?>" required>

    <label>Categoria:</label>
    <select name="categoria" required>
        <?php
        $cats = ['acessorios','chaveiros','bolsas','croppeds','decoração','tapetes'];
        foreach ($cats as $cat) {
            $sel = ($produto['categoria'] === $cat) ? 'selected' : '';
            echo "<option value='$cat' $sel>" . ucfirst($cat) . "</option>";
        }
        ?>
    </select>

    <label>Imagem:</label>
    <input type="file" name="imagem" accept="image/*">
    <small>Imagem atual: <a href="<?= $produto['imagem'] ?>" target="_blank">ver</a></small>

    <button type="submit">Salvar Alterações</button>
</form>
</div>
</body>
</html>