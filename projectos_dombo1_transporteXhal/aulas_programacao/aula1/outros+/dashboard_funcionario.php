<?php
session_start();
require_once 'php/conexao.php';
require_once 'acesso.php';

verificar_acesso(['funcionario-interacao', 'funcionario-balcao']);

// Buscar dados do usuario
$uid = (int)$_SESSION['usuario_id'];
$sql = "SELECT * FROM usuarios WHERE id = $uid";
$res = $mysqli->query($sql);
$user = $res->fetch_assoc();

// Buscar mesas
$sqlMesas = "SELECT * FROM mesas";
$resMesas = $mysqli->query($sqlMesas);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Funcionário</title>
  <link rel="stylesheet" href="estilo7bbb2.css">
  <link rel="stylesheet" href="estilobbc.css">
  <link rel="stylesheet" href="dashboard_funcionario.css">
  <script src="https://unpkg.com/lucide@latest"></script>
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
      <a href="relatorio1_pedidos.php"><i class="lucide lucide-file-bar-chart"></i> Relatórios</a>
      <a href="logout.php"><i class="lucide lucide-log-out"></i> Sair</a>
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
    <h1>Bem-vindo, <?= htmlspecialchars($user['nome']) ?></h1>

    <section id="perfil">
      <h2>Seu Perfil</h2>
    </section>

    <section id="pedido_cardapio_dia">
      <h2>Registrar Pedido / Atendimento</h2>
      <form id="formPedido">
        <label for="mesa">Selecione uma Mesa:</label>
        <select id="mesa" onchange="preencherCampos()" required>
          <option value="">Selecione uma mesa</option>
          <?php while ($mesa = $resMesas->fetch_assoc()): ?>
            <option value="<?= $mesa['id'] ?>"
              data-nome="<?= htmlspecialchars($mesa['nome_mesa']) ?>"
              data-numero="<?= htmlspecialchars($mesa['numero_mesa']) ?>">
              <?= htmlspecialchars($mesa['numero_mesa']) ?> - <?= htmlspecialchars($mesa['nome_mesa']) ?> (<?= $mesa['lugares'] ?> Lugares)
            </option>
          <?php endwhile; ?>
        </select>

        <label for="mesa_nome">Nome da Mesa:</label>
        <input type="text" id="mesa_nome" required>

        <label for="mesa_numero">Número da Mesa:</label>
        <input type="number" id="mesa_numero" required>

        <label for="selectUpdateCardapio">Selecione um Prato:</label>
        <select id="selectUpdateCardapio">
          <option value="">Selecione um prato</option>
        </select>

        <label for="selectUpdateBar">Selecione uma Bebida:</label>
        <select id="selectUpdateBar">
          <option value="">Selecione uma bebida</option>
        </select>

        <div class="botoes-pedido">
          <button type="button" id="adicionarPedido">Adicionar Pedido</button>
          <button type="button" id="removerPedido">Remover Pedido</button>
          <button type="button" id="limparPedido">Limpar Pedido</button>
        </div>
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

      <form id="formEnviarPedido" method="POST" action="salvar1_pedido.php">
        <p>Total de Itens: <span id="totalItens">0</span></p>
        <p>Preço Total: <span id="precoTotal">0 MZN</span></p>
        <input type="hidden" name="dados_pedido" id="dados_pedido">
        <button type="submit">Fazer o Pedido</button>
      </form>

      <div id="mensagem_pedido"></div>
    </section>
    <p><a href="mural5.php">Acessar Mural</a></p>
  </div>

  <canvas id="bgEffect"></canvas>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="js/cardapio1.js"></script>
  <script src="pedido2_cardapio.js"></script>
  <script src="salvar2_pedido.js"></script>
  <script src="dashboard_funcionario.js"></script>
</body>
</html>
