<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID do produto não informado.");
}

$usuario_id = $_SESSION['usuario_id'];
$produto_id = (int)$_GET['id'];

// Remove o produto do carrinho do usuário
$stmt = $pdo->prepare("DELETE FROM carrinho WHERE usuario_id = ? AND produto_id = ?");
$stmt->execute([$usuario_id, $produto_id]);

// Redireciona de volta para o carrinho
header("Location: carrinho.php");
exit;
// O '}' extra foi removido daqui
?>