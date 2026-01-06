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
  <title>Patrão Dashboard</title>
  <link rel="stylesheet" href="estilo7bbb2.css">
  <script src="https://unpkg.com/lucide@latest"></script>
 
 <!--
 <style>
    /* Sidebar */
    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      width: 240px;
      height: 100vh;
      background: #222;
      color: #fff;
      padding: 20px;
      box-shadow: 2px 0 10px rgba(0,0,0,0.5);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      z-index: 1000;
      transition: background 0.4s;
    }

    .sidebar .logo {
      display: flex;
      align-items: center;
      font-size: 1.2em;
      font-weight: bold;
      gap: 10px;
      margin-bottom: 30px;
    }

    .sidebar nav a {
      display: flex;
      align-items: center;
      gap: 10px;
      color: #ddd;
      text-decoration: none;
      padding: 12px 10px;
      border-radius: 6px;
      margin: 5px 0;
      transition: background 0.3s;
    }

    .sidebar nav a:hover {
      background: rgba(255,255,255,0.1);
      color: #fff;
    }

    .theme-toggle {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    /* Toggle switch */
    .switch {
      position: relative;
      display: inline-block;
      width: 45px;
      height: 22px;
    }

    .switch input { display: none; }

    .slider {
      position: absolute;
      cursor: pointer;
      background-color: #ccc;
      border-radius: 22px;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      transition: .4s;
    }

    .slider:before {
      content: "";
      position: absolute;
      height: 18px;
      width: 18px;
      border-radius: 50%;
      left: 2px;
      bottom: 2px;
      background-color: white;
      transition: .4s;
    }

    .switch input:checked + .slider {
      background-color: #4caf50;
    }

    .switch input:checked + .slider:before {
      transform: translateX(22px);
    }

    /* Conteúdo principal deslocado */
    .main-content {
      margin-left: 260px;
      padding: 20px;
      transition: background 0.4s;
    }

    /* Modo escuro */
    body.dark {
      background: #1a1a1a;
      color: #eee;
    }

    body.dark .sidebar {
      background: #111;
    }

    body.dark .main-content {
      background: #1a1a1a;
    }

    body.dark input,
    body.dark button {
      background: #2c2c2c;
      color: #fff;
    }

    body.dark table {
      background: rgba(255,255,255,0.05);
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        flex-direction: row;
        flex-wrap: wrap;
        padding: 10px;
      }

      .main-content {
        margin-left: 0;
      }

      .sidebar nav {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
      }

      .sidebar nav a {
        flex: 1 1 30%;
        justify-content: center;
        font-size: 0.9em;
      }
    }
  </style>  -->
</head>
<body>



  <!-- Sidebar -->
  <div class="sidebar">
    <div class="logo">
      <span class="icon">🍽️</span>
      <span class="title"> Restaurane & Bar </span>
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

  <!-- Conteúdo principal -->

  <div class="main-content">
  <h1>Olá, Gerente <?= htmlspecialchars($user['nome']) ?></h1>

  <div class="container-flex">
    <!-- Seu Perfil -->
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

    <!-- Sua Senha -->
    <form method="POST" action="atualizar_senha.php" class="senha-form">
      <fieldset>
        <legend>Sua Senha</legend>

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

  <?php if (!empty($mensagem)) : ?>
    <div class="mensagem"><?= htmlspecialchars($mensagem) ?></div>
  <?php endif; ?>
</div>
   
  <!--
  <div class="main-content">
  <h1>Olá, Gerente <?=$user['nome']?></h1>
  


  

  <h2>Seu Perfil</h2>
  <!-- Form semelhante ao do Admin … 


 <form method="POST" action="atualizar_perfil.php">
  <label for="nome">Nome:</label>
  <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($user['nome']) ?>" required>

  <label for="celular">Celular:</label>
  <input type="text" id="celular" name="celular" value="<?= htmlspecialchars($user['celular']) ?>" required>

  <label for="bairro">Bairro:</label>
  <input type="text" id="bairro" name="bairro" value="<?= htmlspecialchars($user['bairro']) ?>" required>

  <!-- Email é exibido mas não atualizado 
  <label for="email">Email (não editável):</label>
  <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>

  <button type="submit">Atualizar</button>
</form>

<?php if (!empty($mensagem)) : ?>
  <div class="mensagem"><?= htmlspecialchars($mensagem) ?></div>
<?php endif; ?>


  <br><br>
 <h2>Alterar Senha</h2>
<form method="POST" action="atualizar_senha.php">
  <label for="senha_atual">Senha Atual:</label>
  <input type="password" id="senha_atual" name="senha_atual" required>

  <label for="nova_senha">Nova Senha:</label>
  <input type="password" id="nova_senha" name="nova_senha" required>

  <label for="confirma">Confirmar Nova Senha:</label>
  <input type="password" id="confirma" name="confirma" required>

  <button type="submit">Alterar Senha</button>
</form>   -->

<?php if (!empty($mensagem)) : ?>
  <div class="mensagem"><?= htmlspecialchars($mensagem) ?></div>
<?php endif; ?>

  <br><br>
  <form method="POST" action="consultar_jornada1.php">
    <h2>Consultar Jornada de Trabalho</h2>

    <label for="funcionario">Funcionário:</label>
    <select id="funcionario" name="funcionario" required>
      <option value="">Selecione</option>
      <?php
      include 'php/conexao.php';
      $resultado = $mysqli->query("SELECT id, nome FROM usuarios WHERE cargo NOT IN ('gerente', 'patrao')");
      while ($row = $resultado->fetch_assoc()) {
        echo "<option value='{$row['id']}'>{$row['nome']}</option>";
      }
      ?>
    </select>

    <button type="submit">Consultar</button>
  </form>

  <div id="info-jornada"></div>



  <div id="info-jornada"></div>
  <br><br>
  <h2>Gerenciar Funcionários</h2>
  <p>Selecione um funcionário para ver detalhes da jornada de trabalho.</p>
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
    </select><br><br>
    <button type="submit">Consultar</button>
  </form>
  <div id="info-jornada"></div>
  <br><br>
  <h2>Gerenciar Funcionários</h2>
  <p>Selecione um funcionário para alterar o cargo.</p>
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
    </select><br><br>
    <button type="submit">Consultar</button>
  </form>
  <div id="info-jornada"></div>
  <br><br>
  <h2>Gerenciar Funcionários</h2>
  <p>Selecione um funcionário para alterar o cargo.</p>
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
    </select><br><br>
    <button type="submit">Consultar</button>
  </form>
  <div id="info-jornada"></div>
  <br><br>
  <!-- Lista de usuários e botão “Tornar Gerente” / “Remover Gerente” -->

  <h2>Gerenciar Funcionários</h2>
<table border="1" cellpadding="10">
  <tr>
    <th>Nome</th>
    <th>Cargo Atual</th>
    <th>Ação</th>
  </tr>
  <?php while($func = $lista->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($func['nome']) ?></td>
      <td><?= $func['cargo'] ?></td>
      <td>
        <form method="POST" style="display:inline-flex; gap:10px;">
          <input type="hidden" name="id_funcionario" value="<?= $func['id'] ?>">
          <select name="novo_cargo">
            <option value="funcionario" <?= $func['cargo'] == 'funcionario' ? 'selected' : '' ?>>Funcionário</option>
            <option value="funcionario-plus" <?= $func['cargo'] == 'funcionario-plus' ? 'selected' : '' ?>>Funcionário-Plus</option>
          </select>
          <button type="submit" name="alterar_cargo">Alterar</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
</table>


<h2>Gerenciar Acesso ao Modo Funcionário-Plus</h2>

  <table>
    <thead>
      <tr>
        <th>Nome</th>
        <th>Cargo</th>
        <th>Status</th>
        <th>Ação</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $resultado = $mysqli->query("SELECT id, nome, cargo, modo_plus FROM usuarios WHERE cargo NOT IN ('gerente', 'patrao')");
      while ($func = $resultado->fetch_assoc()) {
        $status = $func['modo_plus'] ? 'Ativo' : 'Inativo';
        $acao = $func['modo_plus'] ? 'Revogar Acesso' : 'Atribuir Acesso';
        $novo_valor = $func['modo_plus'] ? 0 : 1;
        echo "<tr>
          <td>{$func['nome']}</td>
          <td>{$func['cargo']}</td>
          <td>{$status}</td>
          <td>
            <button class='btn-toggle' data-id='{$func['id']}' data-status='{$novo_valor}'>
              {$acao}
            </button>
          </td>
        </tr>";
      }
      ?>
    </tbody>
  </table>

  <div class="mensagem" id="mensagem"></div>

  <h2>Atividades dos Funcionários</h2>
<table border="1" cellspacing="0" cellpadding="10">
  <thead>
    <tr>
      <th>Funcionário</th>
      <th>Ação</th>
      <th>Setor</th>
      <th>Data e Hora</th>
    </tr>
  </thead>
  <tbody>
    <?php
    include('php/conexao.php'); // ou o nome do seu arquivo de conexão

    $sql = "SELECT nome_funcionario, acao, setor, data_hora FROM logs_atividade ORDER BY data_hora DESC";
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['nome_funcionario']) . "</td>";
        echo "<td>" . htmlspecialchars($row['acao']) . "</td>";
        echo "<td>" . htmlspecialchars($row['setor']) . "</td>";
        echo "<td>" . htmlspecialchars($row['data_hora']) . "</td>";
        echo "</tr>";
      }
    } else {
      echo "<tr><td colspan='4'>Nenhuma atividade registrada.</td></tr>";
    }

    ?>
  </tbody>
</table>

<h2>Atividades Recentes</h2>
<table border="1" cellspacing="0" cellpadding="8">
  <thead>
    <tr>
      <th>Funcionário</th>
      <th>Ação</th>
      <th>Setor</th>
      <th>Data e Hora</th>
    </tr>
  </thead>
  <tbody>
    <?php if (count($logs) > 0): ?>
      <?php foreach ($logs as $log): ?>
        <tr>
          <td><?= htmlspecialchars($log['nome_funcionario']) ?></td>
          <td><?= htmlspecialchars($log['acao']) ?></td>
          <td><?= htmlspecialchars($log['setor']) ?></td>
          <td><?= htmlspecialchars($log['data_hora']) ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="4">Nenhuma atividade registrada.</td></tr>
    <?php endif; ?>
  </tbody>
</table>


    
  <p> <a href="mural5.php">Acessar </a></p>

  </div>
 
<!-- Insira antes de fechar a tag <body> -->
<canvas id="bgEffect"></canvas>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>

<script>
  const canvas = document.getElementById('bgEffect');
  const ctx = canvas.getContext('2d');
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;

  let particles = [];
  for(let i = 0; i < 60; i++) {
    particles.push({
      x: Math.random() * canvas.width,
      y: Math.random() * canvas.height,
      r: Math.random() * 2 + 1,
      d: Math.random() * 50
    });
  }

  function draw() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = "#ffffff44";
    for(let i = 0; i < particles.length; i++) {
      let p = particles[i];
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2, true);
      ctx.fill();
    }
    update();
  }

  let angle = 0;
  function update() {
    angle += 0.01;
    for(let i = 0; i < particles.length; i++) {
      let p = particles[i];
      p.y += Math.cos(angle + p.d) + 1;
      p.x += Math.sin(angle) * 0.5;

      if(p.y > canvas.height) {
        p.y = 0;
        p.x = Math.random() * canvas.width;
      }
    }
  }

  // Tema escuro
  const toggle = document.getElementById('themeToggle');
    toggle.addEventListener('change', () => {
      document.body.classList.toggle('dark');
    });
    
    lucide.createIcons();

  setInterval(draw, 33);

 

// AJAX para buscar jornada ao trocar de funcionário
$("#funcionario").on("change", function () {
    var usuario_id = $(this).val();

    $.ajax({
        url: "buscar_jornada.php",
        type: "POST",
        data: { usuario_id: usuario_id },
        dataType: "json",
        success: function (data) {
            if (data.erro) {
                $("#info-jornada").html("<p>" + data.erro + "</p>");
            } else {
                let periodo = data.em_periodo_probatorio == 1 
                    ? `<p><b>Período Probatório:</b> de ${data.inicio_probatorio} até ${data.fim_probatorio}</p>` 
                    : `<p>Funcionário já efetivo.</p>`;

                $("#info-jornada").html(`
                    <p><b>Entrada:</b> ${data.entrada}</p>
                    <p><b>Saída:</b> ${data.saida}</p>
                    <p><b>Total de horas:</b> ${data.horas_trabalho}</p>
                    ${periodo}
                `);
            }
        }
    });
});

</script>

<script src="modo_plus.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</body>
</html>


