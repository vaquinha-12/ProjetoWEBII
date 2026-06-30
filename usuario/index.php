<?php
session_start();

<<<<<<< HEAD
include '..//conexao/conection.php';
$pastaImagens = '../adm/uploads/';
$categorias = $conn->query("SELECT * FROM categoria");
=======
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

>>>>>>> projeto-atualizado

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
<<<<<<< HEAD
    <title>Apresentação</title>
</head>
<body>

<nav id="nav">

    <ul>
        <li><a href="#">Você Está aqui</a></li>
        <li><a href="carinho.php">Carrinho</a></li>
        <li><a href="meusDados.php">Meus Dados</a></li>
        <li><a href="../login/logout.php">Sair</a></li>
</ul>

</nav>

<h1>Bem Vindo ao</h1>
<h1>nosso Site!</h1>

<?php if (!empty($_SESSION['error'])): ?>
    <p style="color:red;"><?= htmlspecialchars($_SESSION['error']) ?></p>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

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

<?php while ($row = $res->fetch_assoc()): ?>

    <div class="produto-card">

        <form method="post" action="carinho.php">

            <img src="<?= $pastaImagens . htmlspecialchars($row['imagem']) ?>"
                 alt="<?= htmlspecialchars($row['nome']) ?>">

            <strong><?= htmlspecialchars($row['nome']) ?></strong>

            <p>Estoque: <?= htmlspecialchars($row['estoque']) ?></p>

            <p>Preço: R$ <?= htmlspecialchars($row['preco']) ?></p>

            <p>
                <strong>Categoria:</strong>
                <?= htmlspecialchars($row['categoria_nome']) ?>
            </p>

            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="hidden" name="nome" value="<?= htmlspecialchars($row['nome'], ENT_QUOTES) ?>">
            <input type="hidden" name="preco" value="<?= $row['preco'] ?>">
            <input type="hidden" name="imagem" value="<?= htmlspecialchars($row['imagem'], ENT_QUOTES) ?>">

            <?php if ((int)$row['estoque'] <= 0): ?>
                <button type="button" disabled>
                    Sem estoque
                </button>
            <?php else: ?>
                <button type="submit" name="add">
                    Adicionar ao carrinho
                </button>
            <?php endif; ?>

        </form>

    </div>

<?php endwhile; ?>

</div>

<?php endif; ?>

=======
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
>>>>>>> projeto-atualizado
</body>
</html>
