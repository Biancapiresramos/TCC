<?php
session_start();
require 'conexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id']) || !is_numeric($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Verifica se o usuário realmente existe no banco
$stmt = $pdo->prepare("SELECT id FROM usuarios WHERE id = ?");
$stmt->execute([$usuario_id]);
if (!$stmt->fetch()) {
    session_destroy();
    die("Erro: o usuário não existe. Faça login novamente. <a href='login.php'>Login</a>");
}

// Verifica se o ID do produto foi enviado
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID do produto não informado.");
}

$produto_id = (int)$_GET['id'];

// Verifica se o produto já está no carrinho
$stmt = $pdo->prepare("SELECT * FROM carrinho WHERE usuario_id = ? AND produto_id = ?");
$stmt->execute([$usuario_id, $produto_id]);

if ($stmt->rowCount()) {
    // Já existe: apenas aumenta a quantidade
    $stmt = $pdo->prepare("UPDATE carrinho SET quantidade = quantidade + 1 WHERE usuario_id = ? AND produto_id = ?");
    $stmt->execute([$usuario_id, $produto_id]);
} else {
    // Inserir novo item
    $stmt = $pdo->prepare("INSERT INTO carrinho (usuario_id, produto_id) VALUES (?, ?)");
    $stmt->execute([$usuario_id, $produto_id]);
}

// Redirecionar para o carrinho
header("Location: carrinho.php");
exit;
// O '}' extra foi removido daqui
?>