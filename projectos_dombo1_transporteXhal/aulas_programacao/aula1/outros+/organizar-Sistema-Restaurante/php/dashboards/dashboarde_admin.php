<?php
session_start();
require __DIR__ . '/../../../php/conexao.php';


// Verifica se o usuário está logado
   if (!isset($_SESSION['usuario_id'])) {
    header("Location: ./../../../login.html");
    exit;
}

// Obtém dados do usuário
$uid = (int)$_SESSION['usuario_id'];
$sql = "SELECT * FROM usuarios WHERE id = $uid";
$res = $mysqli->query($sql);

if ($res->num_rows === 0) {
    die("Usuário não encontrado");
}

$user = $res->fetch_assoc();

// Função para upload de imagem
function upload_imagem($file, $prefixo = '') {
    $diretorio = __DIR__ . '/../../../uploads/';
    if (!is_dir($diretorio)) {
        mkdir($diretorio, 0755, true);
    }

    $extensao = pathinfo($file['name'], PATHINFO_EXTENSION);
    $nome_arquivo = $prefixo . '_' . time() . '.' . $extensao;
    $caminho_completo = $diretorio . $nome_arquivo;

    // Verifica se é uma imagem válida
    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        return false;
    }

    // Limita o tamanho do arquivo (5MB)
    if ($file['size'] > 5000000) {
        return false;
    }

    // Tipos de arquivo permitidos
    $tipos_permitidos = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array(strtolower($extensao), $tipos_permitidos)) {
        return false;
    }

    if (move_uploaded_file($file['tmp_name'], $caminho_completo)) {
        return $nome_arquivo;
    }

    return false;
}

// Atualização de perfil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validação de dados
    $nome = $mysqli->real_escape_string(trim($_POST['nome']));
    $idade = (int)$_POST['idade'];
    $residencia = $mysqli->real_escape_string(trim($_POST['residencia']));
    $celular = $mysqli->real_escape_string(trim($_POST['celular']));
    
    // Upload de foto de perfil
    $foto_perfil = $user['foto_perfil'];
    if (!empty($_FILES['foto_perfil']['name'])) {
        $nova_foto = upload_imagem($_FILES['foto_perfil'], 'perfil_'.$uid);
        if ($nova_foto !== false) {
            // Remove a foto antiga se existir
            if (!empty($foto_perfil) && file_exists(__DIR__ . '/../../../uploads/' . $foto_perfil)) {
                unlink(__DIR__ . '/../../../uploads/' . $foto_perfil);
            }
            $foto_perfil = $nova_foto;
        } else {
            $_SESSION['mensagem'] = ['tipo' => 'erro', 'texto' => 'Erro no upload da imagem. Verifique o formato e tamanho (máx. 5MB).'];
        }
    }

    // Atualiza senha se fornecida
    $senha_atualizada = '';
    if (!empty($_POST['senha_atual']) && !empty($_POST['nova_senha'])) {
        if (password_verify($_POST['senha_atual'], $user['senha'])) {
            $nova_senha_hash = password_hash($_POST['nova_senha'], PASSWORD_DEFAULT);
            $senha_atualizada = ", senha = '$nova_senha_hash'";
            $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Senha atualizada com sucesso!'];
        } else {
            $_SESSION['mensagem'] = ['tipo' => 'erro', 'texto' => 'Senha atual incorreta.'];
        }
    }

    // Atualiza o perfil no banco de dados
    $sql = "UPDATE usuarios SET 
                nome = '$nome',
                idade = $idade,
                residencia = '$residencia',
                celular = '$celular',
                foto_perfil = '$foto_perfil'
                $senha_atualizada
            WHERE id = $uid";

    if ($mysqli->query($sql)) {
        $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Perfil atualizado com sucesso!'];
        
        // Atualiza os dados na sessão
        $_SESSION['usuario_nome'] = $nome;
        $_SESSION['usuario_foto'] = $foto_perfil;
        
        // Registra a alteração no log
        $acao = "Atualizou o perfil";
        $mysqli->query("INSERT INTO logs (usuario_id, acao) VALUES ($uid, '$acao')");
        
        // Recarrega os dados do usuário
        $res = $mysqli->query("SELECT * FROM usuarios WHERE id = $uid");
        $user = $res->fetch_assoc();
    } else {
        $_SESSION['mensagem'] = ['tipo' => 'erro', 'texto' => 'Erro ao atualizar perfil: ' . $mysqli->error];
    }
    
    header("Location: dashboarde_admin.php");
    exit;
}

// Obtém estatísticas do sistema
$estatisticas = [
    'pedidos_hoje' => $mysqli->query("SELECT COUNT(*) FROM pedidos WHERE DATE(data_pedido) = CURDATE()")->fetch_row()[0],
    'faturamento_mes' => $mysqli->query("SELECT COALESCE(SUM(valor_total), 0) FROM pedidos WHERE MONTH(data_pedido) = MONTH(CURDATE())")->fetch_row()[0],
    'usuarios_ativos' => $mysqli->query("SELECT COUNT(*) FROM usuarios WHERE ultimo_login >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetch_row()[0],
    'alertas' => $mysqli->query("SELECT COUNT(*) FROM alertas WHERE resolvido = 0")->fetch_row()[0],
    'novos_clientes' => $mysqli->query("SELECT COUNT(*) FROM clientes WHERE DATE(data_cadastro) = CURDATE()")->fetch_row()[0]
];

// Obtém os últimos pedidos
$ultimos_pedidos = $mysqli->query("
    SELECT p.id, c.nome as cliente, p.valor_total, p.status, p.data_pedido 
    FROM pedidos p
    JOIN clientes c ON p.cliente_id = c.id
    ORDER BY p.data_pedido DESC
    LIMIT 5
");

// Obtém métricas para o gráfico
$metricas_mensais = [];
$result = $mysqli->query("
    SELECT 
        MONTH(data_pedido) as mes,
        SUM(valor_total) as faturamento,
        COUNT(*) as pedidos
    FROM pedidos
    WHERE YEAR(data_pedido) = YEAR(CURDATE())
    GROUP BY MONTH(data_pedido)
    ORDER BY mes
");

while ($row = $result->fetch_assoc()) {
    $metricas_mensais[] = $row;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo | <?= htmlspecialchars($user['nome']) ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .password-toggle {
            position: relative;
        }
        .password-toggle i {
            position: absolute;
            right: 10px;
            top: 35px;
            cursor: pointer;
        }
        .strength-meter {
            height: 5px;
            margin-top: 5px;
            background: #eee;
            border-radius: 3px;
            overflow: hidden;
        }
        .strength-meter span {
            display: block;
            height: 100%;
            width: 0;
            background: transparent;
            transition: width 0.3s, background 0.3s;
        }
    </style>
</head>
<body class="admin-dashboard">
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="profile-card">
                <div class="profile-image">
                    <img src="<?= htmlspecialchars($user['foto_perfil'] ? 'uploads/'.$user['foto_perfil'] : 'img/default-profile.jpg') ?>" alt="Foto de Perfil">
                    <form id="form-foto" method="post" enctype="multipart/form-data">
                        <input type="file" name="foto_perfil" id="foto-perfil" accept="image/*">
                        <label for="foto-perfil" class="edit-icon"><i class="fas fa-camera"></i></label>
                    </form>
                </div>
                <h3><?= htmlspecialchars($user['nome']) ?></h3>
                <p class="role-badge"><?= htmlspecialchars(ucfirst($user['cargo'])) ?></p>
                <p class="last-login">Último login: 
                    <?php 
                        if (!empty($user['ultimo_login'])) {
                            echo date('d/m/Y H:i', strtotime($user['ultimo_login']));
                        } else {
                            echo 'Nunca';
                        }
                    ?>
                </p>
            </div>

            <nav class="admin-menu">
                <ul>
                    <li class="active"><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="cardapio/gerenciar.php"><i class="fas fa-utensils"></i> Cardápio</a></li>
                    <li><a href="pedidos/lista.php"><i class="fas fa-receipt"></i> Pedidos <span class="badge"><?= $estatisticas['pedidos_hoje'] ?></span></a></li>
                    <li><a href="clientes/"><i class="fas fa-users"></i> Clientes <span class="badge"><?= $estatisticas['novos_clientes'] ?></span></a></li>
                    <li><a href="funcionarios/"><i class="fas fa-users-cog"></i> Funcionários</a></li>
                    <li><a href="relatorios/"><i class="fas fa-chart-bar"></i> Relatórios</a></li>
                    <li><a href="comunicacao/"><i class="fas fa-comments"></i> Comunicação</a></li>
                    <li><a href="configuracoes/"><i class="fas fa-cog"></i> Configurações</a></li>
                </ul>
            </nav>

            <div class="system-status">
                <h4>Status do Sistema</h4>
                <div class="status-item <?= $estatisticas['alertas'] > 0 ? 'warning' : 'success' ?>">
                    <i class="fas fa-<?= $estatisticas['alertas'] > 0 ? 'exclamation-triangle' : 'check-circle' ?>"></i>
                    <span><?= $estatisticas['alertas'] > 0 ? $estatisticas['alertas'].' alertas' : 'Tudo ok' ?></span>
                </div>
                <div class="status-item info">
                    <i class="fas fa-server"></i>
                    <span>Versão 2.1.0</span>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <div class="header-left">
                    <h1>Painel Administrativo</h1>
                    <p class="welcome-message">Bem-vindo, <?= htmlspecialchars($user['nome']) ?></p>
                    <p class="current-date"><?= date('d/m/Y - H:i') ?></p>
                </div>
                <div class="header-right">
                    <div class="notifications">
                        <i class="fas fa-bell"></i>
                        <span class="badge">3</span>
                        <div class="notifications-dropdown">
                            <div class="notification-item">
                                <i class="fas fa-exclamation-circle"></i>
                                <p>Novo pedido recebido #1245</p>
                            </div>
                            <div class="notification-item">
                                <i class="fas fa-users"></i>
                                <p>5 novos clientes hoje</p>
                            </div>
                            <div class="notification-item">
                                <i class="fas fa-tools"></i>
                                <p>Atualização do sistema disponível</p>
                            </div>
                            <a href="#" class="see-all">Ver todas</a>
                        </div>
                    </div>
                    <a href="php/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Sair</a>
                </div>
            </header>

            <?php if (isset($_SESSION['mensagem'])): ?>
                <div class="alert alert-<?= $_SESSION['mensagem']['tipo'] ?>">
                    <?= $_SESSION['mensagem']['texto'] ?>
                </div>
                <?php unset($_SESSION['mensagem']); ?>
            <?php endif; ?>

            <div class="dashboard-grid">
                <!-- Cards de Estatísticas -->
                <div class="stat-card revenue">
                    <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                    <div class="stat-info">
                        <h3>Faturamento</h3>
                        <p class="stat-value">MZN <?= number_format($estatisticas['faturamento_mes'] ?? 0, 2, ',', '.') ?></p>
                        <p class="stat-period">este mês</p>
                        <p class="stat-change <?= $estatisticas['faturamento_mes'] > 10000 ? 'positive' : 'negative' ?>">
                            <i class="fas fa-arrow-<?= $estatisticas['faturamento_mes'] > 10000 ? 'up' : 'down' ?>"></i>
                            <?= ($estatisticas['faturamento_mes'] > 10000 ? '+15%' : '-5%') ?> vs mês passado
                        </p>
                    </div>
                </div>

                <div class="stat-card orders">
                    <div class="stat-icon"><i class="fas fa-clipboard-list"></i></div>
                    <div class="stat-info">
                        <h3>Pedidos</h3>
                        <p class="stat-value"><?= $estatisticas['pedidos_hoje'] ?></p>
                        <p class="stat-period">hoje</p>
                        <p class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            +10% vs ontem
                        </p>
                    </div>
                </div>

                <div class="stat-card users">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <h3>Clientes</h3>
                        <p class="stat-value"><?= $estatisticas['novos_clientes'] ?></p>
                        <p class="stat-period">novos hoje</p>
                    </div>
                </div>

                <div class="stat-card active-users">
                    <div class="stat-icon"><i class="fas fa-user-check"></i></div>
                    <div class="stat-info">
                        <h3>Usuários</h3>
                        <p class="stat-value"><?= $estatisticas['usuarios_ativos'] ?></p>
                        <p class="stat-period">ativos (30 dias)</p>
                    </div>
                </div>

                <!-- Gráfico de Faturamento -->
                <section class="chart-section">
                    <h2><i class="fas fa-chart-line"></i> Desempenho Mensal</h2>
                    <div class="chart-container">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </section>

                <!-- Últimos Pedidos -->
                <section class="orders-section">
                    <h2><i class="fas fa-receipt"></i> Últimos Pedidos</h2>
                    <div class="orders-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Cliente</th>
                                    <th>Valor</th>
                                    <th>Status</th>
                                    <th>Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($pedido = $ultimos_pedidos->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?= $pedido['id'] ?></td>
                                    <td><?= htmlspecialchars($pedido['cliente']) ?></td>
                                    <td>R$ <?= number_format($pedido['valor_total'], 2, ',', '.') ?></td>
                                    <td><span class="status-badge <?= strtolower($pedido['status']) ?>"><?= $pedido['status'] ?></span></td>
                                    <td><?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <a href="pedidos/lista.php" class="see-all">Ver todos os pedidos</a>
                    </div>
                </section>

                <!-- Seção de Perfil -->
                <section class="profile-section">
                    <h2><i class="fas fa-user-cog"></i> Configurações do Perfil</h2>
                    <form method="post" enctype="multipart/form-data" class="profile-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nome">Nome Completo</label>
                                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($user['nome'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="idade">Idade</label>
                                <input type="number" id="idade" name="idade" value="<?= htmlspecialchars((string)($user['idade'] ?? '')) ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="residencia">Bairro/Residência</label>
                                <input type="text" id="residencia" name="residencia" value="<?= htmlspecialchars($user['residencia'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label for="celular">Celular</label>
                                <input type="text" id="celular" name="celular" value="<?= htmlspecialchars($user['celular'] ?? '') ?>" data-mask="(00) 00000-0000">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group disabled">
                                <label for="email">E-mail</label>
                                <input type="email" id="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" disabled>
                            </div>
                            <div class="form-group disabled">
                                <label for="cargo">Cargo</label>
                                <input type="text" id="cargo" value="<?= htmlspecialchars($user['cargo'] ?? '') ?>" disabled>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group password-toggle">
                                <label for="senha_atual">Senha Atual</label>
                                <input type="password" id="senha_atual" name="senha_atual">
                                <i class="fas fa-eye toggle-password"></i>
                            </div>
                            <div class="form-group password-toggle">
                                <label for="nova_senha">Nova Senha</label>
                                <input type="password" id="nova_senha" name="nova_senha">
                                <i class="fas fa-eye toggle-password"></i>
                                <div class="strength-meter"><span id="password-strength"></span></div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i> Atualizar Perfil
                            </button>
                            <button type="button" class="btn-secondary" id="cancel-changes">
                                <i class="fas fa-times"></i> Cancelar
                            </button>
                        </div>
                    </form>
                </section>

                <!-- Atividades Recentes -->
                <section class="activity-section">
                    <h2><i class="fas fa-history"></i> Atividades Recentes</h2>
                    <div class="activity-list">
                        <?php
                        $atividades = $mysqli->query("
                            SELECT * FROM logs 
                            WHERE usuario_id = $uid 
                            ORDER BY data DESC 
                            LIMIT 5
                        ");
                        while ($log = $atividades->fetch_assoc()):
                        ?>
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-<?= 
                                        strpos($log['acao'], 'login') !== false ? 'sign-in-alt' : 
                                        (strpos($log['acao'], 'atualizou') !== false ? 'edit' : 'info-circle')
                                    ?>"></i>
                                </div>
                                <div class="activity-details">
                                    <p class="activity-text"><?= htmlspecialchars($log['acao'] ?? '') ?></p>
                                    <p class="activity-time"><?= date('d/m/Y H:i', strtotime($log['data'] ?? '')) ?></p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                        <a href="#" class="see-all">Ver todas as atividades</a>
                    </div>
                </section>

                <!-- Alertas do Sistema -->
                <section class="alerts-section">
                    <h2><i class="fas fa-exclamation-triangle"></i> Alertas do Sistema</h2>
                    <div class="alerts-list">
                        <?php
                        $alertas = $mysqli->query("
                            SELECT * FROM alertas 
                            WHERE resolvido = 0 
                            ORDER BY prioridade DESC, data_criacao DESC 
                            LIMIT 3
                        ");
                        if ($alertas->num_rows > 0):
                            while ($alerta = $alertas->fetch_assoc()):
                        ?>
                                <div class="alert-item priority-<?= $alerta['prioridade'] ?>">
                                    <div class="alert-icon">
                                        <i class="fas fa-<?= 
                                            $alerta['prioridade'] == 3 ? 'exclamation-circle' : 
                                            ($alerta['prioridade'] == 2 ? 'exclamation-triangle' : 'info-circle')
                                        ?>"></i>
                                    </div>
                                    <div class="alert-content">
                                        <h4><?= htmlspecialchars($alerta['titulo']) ?></h4>
                                        <p><?= htmlspecialchars($alerta['mensagem']) ?></p>
                                        <div class="alert-meta">
                                            <span class="alert-date"><?= date('d/m/Y H:i', strtotime($alerta['data_criacao'])) ?></span>
                                            <a href="#" class="alert-action" data-id="<?= $alerta['id'] ?>">Resolver</a>
                                        </div>
                                    </div>
                                </div>
                        <?php 
                            endwhile;
                        else:
                        ?>
                            <div class="no-alerts">
                                <i class="fas fa-check-circle"></i>
                                <p>Nenhum alerta pendente</p>
                            </div>
                        <?php endif; ?>
                        <a href="#" class="see-all">Ver todos os alertas</a>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanilla-masker@1.1.1/build/vanilla-masker.min.js"></script>
    <script src="js/admin.js"></script>
    <script>
        // Upload de foto de perfil
        document.getElementById('foto-perfil').addEventListener('change', function() {
            if (this.files && this.files[0]) {
                document.getElementById('form-foto').submit();
            }
        });

        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(function(icon) {
            icon.addEventListener('click', function() {
                const input = this.previousElementSibling;
                if (input.type === 'password') {
                    input.type = 'text';
                    this.classList.remove('fa-eye');
                    this.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    this.classList.remove('fa-eye-slash');
                    this.classList.add('fa-eye');
                }
            });
        });

        // Password strength meter
        document.getElementById('nova_senha').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('password-strength');
            let strength = 0;
            
            // Verifica o comprimento
            if (password.length >= 8) strength += 1;
            if (password.length >= 12) strength += 1;
            
            // Verifica caracteres especiais
            if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength += 1;
            
            // Verifica números
            if (/\d/.test(password)) strength += 1;
            
            // Verifica maiúsculas e minúsculas
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 1;
            
            // Atualiza a barra de força
            let width = strength * 20;
            let color = '#ff0000'; // Vermelho
            
            if (strength >= 4) {
                color = '#4CAF50'; // Verde
            } else if (strength >= 2) {
                color = '#FFC107'; // Amarelo
            }
            
            strengthBar.style.width = width + '%';
            strengthBar.style.backgroundColor = color;
        });

        // Aplica máscara no campo de celular
        if (document.getElementById('celular')) {
            VMasker(document.getElementById('celular')).maskPattern('(99) 99999-9999');
        }

        // Inicialização de gráficos
        document.addEventListener('DOMContentLoaded', function() {
            // Dados para o gráfico
            const meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
            const faturamento = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
            const pedidos = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
            
            // Preenche os dados com as métricas do banco de dados
            <?php foreach ($metricas_mensais as $metrica): ?>
                faturamento[<?= $metrica['mes']-1 ?>] = <?= $metrica['faturamento'] ?? 0 ?>;
                pedidos[<?= $metrica['mes']-1 ?>] = <?= $metrica['pedidos'] ?? 0 ?>;
            <?php endforeach; ?>
            
            // Gráfico de faturamento mensal
            const ctx = document.getElementById('revenueChart');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: meses,
                    datasets: [
                        {
                            label: 'Faturamento (R$)',
                            data: faturamento,
                            backgroundColor: 'rgba(54, 162, 235, 0.5)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Pedidos',
                            data: pedidos,
                            type: 'line',
                            borderColor: 'rgba(255, 99, 132, 1)',
                            backgroundColor: 'rgba(255, 99, 132, 0.1)',
                            borderWidth: 2,
                            pointRadius: 4,
                            pointBackgroundColor: 'rgba(255, 99, 132, 1)',
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label.includes('Faturamento')) {
                                        label += ': R$ ' + context.raw.toLocaleString('pt-BR', {minimumFractionDigits: 2});
                                    } else {
                                        label += ': ' + context.raw;
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: {
                                display: true,
                                text: 'Faturamento (R$)'
                            }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            grid: {
                                drawOnChartArea: false,
                            },
                            title: {
                                display: true,
                                text: 'Número de Pedidos'
                            }
                        }
                    }
                }
            });
            
            // Notificações dropdown
            const notifications = document.querySelector('.notifications');
            if (notifications) {
                notifications.addEventListener('click', function(e) {
                    e.stopPropagation();
                    this.querySelector('.notifications-dropdown').classList.toggle('show');
                });
            }
            
            // Fecha dropdown quando clicar fora
            document.addEventListener('click', function() {
                const dropdowns = document.querySelectorAll('.notifications-dropdown');
                dropdowns.forEach(dropdown => {
                    if (dropdown.classList.contains('show')) {
                        dropdown.classList.remove('show');
                    }
                });
            });
            
            // Botão cancelar alterações
            document.getElementById('cancel-changes').addEventListener('click', function() {
                window.location.reload();
            });
            
            // Resolver alertas
            document.querySelectorAll('.alert-action').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const alertId = this.getAttribute('data-id');
                    if (confirm('Deseja marcar este alerta como resolvido?')) {
                        fetch(`resolver_alerta.php?id=${alertId}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    this.closest('.alert-item').remove();
                                }
                            });
                    }
                });
            });
        });
    </script>
</body>
</html>