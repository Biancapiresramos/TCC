<?php
include('conexao.php');
$mensagem = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $email, $senha]);
        $mensagem = "Cadastro realizado com sucesso! <a href='login.php'>Faça Login</a>";
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') { // Código de erro para "chave duplicada" (email já existe)
             $erro = "Erro: Este e-mail já está cadastrado.";
        } else {
             $erro = "Erro ao cadastrar: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - BTCrochet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <h2>Criar Conta</h2>

    <?php if (!empty($mensagem)): ?>
        <p style="color:green; text-align:center;"><?= $mensagem ?></p>
    <?php endif; ?>
    <?php if (!empty($erro)): ?>
        <p style="color:red; text-align:center;"><?= $erro ?></p>
    <?php endif; ?>

    <form method="POST">
        
        <label>Nome:</label>
        <input type="text" name="nome" required> <label>E-mail:</label>
        <input type="email" name="email" required> <label>Senha:</label>
        <input type="password" name="senha" required> <button type="submit" class="botao">Cadastrar</button>
    </form>
    
    <p style="text-align: center; margin-top: 15px;">
        <a href="login.php">Já tem conta? Faça login</a>
    </p>
</div>

</body>
</html>