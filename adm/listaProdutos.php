<?php

include '..//conexao/conection.php';
$pastaImagens = '../adm/uploads/';
$categorias = $conn->query("SELECT * FROM categoria");


?>

<!DOCTYPE html>
<html lang="ept-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Lista Dos Produtos</title>
</head>
<body>

<nav>

    <ul>
        <li><a href="categoria.php">Cadastrar Categoria</a></li>
        <li><a href="cadProduto.php">Cadastrar Produtos</a></li>
        <li><a href="#">Você Está aqui</a></li>
        <li><a href="PainelUsers.php">Todos os Usuarios</a></li>
        <li><a href="RegistroVendas.php">Painel de Vendas</a></li>
        <li><a href="../login/logout.php">Sair</a></li>

</ul>

</nav>
    
<!-- Esse código faz a filtração de categorias de produtos -->
<form method="post">
    <label>Filtrar por categoria:</label>
    <br><br>
    <select name="categoria">
        <option value="">Todas</option>

        <?php while ($c = $categorias->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>"
                <?= (isset($_GET['categoria']) && $_GET['categoria'] == $c['id']) ? 'selected' : '' ?>>
                <?= $c['nome'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button type="submit">Filtrar</button>
</form>

<br><br>

<h1>Lista de Produtos</h1>

<?php
// Busca todos os produtos no banco de dados e filtra
    if (!empty($_POST['categoria'])) {
        $cat = $_POST['categoria'];
        $res = $conn->query("SELECT produtos.*, categoria.nome AS categoria_nome 
        FROM produtos 
        JOIN categoria ON categoria.id = produtos.id_categoria
        WHERE produtos.id_categoria = $cat");
} 
    else {
$res = $conn->query("SELECT produtos.*, categoria.nome AS categoria_nome FROM produtos JOIN categoria ON categoria.id = produtos.id_categoria");

}

// Verifica se não há produtos cadastrados
if ($res->num_rows === 0): ?>
    
    <p>Nenhum produto adicionado ainda.</p>

<?php else: ?>

    <div class="produtos-grid">


    <?php while ($row = $res->fetch_assoc()): // percorre cada produto ?>
        
<div class="produto-card">

    <img src="<?= $pastaImagens . htmlspecialchars($row['imagem']) ?>"
         alt="Imagem de <?= htmlspecialchars($row['nome']) ?>">

    <strong><?= htmlspecialchars($row['nome']) ?></strong><br>

    Estoque: <?= htmlspecialchars($row['estoque']) ?><br>

    Preço: R$ <?= htmlspecialchars($row['preco']) ?><br>

    <strong>Categoria:</strong>
    <?= htmlspecialchars($row['categoria_nome']) ?><br><br>

    <a id="deletar"
       href="deletar.php?id=<?= $row['id'] ?>"
       onclick="return confirm('Tem certeza?')">
       Deletar
    </a>

    <a id="editar"
       href="editar.php?id=<?= urlencode($row['id']) ?>">
       Editar
    </a>

</div>

    <?php endwhile; ?>

    </div>

<?php endif; ?>


</body>
</html>

