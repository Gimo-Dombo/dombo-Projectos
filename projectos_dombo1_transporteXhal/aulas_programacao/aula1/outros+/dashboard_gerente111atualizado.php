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
  <title>Dashboard - Gerente</title>
  <link rel="stylesheet" href="estilo7bbb2.css">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="logo">
      <span class="icon">🍽️</span>
      <span class="title">Restaurante & Bar</span>
    </div>
    <nav>
      <a href="#"><i class="lucide lucide-home"></i> Dashboard</a>
      <a href="#"><i class="lucide lucide-users"></i> Funcionários</a>
      <a href="mural3.php"><i class="lucide lucide-users"></i> Mural de Funcionários</a>
      <a href="php2/estoque3.html"><i class="lucide lucide-box"></i> Estoque</a> 
      <a href="dashboard_gerente111perfil.php"><i class="lucide lucide-user"></i> Seu Perfil</a>
      <a href="dashboard_gerente111atualizado.php"><i class="lucide lucide-edit"></i> Atualizar Perfil</a>

       <a href="dashboard_gerente111gestaoFunc.php"><i class="lucide lucide-box"></i> Gestão de Funcionários</a>

      <a href="dashboard_patrao2.php"><i class="lucide lucide-clock"></i> Configurações de Horário</a>
 
      <a href="dashboard_patrao5Ferias.php"><i class="lucide lucide-sun"></i> Configurações de Férias</a>
      <a href="dashboard_patrao6Folgas.php"><i class="lucide lucide-calendar"></i> Configurações de Folgas</a>    

      <a href="dashboard_patrao.php"><i class="lucide lucide-file-bar-chart"></i> Relatórios</a>
      <a href="logout.php"><i class="lucide lucide-log-out"></i> Sair</a>
    </nav>
    <div class="theme-toggle">
      <label class="switch">
        <input type="checkbox" id="themeToggle">
        <span class="slider"></span>
      </label>
      <span>Tema Escuro</span>
    </div>
  </aside>

  <!-- Conteúdo principal -->
  <main class="main-content">
    <h1>Olá, Gerente <?= htmlspecialchars($user['nome']) ?></h1>

    <!-- Sessão de Feedback -->
    <?php if (!empty($mensagem)) : ?>
      <div class="mensagem"><?= htmlspecialchars($mensagem) ?></div>
    <?php endif; ?>

    <div class="container-flex">

      <!-- Formulário de Perfil -->
      <form method="POST" action="atualizar_perfil.php" class="perfil-form">
        <fieldset>
          <legend>Seu Perfil</legend>

          <label for="nome">Nome:</label>
          <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($user['nome']) ?>" required>

          <label for="celular">Celular:</label>
          <input type="text" id="celular" name="celular" value="<?= htmlspecialchars($user['celular']) ?>" required>

          <label for="bairro">Bairro:</label>
          <input type="text" id="bairro" name="bairro" value="<?= htmlspecialchars($user['bairro']) ?>" required>

          <label for="email">Email (não editável):</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>

          <button type="submit">Atualizar</button>
        </fieldset>
      </form>

      <!-- Formulário de Senha -->
      <form method="POST" action="atualizar_senha.php" class="senha-form">
        <fieldset>
          <legend>Alterar Senha</legend>

          <label for="senha_atual">Senha Atual:</label>
          <input type="password" id="senha_atual" name="senha_atual" required>

          <label for="nova_senha">Nova Senha:</label>
          <input type="password" id="nova_senha" name="nova_senha" required>

          <label for="confirma">Confirmar Nova Senha:</label>
          <input type="password" id="confirma" name="confirma" required>

          <button type="submit">Alterar Senha</button>
        </fieldset>
      </form>

    </div>

     </div> <!-- fim .container-flex -->

  <section class="lista-funcionarios">
    <h2>Lista de Funcionários</h2>
    <table>
      <thead>
        <tr>
          <th>Nome</th>
          <th>Cargo Atual</th>
          <th>Alterar Cargo</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($func = $lista->fetch_assoc()) : ?>
          <tr>
            <td><?= htmlspecialchars($func['nome']) ?></td>
            <td><?= htmlspecialchars($func['cargo']) ?></td>
            <td>
              <form method="POST" class="cargo-form">
                <input type="hidden" name="id_funcionario" value="<?= $func['id'] ?>">
                <select name="novo_cargo" onchange="this.form.submit()">
                  <option value="">Selecionar</option>
                  <option value="funcionario" <?= $func['cargo'] === 'funcionario' ? 'selected' : '' ?>>Funcionário</option>
                  <option value="funcionario-plus" <?= $func['cargo'] === 'funcionario-plus' ? 'selected' : '' ?>>Funcionário Plus</option>
                </select>
                <input type="hidden" name="alterar_cargo" value="1">
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </section>

  <section class="logs">
    <h2>Logs do Sistema</h2>
    <ul>
      <?php foreach ($logs as $log) : ?>
        <li><?= htmlspecialchars($log['data']) ?> - <?= htmlspecialchars($log['descricao']) ?></li>
      <?php endforeach; ?>
    </ul>
  </section>
</div> <!-- fim main-content -->


  </main>

  <!-- Script de Tema Escuro -->
  <script>
   

      // Tema Escuro
  const toggle = document.getElementById('themeToggle');
  toggle.addEventListener('change', () => {
    document.body.classList.toggle('dark', toggle.checked);
    localStorage.setItem('tema', toggle.checked ? 'escuro' : 'claro');
  });

  // Salvar preferências do tema
  window.addEventListener('load', () => {
    const tema = localStorage.getItem('tema');
    if (tema === 'escuro') {
      document.body.classList.add('dark');
      toggle.checked = true;
    }
  });
  </script>
</body>
</html>
