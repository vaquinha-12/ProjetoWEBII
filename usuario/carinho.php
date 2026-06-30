<?php

session_start();
include '../conexao/conection.php';

/*  
   Se o carrinho ainda não existir na sessão,
   criamos ele como um array vazio.
*/
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

/*
   Quando o usuário clicar em "Adicionar ao carrinho"
   (via método POST), este bloco será executado.
*/
if (isset($_POST['add'])) {

    // Recebe o ID do produto enviado pelo formulário
    $id = (int) $_POST['id'];

    // Verifica estoque no banco
    $stmt = $conn->prepare('SELECT estoque FROM produtos WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $estoque = $row ? (int) $row['estoque'] : 0;

    // Se estoque zerado, informa e volta para a lista
    if ($estoque <= 0) {
        $_SESSION['error'] = 'Produto sem estoque.';
        header('Location: index.php');
        exit;
    }

    // Quantidade atual no carrinho (se houver)
    $qtdAtual = isset($_SESSION['carrinho'][$id]) ? (int) $_SESSION['carrinho'][$id]['qtd'] : 0;

    // Se tentar exceder o estoque
    if ($qtdAtual + 1 > $estoque) {
        $_SESSION['error'] = 'Quantidade solicitada maior que o estoque disponível.';
        header('Location: index.php');
        exit;
    }

    // Se estiver no carrinho, apenas aumenta a quantidade
    if (isset($_SESSION['carrinho'][$id])) {
        $_SESSION['carrinho'][$id]['qtd']++;
    } else {
        // Se NÃO estiver no carrinho, adiciona como novo item
        $_SESSION['carrinho'][$id] = [
            'id'     => $id,
            'nome'   => $_POST['nome'],
            'preco'  => $_POST['preco'],
            'imagem' => $_POST['imagem'],
            'qtd'    => 1
        ];
    }

    // Redireciona para o carrinho
    header('Location: carinho.php');
    exit;
}

/*
   Remove um item individual do carrinho.
   A remoção é feita via GET
*/
if (isset($_GET['remove'])) {
    $removeId = $_GET['remove'];

    // Remove o item da sessão
    unset($_SESSION['carrinho'][$removeId]);
}

// Aumenta a quantidade de um item via GET (carinho.php?add=ID)
if (isset($_GET['add'])) {
    $addId = $_GET['add'];
    // Verifica estoque antes de incrementar
    $stmt = $conn->prepare('SELECT estoque FROM produtos WHERE id = ?');
    $stmt->bind_param('i', $addId);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $estoque = $row ? (int) $row['estoque'] : 0;

    $qtdAtual = isset($_SESSION['carrinho'][$addId]) ? (int) $_SESSION['carrinho'][$addId]['qtd'] : 0;

    if ($qtdAtual + 1 > $estoque) {
        $_SESSION['error'] = 'Quantidade solicitada maior que o estoque disponível.';
        header('Location: carinho.php');
        exit;
    }

    if (isset($_SESSION['carrinho'][$addId])) {
        $_SESSION['carrinho'][$addId]['qtd']++;
    }

    // Redireciona para evitar reenvio de formulário ao recarregar
    header('Location: carinho.php');
    exit;
}

// Diminui a quantidade de um item via GET (carinho.php?dec=ID)
if (isset($_GET['dec'])) {
    $decId = $_GET['dec'];
    if (isset($_SESSION['carrinho'][$decId])) {
        $_SESSION['carrinho'][$decId]['qtd']--;
        if ($_SESSION['carrinho'][$decId]['qtd'] <= 0) {
            unset($_SESSION['carrinho'][$decId]);
        }
    }
    // Redireciona para evitar reenvio de formulário ao recarregar
    header('Location: carinho.php');
    exit;
}

/*
   Limpa todos os itens do carrinho.
    A ação é chamada via GET (carinho.php?limpar=1)
*/
if (isset($_GET['limpar'])) {
    $_SESSION['carrinho'] = [];
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Carrinho</title>

</head>

<body>


<nav id="nav">
    <ul>
<<<<<<< HEAD
        <li><a href="index.php">Início</a></li>
=======
        <li><a href="catalago.php">Início</a></li>
>>>>>>> projeto-atualizado
        <li><a href="#">Você Está aqui</a></li>
        <li><a href="meusDados.php">Meus Dados</a></li>
        <li><a href="../login/logout.php">Sair</a></li>
    </ul>
</nav>

<h1>Seu Carrinho</h1>

<?php if (!empty($_SESSION['error'])): ?>
    <p style="color:red;"><?= htmlspecialchars($_SESSION['error']) ?></p>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php 
// Se o carrinho estiver vazio, mostra mensagem
if (empty($_SESSION['carrinho'])): 
?>

    <p>Seu carrinho está vazio.</p>

<?php else: ?>



    <ul class="produtos-lista">

    <?php 
    // Variável para calcular o total
    $total = 0;

    // Percorre todos os itens armazenados no carrinho
    foreach ($_SESSION['carrinho'] as $item): 

        // Calcula subtotal (preço * quantidade)
        $subtotal = $item['preco'] * $item['qtd'];

        // Soma ao total geral
        $total += $subtotal;
    ?>

        <li>
    <!-- Botão para limpar todo o carrinho -->
    <a href="carinho.php?limpar=1">Limpar carrinho</a><br><br>
            <!-- Exibe a imagem do produto -->
            <img src="../adm/uploads/<?= htmlspecialchars($item['imagem']) ?>" width="80">

            <!-- Nome do produto -->
            <strong><?= htmlspecialchars($item['nome']) ?></strong><br>

            <!-- Preço unitário -->
            Preço: R$ <?= $item['preco'] ?><br>

            <!-- Controles de quantidade -->
            Quantidade:
            <a href="carinho.php?dec=<?= urlencode($item['id']) ?>">-</a>
            <span><?= $item['qtd'] ?></span>
            <a href="carinho.php?add=<?= urlencode($item['id']) ?>">+</a>
            <br>

            <!-- Subtotal desse item -->
            Subtotal: R$ <?= number_format($subtotal, 2, ',', '.') ?><br>

            <br>

            <!-- Link para remover um item -->
            <a id="remover" href="carinho.php?remove=<?= urlencode($item['id']) ?>">Remover</a>
            <a id="finalizarCompra" href="cadEndereco.php">finalizar compra</a>

        </li>


    <?php endforeach; ?>

    </ul>

    <!-- Exibe o total acumulado -->
    <h2>Total: R$ <?= number_format($total, 2, ',', '.') ?></h2>

<?php endif; ?>

</body>
</html>
