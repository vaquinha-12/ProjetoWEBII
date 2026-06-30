<?php
include '../conexao/conection.php';

// Verifica se o ID foi passado
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID inválido.");
}

$id = intval($_GET['id']);

// Se o formulário foi enviado, atualiza os dados
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $telefone = $_POST['telefone'];

    // Atualiza no banco
    $stmt = $conn->prepare("UPDATE cliente SET nome = ?, email = ?, senha = ?, telefone = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $nome, $email, $senha, $telefone, $id);

    if ($stmt->execute()) {
        header("Location: meusDados.php");
        exit;
    } else {
        $erro = "Erro ao atualizar: " . $conn->error;
    }
}

// Busca os dados atuais do usuário
$stmt = $conn->prepare("SELECT * FROM cliente WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$cliente = $res->fetch_assoc();

if (!$cliente) {
    die("Usuário não encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Editar Usuário</title>
</head>
<body>

<h1>Editar Usuário</h1>

<?php if (!empty($erro)) echo "<p style='color:red;'>$erro</p>"; ?>

<form method="post">
    Nome: <input type="text" name="nome" value="<?= htmlspecialchars($cliente['nome']) ?>" required><br><br>
    Email: <input type="email" name="email" value="<?= htmlspecialchars($cliente['email']) ?>" required><br><br>
    Senha: <input type="text" name="senha" value="<?= htmlspecialchars($cliente['senha']) ?>" required><br><br>
    Telefone: <input type="text" name="telefone" value="<?= htmlspecialchars($cliente['telefone']) ?>" required><br><br>
    <input type="submit" value="Salvar Alterações">
</form>


</body>
</html>
