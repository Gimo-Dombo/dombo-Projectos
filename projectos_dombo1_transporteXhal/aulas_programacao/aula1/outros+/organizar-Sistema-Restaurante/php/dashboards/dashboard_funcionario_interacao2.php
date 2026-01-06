<?php
// Start session and check authentication
session_start();

// Database configuration
require __DIR__ . '/../../../php/conexao.php';
//require __DIR__ . '/../../../acesso.php';

// Verify user access
// verificar_acesso(['funcionario-balcao']);

// Get logged-in user info using prepared statement
$uid = (int)$_SESSION['usuario_id'];
$stmt = $mysqli->prepare("SELECT nome, nivel_acesso FROM usuarios WHERE id = ?");
$stmt->bind_param('i', $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get pending orders
$pedidos = [];
$stmt = $mysqli->prepare("SELECT * FROM pedidos WHERE status = 'pendente'");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $pedidos[] = $row;
}
$stmt->close();

// Get tables information
$mesas = [];
$stmt = $mysqli->prepare("SELECT * FROM mesas");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $mesas[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - <?= htmlspecialchars($user['nome'], ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="assets/css/estilo.css">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    /* Consolidated CSS */
    :root {
      --primary: #4361ee;
      --secondary: #3f37c9;
      --success: #4cc9f0;
      --danger: #f72585;
      --warning: #f8961e;
      --light: #f8f9fa;
      --dark: #212529;
      --text: #333;
      --bg: #fff;
      --border: #dee2e6;
    }
    
    [data-theme="dark"] {
      --text: #f8f9fa;
      --bg: #212529;
      --border: #495057;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: var(--text);
      background-color: var(--bg);
      transition: all 0.3s ease;
    }
    
    .sidebar {
      width: 250px;
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      background-color: var(--primary);
      color: white;
      padding: 1rem;
      transition: transform 0.3s ease;
      z-index: 1000;
    }
    
    .logo {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 2rem;
      font-size: 1.25rem;
      font-weight: bold;
    }
    
    .sidebar nav {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }
    
    .sidebar nav a {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.75rem 1rem;
      color: white;
      text-decoration: none;
      border-radius: 0.5rem;
      transition: background-color 0.2s;
    }
    
    .sidebar nav a:hover, 
    .sidebar nav a.active {
      background-color: rgba(255, 255, 255, 0.2);
    }
    
    .main-content {
      margin-left: 250px;
      padding: 2rem;
      min-height: 100vh;
    }
    
    h1, h2 {
      margin-bottom: 1.5rem;
      color: var(--primary);
    }
    
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 2rem;
      background-color: var(--bg);
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    
    th, td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid var(--border);
    }
    
    th {
      background-color: var(--primary);
      color: white;
      position: sticky;
      top: 0;
    }
    
    tr:nth-child(even) {
      background-color: rgba(0, 0, 0, 0.03);
    }
    
    .btn {
      padding: 0.5rem 1rem;
      border: none;
      border-radius: 0.25rem;
      cursor: pointer;
      transition: all 0.2s;
      font-weight: 500;
    }
    
    .btn-primary {
      background-color: var(--primary);
      color: white;
    }
    
    .btn-success {
      background-color: var(--success);
      color: white;
    }
    
    .btn:hover {
      opacity: 0.9;
      transform: translateY(-1px);
    }
    
    .menu-toggle {
      display: none;
      position: fixed;
      top: 1rem;
      left: 1rem;
      z-index: 1100;
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 0.25rem;
      padding: 0.5rem;
      cursor: pointer;
    }
    
    .pedido-item {
      margin-bottom: 0.5rem;
      padding: 0.5rem;
      background-color: rgba(0,0,0,0.05);
      border-radius: 0.25rem;
    }
    
    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }
      
      .sidebar.active {
        transform: translateX(0);
      }
      
      .main-content {
        margin-left: 0;
      }
      
      .menu-toggle {
        display: block;
      }
      
      table {
        display: block;
        overflow-x: auto;
      }
    }
  </style>
</head>
<body>
  <!-- Mobile Menu Toggle -->
  <button class="menu-toggle" aria-label="Toggle menu">
    <i data-lucide="menu"></i>
  </button>

  <!-- Sidebar Navigation -->
  <div class="sidebar">
    <div class="logo">
      <span class="icon">🍽️</span>
      <span class="title">Restaurante & Bar</span>
    </div>
    <nav aria-label="Main navigation">
      <a href="#" class="active"><i data-lucide="home"></i> Dashboard</a>
      <a href="#"><i data-lucide="users"></i> Funcionários</a>
      <a href="#"><i data-lucide="box"></i> Produtos</a>
      <a href="#"><i data-lucide="file-bar-chart"></i> Relatórios</a>
      <a href="logout.php"><i data-lucide="log-out"></i> Sair</a>
    </nav>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h1>Bem-vindo, <?= htmlspecialchars($user['nome'], ENT_QUOTES, 'UTF-8') ?></h1>
    
    <!-- Pending Orders Section -->
    <section aria-labelledby="pending-orders-heading">
      <h2 id="pending-orders-heading">Pedidos Pendentes</h2>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Mesa</th>
              <th>Prato</th>
              <th>Bebida</th>
              <th>Preço Unitário</th>
              <th>Quantidade</th>
              <th>Total</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($pedidos as $pedido): ?>
              <tr>
                <td><?= (int)$pedido['id'] ?></td>
                <td>
                  <?= htmlspecialchars($pedido['nome'], ENT_QUOTES, 'UTF-8') ?> 
                  (<?= (int)$pedido['numero'] ?>)
                </td>
                <td><?= htmlspecialchars($pedido['prato'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($pedido['bebida'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= number_format((float)$pedido['preco'], 2, ',', '.') ?> MZN</td>
                <td><?= (int)$pedido['quantidade'] ?></td>
                <td><?= number_format((float)$pedido['preco'] * (int)$pedido['quantidade'], 2, ',', '.') ?> MZN</td>
                <td>
                  <form method="POST" action="confirmar_entrega.php" class="delivery-form">
                    <input type="hidden" name="pedido_id" value="<?= (int)$pedido['id'] ?>">
                    <button type="submit" name="confirmar" class="btn btn-success">
                      <i data-lucide="check-circle"></i> Confirmar
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($pedidos)): ?>
              <tr>
                <td colspan="8" class="text-center">Nenhum pedido pendente</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Tables Status Section -->
    <section aria-labelledby="tables-heading">
      <h2 id="tables-heading">Status das Mesas</h2>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Mesa</th>
              <th>Lugares</th>
              <th>Cliente</th>
              <th>Ocupantes</th>
              <th>Pedidos</th>
              <th>Atendente</th>
              <th>Confirmado por</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($mesas as $mesa): 
              // Get orders for this table
              $stmt = $mysqli->prepare("SELECT * FROM pedidos WHERE mesa_numero = ?");
              $stmt->bind_param('i', $mesa['numero_mesa']);
              $stmt->execute();
              $pedidos_mesa = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
              $stmt->close();
              
              // Get attendant info if available
              $atendente = null;
              if (!empty($mesa['funcionario_atendeu'])) {
                  $stmt = $mysqli->prepare("SELECT nome FROM usuarios WHERE id = ?");
                  $stmt->bind_param('i', $mesa['funcionario_atendeu']);
                  $stmt->execute();
                  $atendente = $stmt->get_result()->fetch_assoc();
                  $stmt->close();
              }
              
              // Get balcão confirmation info if available
              $balcao = null;
              if (!empty($mesa['funcionario_balcao'])) {
                  $stmt = $mysqli->prepare("SELECT nome FROM usuarios WHERE id = ?");
                  $stmt->bind_param('i', $mesa['funcionario_balcao']);
                  $stmt->execute();
                  $balcao = $stmt->get_result()->fetch_assoc();
                  $stmt->close();
              }
            ?>
              <tr>
                <td>
                  <?= htmlspecialchars($mesa['nome'] ?? '',  ENT_QUOTES, 'UTF-8') ?> 
                  (<?= (int)$mesa['numero'] ?>)
                </td>
                <td><?= (int)$mesa['capacidade'] ?? '' ?></td>
                <td><?= htmlspecialchars($mesa['cliente_nome'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= (int)$mesa['ocupantes'] ?? '' ?></td>
                <td>
                  <?php if (!empty($pedidos_mesa)): ?>
                    <?php foreach ($pedidos_mesa as $pedido): ?>
                      <div class="pedido-item">
                        <strong>Prato:</strong> <?= htmlspecialchars($pedido['prato'], ENT_QUOTES, 'UTF-8') ?><br>
                        <strong>Bebida:</strong> <?= htmlspecialchars($pedido['bebida'], ENT_QUOTES, 'UTF-8') ?><br>
                        <strong>Total:</strong> <?= number_format((float)$pedido['preco'] * (int)$pedido['quantidade'], 2, ',', '.') ?> MZN
                      </div>
                    <?php endforeach; ?>
                  <?php else: ?>
                    Nenhum pedido
                  <?php endif; ?>
                </td>
                <td><?= $atendente ? htmlspecialchars($atendente['nome'], ENT_QUOTES, 'UTF-8') : 'N/A' ?></td>
                <td><?= $balcao ? htmlspecialchars($balcao['nome'], ENT_QUOTES, 'UTF-8') : 'N/A' ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    // Initialize Lucide icons
    document.addEventListener('DOMContentLoaded', function() {
      if (typeof lucide !== 'undefined') {
        lucide.createIcons();
      }
      
      // Mobile menu toggle
      $('.menu-toggle').on('click', function() {
        $('.sidebar').toggleClass('active');
      });
      
      // Confirm delivery with confirmation dialog
      $('.delivery-form').on('submit', function(e) {
        e.preventDefault();
        const form = this;
        
        if (confirm('Confirmar entrega deste pedido?')) {
          form.submit();
        }
      });
    });
  </script>
</body>
</html>