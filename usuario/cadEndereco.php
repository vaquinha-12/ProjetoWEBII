<?php
session_start();
include '../conexao/conection.php';

// Impede acessar sem login
if (!isset($_SESSION['id_cliente'])) {
    die("Você precisa estar logado. <a href='../login/index.php'>Entrar</a>");
}

$idCliente = $_SESSION['id_cliente'];

// Se enviou o formulário
if (isset($_POST['cadastrar'])) {

    // Recebe dados do formulário
    $bairro = trim($_POST['bairro']);
    $cidade = trim($_POST['cidade']);
    $estado = trim($_POST['estado']);
    $numeroCasa = trim($_POST['numeroCasa']);
    $complemento = trim($_POST['complemento']);

    // Validação simples
    if (empty($bairro) || empty($cidade) || empty($estado) || empty($numeroCasa)) {
        $erro = "Preencha todos os campos obrigatórios.";
    } else {

        // Inserir no banco
        $stmt = $conn->prepare("INSERT INTO endereco (bairro, cidade, estado, numeroCasa, complemento, id_cliente)
            VALUES (?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("sssisi", 
            $bairro,
            $cidade,
            $estado,
            $numeroCasa,
            $complemento,
            $idCliente
        );

        if ($stmt->execute()) {
            // volta para finalizar compra
            header("Location: compra.php");
            exit;
        } else {
            $erro = "Erro ao cadastrar endereço: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Endereço</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Cadastrar Endereço</h1>

<?php if (isset($erro)): ?>
    <p style="color: red;"><?= $erro ?></p>
<?php endif; ?>

<form method="post">

    <label>Bairro*</label>
    <input type="text" name="bairro" required>

    <label>Cidade*</label>
    <input type="text" name="cidade" required>

    <label>Estado*</label>
    <input type="text" name="estado" required>

    <label>Número da Casa*</label>
    <input type="text" name="numeroCasa" required>

    <label>Complemento (opcional)</label>
    <input type="text" name="complemento">

    <br><br>
    <button type="submit" name="cadastrar">Salvar Endereço</button>


<details>
    <summary>Já tem endereço cadastrado?</summary>
    <p>Se já possui cadastro, <a href="compra.php">Clique aqui</a></p>
</details>
</form>
<br>
</body>
</html>
