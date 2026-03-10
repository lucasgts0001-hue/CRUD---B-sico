<?php
session_start();
if(!isset($_SESSION["id"])){
    $mensagem = "Sessão expirada, faça login novamente.";
    header("location: index.php?mensagem=$mensagem");
}

?>
