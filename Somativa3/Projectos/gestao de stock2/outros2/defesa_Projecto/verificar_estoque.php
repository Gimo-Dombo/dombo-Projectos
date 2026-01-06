<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verificação de Estoque</title>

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
<li class="current"><a href="verificar_estoque.php">Verificar Estoque</a></li>
</ul>
</nav>
</div>
</header>

<section id="check-stock">
<div class="container">

<h1>Verificação de Estoque</h1>

<form action="verificar1_estoque.php" method="GET">

<label for="categoria">Categoria:</label>
<select id="categoria" name="categoria" required>

<option value="eletronicos">Eletrônicos</option>
<option value="alimentos">Alimentos</option>
<option value="vestuario">Vestuário</option>
</select>

<button type="submit">Verificar</button>

</form>
</div>
</section>

<footer>
<p>Gestão de Estoque &copy; 2024</p>
</footer>
</body>
</html>
