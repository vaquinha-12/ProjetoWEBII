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
    <title>Document</title>
</head>
<body>

    <h1>Login</h1>
    <p class="subtitulo">Entre na sua conta</p>

<form method="post">

    <label>Email</label>
    <input type="email" name="login_email" required>

    <label>Senha</label>
    <input type="password" name="login_senha" required>

    <input type="submit" name="login" value="Entrar">

    <p class="login-link">
        Não possui uma conta?
        <a href="cadUser.php">Cadastre-se</a>
    </p>

</form>
</body>
</html>


<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Se vier do mini-login
    if (isset($_POST['login_email']) && isset($_POST['login_senha'])) {
        $email = $_POST['login_email'];
        $senha = $_POST['login_senha'];

        $stmt = $conn->prepare('SELECT id, nome FROM cliente WHERE email = ? AND senha = ?');
        $stmt->bind_param('ss', $email, $senha);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
            $user = $res->fetch_assoc();
            // Autentica o usuário na sessão
            $_SESSION['id_cliente'] = $user['id'];
            $_SESSION['nome_cliente'] = $user['nome'];
            // Redireciona para a página principal do usuário
            header('Location: index.php');
            exit;
        } else {
            echo '<p style="color:red;">Email ou senha incorretos. Verifique e tente novamente.</p>';
        }

    }
}

    ?>