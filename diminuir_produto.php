<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID do produto não informado.");
}

$usuario_id = $_SESSION['usuario_id'];
$produto_id = (int)$_GET['id'];

// 1. Verifica a quantidade atual
$stmt = $pdo->prepare("SELECT quantidade FROM carrinho WHERE usuario_id = ? AND produto_id = ?");
$stmt->execute([$usuario_id, $produto_id]);
$item = $stmt->fetch();

if ($item) {
    if ($item['quantidade'] > 1) {
        // 2. Se for maior que 1, apenas diminui
        $stmt_update = $pdo->prepare("UPDATE carrinho SET quantidade = quantidade - 1 WHERE usuario_id = ? AND produto_id = ?");
        $stmt_update->execute([$usuario_id, $produto_id]);
    } else {
        // 3. Se for 1, remove o produto do carrinho
        $stmt_delete = $pdo->prepare("DELETE FROM carrinho WHERE usuario_id = ? AND produto_id = ?");
        $stmt_delete->execute([$usuario_id, $produto_id]);
    }
}

// Redireciona de volta para o carrinho
header("Location: carrinho.php");
exit;
?>