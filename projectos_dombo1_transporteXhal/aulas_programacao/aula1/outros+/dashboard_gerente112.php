<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
include('funcoes_logs.php');

$logs = buscarLogs($mysqli);

verificar_acesso(['gerente','funcionario-plus']);

$uid = (int)$_SESSION['usuario_id'];
$res = $mysqli->query("SELECT * FROM usuarios WHERE id=$uid");
$user = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alterar_cargo'])) {
  $id_funcionario = (int)$_POST['id_funcionario'];
  $novo_cargo = $_POST['novo_cargo'];

  if (in_array($novo_cargo, ['funcionario', 'funcionario-plus'])) {
      $novo_cargo_esc = $mysqli->real_escape_string($novo_cargo);
      $mysqli->query("UPDATE usuarios SET cargo = '$novo_cargo_esc' WHERE id = $id_funcionario");
      echo "<script>location.reload();</script>";
  }
}

$lista = $mysqli->query("SELECT id, nome, cargo FROM usuarios WHERE cargo NOT IN ('gerente','patrao')");
if (!$lista) {
    die("Erro na consulta: " . $mysqli->error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modo_plus'])) {
    $id_funcionario = (int)$_POST['id_funcionario'];
    $modo_plus = (int)$_POST['modo_plus'];

    $resultado = $mysqli->query("UPDATE usuarios SET modo_plus = $modo_plus WHERE id = $id_funcionario");
    if ($resultado) {
        echo json_encode(['status' => 'sucesso', 'mensagem' => 'Status atualizado com sucesso.']);
    } else {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Erro ao atualizar.']);
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Restaurante & Bar</title>
  <link rel="stylesheet" href="estilo7bbb.css">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <aside class="sidebar">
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
  </aside>

  <main class="main-content">
    <header>
      <h1>Olá, Gerente <?= htmlspecialchars($user['nome']) ?></h1>
    </header>

    <section>
      <h2>Seu Perfil</h2>
      <form method="POST" action="atualizar_perfil.php">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($user['nome']) ?>" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <button type="submit">Atualizar</button>
      </form>
    </section>

    <section>
      <h2>Alterar Senha</h2>
      <form method="POST" action="atualizar_senha.php">
        <label for="senha_atual">Senha Atual:</label>
        <input type="password" id="senha_atual" name="senha_atual" required>

        <label for="nova_senha">Nova Senha:</label>
        <input type="password" id="nova_senha" name="nova_senha" required>

        <button type="submit">Alterar Senha</button>
      </form>
    </section>

    <section>
      <h2>Consultar Jornada de Trabalho</h2>
      <form method="POST" action="consultar_jornada.php">
        <label for="funcionario">Funcionário:</label>
        <select id="funcionario" name="funcionario" required>
          <option value="">Selecione</option>
          <?php
          $resultado = $mysqli->query("SELECT id, nome FROM usuarios WHERE cargo NOT IN ('gerente', 'patrao')");
          while ($row = $resultado->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['nome']}</option>";
          }
          ?>
        </select>
        <button type="submit">Consultar</button>
      </form>
    </section>

    <section>
      <h2>Gerenciar Funcionários</h2>
      <form method="POST" action="gerenciar_funcionarios.php">
        <label for="funcionario">Funcionário:</label>
        <select id="funcionario" name="funcionario" required>
          <option value="">Selecione</option>
          <?php
          $resultado = $mysqli->query("SELECT id, nome FROM usuarios WHERE cargo NOT IN ('gerente', 'patrao')");
          while ($row = $resultado->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['nome']}</option>";
          }
          ?>
        </select>
        <button type="submit">Consultar</button>
      </form>
    </section>

  </main>

  <script>
    const toggle = document.getElementById('themeToggle');
    toggle.addEventListener('change', () => {
      document.body.classList.toggle('dark');
    });
  </script>
</body>
</html>