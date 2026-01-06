<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] !== 'proprietario') {
    header("Location: login.php");
    exit();
}

// Conexão com o banco de dados
include 'database.php';

// Verificar se o ID do veículo foi fornecido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID do veículo não fornecido ou inválido");
}

$veiculo_id = intval($_GET['id']);
$proprietario_id = $_SESSION['usuario_id'];

// Consultar detalhes do veículo
$query = "SELECT v.*, 
                 m.nome as motorista_nome, 
                 m.telefone_contato as motorista_telefone,
                 c.nome as cobrador_nome,
                 c.telefone_contato as cobrador_telefone,
                 p.nome as proprietario_nome,
                 p.telefone as proprietario_telefone,
                 p.email as proprietario_email
          FROM viaturas v
          LEFT JOIN motoristas1 m ON v.motorista_id = m.id
          LEFT JOIN cobradores c ON v.cobrador_id = c.id
          LEFT JOIN proprietario p ON v.proprietario_id = p.usuario_id
          WHERE v.id = ? AND v.proprietario_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $veiculo_id, $proprietario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Veículo não encontrado");
}

$veiculo = $result->fetch_assoc();

// Consultar estatísticas de viagens
$queryEstatisticas = "SELECT 
                      COUNT(*) as total_viagens,
                      SUM(CASE WHEN status = 'concluída' THEN 1 ELSE 0 END) as viagens_concluidas,
                      SUM(CASE WHEN status = 'em andamento' THEN 1 ELSE 0 END) as viagens_andamento,
                      SUM(CASE WHEN status = 'pendente' THEN 1 ELSE 0 END) as viagens_pendentes,
                      SUM(CASE WHEN status = 'cancelada' THEN 1 ELSE 0 END) as viagens_canceladas,
                      AVG(CASE WHEN status = 'concluída' THEN TIMESTAMPDIFF(MINUTE, horario_partida, horario_chegada) ELSE NULL END) as tempo_medio_viagem
                      FROM viagem 
                      WHERE viatura_id = ?";

$stmtEstatisticas = $conn->prepare($queryEstatisticas);
$stmtEstatisticas->bind_param("i", $veiculo_id);
$stmtEstatisticas->execute();
$estatisticas = $stmtEstatisticas->get_result()->fetch_assoc();

// Consultar receitas do veículo
$queryReceitas = "SELECT SUM(r.preco) as total_receitas,
                         COUNT(r.id) as total_reservas,
                         AVG(r.preco) as preco_medio
                  FROM reserva r
                  JOIN viagem vg ON r.tarefa_id = vg.id
                  WHERE vg.viatura_id = ? AND r.status = 'confirmada'";

$stmtReceitas = $conn->prepare($queryReceitas);
$stmtReceitas->bind_param("i", $veiculo_id);
$stmtReceitas->execute();
$receitas = $stmtReceitas->get_result()->fetch_assoc();

// Consultar manutenções
$queryManutencoes = "SELECT data_manutencao, tipo, descricao, custo, quilometragem
                     FROM manutencoes 
                     WHERE viatura_id = ? 
                     ORDER BY data_manutencao DESC";

$stmtManutencoes = $conn->prepare($queryManutencoes);
$stmtManutencoes->bind_param("i", $veiculo_id);
$stmtManutencoes->execute();
$manutencoes = $stmtManutencoes->get_result();

// Consultar últimas viagens
$queryUltimasViagens = "SELECT vg.*, r.nome_rota, r.ponto_partida, r.ponto_destino,
                               (SELECT COUNT(*) FROM reserva WHERE tarefa_id = vg.id AND status = 'confirmada') as passageiros
                        FROM viagem vg
                        LEFT JOIN rota r ON vg.rota_id = r.id
                        WHERE vg.viatura_id = ?
                        ORDER BY vg.horario_partida DESC
                        LIMIT 10";

$stmtUltimasViagens = $conn->prepare($queryUltimasViagens);
$stmtUltimasViagens->bind_param("i", $veiculo_id);
$stmtUltimasViagens->execute();
$ultimasViagens = $stmtUltimasViagens->get_result();

// Consultar avaliações
$queryAvaliacoes = "SELECT AVG(a.nota) as media_avaliacoes,
                           COUNT(a.id) as total_avaliacoes,
                           SUM(CASE WHEN a.nota = 5 THEN 1 ELSE 0 END) as cinco_estrelas,
                           SUM(CASE WHEN a.nota = 4 THEN 1 ELSE 0 END) as quatro_estrelas,
                           SUM(CASE WHEN a.nota = 3 THEN 1 ELSE 0 END) as tres_estrelas,
                           SUM(CASE WHEN a.nota = 2 THEN 1 ELSE 0 END) as duas_estrelas,
                           SUM(CASE WHEN a.nota = 1 THEN 1 ELSE 0 END) as uma_estrela
                    FROM avaliacoes a
                    JOIN viagem vg ON a.viagem_id = vg.id
                    WHERE vg.viatura_id = ?";

$stmtAvaliacoes = $conn->prepare($queryAvaliacoes);
$stmtAvaliacoes->bind_param("i", $veiculo_id);
$stmtAvaliacoes->execute();
$avaliacoes = $stmtAvaliacoes->get_result()->fetch_assoc();

$conn->close();

// Calcular taxa de ocupação média
$taxa_ocupacao_media = 0;
if ($estatisticas['viagens_concluidas'] > 0 && $veiculo['capacidade'] > 0) {
    $taxa_ocupacao_media = ($receitas['total_reservas'] / ($estatisticas['viagens_concluidas'] * $veiculo['capacidade'])) * 100;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório do Veículo - <?php echo htmlspecialchars($veiculo['matricula']); ?></title>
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
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 30px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--light-blue);
        }

        .header h1 {
            color: var(--primary-blue);
            margin-bottom: 10px;
        }

        .header .subtitle {
            color: var(--dark-gray);
            font-size: 1.1rem;
        }

        .print-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: var(--primary-blue);
            color: white;
            border: none;
            border-radius: var(--radius);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .print-btn:hover {
            background-color: var(--dark-blue);
        }

        .section {
            margin-bottom: 30px;
        }

        .section-title {
            color: var(--primary-blue);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--light-blue);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-card {
            background-color: var(--light-gray);
            padding: 20px;
            border-radius: var(--radius);
            border-left: 4px solid var(--secondary-blue);
        }

        .info-card h3 {
            color: var(--primary-blue);
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .info-item {
            margin-bottom: 10px;
            display: flex;
            justify-content: between;
        }

        .info-item strong {
            min-width: 150px;
            display: inline-block;
            color: var(--dark-gray);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: var(--white);
            padding: 20px;
            border-radius: var(--radius);
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
        }

        th {
            background-color: var(--light-blue);
            color: var(--primary-blue);
            font-weight: 600;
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

        .rating-stars {
            display: flex;
            gap: 5px;
            margin-top: 10px;
        }

        .star {
            color: #ffc107;
            font-size: 1.2rem;
        }

        .empty-star {
            color: var(--medium-gray);
            font-size: 1.2rem;
        }

        .progress-bar {
            width: 100%;
            height: 10px;
            background-color: var(--light-gray);
            border-radius: 5px;
            overflow: hidden;
            margin-top: 5px;
        }

        .progress-fill {
            height: 100%;
            background-color: var(--success);
            border-radius: 5px;
        }

        @media print {
            .print-btn {
                display: none;
            }
            
            body {
                padding: 0;
                background-color: white;
            }
            
            .container {
                box-shadow: none;
                padding: 15px;
            }
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            th, td {
                padding: 8px 10px;
            }
            
            .info-item {
                flex-direction: column;
            }
            
            .info-item strong {
                min-width: auto;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">
        <i class="fas fa-print"></i> Imprimir Relatório
    </button>

    <div class="container">
        <div class="header">
            <h1>Relatório do Veículo</h1>
            <div class="subtitle"><?php echo htmlspecialchars($veiculo['matricula']); ?> - <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $veiculo['tipo_veiculo']))); ?></div>
            <div class="subtitle">Gerado em: <?php echo date('d/m/Y H:i'); ?></div>
        </div>

        <!-- Informações do Veículo -->
        <div class="section">
            <h2 class="section-title"><i class="fas fa-bus"></i> Informações do Veículo</h2>
            <div class="info-grid">
                <div class="info-card">
                    <h3>Dados Principais</h3>
                    <div class="info-item">
                        <strong>Matrícula:</strong> <?php echo htmlspecialchars($veiculo['matricula']); ?>
                    </div>
                    <div class="info-item">
                        <strong>Tipo:</strong> <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $veiculo['tipo_veiculo']))); ?>
                    </div>
                    <div class="info-item">
                        <strong>Modelo:</strong> <?php echo htmlspecialchars($veiculo['modelo'] ?? 'Não informado'); ?>
                    </div>
                    <div class="info-item">
                        <strong>Cor:</strong> <?php echo htmlspecialchars($veiculo['cor'] ?? 'Não informada'); ?>
                    </div>
                    <div class="info-item">
                        <strong>Ano de Fabricação:</strong> <?php echo htmlspecialchars($veiculo['ano_fabrico'] ?? 'Não informado'); ?>
                    </div>
                    <div class="info-item">
                        <strong>Capacidade:</strong> <?php echo htmlspecialchars($veiculo['capacidade']); ?> lugares
                    </div>
                    <div class="info-item">
                        <strong>Status:</strong> 
                        <span class="status-badge <?php echo $veiculo['status'] === 'ativo' ? 'status-active' : 'status-inactive'; ?>">
                            <?php echo $veiculo['status'] === 'ativo' ? 'Ativo' : 'Inativo'; ?>
                        </span>
                    </div>
                </div>

                <div class="info-card">
                    <h3>Equipe</h3>
                    <div class="info-item">
                        <strong>Motorista:</strong> 
                        <?php echo $veiculo['motorista_nome'] ? htmlspecialchars($veiculo['motorista_nome']) . ' (' . htmlspecialchars($veiculo['motorista_telefone'] ?? 'Sem telefone') . ')' : 'Não atribuído'; ?>
                    </div>
                    <div class="info-item">
                        <strong>Cobrador:</strong> 
                        <?php echo $veiculo['cobrador_nome'] ? htmlspecialchars($veiculo['cobrador_nome']) . ' (' . htmlspecialchars($veiculo['cobrador_telefone'] ?? 'Sem telefone') . ')' : 'Não atribuído'; ?>
                    </div>
                </div>

                <div class="info-card">
                    <h3>Proprietário</h3>
                    <div class="info-item">
                        <strong>Nome:</strong> <?php echo htmlspecialchars($veiculo['proprietario_nome']); ?>
                    </div>
                    <div class="info-item">
                        <strong>Telefone:</strong> <?php echo htmlspecialchars($veiculo['proprietario_telefone']); ?>
                    </div>
                    <div class="info-item">
                        <strong>Email:</strong> <?php echo htmlspecialchars($veiculo['proprietario_email']); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estatísticas -->
        <div class="section">
            <h2 class="section-title"><i class="fas fa-chart-bar"></i> Estatísticas</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $estatisticas['total_viagens']; ?></div>
                    <div class="stat-label">Total de Viagens</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $estatisticas['viagens_concluidas']; ?></div>
                    <div class="stat-label">Viagens Concluídas</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($receitas['total_receitas'] ?? 0, 0, ',', '.'); ?> MT</div>
                    <div class="stat-label">Receita Total</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($taxa_ocupacao_media, 1); ?>%</div>
                    <div class="stat-label">Ocupação Média</div>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-card">
                    <h3>Desempenho das Viagens</h3>
                    <div class="info-item">
                        <strong>Concluídas:</strong> <?php echo $estatisticas['viagens_concluidas']; ?>
                    </div>
                    <div class="info-item">
                        <strong>Em Andamento:</strong> <?php echo $estatisticas['viagens_andamento']; ?>
                    </div>
                    <div class="info-item">
                        <strong>Pendentes:</strong> <?php echo $estatisticas['viagens_pendentes']; ?>
                    </div>
                    <div class="info-item">
                        <strong>Canceladas:</strong> <?php echo $estatisticas['viagens_canceladas']; ?>
                    </div>
                    <div class="info-item">
                        <strong>Tempo Médio:</strong> 
                        <?php echo $estatisticas['tempo_medio_viagem'] ? number_format($estatisticas['tempo_medio_viagem'] / 60, 1) . ' horas' : 'N/A'; ?>
                    </div>
                </div>

                <div class="info-card">
                    <h3>Desempenho Financeiro</h3>
                    <div class="info-item">
                        <strong>Receita Total:</strong> <?php echo number_format($receitas['total_receitas'] ?? 0, 2, ',', '.'); ?> MT
                    </div>
                    <div class="info-item">
                        <strong>Total de Reservas:</strong> <?php echo $receitas['total_reservas'] ?? 0; ?>
                    </div>
                    <div class="info-item">
                        <strong>Preço Médio:</strong> <?php echo number_format($receitas['preco_medio'] ?? 0, 2, ',', '.'); ?> MT
                    </div>
                    <div class="info-item">
                        <strong>Taxa de Ocupação:</strong> <?php echo number_format($taxa_ocupacao_media, 1); ?>%
                    </div>
                </div>
            </div>
        </div>

        <!-- Avaliações -->
        <?php if ($avaliacoes['total_avaliacoes'] > 0): ?>
        <div class="section">
            <h2 class="section-title"><i class="fas fa-star"></i> Avaliações</h2>
            <div class="info-grid">
                <div class="info-card">
                    <h3>Resumo de Avaliações</h3>
                    <div class="info-item">
                        <strong>Total de Avaliações:</strong> <?php echo $avaliacoes['total_avaliacoes']; ?>
                    </div>
                    <div class="info-item">
                        <strong>Média de Avaliações:</strong> 
                        <?php echo number_format($avaliacoes['media_avaliacoes'], 1); ?> ⭐
                    </div>
                    <div class="rating-stars">
                        <?php
                        $media = $avaliacoes['media_avaliacoes'];
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= floor($media)) {
                                echo '<i class="fas fa-star star"></i>';
                            } elseif ($i == ceil($media) && $media - floor($media) >= 0.5) {
                                echo '<i class="fas fa-star-half-alt star"></i>';
                            } else {
                                echo '<i class="far fa-star empty-star"></i>';
                            }
                        }
                        ?>
                    </div>
                </div>

                <div class="info-card">
                    <h3>Distribuição de Avaliações</h3>
                    <div class="info-item">
                        <strong>5 Estrelas:</strong> 
                        <?php echo $avaliacoes['cinco_estrelas']; ?>
                        (<?php echo round(($avaliacoes['cinco_estrelas'] / $avaliacoes['total_avaliacoes']) * 100); ?>%)
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo ($avaliacoes['cinco_estrelas'] / $avaliacoes['total_avaliacoes']) * 100; ?>%"></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <strong>4 Estrelas:</strong> 
                        <?php echo $avaliacoes['quatro_estrelas']; ?>
                        (<?php echo round(($avaliacoes['quatro_estrelas'] / $avaliacoes['total_avaliacoes']) * 100); ?>%)
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo ($avaliacoes['quatro_estrelas'] / $avaliacoes['total_avaliacoes']) * 100; ?>%"></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <strong>3 Estrelas:</strong> 
                        <?php echo $avaliacoes['tres_estrelas']; ?>
                        (<?php echo round(($avaliacoes['tres_estrelas'] / $avaliacoes['total_avaliacoes']) * 100); ?>%)
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo ($avaliacoes['tres_estrelas'] / $avaliacoes['total_avaliacoes']) * 100; ?>%"></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <strong>2 Estrelas:</strong> 
                        <?php echo $avaliacoes['duas_estrelas']; ?>
                        (<?php echo round(($avaliacoes['duas_estrelas'] / $avaliacoes['total_avaliacoes']) * 100); ?>%)
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo ($avaliacoes['duas_estrelas'] / $avaliacoes['total_avaliacoes']) * 100; ?>%"></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <strong>1 Estrela:</strong> 
                        <?php echo $avaliacoes['uma_estrela']; ?>
                        (<?php echo round(($avaliacoes['uma_estrela'] / $avaliacoes['total_avaliacoes']) * 100); ?>%)
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo ($avaliacoes['uma_estrela'] / $avaliacoes['total_avaliacoes']) * 100; ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Últimas Viagens -->
        <div class="section">
            <h2 class="section-title"><i class="fas fa-route"></i> Últimas 10 Viagens</h2>
            <?php if ($ultimasViagens->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Rota</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th>Passageiros</th>
                        <th>Duração</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($viagem = $ultimasViagens->fetch_assoc()): 
                        $status = $viagem['status'] ?? 'pendente';
                        $badge_class = '';
                        if ($status === 'concluída') $badge_class = 'status-completed';
                        else if ($status === 'em andamento') $badge_class = 'status-active';
                        else if ($status === 'pendente') $badge_class = 'status-pending';
                        else if ($status === 'cancelada') $badge_class = 'status-inactive';
                        
                        $duracao = '';
                        if ($viagem['horario_partida'] && $viagem['horario_chegada']) {
                            $inicio = new DateTime($viagem['horario_partida']);
                            $fim = new DateTime($viagem['horario_chegada']);
                            $intervalo = $inicio->diff($fim);
                            $duracao = $intervalo->format('%hh %im');
                        }
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($viagem['nome_rota'] ?? $viagem['ponto_partida'] . ' - ' . $viagem['ponto_destino']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($viagem['horario_partida'])); ?></td>
                        <td>
                            <span class="status-badge <?php echo $badge_class; ?>">
                                <?php echo htmlspecialchars(ucfirst($status)); ?>
                            </span>
                        </td>
                        <td><?php echo $viagem['passageiros']; ?>/<?php echo $veiculo['capacidade']; ?></td>
                        <td><?php echo $duracao ?: 'N/A'; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p>Nenhuma viagem encontrada para este veículo.</p>
            <?php endif; ?>
        </div>

        <!-- Manutenções -->
        <?php if ($manutencoes->num_rows > 0): ?>
        <div class="section">
            <h2 class="section-title"><i class="fas fa-tools"></i> Histórico de Manutenções</h2>
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Tipo</th>
                        <th>Descrição</th>
                        <th>Quilometragem</th>
                        <th>Custo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($manutencao = $manutencoes->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($manutencao['data_manutencao'])); ?></td>
                        <td><?php echo htmlspecialchars($manutencao['tipo']); ?></td>
                        <td><?php echo htmlspecialchars($manutencao['descricao']); ?></td>
                        <td><?php echo number_format($manutencao['quilometragem'] ?? 0, 0, ',', '.'); ?> km</td>
                        <td><?php echo number_format($manutencao['custo'], 2, ',', '.'); ?> MT</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- Resumo -->
        <div class="section">
            <h2 class="section-title"><i class="fas fa-file-alt"></i> Resumo e Recomendações</h2>
            <div class="info-card">
                <h3>Análise do Desempenho</h3>
                <div class="info-item">
                    <strong>Status Geral:</strong> 
                    <?php
                    $status_geral = 'Bom';
                    $cor_status = 'var(--success)';
                    
                    if ($estatisticas['viagens_canceladas'] > $estatisticas['viagens_concluidas'] * 0.2) {
                        $status_geral = 'Preocupante';
                        $cor_status = 'var(--danger)';
                    } elseif ($taxa_ocupacao_media < 50) {
                        $status_geral = 'Regular';
                        $cor_status = 'var(--warning)';
                    }
                    ?>
                    <span style="color: <?php echo $cor_status; ?>; font-weight: bold;"><?php echo $status_geral; ?></span>
                </div>
                
                <?php if ($avaliacoes['total_avaliacoes'] > 0): ?>
                <div class="info-item">
                    <strong>Satisfação do Cliente:</strong> 
                    <?php
                    $satisfacao = 'Excelente';
                    $cor_satisfacao = 'var(--success)';
                    
                    if ($avaliacoes['media_avaliacoes'] < 2.5) {
                        $satisfacao = 'Baixa';
                        $cor_satisfacao = 'var(--danger)';
                    } elseif ($avaliacoes['media_avaliacoes'] < 4) {
                        $satisfacao = 'Regular';
                        $cor_satisfacao = 'var(--warning)';
                    }
                    ?>
                    <span style="color: <?php echo $cor_satisfacao; ?>; font-weight: bold;"><?php echo $satisfacao; ?></span>
                </div>
                <?php endif; ?>
                
                <h3 style="margin-top: 20px;">Recomendações</h3>
                <ul style="padding-left: 20px; margin-top: 10px;">
                    <?php if ($taxa_ocupacao_media < 60): ?>
                    <li>Considerar ajustes nas rotas ou horários para melhorar a taxa de ocupação</li>
                    <?php endif; ?>
                    
                    <?php if ($estatisticas['viagens_canceladas'] > 0): ?>
                    <li>Analisar motivos das viagens canceladas e implementar melhorias</li>
                    <?php endif; ?>
                    
                    <?php if ($avaliacoes['media_avaliacoes'] < 4 && $avaliacoes['total_avaliacoes'] > 0): ?>
                    <li>Rever qualidade do serviço com base nas avaliações dos clientes</li>
                    <?php endif; ?>
                    
                    <?php if ($manutencoes->num_rows === 0): ?>
                    <li>Agendar primeira manutenção preventiva do veículo</li>
                    <?php endif; ?>
                    
                    <li>Manter registro atualizado de todas as viagens e manutenções</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        // Função para imprimir o relatório
        function imprimirRelatorio() {
            window.print();
        }

        // Adicionar evento de teclado para impressão (Ctrl+P)
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                imprimirRelatorio();
            }
        });
    </script>
</body>
</html>