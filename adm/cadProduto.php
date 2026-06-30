<?php

include '../conexao/conection.php';
$categorias = $conn->query("SELECT * FROM categoria");

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>cadastradar Produtos</title>
</head>
<body>
    
<nav>

    <ul>
        <li><a href="categoria.php">Cadastrar Categoria</a></li>
        <li><a href="#">Você Está aqui</a></li>
        <li><a href="listaProdutos.php">Lista dos Produtos</a></li>
        <li><a href="PainelUsers.php">Painel dos Usuarios</a></li>
        <li><a href="RegistroVendas.php">Painel de Vendas</a></li>
        <li><a href="../login/logout.php">Sair</a></li>

</ul>

</nav>


<h2>Adicionar Produtos</h2>

<!-- Formulário para adicionar novos produtos -->
<form method="post" enctype="multipart/form-data">
    Nome: <input type="text" name="nome" required><br><br>

    <!-- Campo para estoque -->
    estoque: <input type="number" name="estoque" required><br><br>

    <!-- Campo para preço -->
    Preço: <input type="number" step="0.01" name="preco" required><br><br>

    Categoria:
    <select name="id_categoria" required>
    <option value="">Selecione...</option>

    <?php while($c = $categorias->fetch_assoc()): ?>
        <option value="<?= $c['id'] ?>"><?= $c['nome'] ?></option>
    <?php endwhile; ?>

    </select>
    <br><br>


    <!-- Campo para enviar a imagem -->
    Imagem: <input type="file" name="imagem" accept="image/*" required><br><br>

    <button type="submit">Adicionar Produto</button>

</form>


</body>
</html>

<?php

// Define a pasta onde as imagens serão salvas
$pastaImagens = 'uploads/';

// Cria a pasta de uploads caso ela não exista
if (!is_dir($pastaImagens)) {
    mkdir($pastaImagens, 0777, true); // permissões 777
}


// Verifica se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recebe os dados do 
    $id_categoria = $_POST['id_categoria'];
    $nome  = trim($_POST['nome']);  // trim remove espaços extras
    $estoque  = trim($_POST['estoque']);
    $preco = trim($_POST['preco']); 
    $imagem = $_FILES['imagem'];     // array com informações do arquivo enviado


    // Verifica se todos os campos foram preenchidos e se o arquivo não tem erro
    if ($nome && $estoque && $preco && $imagem['error'] === 0) {

        // Pega a extensão do arquivo (jpg, png, etc.)
        $ext = pathinfo($imagem['name'], PATHINFO_EXTENSION);

        // Gera um nome único para a imagem para evitar sobrescrita
        $nomeImagem = uniqid() . '.' . $ext;

        // Move o arquivo enviado da pasta temporária para a pasta de uploads
        move_uploaded_file($imagem['tmp_name'], $pastaImagens . $nomeImagem);

        // Insere os dados do produto no banco de dados
        // inclui o nome, preço e o nome da imagem salva
        $conn->query("INSERT INTO produtos (nome, estoque, preco, imagem, id_categoria) VALUES
        ('$nome','$estoque', '$preco', '$nomeImagem', '$id_categoria')");

        // Redireciona para a página lista de produtos para evitar reenvio do formulário
        header("Location: listaProdutos.php");
        exit;
    }
}

?>