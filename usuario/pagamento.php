<?php
session_start();
include '../conexao/conection.php';

// Impedir acesso direto sem venda
if (!isset($_GET['idVenda'])) {
    die("Venda não encontrada.");
}

$idVenda = $_GET['idVenda'];

// Buscar valor total da venda
$sql = $conn->query("SELECT valorTotal FROM vendas WHERE id = $idVenda");

if ($sql->num_rows == 0) {
    die("Venda inválida.");
}

$venda = $sql->fetch_assoc();
$total = $venda['valorTotal'];

// PROCESSAR PAGAMENTO
if (isset($_POST['pagar'])) {

    $metodo = $_POST['metodo'];
    $dataHoje = date('Y-m-d');

    $stmt = $conn->prepare("INSERT INTO pagamento (metodo, valorPago, dataPagamento, id_vendas)
    VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdsi", $metodo, $total, $dataHoje, $idVenda);
    $stmt->execute();

    echo "<script>alert('Pagamento realizado com sucesso!'); window.location.href='index.php';</script>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Pagamento</title>
</head>
<body>

<h1>Pagamento da Compra</h1>

<p><strong>Total a pagar:</strong> R$ <?= number_format($total, 2, ',', '.') ?></p>

<form method="post">

    <label>Método de Pagamento:</label>
    <select name="metodo" required>
        <option value="Cartão de Crédito">Cartão de Crédito</option>
        <option value="Cartão de Débito">Cartão de Débito</option>
        <option value="Pix">Pix</option>
        <option value="Dinheiro">Dinheiro</option>
    </select>

    <br><br>

    <button type="submit" name="pagar">Confirmar Pagamento</button>

</form>

</body>
</html>
