<?php
$host = "localhost" ;

$user = "root";
$pass = "";
$lojaBD = "lojaVirtual";

$conn = new mysqli($host, $user, $pass, $lojaBD);
if ($conn->connect_error) {
    die("Erro: " . $conn->connect_error);

}

?>
