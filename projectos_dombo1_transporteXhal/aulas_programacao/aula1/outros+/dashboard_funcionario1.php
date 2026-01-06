

<?php
session_start();
include 'php/conexao.php';
include 'acesso.php';
verificar_acesso(['funcionario-interacao','funcionario-balcao']);  //verificar_acesso(['funcionario']);

$uid = (int)$_SESSION['usuario_id'];
$res = $mysqli->query("SELECT * FROM usuarios WHERE id=$uid");
$user = $res->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Funcionário</title>
  <link rel="stylesheet" href="estilo7b.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    /* Estilos do layout */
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

    .main-content {
      margin-left: 260px;
      padding: 20px;
      transition: background 0.4s;
    }

    body.dark {
      background: #1a1a1a;
      color: #eee;
    }

    body.dark .sidebar { background: #111; }
    body.dark .main-content { background: #1a1a1a; }
    body.dark input,
    body.dark button { background: #2c2c2c; color: #fff; }
    body.dark table { background: rgba(255,255,255,0.05); }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        flex-direction: row;
        flex-wrap: wrap;
        padding: 10px;
      }
      .main-content { margin-left: 0; }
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
  </style>
</head>
<body>

  <!-- Sidebar -->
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

  <!-- Conteúdo principal -->
  <div class="main-content">
    <h1>Bem‐vindo, <?=$user['nome']?></h1>

    <h2>Seu Perfil</h2>
    <!-- Área para exibir ou editar perfil -->

    <h2>Registar Pedido / Atendimento</h2>

    <!-- Pedido do cardápio do dia -->
    <section id="pedido_cardapio_dia">
      <h2>Pedido do Cardápio do Dia</h2>
      <form>
        <label for="mesa_nome">Nome da Mesa:</label>
        <input type="text" id="mesa_nome" placeholder="Ex: Mesa João" required>

        <label for="mesa_numero">Número da Mesa:</label>
        <input type="number" id="mesa_numero" placeholder="Ex: 5" required>

        <label for="selectUpdateCardapio">Selecione um Prato:</label>
        <select id="selectUpdateCardapio">
          <option value="">Selecione um prato</option>
        </select>

        <label for="selectUpdateBar">Selecione uma Bebida:</label>
        <select id="selectUpdateBar">
          <option value="">Selecione uma bebida</option>
        </select>

        <button type="button" id="adicionarPedido">Adicionar Pedido</button>
        <button type="button" id="removerPedido">Remover Pedido</button>
        <button type="button" id="limparPedido">Limpar Pedido</button>
      </form>

      <table id="tabelaPedidos">
        <thead>
          <tr>
            <th>Nome Mesa</th>
            <th>Nº Mesa</th>
            <th>Prato</th>
            <th>Bebida</th>
            <th>Preço</th>
            <th>Ação</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>

      <form id="formEnviarPedido" method="POST" action="salvar_pedido.php">
        <p>Total de Itens: <span id="totalItens">0</span></p>
        <p>Preço Total: <span id="precoTotal">0 MZN</span></p>
        <input type="hidden" name="dados_pedido" id="dados_pedido">
        <button type="submit">Fazer o Pedido</button>
      </form>

      <div id="mensagem_pedido"></div>
    </section>

    <p><a href="mural5.php">Acessar</a></p>
  </div>

  <!-- Animação de fundo -->
  <canvas id="bgEffect"></canvas>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="js/cardapio1.js"></script>
  <script src="pedido_cardapio.js"></script>
  <script src="salvar_pedido.js"></script>

  <script>
    const canvas = document.getElementById('bgEffect');
    const ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    let particles = [];
    for (let i = 0; i < 60; i++) {
      particles.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        r: Math.random() * 2 + 1,
        d: Math.random() * 50
      });
    }

    let angle = 0;
    function draw() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      ctx.fillStyle = "#ffffff44";
      for (let p of particles) {
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2, true);
        ctx.fill();
      }
      update();
    }

    function update() {
      angle += 0.01;
      for (let p of particles) {
        p.y += Math.cos(angle + p.d) + 1;
        p.x += Math.sin(angle) * 0.5;
        if (p.y > canvas.height) {
          p.y = 0;
          p.x = Math.random() * canvas.width;
        }
      }
    }

    setInterval(draw, 33);

    document.getElementById('themeToggle').addEventListener('change', () => {
      document.body.classList.toggle('dark');
    });

    lucide.createIcons();

    // Busca informações da jornada
    $("#funcionario").on("change", function () {
      const id_funcionario = $(this).val();

      $.ajax({
        url: "buscar_jornada.php",
        type: "POST",
        data: { id_funcionario },
        dataType: "json",
        success: function (data) {
          if (data.erro) {
            $("#info-jornada").html("<p>" + data.erro + "</p>");
          } else {
            const periodo = data.em_periodo_probatorio == 1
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
</body>
</html>
