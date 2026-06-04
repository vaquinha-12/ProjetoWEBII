<?php
session_start(); //Inicia a sessão 

// Usuarios cadastrados manualmente (usuário => senha)
$users = [
    "ADM" => "Adm07" , //usuário: admin, senha: Adm07
    "user" => "2020"    //usuário: user, senha: 2020

];

// Verifica se o formulário foi enviado

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $user = $_POST['username']; // pega o usuário digitado
    $pass = $_POST['password']; //pega a senha digitada



//Verifica se o usuário existe e a senha confere
if (isset($users[$user]) && $users[$user] === $pass){

    $_SESSION['user'] = $user;      // cira sessão

    if($user === "ADM") {

    header("Location: ../adm/categoria.php");  //redireciona para Página De ADM
    exit;

    }

    else {
        header("Location: ../usuario/cadUser.php"); //redireciona para Página de Usuario
    }

    }

    else{
        $error = "Usuario ou senha incoretos!";
    }

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login</title>
</head>
<body>
    

<!-- Formulário HTML simples -->  

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="post">

    <h2>🔐 Login</h2>

    <div class="campo">
        <label>Usuário</label>
        <input type="text" name="username" placeholder="Digite seu usuário" required>
    </div>

    <div class="campo">
        <label>Senha</label>
        <input type="password" name="password" placeholder="Digite sua senha" required>
    </div>

    <button type="submit">Entrar</button>

    <div class="separador"></div>

    <h3>Acesso de Usuário</h3>

    <button type="button" id="btn" class="btn" onclick="clicar()">
        Ver Credenciais
    </button>

</form>

<script src="script.js"></script>

</body>
</html>

