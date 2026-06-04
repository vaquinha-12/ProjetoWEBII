<?php
include '../conexao/conection.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID inválido.");
}

$id = intval($_GET['id']);
$sql = "DELETE FROM produtos WHERE id = $id";
if ($conn->query($sql)) {
    header("Location: listaProdutos.php"); // volte para a página principal
    exit;
} else {
    echo "Erro ao deletar: " . $conn->error;
}



?>