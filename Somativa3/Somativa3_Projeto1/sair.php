<?php

include("bancoDadosConect.php");

session_start();


// Registar atividade

$utilizador_id = $_SESSION['utilizador_id'];
$sql = "INSERT INTO logs (utilizador_id, acao) VALUES ('$utilizador_id', 'Logout do Utilizador')";
$conexao->query($sql);

session_destroy();
header("Location: index.php");

?>