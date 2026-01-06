<?php
include 'database.php';
session_start();

// Verificar se o usuário é proprietário e está logado
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] !== 'proprietario') {
    header('Location: login22.php');
    exit();
}

// Obter informações do proprietário
$proprietario_id = $_SESSION['usuario_id'];
$sql_proprietario = "SELECT * FROM usuarios WHERE id = $proprietario_id";
$result_proprietario = mysqli_query($conn, $sql_proprietario);
$proprietario = mysqli_fetch_assoc($result_proprietario);

// Obter veículos do proprietário
$sqlVeiculos = "SELECT * FROM viaturas WHERE proprietario_id = $proprietario_id";
$veiculosResult = mysqli_query($conn, $sqlVeiculos);
$total_veiculos = mysqli_num_rows($veiculosResult);

// Obter tarefas do proprietário
$sqlTarefas = "SELECT tarefas.*, usuarios.nome, viaturas.matricula 
               FROM tarefas 
               JOIN usuarios ON tarefas.usuario_id = usuarios.id 
               JOIN viaturas ON tarefas.viatura_id = viaturas.id
               WHERE viaturas.proprietario_id = $proprietario_id
               ORDER BY tarefas.data_viagem DESC";
$tarefasResult = mysqli_query($conn, $sqlTarefas);
$total_tarefas = mysqli_num_rows($tarefasResult);

// Obter tarefas concluídas
$sqlTarefasConcluidas = "SELECT COUNT(*) as total FROM tarefas 
                         JOIN viaturas ON tarefas.viatura_id = viaturas.id
                         WHERE viaturas.proprietario_id = $proprietario_id 
                         AND tarefas.status = 'concluída'";
$resultTarefasConcluidas = mysqli_query($conn, $sqlTarefasConcluidas);
$tarefasConcluidas = mysqli_fetch_assoc($resultTarefasConcluidas);

// Obter motoristas associados
$sqlMotoristas = "SELECT COUNT(DISTINCT motorista_id) as total FROM viaturas 
                  WHERE proprietario_id = $proprietario_id AND motorista_id IS NOT NULL";
$resultMotoristas = mysqli_query($conn, $sqlMotoristas);
$total_motoristas = mysqli_fetch_assoc($resultMotoristas);

// Obter notificações não lidas
$sqlNotificacoes = "SELECT COUNT(*) as total FROM notificacoes 
                    WHERE usuario_id = $proprietario_id AND lida = 0";
$resultNotificacoes = mysqli_query($conn, $sqlNotificacoes);
$notificacoes = mysqli_fetch_assoc($resultNotificacoes);

// Processar logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login22.php');
    exit();
}

// Processar marcação de notificação como lida
if (isset($_GET['marcar_lidas'])) {
    $sqlMarcarLidas = "UPDATE notificacoes SET lida = 1 WHERE usuario_id = $proprietario_id";
    mysqli_query($conn, $sqlMarcarLidas);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Obter últimas notificações
$sqlUltimasNotificacoes = "SELECT * FROM notificacoes 
                           WHERE usuario_id = $proprietario_id 
                           ORDER BY data_envio DESC LIMIT 5";
$resultUltimasNotificacoes = mysqli_query($conn, $sqlUltimasNotificacoes);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Proprietário - Xhalunga Transportes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #1a4b8c;
            --secondary-blue: #2d68b2;
            --light-blue: #e6f0ff;
            --accent-blue: #3a7bd5;
            --dark-blue: #0f2e56;
            --white: #ffffff;
            --light-gray: #f5f7fa;
            --medium-gray: #d1d8e0;
            --dark-gray: #68758e;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --info: #17a2b8;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --radius: 8px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--light-gray);
            color: #333;
            line-height: 1.6;
            padding: 0;
            margin: 0;
        }

        /* Top Bar */
        .top-bar {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: var(--white);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .top-bar h1 {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .top-bar-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .notification-bell {
            position: relative;
            cursor: pointer;
            font-size: 1.2rem;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--danger);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile-img-small {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid var(--white);
            object-fit: cover;
        }

        .user-info span {
            font-weight: 500;
        }

        .user-info a {
            color: var(--white);
            text-decoration: none;
            padding: 8px 15px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            transition: var(--transition);
        }

        .user-info a:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }

        /* Main Container */
        .main-container {
            display: flex;
            min-height: calc(100vh - 70px);
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(to bottom, var(--secondary-blue), var(--primary-blue));
            color: var(--white);
            padding: 20px 0;
            box-shadow: var(--shadow);
            position: sticky;
            top: 70px;
            height: calc(100vh - 70px);
            overflow-y: auto;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar li {
            margin-bottom: 5px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--white);
            text-decoration: none;
            transition: var(--transition);
            border-left: 4px solid transparent;
        }

        .sidebar a i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: var(--white);
        }

        /* Main Content */
        .content {
            flex: 1;
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            color: var(--primary-blue);
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .breadcrumb {
            display: flex;
            gap: 10px;
            color: var(--dark-gray);
        }

        .breadcrumb a {
            color: var(--secondary-blue);
            text-decoration: none;
        }

        .breadcrumb span {
            color: var(--dark-gray);
        }

        /* Dashboard Stats */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-box {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: var(--white);
            padding: 20px;
            border-radius: var(--radius);
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .stat-box:hover {
            transform: translateY(-5px);
        }

        .stat-box i {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .stat-box h3 {
            font-size: 1rem;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .stat-box p {
            font-size: 2.2rem;
            font-weight: 700;
        }

        /* Cards */
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background-color: var(--white);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--light-gray);
        }

        .card-title {
            color: var(--primary-blue);
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-content {
            color: var(--dark-gray);
        }

        /* Table */
        .table-container {
            background-color: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .table-header {
            padding: 20px;
            background-color: var(--light-blue);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-title {
            color: var(--primary-blue);
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
        }

        th {
            background-color: var(--light-blue);
            color: var(--primary-blue);
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        tr:hover {
            background-color: var(--light-gray);
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-active {
            background-color: rgba(40, 167, 69, 0.2);
            color: var(--success);
        }

        .status-pending {
            background-color: rgba(255, 193, 7, 0.2);
            color: var(--warning);
        }

        .status-inactive {
            background-color: rgba(220, 53, 69, 0.2);
            color: var(--danger);
        }

        .status-completed {
            background-color: rgba(23, 162, 184, 0.2);
            color: var(--info);
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: var(--radius);
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 0.8rem;
        }

        .btn-editar {
            background-color: var(--secondary-blue);
            color: var(--white);
        }

        .btn-editar:hover {
            background-color: var(--primary-blue);
        }

        .btn-remover {
            background-color: var(--danger);
            color: var(--white);
        }

        .btn-remover:hover {
            background-color: #bd2130;
        }

        .btn-alterar {
            background-color: var(--warning);
            color: #333;
        }

        .btn-alterar:hover {
            background-color: #e0a800;
        }

        .btn-detalhes {
            background-color: var(--info);
            color: var(--white);
        }

        .btn-detalhes:hover {
            background-color: #138496;
        }

        /* Filtros */
        .filtros {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filtro {
            flex: 1;
            min-width: 200px;
        }

        .filtro select, .filtro input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid var(--medium-gray);
            border-radius: var(--radius);
            font-size: 1rem;
        }

        /* Paginação */
        .paginacao {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .paginacao a {
            padding: 8px 15px;
            border: 1px solid var(--medium-gray);
            border-radius: var(--radius);
            color: var(--dark-gray);
            text-decoration: none;
            transition: var(--transition);
        }

        .paginacao a:hover, .paginacao a.ativa {
            background-color: var(--primary-blue);
            color: var(--white);
            border-color: var(--primary-blue);
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: white;
            padding: 25px;
            border-radius: var(--radius);
            width: 90%;
            max-width: 600px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--medium-gray);
        }

        .close-modal {
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--dark-gray);
        }

        /* Notificações */
        .notificacao-item {
            padding: 10px 15px;
            border-bottom: 1px solid var(--light-gray);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .notificacao-item:last-child {
            border-bottom: none;
        }

        .notificacao-item i {
            color: var(--primary-blue);
        }

        .notificacao-nao-lida {
            background-color: var(--light-blue);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .main-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                top: 0;
            }
            
            .sidebar ul {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .sidebar li {
                flex: 1 0 auto;
            }
            
            .dashboard-stats, .cards-container {
                grid-template-columns: 1fr;
            }
            
            .filtros {
                flex-direction: column;
            }
        }

        @media (max-width: 768px) {
            .top-bar {
                flex-direction: column;
                text-align: center;
                gap: 10px;
                padding: 15px;
            }
            
            .top-bar-actions {
                flex-direction: column;
                gap: 10px;
            }
            
            .user-info {
                flex-direction: column;
            }
            
            .content {
                padding: 15px;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            th, td {
                padding: 10px 15px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            table, thead, tbody, th, td, tr {
                display: block;
            }
            
            thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            
            tr {
                border: 1px solid var(--medium-gray);
                border-radius: var(--radius);
                margin-bottom: 15px;
                padding: 10px;
            }
            
            td {
                border: none;
                border-bottom: 1px solid var(--light-gray);
                position: relative;
                padding-left: 50%;
            }
            
            td:before {
                position: absolute;
                top: 10px;
                left: 10px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: bold;
                color: var(--primary-blue);
            }
            
            td:nth-of-type(1):before { content: "Matricula"; }
            td:nth-of-type(2):before { content: "Tipo"; }
            td:nth-of-type(3):before { content: "Capacidade"; }
            td:nth-of-type(4):before { content: "Ações"; }
        }

        /* Animações */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .stat-box, .card, .table-container {
            animation: fadeIn 0.5s ease-out;
        }

        /* Loading */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <header class="top-bar">
        <h1><i class="fas fa-bus"></i> Xhalunga Transportes</h1>
        <div class="top-bar-actions">
            <div class="notification-bell" onclick="abrirModal('modal-notificacoes')">
                <i class="fas fa-bell"></i>
                <?php if ($notificacoes['total'] > 0): ?>
                    <span class="notification-badge"><?php echo $notificacoes['total']; ?></span>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <img src="<?php echo $proprietario['foto_perfil'] ?? 'uploads/exemplo_perfil.jpg'; ?>" alt="Foto do Usuário" class="profile-img-small">
                <span>Bem-vindo, <?php echo $proprietario['nome']; ?></span>
                <a href="?logout=true"><i class="fas fa-sign-out-alt"></i> Sair</a>
            </div>
        </div>
    </header>
    <div class="main-container">
        <aside class="sidebar">
            <ul>
                <li><a href="proprietario_dashboardExp.php" class="active"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="cadastro_viatura002.php"><i class="fas fa-bus-alt"></i> Cadastrar Viaturas</a></li>
                <li><a href="cadastro_associar_cobrador.php"><i class="fas fa-user-tie"></i> Associar Cobrador</a></li>
                <li><a href="cadastro_associr_motorista.php"><i class="fas fa-user"></i> Associar Motorista</a></li>
                <li><a href="api_rota2.html"><i class="fas fa-route"></i> API de Rotas</a></li>
                <li><a href="associacao_cobrador.php"><i class="fas fa-link"></i> Associação de Cobrador</a></li>
                <li><a href="alterar_status.php"><i class="fas fa-exchange-alt"></i> Alterar Status</a></li>
                <li><a href="listar_notificacoes.php"><i class="fas fa-bell"></i> Notificações</a></li>
                <li><a href="proprietario_dashboardExp.php"><i class="fas fa-tasks"></i> Minhas Tarefas</a></li>
                <li><a href="proprietario2.php"><i class="fas fa-check-circle"></i> Finalizar Cadastro</a></li>
                <li><a href="proprietario_perfil.php"><i class="fas fa-user-circle"></i> Meu Perfil</a></li>
            </ul>
        </aside>
        <main class="content">
            <div class="page-header">
                <h1 class="page-title"><i class="fas fa-chart-line"></i> Dashboard do Proprietário</h1>
                <div class="breadcrumb">
                    <a href="proprietario_dashboardExp.php">Dashboard</a> <span>/</span> <span>Visão Geral</span>
                </div>
            </div>

            <!-- Estatísticas -->
            <div class="dashboard-stats">
                <div class="stat-box">
                    <i class="fas fa-bus"></i>
                    <h3>Total de Veículos</h3>
                    <p><?php echo $total_veiculos; ?></p>
                </div>
                <div class="stat-box">
                    <i class="fas fa-tasks"></i>
                    <h3>Tarefas Ativas</h3>
                    <p><?php echo $total_tarefas; ?></p>
                </div>
                <div class="stat-box">
                    <i class="fas fa-check-circle"></i>
                    <h3>Tarefas Concluídas</h3>
                    <p><?php echo $tarefasConcluidas['total']; ?></p>
                </div>
                <div class="stat-box">
                    <i class="fas fa-users"></i>
                    <h3>Motoristas</h3>
                    <p><?php echo $total_motoristas['total']; ?></p>
                </div>
            </div>

            <!-- Cards de Informação -->
            <div class="cards-container">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-info-circle"></i> Informações</h2>
                    </div>
                    <div class="card-content">
                        <p>Bem-vindo ao seu dashboard, <?php echo $proprietario['nome']; ?>. Aqui você pode gerenciar seus veículos e acompanhar as tarefas agendadas.</p>
                        <p>Email: <?php echo $proprietario['email']; ?></p>
                        <p>Telefone: <?php echo $proprietario['telefone'] ?? 'Não informado'; ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-exclamation-triangle"></i> Alertas</h2>
                    </div>
                    <div class="card-content">
                        <?php
                        // Verificar veículos inativos
                        $sqlVeiculosInativos = "SELECT COUNT(*) as total FROM viaturas 
                                               WHERE proprietario_id = $proprietario_id AND status = 'inativo'";
                        $resultVeiculosInativos = mysqli_query($conn, $sqlVeiculosInativos);
                        $veiculosInativos = mysqli_fetch_assoc($resultVeiculosInativos);
                        
                        // Verificar tarefas pendentes
                        $sqlTarefasPendentes = "SELECT COUNT(*) as total FROM tarefas 
                                               JOIN viaturas ON tarefas.viatura_id = viaturas.id
                                               WHERE viaturas.proprietario_id = $proprietario_id 
                                               AND tarefas.status = 'pendente'";
                        $resultTarefasPendentes = mysqli_query($conn, $sqlTarefasPendentes);
                        $tarefasPendentes = mysqli_fetch_assoc($resultTarefasPendentes);
                        ?>
                        
                        <?php if ($veiculosInativos['total'] > 0): ?>
                            <p><i class="fas fa-bus text-danger"></i> <?php echo $veiculosInativos['total']; ?> veículo(s) inativo(s)</p>
                        <?php endif; ?>
                        
                        <?php if ($tarefasPendentes['total'] > 0): ?>
                            <p><i class="fas fa-tasks text-warning"></i> <?php echo $tarefasPendentes['total']; ?> tarefa(s) pendente(s)</p>
                        <?php endif; ?>
                        
                        <?php if ($notificacoes['total'] > 0): ?>
                            <p><i class="fas fa-bell text-info"></i> <?php echo $notificacoes['total']; ?> notificação(ões) não lida(s)</p>
                        <?php endif; ?>
                        
                        <?php if ($veiculosInativos['total'] == 0 && $tarefasPendentes['total'] == 0 && $notificacoes['total'] == 0): ?>
                            <p>Nenhum alerta no momento. Tudo sob controle!</p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-chart-bar"></i> Desempenho</h2>
                    </div>
                    <div class="card-content">
                        <?php
                        // Calcular percentual de tarefas concluídas
                        $percentual_concluidas = $total_tarefas > 0 ? ($tarefasConcluidas['total'] / $total_tarefas) * 100 : 0;
                        ?>
                        <p><?php echo round($percentual_concluidas, 2); ?>% das tarefas concluídas</p>
                        <div style="background: #e9ecef; height: 10px; border-radius: 5px; margin: 10px 0;">
                            <div style="height: 100%; width: <?php echo $percentual_concluidas; ?>%; background: var(--success); border-radius: 5px;"></div>
                        </div>
                        
                        <?php
                        // Calcular utilização da frota
                        $sqlVeiculosAtivos = "SELECT COUNT(*) as total FROM viaturas 
                                             WHERE proprietario_id = $proprietario_id AND status = 'ativo'";
                        $resultVeiculosAtivos = mysqli_query($conn, $sqlVeiculosAtivos);
                        $veiculosAtivos = mysqli_fetch_assoc($resultVeiculosAtivos);
                        
                        $sqlVeiculosEmUso = "SELECT COUNT(DISTINCT viatura_id) as total FROM tarefas 
                                           JOIN viaturas ON tarefas.viatura_id = viaturas.id
                                           WHERE viaturas.proprietario_id = $proprietario_id 
                                           AND tarefas.status = 'em_andamento'";
                        $resultVeiculosEmUso = mysqli_query($conn, $sqlVeiculosEmUso);
                        $veiculosEmUso = mysqli_fetch_assoc($resultVeiculosEmUso);
                        
                        $percentual_utilizacao = $veiculosAtivos['total'] > 0 ? ($veiculosEmUso['total'] / $veiculosAtivos['total']) * 100 : 0;
                        ?>
                        <p><?php echo round($percentual_utilizacao, 2); ?>% da frota em utilização</p>
                        <div style="background: #e9ecef; height: 10px; border-radius: 5px; margin: 10px 0;">
                            <div style="height: 100%; width: <?php echo $percentual_utilizacao; ?>%; background: var(--info); border-radius: 5px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção de Veículos -->
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title"><i class="fas fa-bus"></i> Meus Veículos</h2>
                    <div class="action-buttons">
                        <a href="cadastro_viatura002.php" class="btn btn-editar"><i class="fas fa-plus"></i> Novo Veículo</a>
                        <button class="btn btn-detalhes" onclick="abrirModal('modal-filtros')"><i class="fas fa-filter"></i> Filtrar</button>
                    </div>
                </div>
                
                <!-- Filtros -->
                <div class="filtros">
                    <div class="filtro">
                        <select id="filtro-tipo">
                            <option value="">Todos os tipos</option>
                            <option value="mini_bus">Mini Bus</option>
                            <option value="coaster">Coaster</option>
                            <option value="machibombo">Machibombo</option>
                            <option value="txopela">Txopela</option>
                            <option value="yango">Yango</option>
                            <option value="taxi">Taxi</option>
                            <option value="carro_particular">Carro Particular</option>
                        </select>
                    </div>
                    <div class="filtro">
                        <select id="filtro-status">
                            <option value="">Todos os status</option>
                            <option value="ativo">Ativo</option>
                            <option value="inativo">Inativo</option>
                        </select>
                    </div>
                    <div class="filtro">
                        <input type="text" id="pesquisa-veiculo" placeholder="Pesquisar veículo...">
                    </div>
                </div>
                
                <table id="tabela-veiculos">
                    <thead>
                        <tr>
                            <th>Matricula</th>
                            <th>Tipo</th>
                            <th>Capacidade</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        mysqli_data_seek($veiculosResult, 0);
                        while ($row = mysqli_fetch_assoc($veiculosResult)): 
                            $status = $row['status'] ?? 'ativo';
                        ?>
                            <tr data-tipo="<?php echo $row['tipo_veiculo']; ?>" data-status="<?php echo $status; ?>">
                                <td><?= htmlspecialchars($row['matricula'] ?? ''); ?></td>
                                <td><?= htmlspecialchars($row['tipo_veiculo']); ?></td>
                                <td><?= htmlspecialchars($row['capacidade']); ?> lugares</td>
                                <td>
                                    <span class="status-badge <?php echo $status === 'ativo' ? 'status-active' : 'status-inactive'; ?>">
                                        <?php echo $status === 'ativo' ? 'Ativo' : 'Inativo'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="editar_veiculo.php?id=<?= $row['id']; ?>" class="btn btn-editar btn-sm"><i class="fas fa-edit"></i> Editar</a>
                                        <a href="remover_veiculo.php?id=<?= $row['id']; ?>" class="btn btn-remover btn-sm" onclick="return confirm('Tem certeza que deseja remover este veículo?');"><i class="fas fa-trash"></i> Remover</a>
                                        <button class="btn btn-detalhes btn-sm" onclick="detalhesVeiculo(<?= $row['id']; ?>)"><i class="fas fa-info-circle"></i> Detalhes</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <!-- Paginação -->
                <div class="paginacao">
                    <a href="#" class="ativa">1</a>
                    <a href="#">2</a>
                    <a href="#">3</a>
                    <a href="#">→</a>
                </div>
            </div>

            <!-- Seção de Tarefas -->
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title"><i class="fas fa-tasks"></i> Tarefas Agendadas</h2>
                    <div class="action-buttons">
                        <a href="agendar_tarefa.php" class="btn btn-editar"><i class="fas fa-plus"></i> Nova Tarefa</a>
                        <button class="btn btn-detalhes" onclick="abrirModal('modal-filtros-tarefas')"><i class="fas fa-filter"></i> Filtrar</button>
                    </div>
                </div>
                
                <!-- Filtros -->
                <div class="filtros">
                    <div class="filtro">
                        <select id="filtro-status-tarefa">
                            <option value="">Todos os status</option>
                            <option value="pendente">Pendente</option>
                            <option value="em_andamento">Em Andamento</option>
                            <option value="concluída">Concluída</option>
                                                        <option value="cancelada">Cancelada</option>
                        </select>
                    </div>
                    <div class="filtro">
                        <input type="date" id="filtro-data" placeholder="Filtrar por data">
                    </div>
                    <div class="filtro">
                        <input type="text" id="pesquisa-tarefa" placeholder="Pesquisar tarefa...">
                    </div>
                </div>
                
                <table id="tabela-tarefas">
                    <thead>
                        <tr>
                            <th>Data/Hora</th>
                            <th>Veículo</th>
                            <th>Motorista</th>
                            <th>Rota</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        mysqli_data_seek($tarefasResult, 0);
                        while ($tarefa = mysqli_fetch_assoc($tarefasResult)): 
                            $status = $tarefa['status'] ?? 'pendente';
                        ?>
                            <tr data-status="<?php echo $status; ?>" data-data="<?php echo date('Y-m-d', strtotime($tarefa['data_viagem'])); ?>">
                                <td><?= date('d/m/Y H:i', strtotime($tarefa['data_viagem'] ?? '')); ?></td>
                                <td><?= htmlspecialchars($tarefa['matricula'] ?? ''); ?></td>
                                <td><?= htmlspecialchars($tarefa['nome'] ?? 'Não atribuído'); ?></td>
                                <td><?= htmlspecialchars($tarefa['rota'] ?? 'Não definida'); ?></td>
                                <td>
                                    <?php
                                    $status_class = '';
                                    $status_text = '';
                                    switch($status) {
                                        case 'pendente':
                                            $status_class = 'status-pending';
                                            $status_text = 'Pendente';
                                            break;
                                        case 'em_andamento':
                                            $status_class = 'status-active';
                                            $status_text = 'Em Andamento';
                                            break;
                                        case 'concluída':
                                            $status_class = 'status-completed';
                                            $status_text = 'Concluída';
                                            break;
                                        case 'cancelada':
                                            $status_class = 'status-inactive';
                                            $status_text = 'Cancelada';
                                            break;
                                        default:
                                            $status_class = 'status-pending';
                                            $status_text = 'Pendente';
                                    }
                                    ?>
                                    <span class="status-badge <?php echo $status_class; ?>">
                                        <?php echo $status_text; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="detalhes_tarefa.php?id=<?= $tarefa['id']; ?>" class="btn btn-detalhes btn-sm"><i class="fas fa-eye"></i> Ver</a>
                                        <?php if ($status === 'pendente'): ?>
                                            <a href="editar_tarefa.php?id=<?= $tarefa['id']; ?>" class="btn btn-editar btn-sm"><i class="fas fa-edit"></i> Editar</a>
                                            <a href="cancelar_tarefa.php?id=<?= $tarefa['id']; ?>" class="btn btn-remover btn-sm" onclick="return confirm('Tem certeza que deseja cancelar esta tarefa?');"><i class="fas fa-times"></i> Cancelar</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <!-- Paginação -->
                <div class="paginacao">
                    <a href="#" class="ativa">1</a>
                    <a href="#">2</a>
                    <a href="#">3</a>
                    <a href="#">→</a>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal de Notificações -->
    <div id="modal-notificacoes" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-bell"></i> Notificações</h2>
                <span class="close-modal" onclick="fecharModal('modal-notificacoes')">&times;</span>
            </div>
            <div class="modal-body">
                <?php if (mysqli_num_rows($resultUltimasNotificacoes) > 0): ?>
                    <?php while ($notificacao = mysqli_fetch_assoc($resultUltimasNotificacoes)): ?>
                        <div class="notificacao-item <?php echo $notificacao['lida'] == 0 ? 'notificacao-nao-lida' : ''; ?>">
                            <i class="fas fa-<?php echo $notificacao['lida'] == 0 ? 'exclamation-circle' : 'check-circle'; ?>"></i>
                            <div>
                                <p><?php echo htmlspecialchars($notificacao['mensagem']); ?></p>
                                <small><?php echo date('d/m/Y H:i', strtotime($notificacao['data_envio'])); ?></small>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Nenhuma notificação encontrada.</p>
                <?php endif; ?>
            </div>
            <div class="modal-footer" style="margin-top: 20px; text-align: right;">
                <a href="listar_notificacoes.php" class="btn btn-detalhes">Ver Todas</a>
                <a href="?marcar_lidas=true" class="btn btn-editar">Marcar como Lidas</a>
                <button class="btn btn-remover" onclick="fecharModal('modal-notificacoes')">Fechar</button>
            </div>
        </div>
    </div>

    <!-- Modal de Detalhes do Veículo -->
    <div id="modal-detalhes-veiculo" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-bus"></i> Detalhes do Veículo</h2>
                <span class="close-modal" onclick="fecharModal('modal-detalhes-veiculo')">&times;</span>
            </div>
            <div class="modal-body" id="detalhes-veiculo-content">
                <!-- Conteúdo será preenchido via JavaScript -->
            </div>
        </div>
    </div>

    <script>
        // Funções para abrir e fechar modais
        function abrirModal(id) {
            document.getElementById(id).style.display = 'flex';
        }

        function fecharModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        // Fechar modal ao clicar fora dele
        window.onclick = function(event) {
            var modais = document.getElementsByClassName('modal');
            for (var i = 0; i < modais.length; i++) {
                if (event.target == modais[i]) {
                    modais[i].style.display = 'none';
                }
            }
        }

        // Filtros para a tabela de veículos
        document.getElementById('filtro-tipo').addEventListener('change', filtrarVeiculos);
        document.getElementById('filtro-status').addEventListener('change', filtrarVeiculos);
        document.getElementById('pesquisa-veiculo').addEventListener('input', filtrarVeiculos);

        function filtrarVeiculos() {
            var tipo = document.getElementById('filtro-tipo').value.toLowerCase();
            var status = document.getElementById('filtro-status').value.toLowerCase();
            var pesquisa = document.getElementById('pesquisa-veiculo').value.toLowerCase();
            
            var linhas = document.querySelectorAll('#tabela-veiculos tbody tr');
            
            linhas.forEach(function(linha) {
                var tipoLinha = linha.getAttribute('data-tipo').toLowerCase();
                var statusLinha = linha.getAttribute('data-status').toLowerCase();
                var textoLinha = linha.textContent.toLowerCase();
                
                var mostraTipo = tipo === '' || tipoLinha.includes(tipo);
                var mostraStatus = status === '' || statusLinha.includes(status);
                var mostraPesquisa = pesquisa === '' || textoLinha.includes(pesquisa);
                
                if (mostraTipo && mostraStatus && mostraPesquisa) {
                    linha.style.display = '';
                } else {
                    linha.style.display = 'none';
                }
            });
        }

        // Filtros para a tabela de tarefas
        document.getElementById('filtro-status-tarefa').addEventListener('change', filtrarTarefas);
        document.getElementById('filtro-data').addEventListener('change', filtrarTarefas);
        document.getElementById('pesquisa-tarefa').addEventListener('input', filtrarTarefas);

        function filtrarTarefas() {
            var status = document.getElementById('filtro-status-tarefa').value.toLowerCase();
            var data = document.getElementById('filtro-data').value;
            var pesquisa = document.getElementById('pesquisa-tarefa').value.toLowerCase();
            
            var linhas = document.querySelectorAll('#tabela-tarefas tbody tr');
            
            linhas.forEach(function(linha) {
                var statusLinha = linha.getAttribute('data-status').toLowerCase();
                var dataLinha = linha.getAttribute('data-data');
                var textoLinha = linha.textContent.toLowerCase();
                
                var mostraStatus = status === '' || statusLinha.includes(status);
                var mostraData = data === '' || dataLinha === data;
                var mostraPesquisa = pesquisa === '' || textoLinha.includes(pesquisa);
                
                if (mostraStatus && mostraData && mostraPesquisa) {
                    linha.style.display = '';
                } else {
                    linha.style.display = 'none';
                }
            });
        }

        // Função para carregar detalhes do veículo via AJAX
        function detalhesVeiculo(id) {
            // Simulação de carregamento
            document.getElementById('detalhes-veiculo-content').innerHTML = '<p>Carregando detalhes...</p>';
            abrirModal('modal-detalhes-veiculo');
            
            // Em uma implementação real, você faria uma requisição AJAX para buscar os detalhes
            setTimeout(function() {
                // Simulação de resposta
                document.getElementById('detalhes-veiculo-content').innerHTML = `
                    <p><strong>Matrícula:</strong> ABC123</p>
                    <p><strong>Tipo:</strong> Mini Bus</p>
                    <p><strong>Capacidade:</strong> 15 lugares</p>
                    <p><strong>Status:</strong> Ativo</p>
                    <p><strong>Ano de Fabricação:</strong> 2020</p>
                    <p><strong>Última Manutenção:</strong> 15/08/2023</p>
                    <p><strong>Próxima Manutenção:</strong> 15/11/2023</p>
                    <p><strong>Motorista Atual:</strong> João Silva</p>
                    <p><strong>Cobrador Atual:</strong> Maria Santos</p>
                `;
            }, 500);
        }

        // Inicializar filtros
        window.onload = function() {
            filtrarVeiculos();
            filtrarTarefas();
        };
    </script>
</body>
</html>