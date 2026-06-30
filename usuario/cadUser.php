<?php
session_start();

include '../conexao/conection.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastre-se</title>
</head>
<body>

<h1>Cadastro</h1>
<p class="subtitulo">Crie sua conta para continuar</p>

    <div class="card">

<form method="post">

    <label>Nome Completo</label>
    <input type="text" name="nome" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Senha</label>
    <input type="password" name="senha" required>

    <label>Telefone</label>
<<<<<<< HEAD
    <input type="tel" name="numero" required>
=======
    <input type="tel" name="numero" pattern="[0-9]{11}" title="Digite 11 números (DDD + telefone)" required>
>>>>>>> projeto-atualizado

    <input type="submit" value="Enviar">

    <p class="login-link">Já possui uma conta?<a href="login.php">Entrar</a></p>

    </form>
    
</body>
</html>

<?php

    // Se vier do formulário de cadastro
    if (isset($_POST['nome']) && isset($_POST['email']) && isset($_POST['senha'])) {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $telefone = $_POST['numero'];

<<<<<<< HEAD
=======
        if (!preg_match('/^[0-9]{11}$/', $telefone)) { //validação de TELEFONE
            die("Telefone inválido.");
        }

        if (count(array_unique(str_split($telefone))) == 1) { //verifica se os 11 numeros são iguais
            die("Telefone inválido.");
        }

>>>>>>> projeto-atualizado
        // Insere com prepared statement
        $stmt = $conn->prepare('INSERT INTO cliente (nome, email, senha, telefone) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $nome, $email, $senha, $telefone);
        if ($stmt->execute()) {
            $id = $conn->insert_id; // pega o ID do cliente recém-cadastrado
            $_SESSION['id_cliente'] = $id;
            $_SESSION['nome_cliente'] = $nome;
            header("Location: meusDados.php?id=$id");
            exit;
        } else {
            echo '<p style="color:red;">Erro ao cadastrar. Tente novamente.</p>';
        }
    }






?>