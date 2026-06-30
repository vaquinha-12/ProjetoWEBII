<?php
session_start();

include '../conexao/conection.php';
$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = $_POST['login'];
    $senha = $_POST['password'];

    // Login do administrador
    if ($login === "ADM" && $senha === "Adm07") {

        $_SESSION['user'] = "ADM";
        header("Location: ../adm/categoria.php");
        exit;
    }

    // Login do cliente
    $stmt = $conn->prepare("SELECT id, nome FROM cliente WHERE email = ? AND senha = ?");
    $stmt->bind_param("ss", $login, $senha);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows == 1) {

        $cliente = $res->fetch_assoc();

        $_SESSION['id_cliente'] = $cliente['id'];
        $_SESSION['nome_cliente'] = $cliente['nome'];

        header("Location: index.php");
        exit;

    } else {
        $erro = "Usuário ou senha incorretos.";
    }
}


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


<?php if (!empty($erro)): ?>
    <p style="color:red; font-weight:bold;">
        <?= $erro ?>
    </p>
<?php endif; ?>


<form method="post">

    <label>Email ou nome de Usuario</label>
    <input type="text" name="login" required>

    <label>Senha</label>
    <input type="password" name="password" required>

    <input type="submit" name="btnlogin" value="Entrar">

    <p class="login-link">
        Não possui uma conta?
        <a href="cadUser.php">Cadastre-se</a>
    </p>

</form>
</body>
</html>
