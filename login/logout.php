<?php 
    session_start(); //Inicia sessão
    session_destroy(); //Destroi todas as variaveis de sessão
    header("Location: ../usuario/index.php"); //Rediriciona para login
    exit;

?>