<?php
session_start(); // inicia a sessão
include '../conexao/conection.php';

// Se o ID foi passado via GET (ex.: após cadastro), salva na sessão
if (isset($_GET['id'])) {
    $_SESSION['id_cliente'] = $_GET['id'];
}

// Recupera o ID do cliente da sessão
$id = $_SESSION['id_cliente'] ?? null;

if (!$id) {
    $mensagem = "Nenhum cliente selecionado.";
    $cliente = null;
} else {
    // Busca os dados do cliente
    $stmt = $conn->prepare("SELECT * FROM cliente WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $cliente = $res->fetch_assoc();

    if (!$cliente) {
        $mensagem = "Cliente não encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Meus Dados</title>
</head>
<body>

<nav id="nav">
    <ul>
<<<<<<< HEAD
        <li><a href="index.php">Compras</a></li>
=======
        <li><a href="catalago.php">Compras</a></li>
>>>>>>> projeto-atualizado
        <li><a href="carinho.php">Carrinho</a></li>
        <li><a href="#">Você está aqui</a></li>
        <li><a href="../login/logout.php">Sair</a></li>
    </ul>
</nav>

<h1>Meus Dados</h1>

<table border="1">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Senha</th>
            <th>Telefone</th>
            <th>Ações</th>
        </tr>

<?php if (!empty($mensagem)): ?>
    <p style="color:red;"><?= $mensagem ?></p>
<?php endif; ?>

<?php if ($cliente): ?>
    <td><p><strong>ID:</strong> <?= htmlspecialchars($cliente['id']) ?></p></td>
    <td><p><strong>Nome:</strong> <?= htmlspecialchars($cliente['nome']) ?></p></td>
    <td><p><strong>Email:</strong> <?= htmlspecialchars($cliente['email']) ?></p></td>
    <td><p><strong>Senha:</strong> <?= htmlspecialchars($cliente['senha']) ?></p></td>
    <td><p><strong>Telefone:</strong> <?= htmlspecialchars($cliente['telefone']) ?></p></td>

    <td><a id="editar" href="editar.php?id=<?= urlencode($cliente['id']) ?>">Editar</a></td>

<?php endif; ?>

</body>
</html>
