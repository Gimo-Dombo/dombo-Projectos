<?php
// config.php - Centralized configuration and session management
require __DIR__ . '/../../../php/conexao.php';
require '../../../acesso.php';
require_once './patrao/funcoes.php';
require_once '../../../dashboard_patrao_funcao.php';


// Security check
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ./../../../login.html');
    exit();
}

$uid = (int)$_SESSION['usuario_id'];

// Database helper functions
function fetchUserData($mysqli, $userId) {
    $res = $mysqli->query("SELECT * FROM usuarios WHERE id = $userId");
    $user = $res->fetch_assoc();
    
    if (!$user) {
        session_destroy();
        header('Location: ./../../../login.html');
        exit();
    }
    
    return $user;
}

function fetchNotifications($mysqli, $userId) {
    $notifications = [];
    $res = $mysqli->query("SELECT * FROM notificacoes WHERE usuario_id = $userId OR usuario_id IS NULL ORDER BY data DESC LIMIT 5");
    
    while ($n = $res->fetch_assoc()) {
        $notifications[] = $n;
    }
    
    return $notifications;
}

function fetchUnreadNotificationsCount($mysqli, $userId) {
    return $mysqli->query("SELECT COUNT(*) as total FROM notificacoes WHERE usuario_id = $userId AND lida = 0")->fetch_assoc()['total'];
}

function fetchStatistics($mysqli) {
    return [
        'funcionarios' => $mysqli->query("SELECT COUNT(*) as total FROM usuarios WHERE cargo LIKE 'funcionario%'")->fetch_assoc()['total'],
        'presentes' => $mysqli->query("SELECT COUNT(*) as total FROM presencas WHERE data = CURDATE() AND status = 'presente'")->fetch_assoc()['total'],
        'faltas' => $mysqli->query("SELECT COUNT(*) as total FROM presencas WHERE data = CURDATE() AND status = 'falta'")->fetch_assoc()['total'],
        'horas_extras' => $mysqli->query("SELECT SUM(horas_extras) as total FROM pontos WHERE MONTH(data) = MONTH(CURDATE())")->fetch_assoc()['total'],
        'mesas_ocupadas' => $mysqli->query("SELECT COUNT(*) as total FROM mesas WHERE status = 'ocupada'")->fetch_assoc()['total'],
        'pedidos_hoje' => $mysqli->query("SELECT COUNT(*) as total FROM pedidos WHERE DATE(data_pedido) = CURDATE()")->fetch_assoc()['total'],
        'faturamento' => $mysqli->query("SELECT SUM(valor_total) as total FROM pagamentos WHERE DATE(data_pagamento) = CURDATE()")->fetch_assoc()['total']
    ];
}

function fetchEvents($mysqli) {
    $events = [];
    $res = $mysqli->query("SELECT * FROM eventos WHERE data >= CURDATE() ORDER BY data ASC LIMIT 5");
    
    while ($e = $res->fetch_assoc()) {
        $events[] = $e;
    }
    
    return $events;
}

function fetchTickets($mysqli) {
    $tickets = [];
    $res = $mysqli->query("SELECT * FROM tickets WHERE status = 'aberto' ORDER BY prioridade DESC, data_abertura ASC LIMIT 5");
    
    while ($t = $res->fetch_assoc()) {
        $tickets[] = $t;
    }
    
    return $tickets;
}

function fetchMessages($mysqli, $userId) {
    $messages = [];
    $res = $mysqli->query("
        SELECT m.*, u.nome as remetente 
        FROM mensagens m
        JOIN usuarios u ON m.remetente_id = u.id
        WHERE m.destinatario_id = $userId
        ORDER BY m.data_envio DESC
        LIMIT 5
    ");
    
    while ($m = $res->fetch_assoc()) {
        $messages[] = $m;
    }
    
    return $messages;
}

function fetchTables($mysqli) {
    $tables = [];
    $res = $mysqli->query("SELECT * FROM mesas ORDER BY numero");
    
    while ($t = $res->fetch_assoc()) {
        $tables[] = $t;
    }
    
    return $tables;
}

// Fetch all data
$usuarioLogado = fetchUserData($mysqli, $uid);
$notificacoes = fetchNotifications($mysqli, $uid);
$numNovasNotificacoes = fetchUnreadNotificationsCount($mysqli, $uid);
$estatisticas = fetchStatistics($mysqli);
$eventos = fetchEvents($mysqli);
$tickets = fetchTickets($mysqli);
$mensagens = fetchMessages($mysqli, $uid);
$mesas = fetchTables($mysqli);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrão Dashboard</title>

    <link rel="stylesheet" href="./../css/patrao2.css">
</head>
<body>
    <!-- Sidebar -->
    <?php include './patrao/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <?php include './patrao/header.php'; ?>

        <div class="alert alert-info">
            Sistema atualizado em <?= date('d/m/Y') ?>. <a href="#">Ver changelog</a>
        </div>

        <!-- Stats Section -->
        <section class="stats-section">
            <h2><i class="icon-stats"></i> Visão Geral</h2>
            <div class="stats-grid">
                <?php foreach ($estatisticas as $key => $value): ?>
                    <div class="stat-card stat-<?= $key ?>">
                        <div class="stat-value">
                            <?php
                            if ($key === 'faturamento') {
                                echo 'MZN ' . (is_null($value) ? '0,00' : number_format($value, 2, ',', '.'));
                            } else {
                                echo $value;
                            }
                            ?>
                        </div>
                        <div class="stat-label"><?= ucfirst(str_replace('_', ' ', $key)) ?></div>
                        <div class="stat-icon">
                            <?= match($key) {
                                'funcionarios' => '👥',
                                'mesas_ocupadas' => '🍽️',
                                'pedidos_hoje' => '📝',
                                'faturamento' => '💰',
                                default => '📊'
                            } ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Reports Section -->
        <section class="reports-section">
            <h2><i class="icon-chart"></i> Relatórios</h2>
            <div class="tabs">
                <button class="tab-btn active" data-tab="financeiro">Financeiro</button>
                <button class="tab-btn" data-tab="atendimento">Atendimento</button>
                <button class="tab-btn" data-tab="rh">RH</button>
            </div>
            
            <div class="tab-content active" id="financeiro">
                <div class="charts-grid">
                    <div class="chart-card">
                        <h3>Faturamento Mensal</h3>
                        <canvas id="faturamentoChart"></canvas>
                    </div>
                    <div class="chart-card">
                        <h3>Tipos de Pagamento</h3>
                        <canvas id="pagamentosChart"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="tab-content" id="atendimento">
                <!-- Content will be loaded dynamically -->
            </div>
            
            <div class="tab-content" id="rh">
                <!-- Content will be loaded dynamically -->
            </div>
        </section>

        <!-- Dashboard Grid -->
        <div class="dashboard-grid">
            <!-- Calendar -->
            <section class="card">
                <div class="card-header">
                    <h3><i class="icon-calendar"></i> Agenda</h3>
                    <button class="btn-sm" id="addEvent">+ Evento</button>
                </div>
                <div class="card-body">
                    <div id="mini-calendar"></div>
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
                    </div>
                </div>
            </section>

            <!-- Tickets -->
            <section class="card">
                <div class="card-header">
                    <h3><i class="icon-ticket"></i> Tickets Recentes</h3>
                    <span class="badge"><?= count($tickets) ?> abertos</span>
                </div>
                <div class="card-body">
                    <div class="tickets-list">
                        <?php foreach ($tickets as $ticket): ?>
                            <div class="ticket-item priority-<?= $ticket['prioridade'] ?>">
                                <div class="ticket-header">
                                    <span class="ticket-id">#<?= $ticket['id'] ?></span>
                                    <span class="ticket-date"><?= date('d/m H:i', strtotime($ticket['data_abertura'])) ?></span>
                                </div>
                                <h4><?= htmlspecialchars($ticket['titulo']) ?></h4>
                                <p><?= htmlspecialchars($ticket['descricao'] !== null ? substr($ticket['descricao'], 0, 50) : '') ?>...</p>
                                <div class="ticket-footer">
                                    <span class="ticket-status"><?= ucfirst($ticket['status']) ?></span>
                                    <a href="ticket.php?id=<?= $ticket['id'] ?>" class="btn-link">Ver detalhes</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <!-- Messages -->
            <section class="card">
                <div class="card-header">
                    <h3><i class="icon-chat"></i> Mensagens</h3>
                    <button class="btn-sm" id="newMessage">Nova Mensagem</button>
                </div>
                <div class="card-body">
                    <div class="messages-list">
                        <?php foreach ($mensagens as $msg): ?>
                            <div class="message-item">
                                <div class="message-header">
                                    <span class="message-sender"><?= htmlspecialchars($msg['remetente']) ?></span>
                                    <span class="message-time"><?= date('H:i', strtotime($msg['data_envio'])) ?></span>
                                </div>
                                <p class="message-content"><?= htmlspecialchars($msg['conteudo'] !== null ? substr($msg['conteudo'], 0, 60) : '') ?>...</p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <!-- Tables -->
            <section class="card">
                <div class="card-header">
                    <h3><i class="icon-table"></i> Mesas</h3>
                    <span class="badge"><?= $estatisticas['mesas_ocupadas'] ?> ocupadas</span>
                </div>
                <div class="card-body">
                    <div class="tables-grid">
                        <?php foreach ($mesas as $mesa): ?>
                            <div class="table-item status-<?= $mesa['status'] ?>">
                                <div class="table-number">Mesa <?= $mesa['numero'] ?></div>
                                <div class="table-info">
                                    <span class="table-status"><?= ucfirst($mesa['status']) ?></span>
                                    <?php if ($mesa['status'] == 'ocupada'): ?>
                                        <span class="table-time"><?= date('H:i', strtotime($mesa['hora_ocupacao'])) ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($mesa['status'] == 'ocupada'): ?>
                                    <button class="btn-sm btn-free-table" data-table="<?= $mesa['id'] ?>">Liberar</button>
                                <?php else: ?>
                                    <button class="btn-sm btn-occupy-table" data-table="<?= $mesa['id'] ?>">Ocupar</button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        </div>

        <!-- Additional Sections -->
        <div class="bottom-grid">
            <!-- Notifications Section -->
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
                </div>
                <a href="notificacoes.php" class="btn-link">Ver todas</a>
            </section>

            <!-- Tasks Section -->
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
        </div>

        <!-- Footer -->
        <?php include './patrao/footer.php'; ?>
    </main>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/dashboard.js"></script>
    <script>
        // Initialize charts
        document.addEventListener('DOMContentLoaded', function() {
            // Faturamento Chart
            const ctxFaturamento = document.getElementById('faturamentoChart').getContext('2d');
            new Chart(ctxFaturamento, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
                    datasets: [{
                        label: 'Faturamento (MZN)',
                        data: [12000, 19000, 15000, 17000, 16000, 18000],
                        backgroundColor: 'rgba(54, 162, 235, 0.7)',
                        borderColor: 'rgba(54, 162, 235, 1)',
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

            // Pagamentos Chart
            const ctxPagamentos = document.getElementById('pagamentosChart').getContext('2d');
            new Chart(ctxPagamentos, {
                type: 'pie',
                data: {
                    labels: ['Dinheiro', 'Cartão', 'Transferência', 'Outros'],
                    datasets: [{
                        data: [30, 50, 15, 5],
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.7)',
                            'rgba(54, 162, 235, 0.7)',
                            'rgba(255, 206, 86, 0.7)',
                            'rgba(75, 192, 192, 0.7)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true
                }
            });

            // Theme toggle
            document.getElementById('themeToggle').addEventListener('change', function() {
                document.body.classList.toggle('dark-mode', this.checked);
                localStorage.setItem('darkMode', this.checked);
            });

            // Load theme preference
            if (localStorage.getItem('darkMode') === 'true') {
                document.body.classList.add('dark-mode');
                document.getElementById('themeToggle').checked = true;
            }

            // Tab functionality
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    
                    // Update active tab button
                    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Update active tab content
                    document.querySelectorAll('.tab-content').forEach(content => {
                        content.classList.remove('active');
                        if (content.id === tabId) {
                            content.classList.add('active');
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>