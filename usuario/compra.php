<?php
session_start();
include '../conexao/conection.php';

// Impede acessar sem carrinho
if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
    die("Carrinho vazio. <a href='index.php'>Voltar</a>");
}

// ID do cliente logado (salvo no login)
$idCliente = $_SESSION['id_cliente'];

// Buscar endereços do cliente
$sqlEnd = $conn->query("SELECT * FROM endereco WHERE id_cliente = $idCliente");

// Calcular total
$total = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $total += $item['preco'] * $item['qtd'];
}

// Quando enviar o formulário (ESCOLHER ENDEREÇO)
if (isset($_POST['continuar'])) {

    $id_endereco = $_POST['endereco'];

    // Criar VENDA
    $stmt = $conn->prepare("INSERT INTO vendas (valorTotal, id_cliente, id_endereco)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("dii", $total, $idCliente, $id_endereco);
    $stmt->execute();

    $idVenda = $stmt->insert_id;

    // SALVAR ITENS DA VENDA
    foreach ($_SESSION['carrinho'] as $item) {
        $subtotal = $item['preco'] * $item['qtd'];

        $stmtItem = $conn->prepare("INSERT INTO itensVenda (quantidade, precoUnitario, subTotal, id_produtos, id_vendas)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmtItem->bind_param(
            "iddii",
            $item['qtd'],
            $item['preco'],
            $subtotal,
            $item['id'],
            $idVenda
        );
        $stmtItem->execute();
        
        // Atualiza o estoque do produto (garante que não fique negativo)
        $stmtUpdate = $conn->prepare("UPDATE produtos SET estoque = GREATEST(estoque - ?, 0) WHERE id = ?");
        $stmtUpdate->bind_param('ii', $item['qtd'], $item['id']);
        $stmtUpdate->execute();
    }

    // Limpa o carrinho após a compra
    unset($_SESSION['carrinho']);

    // Redireciona para pagamento
    header("Location: pagamento.php?idVenda=$idVenda");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Compra</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Finalizar Compra</h1>

<h3>Total: R$ <?= number_format($total, 2, ',', '.') ?></h3>

<form method="post">

    <h2>Selecione um Endereço</h2>

    <?php if ($sqlEnd->num_rows > 0): ?>

        <select name="endereco" required>
            <?php while ($e = $sqlEnd->fetch_assoc()): ?>
                <option value="<?= $e['id'] ?>">
                    <?= $e['bairro'] ?>, <?= $e['cidade'] ?> - <?= $e['estado'] ?>
                    | nº <?= $e['numeroCasa'] ?>
                </option>
            <?php endwhile; ?>
        </select>

    <?php else: ?>
        <p>Nenhum endereço cadastrado!</p>
        <a href="cadEndereco.php">Cadastrar Endereço</a>
    <?php endif; ?>

    <br><br>
    <button type="submit" name="continuar">Continuar para Pagamento</button>

</form>

</body>
</html>
