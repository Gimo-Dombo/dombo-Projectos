<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['administrador']);

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
  header('Location: login.php');
  exit;
}

$uid = (int)$_SESSION['usuario_id']; 
$res = $mysqli->query("SELECT * FROM usuarios WHERE id = $uid");
$user = $res->fetch_assoc();

if (!$user || $user['cargo'] !== 'administrador') {
  echo "<p>Você não tem permissão para acessar esta página.</p>";
  exit;
}

$usuario_logado = $user;





// Verifica se um arquivo foi enviado
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
  $foto_tmp = $_FILES['foto']['tmp_name'];
  $foto_nome = basename($_FILES['foto']['name']);
  $ext = strtolower(pathinfo($foto_nome, PATHINFO_EXTENSION));

  // Extensões permitidas
  $ext_permitidas = ['jpg', 'jpeg', 'png', 'gif'];
  if (!in_array($ext, $ext_permitidas)) {
    echo "Formato inválido. Apenas JPG, JPEG, PNG ou GIF são permitidos.";
    exit;
  }

  // Gera nome único e define o caminho
  $novo_nome = uniqid("foto_") . "." . $ext;
  $caminho_destino = "uploads/" . $novo_nome;

  // Move o arquivo e atualiza o banco
  if (move_uploaded_file($foto_tmp, $caminho_destino)) {
    $sql = "UPDATE usuarios SET foto = '$novo_nome' WHERE id = $uid";
    if (mysqli_query($mysqli, $sql)) {
      echo "Foto de perfil atualizada com sucesso!";
      echo "<br><a href='mural5.php'>Voltar ao mural</a>";
    } else {
      echo "Erro ao atualizar a foto no banco de dados.";
    }
  } else {
    echo "Erro ao mover a imagem para a pasta de destino.";
  }
} else {
  echo "Nenhuma imagem foi enviada ou ocorreu um erro.";
}



?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Mural de Perfis - Administrador</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(120deg, #e0f7fa, #e1bee7);
      margin: 0;
      padding: 0;
    }
    .sidebar {
      width: 250px;
      background: #212121;
      color: #fff;
      position: fixed;
      top: 0;
      bottom: 0;
      padding: 20px;
    }
    .sidebar h2 {
      font-size: 24px;
      margin-bottom: 20px;
    }
    .sidebar a {
      display: block;
      color: #ccc;
      text-decoration: none;
      margin-bottom: 10px;
      transition: 0.3s;
    }
    .sidebar a:hover {
      color: #fff;
    }
    .main-content {
      margin-left: 270px;
      padding: 20px;
    }
    h1, h2 {
      color: #333;
    }
    .users-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .user {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      padding: 15px;
      transition: transform 0.2s;
    }
    .user:hover {
      transform: translateY(-5px);
    }
    .user p {
      margin: 8px 0;
      color: #444;
    }
    .user img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 50%;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      margin-bottom: 10px;
      transition: transform 0.3s ease;
    }

    .user img:hover {
      transform: scale(1.05);
    }
    .logo {
      font-size: 28px;
      font-weight: bold;
      color: #fff;
      margin-bottom: 30px;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <div class="logo">Painel</div>
  <nav>
    <a href="#">Início</a>
    <a href="#">Usuários</a>
    <a href="#">Configurações</a>
  </nav>
</div>

<div class="main-content">
  <h1>Mural de Perfis</h1>

  <!-- Perfil do Administrador -->
  <div class="user">
    <h2>Seu Perfil</h2>
    <?php if (!empty($usuario_logado['foto'])): ?>
      <img src="uploads/<?= htmlspecialchars($usuario_logado['foto']) ?>" alt="Foto de perfil">
    <?php endif; ?>
    <p><strong>Nome:</strong> <?= htmlspecialchars($usuario_logado['nome'] ?? '-') ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($usuario_logado['email'] ?? '-') ?></p>
    <p><strong>Cargo:</strong> <?= htmlspecialchars($usuario_logado['cargo'] ?? '-') ?></p>
    <p><strong>Turno:</strong> <?= htmlspecialchars($usuario_logado['turno'] ?? '-') ?></p>
    <p><strong>Data de Criação:</strong> <?= !empty($usuario_logado['data_criacao']) ? date('d/m/Y', strtotime($usuario_logado['data_criacao'])) : '-' ?></p>
    <p><strong>Data de Nascimento:</strong> <?= !empty($usuario_logado['data_nascimento']) ? date('d/m/Y', strtotime($usuario_logado['data_nascimento'])) : '-' ?></p>
    <p><strong>Bairro:</strong> <?= htmlspecialchars($usuario_logado['bairro'] ?? '-') ?></p>
    <p><strong>Celular:</strong> <?= htmlspecialchars($usuario_logado['celular'] ?? '-') ?></p>
  </div>

  <h2>Usuários Cadastrados</h2>
  <p>Lista de usuários cadastrados no sistema:</p>

  <?php
  $cargos = [
    'cozinheiro' => 'Cozinheiros',
    'garcom' => 'Garçons',
    'barman' => 'Barmans',
    'funcionario-plus' => 'Funcionários Plus',
    'funcionario-balcao' => 'Funcionários de Balcão',
    'funcionario-interacao' => 'Funcionários de Interação',
    'gerente' => 'Gerentes',
  ];

  foreach ($cargos as $cargo => $titulo) {
    $sql = "SELECT * FROM usuarios WHERE cargo = '$cargo' ORDER BY nome";
    $res = mysqli_query($mysqli, $sql);

    if (mysqli_num_rows($res) > 0) {
      echo "<h2>$titulo</h2><div class='users-container'>";
      while ($row = mysqli_fetch_assoc($res)) {
        echo "<div class='user'>";
        echo "<p><strong>Nome:</strong> " . htmlspecialchars($row['nome']) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($row['email']) . "</p>";
        echo "<p><strong>Cargo:</strong> " . htmlspecialchars($row['cargo']) . "</p>";
        echo "<p><strong>Turno:</strong> " . htmlspecialchars($row['turno'] ?? '-') . "</p>";
        echo "<p><strong>Data de Criação:</strong> " . (!empty($row['data_criacao']) ? date('d/m/Y', strtotime($row['data_criacao'])) : '-') . "</p>";
        echo "<p><strong>Data de Nascimento:</strong> " . (!empty($row['data_nascimento']) ? date('d/m/Y', strtotime($row['data_nascimento'])) : '-') . "</p>";
        echo "<p><strong>Bairro:</strong> " . htmlspecialchars($row['bairro'] ?? '-') . "</p>";
        echo "<p><strong>Celular:</strong> " . htmlspecialchars($row['celular'] ?? '-') . "</p>";
        echo "</div>";
      }
      echo "</div>";
    }
  }
  ?>
</div>
</body>
</html>
