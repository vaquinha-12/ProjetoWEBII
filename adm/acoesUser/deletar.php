<?php
include '../../conexao/conection.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID inválido.");
}

$id = intval($_GET['id']);
$sql = "DELETE FROM cliente WHERE id = $id";

if ($conn->query($sql)) {
    header("Location: ../PainelUsers.php"); // volta para a página do painel ADM
    exit;
} else {
    echo "Erro ao deletar: " . $conn->error;
}
?>