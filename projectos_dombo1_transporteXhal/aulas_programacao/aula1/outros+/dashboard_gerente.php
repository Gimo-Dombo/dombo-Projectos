<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
include 'funcoes_logs.php';

verificar_acesso(['gerente', 'funcionario-plus']);

$logs = buscarLogs($mysqli);

// Busca dados do usuário logado
$uid = (int)$_SESSION['usuario_id'];
$res = $mysqli->query("SELECT * FROM usuarios WHERE id=$uid");
$user = $res->fetch_assoc();

// ALTERAR CARGO DO FUNCIONÁRIO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alterar_cargo'])) {
    $id_funcionario = (int)$_POST['id_funcionario'];
    $novo_cargo = $_POST['novo_cargo'];

    if (in_array($novo_cargo, ['funcionario', 'funcionario-plus'])) {
        $novo_cargo_esc = $mysqli->real_escape_string($novo_cargo);
        $mysqli->query("UPDATE usuarios SET cargo = '$novo_cargo_esc' WHERE id = $id_funcionario");
        echo "<script>location.reload();</script>";
        exit;
    }
}

// ALTERAR MODO PLUS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modo_plus'])) {
    $id_funcionario = (int)$_POST['id_funcionario'];
    $modo_plus = (int)$_POST['modo_plus'];

    $resultado = $mysqli->query("UPDATE usuarios SET modo_plus = $modo_plus WHERE id = $id_funcionario");
    echo json_encode([
        'status' => $resultado ? 'sucesso' : 'erro',
        'mensagem' => $resultado ? 'Status atualizado com sucesso.' : 'Erro ao atualizar.'
    ]);
    exit;
}

// LISTA DE FUNCIONÁRIOS PARA SELEÇÃO
$lista = $mysqli->query("SELECT id, nome, cargo FROM usuarios WHERE cargo NOT IN ('gerente','patrao')");
if (!$lista) {
    die("Erro na consulta: " . $mysqli->error);
}
?>



<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Gerente</title>
  <link rel="stylesheet" href="estilo7b.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    /* (Mantido o CSS que você forneceu) */
  </style>
</head>
<body>

<div class="sidebar">
  <div class="logo">
    <span class="icon">🍽️</span>
    <span class="title">Restaurante & Bar</span>
  </div>
  <nav>
    <a href="#"><i class="lucide lucide-home"></i> Dashboard</a>
    <a href="#"><i class="lucide lucide-users"></i> Funcionários</a>
    <a href="#"><i class="lucide lucide-box"></i> Produtos</a>
    <a href="#"><i class="lucide lucide-file-bar-chart"></i> Relatórios</a>
    <a href="#"><i class="lucide lucide-log-out"></i> Sair</a>
  </nav>
  <div class="theme-toggle">
    <label class="switch">
      <input type="checkbox" id="themeToggle">
      <span class="slider"></span>
    </label>
    <span>Tema Escuro</span>
  </div>
</div>

<div class="main-content">
  <h1>Olá, Gerente <?= htmlspecialchars($user['nome']) ?></h1>

  <h2>Seu Perfil</h2>
  <form method="POST" action="atualizar_perfil.php">
    <label for="nome">Nome:</label>
    <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($user['nome']) ?>" required><br><br>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>

    <button type="submit">Atualizar</button>
  </form>

  <br><br>

  <h2>Alterar Senha</h2>
  <form method="POST" action="atualizar_senha.php">
    <label for="senha_atual">Senha Atual:</label>
    <input type="password" id="senha_atual" name="senha_atual" required><br><br>

    <label for="nova_senha">Nova Senha:</label>
    <input type="password" id="nova_senha" name="nova_senha" required><br><br>

    <button type="submit">Alterar Senha</button>
  </form>

  <br><br>

  <h2>Consultar Jornada de Trabalho</h2>
  <form method="POST" action="consultar_jornada.php">
    <label for="funcionario">Funcionário:</label>
    <select id="funcionario" name="funcionario" required>
      <option value="">Selecione</option>
      <?php while ($row = $lista->fetch_assoc()): ?>
        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nome']) ?></option>
      <?php endwhile; ?>
    </select><br><br>
    <button type="submit">Consultar</button>
  </form>

  <br><br>

  <h2>Alterar Cargo</h2>
  <form method="POST">
    <input type="hidden" name="alterar_cargo" value="1">
    <label for="id_funcionario">Funcionário:</label>
    <select name="id_funcionario" required>
      <option value="">Selecione</option>
      <?php
      $lista->data_seek(0); // reseta o ponteiro para reutilizar
      while ($row = $lista->fetch_assoc()) {
          echo "<option value='{$row['id']}'>{$row['nome']} ({$row['cargo']})</option>";
      }
      ?>
    </select><br><br>

    <label for="novo_cargo">Novo Cargo:</label>
    <select name="novo_cargo" required>
      <option value="funcionario">Funcionário</option>
      <option value="funcionario-plus">Funcionário Plus</option>
    </select><br><br>

    <button type="submit">Alterar Cargo</button>
  </form>
</div>

<script>
  const toggle = document.getElementById("themeToggle");
  toggle.addEventListener("change", () => {
    document.body.classList.toggle("dark", toggle.checked);
  });
</script>
</body>
</html>
