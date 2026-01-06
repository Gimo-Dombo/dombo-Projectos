<?php
session_start();

// Limpa os dados das filas e histórico
unset($_SESSION['filas']);
unset($_SESSION['historico']);

// Mensagem de confirmação (opcional)
$mensagem = "Dados foram limpos com sucesso.";

// Redireciona de volta para o menu principal
header("Location: index.php?msg=" . urlencode($mensagem));
exit;
?>
