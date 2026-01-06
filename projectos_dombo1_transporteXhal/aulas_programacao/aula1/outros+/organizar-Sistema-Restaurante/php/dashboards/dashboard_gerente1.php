<?php
session_start();
require __DIR__ . '/../../../php/conexao.php';
require '../../../acesso.php';
require '../../../funcoes_logs.php';
require '../../../funcoes_restaurantes.php';

verificar_acesso(['gerente','funcionario-plus']);

// Dados do usuário logado
$uid = (int)$_SESSION['usuario_id'];
$user = $mysqli->query("SELECT id, nome, cargo, email, celular, bairro, foto_perfil FROM usuarios WHERE id=$uid")->fetch_assoc();

// Processamento de formulários
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ... (código existente de processamento de formulários)
}

// Dados para o dashboard com tratamento de erros
try {
    // Dados existentes
    $funcionarios = $mysqli->query("SELECT id, nome, cargo, modo_plus FROM usuarios WHERE cargo NOT IN ('gerente','patrao')");
    $logs = buscarLogs($mysqli);
    $estatisticas = obterEstatisticasRestaurante($mysqli);
    $pedidos_pendentes = obterPedidosPendentes($mysqli);
    $estoque_baixo = verificarEstoqueBaixo($mysqli);
    
    // Novas consultas para funcionalidades adicionais
    $top_produtos = $mysqli->query("
        SELECT c.nome, COUNT(p.id) as total_vendido 
        FROM pedidos p
        JOIN cardapio_dia c ON p.produto_id = c.id
        WHERE DATE(p.data_pedido) = CURDATE()
        GROUP BY p.produto_id
        ORDER BY total_vendido DESC
        LIMIT 5
    ");
    
    $horario_pico = $mysqli->query("
        SELECT HOUR(data_pedido) as hora, COUNT(*) as total_pedidos
        FROM pedidos
        WHERE DATE(data_pedido) = CURDATE()
        GROUP BY HOUR(data_pedido)
        ORDER BY total_pedidos DESC
        LIMIT 1
    ")->fetch_assoc();
    
    $clientes_frequentes = $mysqli->query("
        SELECT nome_cliente, COUNT(*) as total_pedidos
        FROM pedidos
        WHERE data_pedido >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        GROUP BY nome_cliente
        ORDER BY total_pedidos DESC
        LIMIT 5
    ");
    
    $reservas_hoje = $mysqli->query("
        SELECT COUNT(*) as total_reservas
        FROM reservas
        WHERE DATE(data_reserva) = CURDATE()
    ")->fetch_assoc();
    
    // Garante valores padrão
    $estatisticas['faturamento'] = $estatisticas['faturamento'] ?? 0;
    $estatisticas['pedidos_hoje'] = $estatisticas['pedidos_hoje'] ?? 0;
    $estatisticas['total_funcionarios'] = $estatisticas['total_funcionarios'] ?? 0;
    $horario_pico = $horario_pico ?? ['hora' => '--', 'total_pedidos' => 0];
    $reservas_hoje = $reservas_hoje ?? ['total_reservas' => 0];
    
} catch (Exception $e) {
    error_log("Erro ao carregar dados do dashboard: " . $e->getMessage());
    // Define valores padrão em caso de erro
    $funcionarios = [];
    $logs = [];
    $estatisticas = ['faturamento' => 0, 'pedidos_hoje' => 0, 'total_funcionarios' => 0];
    $pedidos_pendentes = [];
    $estoque_baixo = [];
    $top_produtos = [];
    $horario_pico = ['hora' => '--', 'total_pedidos' => 0];
    $clientes_frequentes = [];
    $reservas_hoje = ['total_reservas' => 0];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Gerente - Restaurante & Bar</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.css">
  <link rel="stylesheet" href="./../css/admin3.css">
  <link rel="stylesheet" href="./../../css/mais_vendido.css">
  <style>
    /* Novos estilos para as funcionalidades adicionadas */
    .dashboard-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      margin-bottom: 20px;
    }
    
    .card {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
      padding-bottom: 10px;
      border-bottom: 1px solid #eee;
    }
    
    .card-title {
      font-size: 1.1rem;
      font-weight: 600;
      color: #333;
    }
    
    .card-more {
      color: #666;
      font-size: 0.9rem;
    }
    
    .top-product {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
      padding-bottom: 10px;
      border-bottom: 1px dashed #eee;
    }
    
    .progress-container {
      height: 8px;
      background: #f0f0f0;
      border-radius: 4px;
      margin-top: 5px;
    }
    
    .progress-bar {
      height: 100%;
      border-radius: 4px;
      background: #4CAF50;
    }
    
    .client-badge {
      display: inline-block;
      background: #f8f9fa;
      padding: 5px 10px;
      border-radius: 20px;
      margin-right: 5px;
      margin-bottom: 5px;
      font-size: 0.8rem;
    }
    
    .chart-container {
      position: relative;
      height: 250px;
      width: 100%;
    }
    
    .quick-actions {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
      gap: 10px;
      margin-top: 20px;
    }
    
    .quick-action {
      background: #f8f9fa;
      border-radius: 8px;
      padding: 15px;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s;
    }
    
    .quick-action:hover {
      background: #e9ecef;
      transform: translateY(-3px);
    }
    
    .quick-action i {
      font-size: 1.5rem;
      margin-bottom: 10px;
      color: #4CAF50;
    }
  </style>
</head>
<body class="dashboard-gerente">

  <!-- Sidebar (mantido igual) -->
  <!-- ... -->

  <!-- Conteúdo Principal -->
  <main class="main-content">
    <header class="main-header">
      <h1>Dashboard Gerente</h1>
      <div class="header-actions">
        <div class="notifications">
          <i class="fas fa-bell"></i>
          <span class="badge"><?= count($pedidos_pendentes) + $reservas_hoje['total_reservas'] ?></span>
        </div>
        <div class="search-box">
          <input type="text" placeholder="Pesquisar...">
          <i class="fas fa-search"></i>
        </div>
      </div>
    </header>

    <!-- Seção de Ações Rápidas -->
    <section class="quick-actions-section">
      <div class="quick-actions">
        <div class="quick-action" onclick="window.location.href='./pedidos/pedidos.php?status=pendente'">
          <i class="fas fa-clipboard-list"></i>
          <span>Pedidos</span>
        </div>
        <div class="quick-action" onclick="window.location.href='./clientes/reservas.php'">
          <i class="fas fa-calendar-check"></i> 
          <span>Reservas</span>
        </div>
        <div class="quick-action" onclick="window.location.href='./cardapio/estoque-bar.php'">
          <i class="fas fa-warehouse"></i>
          <span>Estoque</span>
        </div>
        <div class="quick-action" onclick="window.location.href='./relatorios/relatorios.php'">
          <i class="fas fa-chart-pie"></i>
          <span>Relatórios</span>
        </div>
        <div class="quick-action" onclick="window.location.href='./funcionarios/funcionarios.php'">
          <i class="fas fa-users-cog"></i>
          <span>Equipe</span>
        </div>
        <div class="quick-action" onclick="window.location.href='./configuracoes/configuracoes.php'">
          <i class="fas fa-cog"></i>
          <span>Configurações</span>
        </div>
      </div>
    </section>

    <!-- Seção de Estatísticas (atualizada) -->
    <section class="stats-section">
      <!-- ... (código existente) ... -->
      
      <!-- Novo card de reservas -->
      <div class="stat-card">
        <div class="stat-icon bg-purple">
          <i class="fas fa-calendar-day"></i>
        </div>
        <div class="stat-info">
          <h3><?= $reservas_hoje['total_reservas'] ?></h3>
          <p>Reservas Hoje</p>
        </div>
      </div>
      
      <!-- Novo card de horário pico -->
      <div class="stat-card">
        <div class="stat-icon bg-orange">
          <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
          <h3><?= $horario_pico['hora'] ?>h</h3>
          <p>Horário Pico</p>
        </div>
      </div>
    </section>

    <!-- Grade de Dashboard -->
    <div class="dashboard-grid">
      <!-- Gráfico de Vendas -->
      <div class="card">
        <div class="card-header">
          <div class="card-title">Vendas por Hora</div>
          <a href="./relatorios/relatorios.php" class="card-more">Ver mais</a>
        </div>
        <div class="chart-container">
          <canvas id="salesChart"></canvas>
        </div>
      </div>
      
      <!-- Top Produtos -->
      <div class="card">
        <div class="card-header">
          <div class="card-title">Produtos Mais Vendidos</div>
          <a href="./relatorios/relatorio_mais_vendido.php" class="card-more">Ver mais</a>
        </div>
        <div class="card-body">
          <?php if ($top_produtos && $top_produtos->num_rows > 0): ?>
            <?php 
              $max_vendas = 0;
              $produtos_data = [];
              while ($produto = $top_produtos->fetch_assoc()) {
                if ($produto['total_vendido'] > $max_vendas) {
                  $max_vendas = $produto['total_vendido'];
                }
                $produtos_data[] = $produto;
              }
            ?>
            <?php foreach ($produtos_data as $produto): ?>
              <div class="top-product">
                <div><?= htmlspecialchars($produto['nome']) ?></div>
                <div><?= $produto['total_vendido'] ?> vendas</div>
              </div>
              <div class="progress-container">
                <div class="progress-bar" style="width: <?= ($produto['total_vendido'] / $max_vendas) * 100 ?>%"></div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="no-data">Nenhum dado disponível</div>
          <?php endif; ?>
        </div>
      </div>
      
      <!-- Clientes Frequentes -->
      <div class="card">
        <div class="card-header">
          <div class="card-title">Clientes Frequentes</div>
          <a href="./relatorios/relatorio_cliente1.php" class="card-more">Ver mais</a>
        </div>
        <div class="card-body">
          <?php if ($clientes_frequentes && $clientes_frequentes->num_rows > 0): ?>
            <?php while ($cliente = $clientes_frequentes->fetch_assoc()): ?>
              <div class="client-badge">
                <?= htmlspecialchars($cliente['nome_cliente']) ?> 
                <span class="badge"><?= $cliente['total_pedidos'] ?> pedidos</span>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <div class="no-data">Nenhum dado disponível</div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Seções existentes (Pedidos Pendentes, Funcionários, Logs) -->
    <!-- ... -->

    <!-- Nova Seção de Alertas -->
    <section class="alerts-section">
      <div class="section-header">
        <h2>Alertas e Notificações</h2>
      </div>
      
      <div class="alerts-grid">
        <!-- Alerta de estoque baixo -->
        <?php if (count($estoque_baixo) > 0): ?>
          <div class="alert-card alert-warning">
            <div class="alert-icon">
              <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="alert-content">
              <h4>Estoque Baixo</h4>
              <p><?= count($estoque_baixo) ?> itens precisam ser reabastecidos</p>
            </div>
            <div class="alert-action">
              <button onclick="window.location.href='./cardapio/estoque-bar.php'">Ver Itens</button>
            </div>
          </div>
        <?php endif; ?>
        
        <!-- Alerta de reservas confirmadas -->
        <?php if ($reservas_hoje['total_reservas'] > 0): ?>
          <div class="alert-card alert-info">
            <div class="alert-icon">
              <i class="fas fa-calendar-check"></i>
            </div>
            <div class="alert-content">
              <h4>Reservas Hoje</h4>
              <p>Você tem <?= $reservas_hoje['total_reservas'] ?> reservas confirmadas</p>
            </div>
            <div class="alert-action">
              <button onclick="window.location.href='/clientes/reservas.php'">Ver Reservas</button>
            </div>
          </div>
        <?php endif; ?>
        
        <!-- Alerta de pedidos pendentes -->
        <?php if (count($pedidos_pendentes) > 0): ?>
          <div class="alert-card alert-danger">
            <div class="alert-icon">
              <i class="fas fa-utensils"></i>
            </div>
            <div class="alert-content">
              <h4>Pedidos Pendentes</h4>
              <p><?= count($pedidos_pendentes) ?> pedidos aguardando preparo</p>
            </div>
            <div class="alert-action">
              <button onclick="window.location.href='./pedidos/pedidos.php'">Ver Pedidos</button>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <!-- Modal Adicionar Funcionário (mantido igual) -->
  <!-- ... -->

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>
  <script>
  $(document).ready(function() {
    // ... (código existente) ...
    
    // Gráfico de Vendas por Hora
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(salesCtx, {
      type: 'bar',
      data: {
        labels: ['10h', '11h', '12h', '13h', '14h', '15h', '16h', '17h', '18h', '19h', '20h', '21h'],
        datasets: [{
          label: 'Pedidos por Hora',
          data: [12, 19, 15, 27, 32, 25, 18, 22, 30, 28, 20, 15],
          backgroundColor: 'rgba(54, 162, 235, 0.5)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
    
    // Atualizar dados em tempo real (simulado)
    setInterval(function() {
      // Simula atualização de pedidos pendentes
      $.get('atualizar_pedidos.php', function(data) {
        if (data.pedidos_pendentes !== undefined) {
          $('.notifications .badge').text(data.pedidos_pendentes);
        }
      });
      
      // Atualiza o gráfico (simulado)
      salesChart.data.datasets[0].data = salesChart.data.datasets[0].data.map(
        value => value + Math.floor(Math.random() * 3) - 1
      );
      salesChart.update();
    }, 30000); // 30 segundos
    
    // Tooltips para os cards
    $('.stat-card').hover(function() {
      $(this).find('.stat-icon').css('transform', 'scale(1.1)');
    }, function() {
      $(this).find('.stat-icon').css('transform', 'scale(1)');
    });
  });
  </script>
</body>
</html>