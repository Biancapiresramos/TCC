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

try {
    // PASSO 1: Exclui o produto de TODOS os carrinhos de usuários primeiro.
    // Isto resolve a restrição de Chave Estrangeira.
    $stmt_carrinho = $pdo->prepare("DELETE FROM carrinho WHERE produto_id = ?");
    $stmt_carrinho->execute([$id]);

    // PASSO 2: Agora, exclui o produto da tabela 'produtos' com segurança.
    $stmt_produtos = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
    $stmt_produtos->execute([$id]);

    // Redireciona de volta para a página de gerenciamento
    header("Location: gerenciar_produtos.php");
    exit;

} catch (PDOException $e) {
    // Se algo der errado
    die("Erro ao excluir o produto: " . $e->getMessage());
}
?>