<?php
require 'php/conexao.php';

// Função para registrar mesas
if (isset($_POST['registar_mesa'])) {
  $numero_mesa = $_POST['numero_mesa'];
  $nome_mesa = $_POST['nome_mesa'];

  $sql_mesa = "INSERT INTO mesas (numero, nome) VALUES ('$numero_mesa', '$nome_mesa')";
  $mysqli->query($sql_mesa);
  echo "Mesa registrada com sucesso!";
}

// Função para cadastrar usuário
if (isset($_POST['registar_usuario'])) {
  $nome_usuario = $_POST['nome_usuario'];
  $tipo_usuario = $_POST['tipo_usuario']; // Exemplo: 'funcionario', 'gerente'
  $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

  $sql_usuario = "INSERT INTO usuarios (nome, tipo, senha) VALUES ('$nome_usuario', '$tipo_usuario', '$senha')";
  $mysqli->query($sql_usuario);
  echo "Usuário registado com sucesso!";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="estilo4.css">
  <title>Cadastro de Usuários e Mesas</title>
</head>
<body>

  <h1>Cadastro de Mesas</h1>
  <form method="POST">
    <label for="numero_mesa">Número da Mesa:</label>
    <input type="number" name="numero_mesa" id="numero_mesa" required />
    
    <label for="nome_mesa">Nome da Mesa:</label>
    <input type="text" name="nome_mesa" id="nome_mesa" required />
    
    <button type="submit" name="registar_mesa">Registrar Mesa</button>
  </form>

  <h1>Cadastro de Usuários</h1>
  <form method="POST">
    <label for="nome_usuario">Nome do Usuário:</label>
    <input type="text" name="nome_usuario" id="nome_usuario" required />
    
    <label for="tipo_usuario">Tipo de Usuário:</label>
    <select name="tipo_usuario" id="tipo_usuario" required>
      <option value="gerente">Gerente</option>
      <option value="funcionario">Funcionário</option>
    </select>

    <label for="senha">Senha:</label>
    <input type="password" name="senha" id="senha" required />

    <button type="submit" name="registar_usuario">Cadastrar Usuário</button>
  </form>

</body>
</html>
