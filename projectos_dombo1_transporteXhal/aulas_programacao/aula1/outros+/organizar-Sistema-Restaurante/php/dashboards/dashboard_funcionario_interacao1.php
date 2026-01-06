<?php
session_start();
require __DIR__ . '/../../../php/conexao.php';
//require __DIR__ . '/../../../acesso.php';

//verificar_acesso(['funcionario-interacao', 'funcionario-balcao']);

// Buscar dados do usuário de forma segura
$uid = (int)$_SESSION['usuario_id'];
$stmt = $mysqli->prepare("SELECT nome FROM usuarios WHERE id = ?");
$stmt->bind_param('i', $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    header('Location: /../../../logout.php');
    exit();
}

// Buscar mesas com tratamento de erro
$mesas = [];
$resMesas = $mysqli->query("SELECT id, nome, numero, capacidade FROM mesas ORDER BY numero");
if ($resMesas) {
    $mesas = $resMesas->fetch_all(MYSQLI_ASSOC);
    $resMesas->free();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Funcionário</title>
  <meta name="description" content="Painel de controle para funcionários do restaurante">
  
  <!-- CSS Consolidado -->
  <link rel="stylesheet" href="css/estilos-consolidados.css">
   <link rel="stylesheet" href="../css/interacao.css">
  <!-- Ícones -->
  <script src="https://unpkg.com/lucide@latest"></script>
  
  <!-- Pré-carregar recursos importantes -->
  <link rel="preload" href="https://code.jquery.com/jquery-3.6.0.min.js" as="script">
</head>
<body>
  <div class="sidebar">
    <div class="logo">
      <span class="icon" aria-hidden="true">🍽️</span>
      <span class="title">Restaurante & Bar</span>
    </div>
    <nav aria-label="Navegação principal">
      <ul>
        <li><a href="#" class="active" aria-current="page"><i class="lucide lucide-home"></i> Dashboard</a></li>
        <li><a href="#"><i class="lucide lucide-users"></i> Funcionários</a></li>
        <li><a href="#"><i class="lucide lucide-box"></i> Produtos</a></li>
        <li><a href="relatorio1_pedidos.php"><i class="lucide lucide-file-bar-chart"></i> Relatórios</a></li>
        <li><a href="logout.php"><i class="lucide lucide-log-out"></i> Sair</a></li>
      </ul>
    </nav>
    <div class="theme-toggle">
      <label class="switch">
        <input type="checkbox" id="themeToggle" aria-label="Alternar tema escuro">
        <span class="slider"></span>
      </label>
      <span>Tema Escuro</span>
    </div>
  </div>

  <main class="main-content">
    <h1>Bem-vindo, <span id="nome-usuario"><?= htmlspecialchars($user['nome'], ENT_QUOTES, 'UTF-8') ?></span></h1>

    <section id="perfil" aria-labelledby="perfil-heading">
      <h2 id="perfil-heading">Seu Perfil</h2>
      <!-- Conteúdo do perfil pode ser adicionado aqui -->
    </section>

    <section id="pedido_cardapio_dia" aria-labelledby="pedido-heading">
      <h2 id="pedido-heading">Registrar Pedido / Atendimento</h2>
      
      <form id="formPedido" novalidate>
        <div class="form-group">
          <label for="mesa">Selecione uma Mesa:</label>
          <select id="mesa" name="mesa" required aria-required="true" onchange="preencherCampos()">
            <option value="" disabled selected>Selecione uma mesa</option>
            <?php foreach ($mesas as $mesa): ?>
              <option value="<?= (int)$mesa['id'] ?>"
                data-nome="<?= htmlspecialchars($mesa['nome'], ENT_QUOTES, 'UTF-8') ?>"
                data-numero="<?= (int)$mesa['numero'] ?>"
                data-lugares="<?= (int)$mesa['capacidade'] ?>">
                <?= (int)$mesa['numero'] ?> - <?= htmlspecialchars($mesa['nome_mesa'], ENT_QUOTES, 'UTF-8') ?> (<?= (int)$mesa['lugares'] ?> Lugares)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="mesa_nome">Nome da Mesa:</label>
          <input type="text" id="mesa_nome" name="mesa_nome" readonly required>
        </div>

        <div class="form-group">
          <label for="mesa_numero">Número da Mesa:</label>
          <input type="number" id="mesa_numero" name="mesa_numero" readonly required>
        </div>

        <div class="form-group">
          <label for="selectUpdateCardapio">Selecione um Prato:</label>
          <select id="selectUpdateCardapio" name="prato" aria-label="Selecionar prato do cardápio">
            <option value="" disabled selected>Selecione um prato</option>
            <!-- Opções serão preenchidas via JavaScript -->
          </select>
        </div>

        <div class="form-group">
          <label for="selectUpdateBar">Selecione uma Bebida:</label>
          <select id="selectUpdateBar" name="bebida" aria-label="Selecionar bebida do bar">
            <option value="" disabled selected>Selecione uma bebida</option>
            <!-- Opções serão preenchidas via JavaScript -->
          </select>
        </div>

        <div class="botoes-pedido">
          <button type="button" id="adicionarPedido" class="btn btn-primary">Adicionar Pedido</button>
          <button type="button" id="removerPedido" class="btn btn-danger">Remover Pedido</button>
          <button type="button" id="limparPedido" class="btn btn-secondary">Limpar Pedido</button>
        </div>
      </form>

      <div class="table-responsive">
        <table id="tabelaPedidos" class="table" aria-describedby="pedido-heading">
          <caption>Lista de pedidos realizados</caption>
          <thead>
            <tr>
              <th scope="col">Nome Mesa</th>
              <th scope="col">Nº Mesa</th>
              <th scope="col">Prato</th>
              <th scope="col">Bebida</th>
              <th scope="col">Preço</th>
              <th scope="col">Ação</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>

      <form id="formEnviarPedido" method="POST" action="salvar1_pedido.php">
        <div class="resumo-pedido">
          <p>Total de Itens: <span id="totalItens" aria-live="polite">0</span></p>
          <p>Preço Total: <span id="precoTotal" aria-live="polite">0 MZN</span></p>
        </div>
        <input type="hidden" name="dados_pedido" id="dados_pedido">
        <button type="submit" class="btn btn-success">Confirmar Pedido</button>
      </form>

      <div id="mensagem_pedido" role="alert" aria-live="assertive"></div>
    </section>
    
    <div class="mural-link">
      <a href="mural5.php" class="btn btn-link">Acessar Mural</a>
    </div>
  </main>

  <canvas id="bgEffect" aria-hidden="true"></canvas>

  <!-- JavaScript no final do body para melhor performance -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
  
  <!-- JavaScript consolidado e minificado -->
  <script src="app.js" defer></script>
  
  <!-- Inicialização -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Inicializar aplicação
      if (typeof App !== 'undefined') {
        App.init();
      }
    });
  </script>
</body>
</html>