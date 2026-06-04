<?php
    include '../conexao/conection.php';

    $id = $_GET['id'];

    $sql = "SELECT * FROM produtos WHERE id = $id";
    $result = $conn->query($sql);
    $produtos = $result->fetch_assoc(); 
    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Editar produto</title>
</head>
<body>
    
    <h1>Editar Produtos</h1>

<form method="post" enctype="multipart/form-data">
        Nome: <input type="text" name="nome" value="<?= $produtos['nome']?>" required><br><br>

        estoque: <input type="number" name="estoque" value="<?= $produtos['estoque']?>" required><br><br>

        Preço: <input type="number" step="0.01" name="preco" value="<?= $produtos['preco'] ?>" required><br><br>
        
        Imagem atual: <br>
        <img src="uploads/<?= $produtos['imagem'] ?>" width="120"> <br><br>

        Nova imagem: <input type="file" name="imagem"><br><br>

        <input type="submit" value="Editar">
        
        </form>

</body>
</html>


<?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $nome = $_POST['nome'];
            $estoque = $_POST['estoque'];
            $preco = $_POST['preco'];


    // Se enviou nova imagem
    if (!empty($_FILES['imagem']['name'])) {

    $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
    $novoNome = uniqid() . "." . $ext;

    move_uploaded_file($_FILES['imagem']['tmp_name'], "uploads/$novoNome");


    $conn->query("UPDATE produtos SET nome='$nome', estoque=$estoque, preco=$preco, imagem='$novoNome' WHERE id=$id");

} 

    else {

    // Mantém a imagem atual
    $conn->query("UPDATE produtos SET nome='$nome', estoque=$estoque, preco=$preco WHERE id=$id");
}

            header("Location: listaProdutos.php");
            exit;   
    }

?>