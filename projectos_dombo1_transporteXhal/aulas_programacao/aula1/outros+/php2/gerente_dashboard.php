<?php
//require 'protecao.php';
if ($_SESSION['cargo'] != 'gerente') {
    echo "Acesso negado.";
    exit;
}
?>
<h2>Bem-vindo, Gerente <?php echo $_SESSION['nome']; ?>!</h2>
<a href="dashboard.html">Ir para Painel Geral</a> |
<a href="logout.php">Sair</a>
