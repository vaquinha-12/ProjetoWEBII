<?php
session_start();
include '../conexao/conection.php';

$busca = $_GET['busca'] ?? '';

if ($busca) {
    // Busca filtrando por nome ou email
    $stmt = $conn->prepare("SELECT id, nome, email, senha, telefone FROM cliente WHERE nome LIKE ? OR email LIKE ? ORDER BY id ASC");
    $like = "%$busca%";
    $stmt->bind_param("ss", $like, $like);
} else {
    // Busca todos os clientes
    $stmt = $conn->prepare("SELECT id, nome, email, senha, telefone FROM cliente ORDER BY id ASC");
}

$stmt->execute();
$res = $stmt->get_result();
$clientes = $res->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Painel ADM</title>
</head>
<body>

<nav>

    <ul>
        <li><a href="categoria.php">Cadastrar Categoria</a></li>
        <li><a href="cadProduto.php">Cadastrar Produtos</a></li>
        <li><a href="listaProdutos.php">Lista dos Produtos</a></li>
        <li><a href="#">Você está aqui</a></li>
        <li><a href="RegistroVendas.php">Painel de Vendas</a></li>
        <li><a href="../login/logout.php">Sair</a></li>

</ul>

</nav>


<h1>Usuários Cadastrados</h1>

<form method="get">
    Buscar usuário: 
    <input type="text" name="busca" placeholder="Nome ou Email" value="<?= htmlspecialchars($_GET['busca'] ?? '') ?>">
    <input type="submit" value="Buscar">
</form>
<br>

<?php if (count($clientes) === 0): ?>
    <p>Nenhum usuário cadastrado.</p>
<?php else: ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Senha</th>
            <th>Telefone</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($clientes as $cliente): ?>
            <tr>
                <td><?= htmlspecialchars($cliente['id']) ?></td>
                <td><?= htmlspecialchars($cliente['nome']) ?></td>
                <td><?= htmlspecialchars($cliente['email']) ?></td>
                <td><?= htmlspecialchars($cliente['senha']) ?></td>
                <td><?= htmlspecialchars($cliente['telefone']) ?></td>
            
            <td><a id="deletar" href="acoesUser/deletar.php?id=<?= $cliente['id'] ?>" onclick="return confirm('Tem certeza?')">Deletar</a>
            
            <a id="editar" href="acoesUser/editar.php?id=<?= urlencode($cliente['id']) ?>"> editar</a></td>

            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</body>
</html>
