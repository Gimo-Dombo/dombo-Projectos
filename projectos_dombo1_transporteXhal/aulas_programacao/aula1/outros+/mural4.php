<?php
// conexão
include 'php/conexao.php';
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario'])) {
  header('Location: mural4.php');
  exit;
}

// Verifica se o usuário tem permissão de administrador
if ($_SESSION['usuario']['cargo'] !== 'administrador') {
  echo "<p>Você não tem permissão para acessar esta página.</p>";
  exit;
}

$usuario_logado = $_SESSION['usuario'];
$nome_usuario = htmlspecialchars($usuario_logado['nome']);
$email_usuario = htmlspecialchars($usuario_logado['email']);
$cargo_usuario = htmlspecialchars($usuario_logado['cargo']);
$turno_usuario = htmlspecialchars($usuario_logado['turno']);
$data_criacao_usuario = date('d/m/Y', strtotime($usuario_logado['data_criacao']));
$data_nascimento_usuario = !empty($usuario_logado['data_nascimento']) ? date('d/m/Y', strtotime($usuario_logado['data_nascimento'])) : '-';
$bairro_usuario = htmlspecialchars($usuario_logado['bairro'] ?? '-');
$celular_usuario = htmlspecialchars($usuario_logado['celular'] ?? '-');
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Mural de Perfis</title>
  <link rel="stylesheet" href="mural.css">
  <style>
    /* ... o MESMO CSS que você já tem ... */
  </style>
</head>
<body>

<div class="sidebar">
  <div class="logo">Painel</div>
  <nav>
    <a href="dashboard_patrao1a.php">Início</a>
    <a href="#">Usuários</a>
    <a href="#">Configurações</a>
  </nav>
</div>

<div class="main-content">
  <h1>Mural de Perfis</h1>

  <div class="user">
    <h2>Seu Perfil</h2>
    <p><strong>Nome:</strong> <?= $nome_usuario ?></p>
    <p><strong>Email:</strong> <?= $email_usuario ?></p>
    <p><strong>Cargo:</strong> <?= $cargo_usuario ?></p>
    <p><strong>Turno:</strong> <?= $turno_usuario ?></p>
    <p><strong>Data de Criação:</strong> <?= $data_criacao_usuario ?></p>
    <p><strong>Data de Nascimento:</strong> <?= $data_nascimento_usuario ?></p>
    <p><strong>Bairro:</strong> <?= $bairro_usuario ?></p>
    <p><strong>Celular:</strong> <?= $celular_usuario ?></p>
  </div>

  <h2>Usuários Cadastrados</h2>
  <p>Lista de usuários cadastrados no sistema:</p>

  <?php
  // Pega todos os usuários (menos o administrador)
  $res = $mysqli->query("SELECT * FROM usuarios WHERE cargo != 'administrador' ORDER BY cargo, nome");
  if ($res->num_rows === 0) {
    echo "<p>Nenhum usuário cadastrado.</p>";
  } else {
    // Organiza os usuários por cargo
    $usuarios_por_cargo = [];

    while ($row = $res->fetch_assoc()) {
      $cargo = $row['cargo'];
      if (!isset($usuarios_por_cargo[$cargo])) {
        $usuarios_por_cargo[$cargo] = [];
      }
      $usuarios_por_cargo[$cargo][] = $row;
    }

    // Define os rótulos para cada cargo
    $rotulos = [
      'cozinheiro' => 'Cozinheiros',
      'garcom' => 'Garçons',
      'barman' => 'Barmans',
      'funcionario' => 'Funcionários',
      'gerente' => 'Gerentes',
    ];

    // Exibe os usuários organizados por cargo
    foreach ($usuarios_por_cargo as $cargo => $usuarios) {
      $titulo = $rotulos[$cargo] ?? ucfirst($cargo) . 's';
      echo "<h2>$titulo</h2>";
      echo "<div class='users-container'>";
      foreach ($usuarios as $user) {
        echo "<div class='user'>";
        echo "<p><strong>Nome:</strong> " . htmlspecialchars($user['nome']) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($user['email']) . "</p>";
        echo "<p><strong>Cargo:</strong> " . htmlspecialchars($user['cargo']) . "</p>";
        echo "<p><strong>Turno:</strong> " . htmlspecialchars($user['turno'] ?? '-') . "</p>";
        echo "<p><strong>Data de Criação:</strong> " . date('d/m/Y', strtotime($user['data_criacao'])) . "</p>";
        echo "<p><strong>Data de Nascimento:</strong> " . (!empty($user['data_nascimento']) ? date('d/m/Y', strtotime($user['data_nascimento'])) : '-') . "</p>";
        echo "<p><strong>Bairro:</strong> " . htmlspecialchars($user['bairro'] ?? '-') . "</p>";
        echo "<p><strong>Celular:</strong> " . htmlspecialchars($user['celular'] ?? '-') . "</p>";
        echo "</div>";
      }
      echo "</div>";
    }
  }

  $mysqli->close();
  ?>
</div>

</body>
</html>
