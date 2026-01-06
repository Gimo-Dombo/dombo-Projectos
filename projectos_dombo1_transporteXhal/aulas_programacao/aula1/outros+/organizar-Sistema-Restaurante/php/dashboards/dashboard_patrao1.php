<?php
session_start();
require __DIR__ . '/../../../php/conexao.php';
require '../../../acesso.php';
require_once '../../../dashboard_patrao_funcao.php';

// Verificação de segurança adicional
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ./../../../login.html');
    exit();
}

$uid = (int)$_SESSION['usuario_id'];
$resUsuario = $mysqli->query("SELECT * FROM usuarios WHERE id = $uid");
$usuarioLogado = $resUsuario->fetch_assoc();

if (!$usuarioLogado) {
    session_destroy();
    header('Location: ./../../../login.html');
    exit();
}

// Adicione no início do PHP (após a verificação de sessão)
$notificacoes = [];
$resNotificacoes = $mysqli->query("SELECT * FROM notificacoes WHERE usuario_id = $uid OR usuario_id IS NULL ORDER BY data DESC LIMIT 5");
while ($n = $resNotificacoes->fetch_assoc()) {
    $notificacoes[] = $n;
}
$numNovasNotificacoes = $mysqli->query("SELECT COUNT(*) as total FROM notificacoes WHERE usuario_id = $uid AND lida = 0")->fetch_assoc()['total'];

// Estatísticas para o dashboard
$estatisticas = [
    'funcionarios' => $mysqli->query("SELECT COUNT(*) as total FROM usuarios WHERE cargo LIKE 'funcionario%'")->fetch_assoc()['total'],
    'presentes' => $mysqli->query("SELECT COUNT(*) as total FROM presencas WHERE data = CURDATE() AND status = 'presente'")->fetch_assoc()['total'],
    'faltas' => $mysqli->query("SELECT COUNT(*) as total FROM presencas WHERE data = CURDATE() AND status = 'falta'")->fetch_assoc()['total'],
    'horas_extras' => $mysqli->query("SELECT SUM(horas_extras) as total FROM pontos WHERE MONTH(data) = MONTH(CURDATE())")->fetch_assoc()['total']
];

// Eventos do calendário
$eventos = [];
$resEventos = $mysqli->query("
    SELECT * FROM eventos 
    WHERE data >= CURDATE() 
    ORDER BY data ASC 
    LIMIT 5
");
while ($e = $resEventos->fetch_assoc()) {
    $eventos[] = $e;
}



?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Patrão Dashboard</title>
  <link rel="stylesheet" href="estilo7bbb2.css">
  <link rel="stylesheet" href="./../css/patrao.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="logo">
    <span class="icon">🍽️</span>
    <span class="title">Sistema Patrão</span>
  </div>
  <nav>
    <a href="#" class="active">Dashboard</a>
    <a href="mural3.php">Funcionários</a>
    <a href="dashboard_gerente111gestaoFunc.php">Gestão de Funcionários</a>
    <a href="php2/estoque3.html">Produtos</a>
    <a href="dashboard_patrao.php">Relatório de Presença</a>
    
    <!-- Agrupamento de Configurações -->
    <div class="submenu">
      <span>Configurações</span>
      <div class="submenu-content">
        <a href="dashboard_patrao1a.php">Jornada</a>
        <a href="dashboard_patrao2.php">Horário</a>
        <a href="dashboard_patrao3.php">Salário</a>
        <a href="dashboard_patrao4Beneficios.php">Benefícios</a>
        <a href="dashboard_patrao5Ferias.php">Férias</a>
        <a href="dashboard_patrao6Folgas.php">Folgas</a>
        <a href="dashboard_patrao7Treinamento.php">Treinamento</a>
        <a href="dashboard_patrao8Avaliacao.php">Avaliação</a>
        <a href="dashboard_patrao9Promocao.php">Promoção</a>
        <a href="dashboard_patrao10Demissao.php">Demissão</a>
        <a href="dashboard_patrao11Recrutamento.php">Recrutamento</a>
        <a href="dashboard_patrao12Contratacao.php">Contratação</a>
        <a href="dashboard_patrao_resumo.php">Desligamento</a>
        <a href="dashboard_patrao14.php">Reintegração</a>
        <a href="dashboard_patrao15.php">Avaliação de Desempenho</a>
        <a href="dashboard_patrao16.php">Feedback</a>
      </div>
    </div>

    <a href="logout2.php" class="logout">Sair</a>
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
<main class="main-content">
  <header class="dashboard-header">
    <h1>Bem-vindo, Patrão <?= htmlspecialchars($usuarioLogado['nome']) ?></h1>
    <div class="current-date"><?= date('d/m/Y') ?></div>
  </header>

  <button class="menu-toggle">☰</button>

<div class="search-box">
  <input type="text" placeholder="Pesquisar funcionários, relatórios..." id="globalSearch">
  <button type="button" class="search-btn">🔍</button>
</div>

   <!-- Seção de Estatísticas -->
<section class="stats-section">
  <h2><i class="icon-stats"></i> Estatísticas Rápidas</h2>
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-value"><?= $estatisticas['funcionarios'] ?></div>
      <div class="stat-label">Funcionários</div>
      <div class="stat-icon">👥</div>
    </div>
    <div class="stat-card">
      <div class="stat-value"><?= $estatisticas['presentes'] ?></div>
      <div class="stat-label">Presentes Hoje</div>
      <div class="stat-icon">✅</div>
    </div>
    <div class="stat-card">
      <div class="stat-value"><?= $estatisticas['faltas'] ?></div>
      <div class="stat-label">Faltas Hoje</div>
      <div class="stat-icon">❌</div>
    </div>
    <div class="stat-card">
      <div class="stat-value"><?= $estatisticas['horas_extras'] ?? 0 ?></div>
      <div class="stat-label">Horas Extras (Mês)</div>
      <div class="stat-icon">⏱️</div>
    </div>
  </div>
</section>

<!-- Gráficos -->
<section class="charts-section">
  <h2><i class="icon-chart"></i> Visualização de Dados</h2>
  <div class="charts-grid">
    <div class="chart-card">
      <h3>Presenças Mensais</h3>
      <canvas id="presencasChart"></canvas>
    </div>
    <div class="chart-card">
      <h3>Horas Trabalhadas</h3>
      <canvas id="horasChart"></canvas>
    </div>
  </div>
</section>

<!-- Calendário e Notificações -->
<div class="bottom-grid">
  <section class="calendar-section">
    <h2><i class="icon-calendar"></i> Próximos Eventos</h2>
    <div class="events-list">
      <?php foreach ($eventos as $evento): ?>
        <div class="event-item">
          <div class="event-date"><?= date('d/m', strtotime($evento['data'])) ?></div>
          <div class="event-info">
            <h4><?= htmlspecialchars($evento['titulo']) ?></h4>
            <p><?= htmlspecialchars($evento['descricao']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($eventos)): ?>
        <p class="no-events">Nenhum evento agendado</p>
      <?php endif; ?>
    </div>
    <a href="calendario.php" class="btn-link">Ver calendário completo</a>
  </section>

  <section class="notifications-section">
    <div class="section-header">
      <h2><i class="icon-notification"></i> Notificações</h2>
      <span class="badge"><?= $numNovasNotificacoes ?> novas</span>
    </div>
    <div class="notifications-list">
      <?php foreach ($notificacoes as $notificacao): ?>
        <div class="notification-item <?= $notificacao['lida'] ? '' : 'unread' ?>">
          <div class="notification-icon"><?= $notificacao['lida'] ? '🔔' : '🔴' ?></div>
          <div class="notification-content">
            <p><?= htmlspecialchars($notificacao['mensagem']) ?></p>
            <small><?= date('d/m/Y H:i', strtotime($notificacao['data'])) ?></small>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($notificacoes)): ?>
        <p class="no-notifications">Nenhuma notificação</p>
      <?php endif; ?>
    </div>
    <a href="notificacoes.php" class="btn-link">Ver todas</a>
  </section>
</div>

  <div class="dashboard-grid">
    <!-- Seção de Configurações -->
    <section class="config-section">
      <h2><i class="icon-config"></i> Configurações</h2>
      
      <!-- Formulário de Configurações de Jornada -->
      <form method="post" class="card-form">
        <div class="card-header">
          <h3>Configurações de Jornada</h3>
        </div>
        <div class="card-body">
          <div class="form-group">
            <label>Valor 30min Extra (MZN):</label>
            <input type="number" name="valor_hora_extra" step="0.01" value="<?= htmlspecialchars($config['valor_hora_extra'] ?? '') ?>">
          </div>

          <div class="time-config-group">
            <h4>Horário Segunda–Sexta</h4>
            <div class="form-row">
              <div class="form-group">
                <label>Entrada:</label>
                <input type="time" name="entrada" value="<?= htmlspecialchars($config['entrada'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label>Saída:</label>
                <input type="time" name="saida" value="<?= htmlspecialchars($config['saida'] ?? '') ?>">
              </div>
            </div>
          </div>

          <div class="time-config-group">
            <h4>Meio Período Manhã</h4>
            <div class="form-row">
              <div class="form-group">
                <label>Início:</label>
                <input type="time" name="manha_inicio" value="<?= htmlspecialchars($config['manha_inicio'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label>Fim:</label>
                <input type="time" name="manha_fim" value="<?= htmlspecialchars($config['manha_fim'] ?? '') ?>">
              </div>
            </div>
          </div>

          <div class="time-config-group">
            <h4>Meio Período Tarde</h4>
            <div class="form-row">
              <div class="form-group">
                <label>Início:</label>
                <input type="time" name="tarde_inicio" value="<?= htmlspecialchars($config['tarde_inicio'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label>Fim:</label>
                <input type="time" name="tarde_fim" value="<?= htmlspecialchars($config['tarde_fim'] ?? '') ?>">
              </div>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn-primary">Salvar Configurações</button>
        </div>
      </form>
    </section>

    <!-- Seção de Atribuição de Horários -->
    <section class="schedule-section">
      <h2><i class="icon-schedule"></i> Atribuição de Horários</h2>
      
      <form method="post" class="card-form">
        <div class="card-header">
          <h3>Atribuir Horário</h3>
        </div>
        <div class="card-body">
          <div class="form-group">
            <label for="funcionario_id">Funcionário/Gerente:</label>
            <select name="funcionario_id" id="funcionario_id" required>
              <option value="">Selecione um funcionário</option>
              <?php
              $resFuncionarios = $mysqli->query("SELECT id, nome FROM usuarios WHERE cargo IN ('funcionario-plus', 'funcionario-balcao', 'funcionario-interacao', 'gerente')");
              while ($f = $resFuncionarios->fetch_assoc()) {
                  echo "<option value='" . htmlspecialchars($f['id']) . "'>" . htmlspecialchars($f['nome']) . "</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="horario">Horário:</label>
              <select name="horario" id="horario" required>
                <option value="manha">Manhã</option>
                <option value="tarde">Tarde</option>
                <option value="noite">Noite</option>
                <option value="meio-perio-manha">Meio Período de Manhã</option>
                <option value="meio-perio-tarde">Meio Período de Tarde</option>
                <option value="meio-perio-noite">Meio Período de Noite</option>
              </select>
            </div>

            <div class="form-group">
              <label for="dias">Dias:</label>
              <select name="dias" id="dias" required>
                <option value="segunda">Segunda</option>
                <option value="terca">Terça</option>
                <option value="quarta">Quarta</option>
                <option value="quinta">Quinta</option>
                <option value="sexta">Sexta</option>
                <option value="sabado">Sábado</option>
                <option value="domingo">Domingo</option>
              </select>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="data">Data:</label>
              <input type="date" name="data" id="data" required>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="hora_entrada">Hora Entrada:</label>
              <input type="time" name="hora_entrada" id="hora_entrada" required>
            </div>
            <div class="form-group">
              <label for="hora_saida">Hora Saída:</label>
              <input type="time" name="hora_saida" id="hora_saida" required>
            </div>
          </div>

          <div class="form-group">
            <label for="observacoes">Observações:</label>
            <textarea name="observacoes" id="observacoes" rows="4"></textarea>
          </div>

          <div class="form-group">
            <label for="status">Status:</label>
            <select name="status" id="status" required>
              <option value="ativo">Ativo</option>
              <option value="inativo">Inativo</option>
            </select>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn-primary">Salvar Horário</button>
          <a href="mural5.php" class="btn-secondary">Acessar Mural</a>
        </div>
      </form>
    </section>
  </div>

  <!-- Lista de Presenças -->
  <section class="attendance-section">
    <div class="section-header">
      <h2><i class="icon-attendance"></i> Registrar Presença</h2>
      <span class="badge">Hoje: <?= date('d/m/Y') ?></span>
    </div>
    
    <div class="table-responsive">
      <table class="attendance-table">
        <thead>
          <tr>
            <th>Nome</th>
            <th>Cargo</th>
            <th>Status</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $hoje = date('Y-m-d');
          $resPresencas = $mysqli->query("
            SELECT u.id, u.nome, u.cargo, p.status
            FROM usuarios u
            LEFT JOIN presencas p ON p.usuario_id = u.id AND p.data = '$hoje'
            WHERE u.cargo IN ('gerente', 'funcionario-plus', 'funcionario-balcao', 'funcionario-interacao')
            ORDER BY FIELD(u.cargo, 'gerente', 'funcionario-plus', 'funcionario-balcao', 'funcionario-interacao'), u.nome
          ");

          while ($u = $resPresencas->fetch_assoc()):
            $statusClass = '';
            if (isset($u['status'])) {
              $statusClass = $u['status'] === 'presente' ? 'status-present' : 'status-absent';
            }
          ?>
            <tr>
              <td><?= htmlspecialchars($u['nome']) ?></td>
              <td><?= htmlspecialchars(ucfirst(str_replace('-', ' ', $u['cargo']))) ?></td>
              <td class="<?= $statusClass ?>">
                <?= isset($u['status']) ? ucfirst($u['status']) : '<em>não marcado</em>' ?>
              </td>
              <td class="actions">
                <form action="mark_presenca.php" method="post" class="inline-form">
                  <input type="hidden" name="uid" value="<?= (int)$u['id'] ?>">
                  <input type="hidden" name="status" value="presente">
                  <button type="submit" class="btn-success">Presença</button>
                </form>
                <form action="mark_presenca.php" method="post" class="inline-form">
                  <input type="hidden" name="uid" value="<?= (int)$u['id'] ?>">
                  <input type="hidden" name="status" value="falta">
                  <button type="submit" class="btn-danger">Falta</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </section>

  <?php if (isset($funcionario)): ?>
    <section class="employee-info">
      <h2><i class="icon-employee"></i> Informações do Funcionário</h2>
      <div class="employee-card">
        <?php
        $foto_segura = isset($foto) && !empty($foto) ? htmlspecialchars($foto) : 'default.jpg';
        $ht_mes = isset($horas_trabalhadas_mes) && is_numeric($horas_trabalhadas_mes) ? $horas_trabalhadas_mes : 0;
        $ht_6meses = isset($horas_trabalhadas_6meses) && is_numeric($horas_trabalhadas_6meses) ? $horas_trabalhadas_6meses : 0;
        $ht_ano = isset($horas_trabalhadas_ano) && is_numeric($horas_trabalhadas_ano) ? $horas_trabalhadas_ano : 0;
        $divisor = 8;
        ?>
        
        <div class="employee-photo">
          <img src="fotos/<?= $foto_segura ?>" alt="Foto de <?= htmlspecialchars($funcionario['nome']) ?>">
        </div>
        
        <div class="employee-details">
          <div class="detail-row">
            <span class="detail-label">Nome:</span>
            <span class="detail-value"><?= htmlspecialchars($funcionario['nome']) ?></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Cargo:</span>
            <span class="detail-value"><?= htmlspecialchars($funcionario['cargo']) ?></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Entrada:</span>
            <span class="detail-value"><?= htmlspecialchars($config['entrada'] ?? '--:--') ?></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Saída:</span>
            <span class="detail-value"><?= htmlspecialchars($config['saida'] ?? '--:--') ?></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Horas Extras:</span>
            <span class="detail-value"><?= max(0, $ht_mes - 160) ?> horas</span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Dias Trabalhados (Mês):</span>
            <span class="detail-value"><?= $divisor ? round($ht_mes / $divisor, 2) : 0 ?></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Dias Trabalhados (6 Meses):</span>
            <span class="detail-value"><?= $divisor ? round($ht_6meses / $divisor, 2) : 0 ?></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Dias Trabalhados (Ano):</span>
            <span class="detail-value"><?= $divisor ? round($ht_ano / $divisor, 2) : 0 ?></span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Período Probatório:</span>
            <span class="detail-value"><?= !empty($periodo_probatorio) ? 'Sim' : 'Não' ?></span>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section class="manager-section">
    <h2>Funcionários - Gerente</h2>
    <div id="painel-funcionarios" class="manager-panel"></div>
  </section>

 <section class="tasks-section">
  <h2><i class="icon-tasks"></i> Minhas Tarefas</h2>
  <div class="tasks-list">
    <div class="task-item">
      <input type="checkbox" id="task1">
      <label for="task1">Revisar relatório mensal</label>
      <span class="task-priority high">Alta</span>
      <span class="task-date">Hoje</span>
    </div>
    <div class="task-item">
      <input type="checkbox" id="task2">
      <label for="task2">Agendar reunião com equipe</label>
      <span class="task-priority medium">Média</span>
      <span class="task-date">Amanhã</span>
    </div>
  </div>
  <form class="add-task-form">
    <input type="text" placeholder="Adicionar nova tarefa..." required>
    <select>
      <option value="low">Baixa Prioridade</option>
      <option value="medium">Média Prioridade</option>
      <option value="high">Alta Prioridade</option>
    </select>
    <button type="submit">+</button>
  </form>
</section>

  <script src="js/dashboard.js"></script>
</main>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Gráfico de presenças
const ctxPresencas = document.getElementById('presencasChart').getContext('2d');
new Chart(ctxPresencas, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
        datasets: [{
            label: 'Presenças',
            data: [12, 19, 15, 17, 16, 18],
            backgroundColor: 'rgba(46, 204, 113, 0.7)',
            borderColor: 'rgba(46, 204, 113, 1)',
            borderWidth: 1
        },
        {
            label: 'Faltas',
            data: [2, 1, 0, 3, 1, 2],
            backgroundColor: 'rgba(231, 76, 60, 0.7)',
            borderColor: 'rgba(231, 76, 60, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Gráfico de horas trabalhadas
const ctxHoras = document.getElementById('horasChart').getContext('2d');
new Chart(ctxHoras, {
    type: 'line',
    data: {
        labels: ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'],
        datasets: [{
            label: 'Horas Normais',
            data: [8, 8, 8, 8, 8, 4],
            backgroundColor: 'rgba(52, 152, 219, 0.2)',
            borderColor: 'rgba(52, 152, 219, 1)',
            borderWidth: 2,
            tension: 0.1
        },
        {
            label: 'Horas Extras',
            data: [1, 0, 2, 1, 0, 0],
            backgroundColor: 'rgba(243, 156, 18, 0.2)',
            borderColor: 'rgba(243, 156, 18, 1)',
            borderWidth: 2,
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Toggle do menu em mobile
document.querySelector('.menu-toggle').addEventListener('click', function() {
    document.querySelector('.sidebar').classList.toggle('active');
});

// Toggle do tema
document.getElementById('themeToggle').addEventListener('change', function() {
    document.body.classList.toggle('dark-mode', this.checked);
    // Salvar preferência (opcional)
    localStorage.setItem('darkMode', this.checked);
});

// Carregar preferência de tema
if (localStorage.getItem('darkMode') === 'true') {
    document.body.classList.add('dark-mode');
    document.getElementById('themeToggle').checked = true;
}
</script>
</body>
</html>