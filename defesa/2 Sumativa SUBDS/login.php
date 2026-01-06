<?php
session_start();
session_destroy(); // Destroi toda a sessão

// Redireciona para a página de login com mensagem
header("Location: login.php?msg=" . urlencode("Você saiu com sucesso!"));
exit;
?>
