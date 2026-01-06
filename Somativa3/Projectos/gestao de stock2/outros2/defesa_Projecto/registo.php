<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registro de Usuários</title>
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

<li><a href="index.html">Home</a></li>
<li><a href="login.php">Login</a></li>
<li class="current"><a href="cadastro_usuarios.php">Registrar</a></li>

</ul>
</nav>

</div>
</header>

<section id="register">
<div class="container">
<h1>Registro de Usuários</h1>

<form action="cadastro_utilizadores.php" method="POST">

<label for="nome">Nome:</label>
<input type="text" id="nome" name="nome" required>

<label for="email">Email:</label>
<input type="email" id="email" name="email" required>

<label for="senha">Senha:</label>
<input type="password" id="senha" name="senha" required>

<label for="confirmar_senha">Confirmar Senha:</label>
<input type="password" id="confirmar_senha" name="confirmar_senha" required>

<label for="categoria">Categoria:</label>
<select id="categoria" name="categoria" required>

<option value="admin">Administrador</option>
<option value="gerente">Gerente</option>
<option value="funcionario">Funcionário</option>
</select>

<button type="submit">Registrar</button>

</form>
</div>
</section>

<footer>
<p>Gestão de Estoque © 2024</p>
</footer>
</body>
</html>

