<?php
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php

$nome = 'Administrador';
$email = 'admin@email.com';
$senha = password_hash('123456', PASSWORD_DEFAULT);
$cargo = 'gerente';

$mysqli->query("INSERT INTO usuarios (nome, email, senha, cargo)
VALUES ('$nome', '$email', '$senha', '$cargo')");

echo "Usuário inserido.";
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Login Restaurante</title>
</head>
<body>
  <h2>🔐 Login</h2>
  <form action="verificar_login.php" method="POST">
    Email: <input type="email" name="email" required><br>
    Senha: <input type="password" name="senha" required><br>
    <button type="submit">Entrar</button>
  </form>
</body>
</html>
