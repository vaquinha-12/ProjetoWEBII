<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastrar Categoria</title>
</head>
<body>

<nav>

    <ul>
        <li><a href="#">Você Está aqui</a></li>
        <li><a href="cadProduto.php">Cadastrar Produtos</a></li>
        <li><a href="listaProdutos.php">Lista dos Produtos</a></li>
        <li><a href="PainelUsers.php">Painel dos usuarios</a></li>
        <li><a href="RegistroVendas.php">Painel de Vendas</a></li>
        <li><a href="../login/logout.php">Sair</a></li>

</ul>

</nav>

<h1>Cadastrar Categoria</h1>

<form method="post">
    Nome: <input type="text" name="nome" required><br><br>
    <input type="submit" value="Cadastrar">
</form>

</body>
</html>

<?php
include '../conexao/conection.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];

    $sql = "INSERT INTO categoria (nome, descricao) VALUES ('$nome', '$descricao')";
    $conn->query($sql);

    header("Location: categoria.php");
    exit;
}
?>
