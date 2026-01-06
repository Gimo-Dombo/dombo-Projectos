<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Retirada de Produtos</title>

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

<li><a href="funcionario_dashboard.php">Dashboard</a></li>
<li class="current"><a href="retirar_produtos.php">Retirar Produtos</a></li>

</ul>
</nav>
</div>
</header>

<section id="withdraw-product">
<div class="container">
<h1>Retirada de Produtos</h1>

<form action="retirar1_produtos.php" method="POST">
<label for="produto_id">ID do Produto:</label>
<input type="number" id="produto_id" name="produto_id" required>
<label for="quantidade">Quantidade:</label>
<input type="number" id="quantidade" name="quantidade" required>
<button type="submit">Retirar</button>
</form>
</div>
</section>

<footer>
<p>Gestão de Estoque &copy; 2024</p>
</footer>
</body>
</html>
