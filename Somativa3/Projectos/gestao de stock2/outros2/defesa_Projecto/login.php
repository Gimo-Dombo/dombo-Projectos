<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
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
<li class="current"><a href="login.php">Login</a></li>
<li><a href="cadastro_usuarios.php">Registrar</a></li>

</ul>
</nav>
</div>
</header>

<section id="login">
<div class="container">
<h1>Login</h1>

<form action="entrar.php" method="POST">

<label for="email">Email:</label>
<input type="email" id="email" name="email" required>

<label for="senha">Senha:</label>
<input type="password" id="senha" name="senha" required>

<label for="otp">Código OTP:</label>
<input type="text" id="otp" name="otp" required>

<button type="submit">Login</button>

</form>
</div>
</section>

<footer>
<p>Gestão de Estoque © 2024</p>
</footer>
</body>
</html>
