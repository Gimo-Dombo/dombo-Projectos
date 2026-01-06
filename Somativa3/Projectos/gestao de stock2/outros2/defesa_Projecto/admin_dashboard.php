<?php
session_start();
if ($_SESSION['categoria'] != 'administrador') {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard do Administrador</title>
<link rel="stylesheet" href="styles.css">

</head>
<body>

<header>
<div class="container">
<div id="branding">

<h1>Gestão de Estoque</h1>
</div>
<nav>
<ul>

<li><a href="admin_dashboard.php">Dashboard</a></li>
<li><a href="cadastro_usuarios.php">Cadastrar Usuários</a></li>
<li><a href="cadastro_produtos.php">Cadastrar Produtos</a></li>
<li><a href="verificar_estoque.php">Verificar Estoque</a></li>
<li><a href="relatorios.php">Emitir Relatórios</a></li>
<li><a href="auditoria.php">Auditoria do Sistema</a></li>
</ul>
</nav>
</div>

</header>

<section id="dashboard">
<div class="container">
<h1>Bem-vindo, Administrador!</h1>







<!-- Conteúdo exclusivo para administradores -->
</div>
</section>

<footer>
<p>Gestão de Estoque &copy; 2024</p>
</footer>

</body>
</html>
