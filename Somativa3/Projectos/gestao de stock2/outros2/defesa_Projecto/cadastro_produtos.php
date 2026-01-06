<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Produtos</title>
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
<li class="current"><a href="cadastro_produtos.php">Cadastrar Produtos</a></li>
</ul>
</nav>
</div>
</header>

<section id="register-product">

<div class="container">

<h1>Cadastro de Produtos</h1>

<form action="cadastro1_produtos.php" method="POST">
<label for="nome">Nome:</label>
<input type="text" id="nome" name="nome" required>

<label for="preco">Preço:</label>
<input type="number" id="preco" name="preco" required>

<label for="quantidade">Quantidade:</label>
<input type="number" id="quantidade" name="quantidade" required>

<label for="validade">Validade:</label>
<input type="date" id="validade" name="validade" required>

<label for="categoria">Categoria:</label>
<select id="categoria" name="categoria" required>
<option value="eletronicos">Eletrônicos</option>
<option value="alimentos">Alimentos</option>
<option value="vestuario">Vestuário</option>
</select>
<button type="submit">Cadastrar</button>
</form>
</div>
</section>

<footer>
<p>Gestão de Estoque &copy; 2024</p>
</footer>
</body>
</html>