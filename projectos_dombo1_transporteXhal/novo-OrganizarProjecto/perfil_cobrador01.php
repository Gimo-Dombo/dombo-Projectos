<?php
session_start();
include('database.php');

// Verificar se o usuário está autenticado como cobrador
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'cobrador') {
    header('Location: login22.php');
    exit();
}

// Buscar dados reais do usuário do banco de dados
$usuario_id = $_SESSION['usuario_id'];
$queryUsuario = "SELECT nome, idade, anos_experiencia, foto_perfil FROM usuarios WHERE id = $usuario_id";
$resultUsuario = mysqli_query($conn, $queryUsuario);

if ($resultUsuario && mysqli_num_rows($resultUsuario) > 0) {
    $usuario = mysqli_fetch_assoc($resultUsuario);
    $_SESSION['nome'] = $usuario['nome'];
    $_SESSION['idade'] = $usuario['idade'];
    $_SESSION['anos_experiencia'] = $usuario['anos_experiencia'];
    $_SESSION['foto_perfil'] = $usuario['foto_perfil'] ?? 'imagens/al-elmes-Ri7fRm0PRCc-unsplash.jpg';
} else {
    // Redirecionar se não encontrar dados do usuário
    header('Location: login22.php');
    exit();
}

// Código para upload de fotografia
$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_perfil'])) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $fileExtension = strtolower(pathinfo($_FILES["foto_perfil"]["name"], PATHINFO_EXTENSION));
    $newFileName = uniqid() . '.' . $fileExtension;
    $target_file = $target_dir . $newFileName;
    
    // Verificar se é uma imagem válida
    $check = getimagesize($_FILES["foto_perfil"]["tmp_name"]);
    if ($check !== false) {
        if (move_uploaded_file($_FILES["foto_perfil"]["tmp_name"], $target_file)) {
            $_SESSION['foto_perfil'] = $target_file;
            
            // Atualizar no banco de dados
            $updateQuery = "UPDATE usuarios SET foto_perfil = '$target_file' WHERE id = $usuario_id";
            if (mysqli_query($conn, $updateQuery)) {
                $mensagem = "Foto de perfil atualizada com sucesso!";
            } else {
                $mensagem = "Erro ao atualizar foto no banco de dados.";
            }
        } else {
            $mensagem = "Erro ao fazer upload da foto.";
        }
    } else {
        $mensagem = "O arquivo não é uma imagem válida.";
    }
}

// Código para alterar informações do usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'], $_POST['idade'], $_POST['anos_experiencia'])) {
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $idade = intval($_POST['idade']);
    $anos_experiencia = intval($_POST['anos_experiencia']);
    
    $updateQuery = "UPDATE usuarios SET nome = '$nome', idade = $idade, anos_experiencia = $anos_experiencia WHERE id = $usuario_id";
    
    if (mysqli_query($conn, $updateQuery)) {
        $_SESSION['nome'] = $nome;
        $_SESSION['idade'] = $idade;
        $_SESSION['anos_experiencia'] = $anos_experiencia;
        $mensagem = "Informações atualizadas com sucesso!";
    } else {
        $mensagem = "Erro ao atualizar informações: " . mysqli_error($conn);
    }
}

// Buscar motoristas cadastrados e suas viaturas
$query = "
    SELECT 
        u.id, 
        u.nome AS nome_motorista, 
        ANY_VALUE(v.tipo_veiculo) AS tipo_veiculo, 
        ANY_VALUE(v.matricula) AS matricula, 
        ANY_VALUE(CONCAT(r.ponto_partida, ' - ', r.ponto_destino)) AS rota
    FROM 
        usuarios u
    LEFT JOIN 
        viaturas v ON u.id = v.motorista_id
    LEFT JOIN
        tarefas t ON u.id = t.usuario_id
    LEFT JOIN
        rota r ON t.rota_id = r.id
    WHERE 
        u.tipo_usuario = 'motorista'
    GROUP BY
        u.id
";
$result = mysqli_query($conn, $query);
$motoristas = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];

// Buscar estatísticas do cobrador
$queryEstatisticas = "
    SELECT 
        COUNT(DISTINCT t.id) as total_viagens,
        COUNT(CASE WHEN t.status = 'Concluída' THEN t.id END) as viagens_concluidas,
        COALESCE(SUM(r.distancia), 0) as distancia_total
    FROM 
        tarefas t
    JOIN 
        rota r ON t.rota_id = r.id
    WHERE 
        t.cobrador_id = $usuario_id
";
$resultEstatisticas = mysqli_query($conn, $queryEstatisticas);
$estatisticas = $resultEstatisticas ? mysqli_fetch_assoc($resultEstatisticas) : [];

// Buscar últimas viagens do cobrador
$queryViagens = "
    SELECT 
        t.id,
        r.ponto_partida,
        r.ponto_destino,
        t.data_viagem,
        t.status,
        v.matricula,
        u.nome as motorista
    FROM 
        tarefas t
    JOIN 
        rota r ON t.rota_id = r.id
    JOIN
        viaturas v ON t.viatura_id = v.id
    JOIN
        usuarios u ON t.usuario_id = u.id
    WHERE 
        t.cobrador_id = $usuario_id
    ORDER BY 
        t.data_viagem DESC
    LIMIT 5
";
$resultViagens = mysqli_query($conn, $queryViagens);
$viagens = $resultViagens ? mysqli_fetch_all($resultViagens, MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil do Cobrador - Xhalunga Transportes</title>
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

        .welcome-section {
            background: linear-gradient(to right, var(--primary-blue), var(--accent-blue));
            color: white;
            padding: 25px;
            border-radius: var(--radius);
            margin-bottom: 25px;
            box-shadow: var(--shadow);
        }

        .welcome-section h2 {
            color: white;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }

        .welcome-section h6 {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 15px;
            font-weight: 500;
        }

        /* Alertas */
        .alert {
            padding: 15px;
            border-radius: var(--radius);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background-color: rgba(40, 167, 69, 0.2);
            color: var(--success);
            border-left: 4px solid var(--success);
        }

        .alert-error {
            background-color: rgba(220, 53, 69, 0.2);
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }

        /* Cards de Estatísticas */
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background-color: var(--white);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            text-align: center;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .card h3 {
            color: var(--primary-blue);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light-blue);
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-blue);
            margin-bottom: 5px;
        }

        .stats-label {
            color: var(--dark-gray);
            font-size: 0.9rem;
        }

        /* Tabs */
        .tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 2px solid var(--light-blue);
        }

        .tab {
            padding: 12px 20px;
            cursor: pointer;
            background: none;
            border: none;
            font-weight: 500;
            color: var(--dark-gray);
            transition: var(--transition);
            border-bottom: 3px solid transparent;
        }

        .tab.active {
            color: var(--primary-blue);
            border-bottom-color: var(--primary-blue);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Formulários */
        .form-container {
            background-color: var(--white);
            border-radius: var(--radius);
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: var(--shadow);
        }

        .form-container h3 {
            color: var(--primary-blue);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light-blue);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-gray);
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--medium-gray);
            border-radius: var(--radius);
            transition: var(--transition);
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(26, 75, 140, 0.1);
        }

        .form-group input[readonly] {
            background-color: var(--light-gray);
            cursor: not-allowed;
        }

        /* Profile Image */
        .profile-image-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 25px;
        }

        .profile-img-large {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--primary-blue);
            margin-bottom: 15px;
        }

        .file-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .file-upload-label {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--primary-blue);
            color: white;
            border-radius: var(--radius);
            cursor: pointer;
            transition: var(--transition);
        }

        .file-upload-label:hover {
            background-color: var(--secondary-blue);
        }

        /* Botões */
        .btn {
            background-color: var(--primary-blue);
            color: var(--white);
            border: none;
            padding: 12px 25px;
            border-radius: var(--radius);
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .btn:hover {
            background-color: var(--secondary-blue);
        }

        .btn-success {
            background-color: var(--success);
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-warning {
            background-color: var(--warning);
            color: #212529;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .btn-danger {
            background-color: var(--danger);
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        /* Tabela */
        .tabela-container {
            background-color: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            margin-bottom: 25px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
        }

        th {
            background-color: var(--primary-blue);
            color: var(--white);
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        tr:nth-child(even) {
            background-color: var(--light-gray);
        }

        tr:hover {
            background-color: var(--light-blue);
        }

        /* Badges de Status */
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge-atribuida {
            background-color: rgba(40, 167, 69, 0.2);
            color: var(--success);
        }

        .badge-concluida {
            background-color: rgba(23, 162, 184, 0.2);
            color: var(--info);
        }

        .badge-pendente {
            background-color: rgba(255, 193, 7, 0.2);
            color: var(--warning);
        }

        .badge-cancelada {
            background-color: rgba(220, 53, 69, 0.2);
            color: var(--danger);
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
            
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .top-bar {
                flex-direction: column;
                text-align: center;
                gap: 10px;
                padding: 15px;
            }
            
            .user-info {
                flex-direction: column;
            }
            
            .content {
                padding: 15px;
            }
            
            .tabs {
                flex-direction: column;
            }
            
            .tab {
                width: 100%;
                text-align: center;
            }
            
            table {
                font-size: 0.85rem;
            }
            
            th, td {
                padding: 10px;
            }
            
            .cards-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="top-bar">
        <h1><i class="fas fa-user-tie"></i> Xhalunga Transportes</h1>
        <div class="user-info">
            <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" class="profile-img-small">
            <span>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?></span>
            <a href="login22.php?logout=true"><i class="fas fa-sign-out-alt"></i> Sair</a>
        </div>
    </header>
    
    <div class="main-container">
        <aside class="sidebar">
            <ul>
                <li><a href="confirmar_reservas2.php"><i class="fas fa-check-circle"></i> Confirmar Reservas</a></li>
                <li><a href="view_schedule.php"><i class="fas fa-calendar-alt"></i> Minha Agenda</a></li>
                <li><a href="registo_pagamento.php"><i class="fas fa-money-bill-wave"></i> Registar Pagamentos</a></li>
                <li><a href="api_rota2.php"><i class="fas fa-route"></i> Gestão de Rotas</a></li>
                <li><a href="visualizar_viagens.php"><i class="fas fa-eye"></i> Visualizar Viagens</a></li>
                <li><a href="listar_notificacoes.php"><i class="fas fa-bell"></i> Notificações</a></li>
                <li><a href="dashboard_cobrador.php" class="active"><i class="fas fa-user"></i> Meu Perfil</a></li>
            </ul>
        </aside>
        
        <main class="content">
            <section class="welcome-section">
                <h2>Perfil do Cobrador</h2>
                <h6>Gerencie suas informações pessoais e preferências</h6>
            </section>
            
            <!-- Alertas -->
            <?php if (!empty($mensagem)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $mensagem; ?>
                </div>
            <?php endif; ?>
            
            <!-- Cards de Estatísticas -->
            <div class="cards-container">
                <div class="card">
                    <h3>Total de Viagens</h3>
                    <div class="stats-number"><?php echo $estatisticas['total_viagens'] ?? 0; ?></div>
                    <div class="stats-label">Viagens realizadas</div>
                </div>
                
                <div class="card">
                    <h3>Viagens Concluídas</h3>
                    <div class="stats-number"><?php echo $estatisticas['viagens_concluidas'] ?? 0; ?></div>
                    <div class="stats-label">Viagens finalizadas</div>
                </div>
                
                <div class="card">
                    <h3>Distância Percorrida</h3>
                    <div class="stats-number"><?php echo $estatisticas['distancia_total'] ?? 0; ?></div>
                    <div class="stats-label">Quilómetros</div>
                </div>
            </div>
            
            <!-- Tabs -->
            <div class="tabs">
                <button class="tab active" onclick="openTab(event, 'perfil')">Meu Perfil</button>
                <button class="tab" onclick="openTab(event, 'viagens')">Últimas Viagens</button>
                <button class="tab" onclick="openTab(event, 'preferencias')">Preferências</button>
            </div>
            
            <!-- Tab: Perfil -->
            <div id="perfil" class="tab-content active">
                <div class="form-container">
                    <h3><i class="fas fa-user-circle"></i> Informações Pessoais</h3>
                    
                    <div class="profile-image-container">
                        <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" class="profile-img-large">
                        
                        <form action="" method="post" enctype="multipart/form-data" class="file-upload">
                            <label for="foto_perfil" class="file-upload-label">
                                <i class="fas fa-camera"></i> Alterar Foto
                            </label>
                            <input type="file" name="foto_perfil" id="foto_perfil" style="display: none;" onchange="this.form.submit()">
                        </form>
                    </div>
                    
                    <form action="" method="post">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="nome">Nome Completo</label>
                                <input type="text" name="nome" id="nome" value="<?php echo htmlspecialchars($_SESSION['nome']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="idade">Idade</label>
                                <input type="number" name="idade" id="idade" value="<?php echo htmlspecialchars($_SESSION['idade']); ?>" min="18" max="100" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="anos_experiencia">Anos de Experiência</label>
                                <input type="number" name="anos_experiencia" id="anos_experiencia" value="<?php echo htmlspecialchars($_SESSION['anos_experiencia']); ?>" min="0" max="60" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Salvar Alterações
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Tab: Viagens -->
            <div id="viagens" class="tab-content">
                <div class="form-container">
                    <h3><i class="fas fa-route"></i> Últimas Viagens</h3>
                    
                    <?php if (!empty($viagens)): ?>
                        <div class="tabela-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Partida → Destino</th>
                                        <th>Data</th>
                                        <th>Motorista</th>
                                        <th>Viatura</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($viagens as $viagem): ?>
                                        <tr>
                                            <td><?= $viagem['id']; ?></td>
                                            <td>
                                                <div><strong><?= $viagem['ponto_partida']; ?></strong></div>
                                                <div>→ <?= $viagem['ponto_destino']; ?></div>
                                            </td>
                                            <td><?= date('d/m/Y', strtotime($viagem['data_viagem'])); ?></td>
                                            <td><?= $viagem['motorista']; ?></td>
                                            <td><?= $viagem['matricula']; ?></td>
                                            <td>
                                                <span class="badge badge-<?= strtolower($viagem['status']); ?>">
                                                    <?= $viagem['status']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p>Nenhuma viagem encontrada.</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Tab: Preferências -->
            <div id="preferencias" class="tab-content">
                <div class="form-container">
                    <h3><i class="fas fa-cog"></i> Preferências e Configurações</h3>
                    
                    <form action="" method="post">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="notificacoes_email">Notificações por Email</label>
                                <select name="notificacoes_email" id="notificacoes_email">
                                    <option value="1">Ativadas</option>
                                    <option value="0">Desativadas</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="notificacoes_sms">Notificações por SMS</label>
                                <select name="notificacoes_sms" id="notificacoes_sms">
                                    <option value="1">Ativadas</option>
                                    <option value="0">Desativadas</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="idioma">Idioma Preferido</label>
                                <select name="idioma" id="idioma">
                                    <option value="pt">Português</option>
                                    <option value="en">English</option>
                                    <option value="es">Español</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="tema">Tema de Interface</label>
                                <select name="tema" id="tema">
                                    <option value="claro">Claro</option>
                                    <option value="escuro">Escuro</option>
                                    <option value="auto">Automático</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Salvar Preferências
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Funções para abrir e fechar abas
        function openTab(evt, tabName) {
            const tabcontent = document.getElementsByClassName("tab-content");
            for (let i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove("active");
            }

            const tabs = document.getElementsByClassName("tab");
            for (let i = 0; i < tabs.length; i++) {
                tabs[i].classList.remove("active");
            }

            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }
        
        // Preview da imagem antes do upload
        document.getElementById('foto_perfil').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.querySelector('.profile-img-large').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>  