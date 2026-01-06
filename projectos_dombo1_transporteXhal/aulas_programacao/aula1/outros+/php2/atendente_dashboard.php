<?php
//require 'protecao.php';
if ($_SESSION['cargo'] != 'atendente') {
    echo "Acesso negado.";
    exit;
}
?>
<h2>Bem-vindo, Atendente <?php echo $_SESSION['nome']; ?>!</h2>
<a href="dashboard.html">Ir para Painel Geral</a> |
<a href="logout.php">Sair</a>
