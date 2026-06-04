<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Painel de Vendas</title>
</head>
<body>

<nav>

    <ul>
        <li><a href="categoria.php">Cadastrar Categoria</a></li>
        <li><a href="cadProduto.php">Cadastrar Produtos</a></li>
        <li><a href="listaProdutos.php">Lista dos Produtos</a></li>
        <li><a href="PainelUsers.php">Todos os Usuarios</a></li>
        <li><a href="#">Você está aqui</a></li>
        <li><a href="../login/logout.php">Sair</a></li>

</ul>

</nav>
    

<h1>Painel de Vendas</h1>

<?php
include '../conexao/conection.php';

$busca = trim($_GET['busca'] ?? '');

// Consulta base (sem filtro)
$baseSql = "SELECT v.id AS idVenda,
               c.nome AS cliente,
               cat.nome AS categoria,
               p.nome AS produto,
               pay.metodo AS forma_pagamento,
               pay.dataPagamento AS data_pagamento
        FROM vendas v
        JOIN cliente c ON v.id_cliente = c.id
        JOIN itensVenda iv ON iv.id_vendas = v.id
        JOIN produtos p ON iv.id_produtos = p.id
        JOIN categoria cat ON p.id_categoria = cat.id
        JOIN pagamento pay ON pay.id_vendas = v.id";

if ($busca !== '') {
    // Filtra por nome do cliente OU nome do produto
    $sql = $baseSql . " WHERE c.nome LIKE ? OR p.nome LIKE ? ORDER BY v.id DESC";
    $stmt = $conn->prepare($sql);
    $like = "%$busca%";
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $sql = $baseSql . " ORDER BY v.id DESC";
    $res = $conn->query($sql);
}

?>


<form method="get">
    Buscar venda: 
    <input type="text" name="busca" placeholder="Nome Do cliente" value="<?= htmlspecialchars($_GET['busca'] ?? '') ?>">
    <input type="submit" value="Buscar">
</form>
<br>

<?php if ($res && $res->num_rows > 0): ?>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID Venda</th>
                <th>Cliente</th>
                <th>Categoria</th>
                <th>Produto</th>
                <th>Forma de Pagamento</th>
                <th>Data de Pagamento</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $res->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['idVenda']) ?></td>
                <td><?= htmlspecialchars($row['cliente']) ?></td>
                <td><?= htmlspecialchars($row['categoria']) ?></td>
                <td><?= htmlspecialchars($row['produto']) ?></td>
                <td><?= htmlspecialchars($row['forma_pagamento'] ?? 'Pendente') ?></td>
                <td><?= htmlspecialchars($row['data_pagamento'] ? date('d/m/Y', strtotime($row['data_pagamento'])) : 'Pendente') ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Não há registros de vendas.</p>
<?php endif; ?>

</body>
</html>
