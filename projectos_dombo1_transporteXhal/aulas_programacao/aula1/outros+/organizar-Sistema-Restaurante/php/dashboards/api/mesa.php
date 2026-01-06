<?php
declare(strict_types=1);

/**
 * Dashboard de Gestão de Mesas
 * 
 * @package SistemaRestaurante
 * @author Dombo Dev
 * @version 1.0.0
 */

// =============================================
// CONFIGURAÇÕES INICIAIS E SEGURANÇA
// =============================================
session_start();

// Headers de segurança
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Constantes do sistema
define('STATUS_MESAS', ['livre', 'ocupada', 'reservada']);

// =============================================
// AUTOLOAD E DEPENDÊNCIAS
// =============================================
require __DIR__ . '/../../../../php/conexao.php';
require_once __DIR__ . '/../patrao/funcoes.php';

// =============================================
// VERIFICAÇÃO DE AUTENTICAÇÃO
// =============================================
if (!isset($_SESSION['usuario_id'])) {
    header("Location: /login.php");
    exit();
}

// =============================================
// MANIPULAÇÃO DE ERROS
// =============================================
set_error_handler(function($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

// =============================================
// LÓGICA PRINCIPAL
// =============================================
try {
    // Gerar token CSRF
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    // Buscar dados
    $mesas = buscarMesas($mysqli);
    $estatisticas = calcularEstatisticasMesas($mysqli);
    $localizacoes = obterLocalizacoesDisponiveis($mysqli);

} catch (Exception $e) {
    error_log('[' . date('Y-m-d H:i:s') . '] Erro em mesas.php: ' . $e->getMessage());
    die("Ocorreu um erro ao carregar os dados. Por favor, tente novamente mais tarde.");
}

// =============================================
// FUNÇÕES DO SISTEMA
// =============================================

/**
 * Busca mesas ativas no banco de dados
 * 
 * @param mysqli $mysqli Conexão com o banco
 * @return array Lista de mesas
 */
function buscarMesas(mysqli $mysqli): array {
    $query = "SELECT m.*, c.nome AS cliente_nome 
              FROM mesas m 
              LEFT JOIN clientes c ON m.cliente_id = c.id 
              WHERE m.ativa = 1 
              ORDER BY m.numero ASC";
    
    $stmt = $mysqli->prepare($query) or throw new RuntimeException("Erro ao preparar consulta: " . $mysqli->error);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $mesas = [];
    while ($row = $result->fetch_assoc()) {
        $mesas[] = $row;
    }
    
    $stmt->close();
    return $mesas;
}

/**
 * Calcula estatísticas das mesas
 * 
 * @param mysqli $mysqli Conexão com o banco
 * @return array Estatísticas
 */
function calcularEstatisticasMesas(mysqli $mysqli): array {
    $query = "SELECT 
              COUNT(*) as total,
              SUM(CASE WHEN status = 'ocupada' THEN 1 ELSE 0 END) as ocupadas,
              SUM(CASE WHEN status = 'reservada' THEN 1 ELSE 0 END) as reservadas,
              SUM(CASE WHEN status = 'livre' THEN 1 ELSE 0 END) as livres
              FROM mesas
              WHERE ativa = 1";
    
    $stmt = $mysqli->prepare($query) or throw new RuntimeException("Erro ao preparar consulta: " . $mysqli->error);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $defaultStats = [
        'total' => 0,
        'ocupadas' => 0,
        'reservadas' => 0,
        'livres' => 0
    ];
    
    if ($row = $result->fetch_assoc()) {
        return array_merge($defaultStats, $row);
    }
    
    return $defaultStats;
}

/**
 * Obtém localizações disponíveis
 * 
 * @param mysqli $mysqli Conexão com o banco
 * @return array Localizações
 */
function obterLocalizacoesDisponiveis(mysqli $mysqli): array {
    $query = "SELECT DISTINCT localizacao FROM mesas 
              WHERE localizacao IS NOT NULL AND localizacao != '' 
              ORDER BY localizacao";
    
    $stmt = $mysqli->prepare($query) or throw new RuntimeException("Erro ao preparar consulta: " . $mysqli->error);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $localizacoes = [];
    while ($row = $result->fetch_assoc()) {
        $localizacoes[] = $row['localizacao'];
    }
    
    return $localizacoes;
}

/**
 * Escapa dados para saída HTML
 * 
 * @param mixed $data Dados a serem escapados
 * @return string Dados escapados
 */
function escape($data): string {
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}

// =============================================
// VIEW/TEMPLATE
// =============================================
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Mesas - Dashboard</title>
    
    <!-- Favicon -->
    <link rel="icon" href="/assets/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="./../../css/mesas.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>

/* =============================================
   VARIÁVEIS E CONFIGURAÇÕES GLOBAIS
   ============================================= */
:root {
  --primary-color: #3498db;
  --secondary-color: #2ecc71;
  --danger-color: #e74c3c;
  --warning-color: #f39c12;
  --info-color: #1abc9c;
  --dark-color: #2c3e50;
  --light-color: #ecf0f1;
  --text-color: #333;
  --text-light: #fff;
  --border-radius: 8px;
  --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  --transition: all 0.3s ease;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
  background-color: #f5f7fa;
  color: var(--text-color);
  line-height: 1.6;
}

/* =============================================
   LAYOUT PRINCIPAL
   ============================================= */
.dashboard {
  display: grid;
  grid-template-columns: 250px 1fr;
  min-height: 100vh;
}

.container {
  padding: 2rem;
  width: 100%;
  max-width: 1400px;
  margin: 0 auto;
}

/* =============================================
   CARDS E SEÇÕES
   ============================================= */
.card {
  background: white;
  border-radius: var(--border-radius);
  box-shadow: var(--box-shadow);
  margin-bottom: 2rem;
  overflow: hidden;
}

.card-header {
  padding: 1.5rem;
  border-bottom: 1px solid #eee;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 1rem;
}

.card-header h2 {
  font-size: 1.5rem;
  color: var(--dark-color);
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.card-body {
  padding: 1.5rem;
}

.card-footer {
  padding: 1rem 1.5rem;
  border-top: 1px solid #eee;
  display: flex;
  justify-content: space-between;
}

/* =============================================
   GRADE DE MESAS
   ============================================= */
.tables-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 1.5rem;
  margin-top: 1.5rem;
}

.table-item {
  border-radius: var(--border-radius);
  overflow: hidden;
  box-shadow: var(--box-shadow);
  transition: var(--transition);
  display: flex;
  flex-direction: column;
}

.table-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

/* Status das mesas */
.table-item.status-livre {
  border-left: 4px solid var(--secondary-color);
}

.table-item.status-ocupada {
  border-left: 4px solid var(--danger-color);
}

.table-item.status-reservada {
  border-left: 4px solid var(--warning-color);
}

.table-header {
  padding: 1rem;
  background-color: var(--light-color);
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.table-number {
  font-size: 1.8rem;
  font-weight: bold;
  color: var(--dark-color);
}

.table-status-badge {
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 600;
  text-transform: uppercase;
}

.status-livre .table-status-badge {
  background-color: var(--secondary-color);
  color: white;
}

.status-ocupada .table-status-badge {
  background-color: var(--danger-color);
  color: white;
}

.status-reservada .table-status-badge {
  background-color: var(--warning-color);
  color: white;
}

.table-info {
  padding: 1rem;
  flex-grow: 1;
}

.table-client-info,
.table-time-info,
.table-meta span {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-bottom: 0.5rem;
}

.table-meta {
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
  font-size: 0.9rem;
  color: #666;
}

.table-meta span {
  margin-bottom: 0;
}

.table-actions {
  padding: 1rem;
  display: flex;
  gap: 0.5rem;
  border-top: 1px solid #eee;
  justify-content: flex-end;
}

/* =============================================
   CONTROLES E FORMULÁRIOS
   ============================================= */
.tables-controls {
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.search-box {
  position: relative;
  flex-grow: 1;
  max-width: 400px;
}

.search-box input {
  width: 100%;
  padding: 0.75rem 1rem 0.75rem 2.5rem;
  border: 1px solid #ddd;
  border-radius: var(--border-radius);
  font-size: 1rem;
}

.search-icon {
  position: absolute;
  left: 1rem;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  color: #777;
  cursor: pointer;
}

.btn-group {
  display: flex;
  gap: 0.5rem;
}

.btn {
  padding: 0.75rem 1.5rem;
  border: none;
  border-radius: var(--border-radius);
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition);
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
}

.btn-sm {
  padding: 0.5rem 1rem;
  font-size: 0.9rem;
}

.btn-primary {
  background-color: var(--primary-color);
  color: white;
}

.btn-primary:hover {
  background-color: #2980b9;
}

.btn-secondary {
  background-color: #bdc3c7;
  color: var(--text-color);
}

.btn-secondary:hover {
  background-color: #95a5a6;
}

.btn-success {
  background-color: var(--secondary-color);
  color: white;
}

.btn-success:hover {
  background-color: #27ae60;
}

.btn-danger {
  background-color: var(--danger-color);
  color: white;
}

.btn-danger:hover {
  background-color: #c0392b;
}

.btn-warning {
  background-color: var(--warning-color);
  color: white;
}

.btn-warning:hover {
  background-color: #d35400;
}

.btn-info {
  background-color: var(--info-color);
  color: white;
}

.btn-info:hover {
  background-color: #16a085;
}

.btn-link {
  background: none;
  color: var(--primary-color);
  text-decoration: underline;
  padding: 0;
}

.btn-link:hover {
  color: #2980b9;
}

/* =============================================
   BADGES E INDICADORES
   ============================================= */
.badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  border-radius: 20px;
  font-size: 0.9rem;
  font-weight: 600;
}

.bg-primary {
  background-color: var(--primary-color);
  color: white;
}

.bg-danger {
  background-color: var(--danger-color);
  color: white;
}

.bg-warning {
  background-color: var(--warning-color);
  color: white;
}

.bg-success {
  background-color: var(--secondary-color);
  color: white;
}

.header-badges {
  display: flex;
  gap: 0.75rem;
}

/* =============================================
   ESTADO VAZIO
   ============================================= */
.empty-state {
  grid-column: 1 / -1;
  text-align: center;
  padding: 3rem;
  color: #777;
}

.empty-state i {
  font-size: 3rem;
  margin-bottom: 1rem;
  color: #bdc3c7;
}

.empty-state p {
  margin-bottom: 1.5rem;
  font-size: 1.1rem;
}

/* =============================================
   RESPONSIVIDADE
   ============================================= */
@media (max-width: 992px) {
  .dashboard {
    grid-template-columns: 1fr;
  }
  
  .tables-grid {
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  }
}

@media (max-width: 768px) {
  .container {
    padding: 1rem;
  }
  
  .card-header {
    flex-direction: column;
    align-items: flex-start;
  }
  
  .header-badges {
    width: 100%;
    justify-content: space-between;
  }
  
  .tables-controls {
    flex-direction: column;
  }
  
  .search-box {
    max-width: 100%;
  }
}

@media (max-width: 480px) {
  .tables-grid {
    grid-template-columns: 1fr;
  }
  
  .table-meta {
    flex-direction: column;
    gap: 0.5rem;
  }
  
  .table-actions {
    justify-content: center;
    flex-wrap: wrap;
  }
}

    </style>

</head>
<body class="dashboard">
    <!-- Barra de Navegação -->
    <?php include __DIR__ . '/../includes/header.php'; ?>
    
    <!-- Conteúdo Principal -->
    <main class="container">
        <section class="card tables-card">
            <div class="card-header">
                <h2>
                    <i class="fas fa-chair"></i> 
                    Status das Mesas
                    <span class="badge bg-primary"><?= escape($estatisticas['total'] ?? count($mesas)) ?></span>
                </h2>
                
                <div class="header-badges">
    <span class="badge bg-danger" title="Mesas ocupadas">
        <i class="fas fa-user-clock"></i>
        <?= escape($estatisticas['ocupadas'] ?? 0) ?>
    </span>
    <span class="badge bg-warning" title="Mesas reservadas">
        <i class="fas fa-calendar-check"></i>
        <?= escape($estatisticas['reservadas'] ?? 0) ?>
    </span>
    <span class="badge bg-success" title="Mesas livres">
        <i class="fas fa-check-circle"></i>
        <?= escape($estatisticas['livres'] ?? 0) ?>
    </span>
</div>
            </div>
            
            <div class="card-body">
                <div class="tables-controls">
                    <div class="search-box">
                        <input type="search" id="tableSearch" placeholder="Buscar mesa..." aria-label="Buscar mesa">
                        <button type="button" class="search-icon" aria-label="Buscar">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    
                    <div class="btn-group">
                        <button class="btn btn-primary" id="addTableBtn">
                            <i class="fas fa-plus"></i> Adicionar Mesa
                        </button>
                        <button class="btn btn-secondary" id="refreshTablesBtn" title="Atualizar">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Lista de Mesas -->
                <div class="tables-grid">
                    <?php if (empty($mesas)): ?>
                        <div class="empty-state">
                            <i class="fas fa-table"></i>
                            <p>Nenhuma mesa cadastrada</p>
                            <button class="btn btn-primary" id="addFirstTableBtn">
                                <i class="fas fa-plus"></i> Adicionar Primeira Mesa
                            </button>
                        </div>
                    <?php else: ?>
                        <?php foreach ($mesas as $mesa): ?>
                            <div class="table-item status-<?= escape($mesa['status']) ?>" 
                                 data-id="<?= escape($mesa['id']) ?>">
                                <div class="table-header">
                                    <div class="table-number">
                                        <?= escape($mesa['numero']) ?>
                                    </div>
                                    <div class="table-status-badge">
                                        <?= ucfirst(escape($mesa['status'])) ?>
                                    </div>
                                </div>
                                
                                <div class="table-info">
                                    <?php if (in_array($mesa['status'], ['ocupada', 'reservada'])): ?>
                                        <div class="table-client-info">
                                            <i class="fas fa-user"></i>
                                            <span><?= escape($mesa['cliente_nome'] ?? 'Sem nome') ?></span>
                                        </div>
                                        <div class="table-time-info">
                                            <i class="far fa-clock"></i>
                                            <span>
                                                <?= date('H:i', strtotime($mesa['hora_ocupacao'] ?? $mesa['hora_reserva'])) ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="table-meta">
                                        <span>
                                            <i class="fas fa-users"></i>
                                            <?= escape($mesa['capacidade']) ?>
                                        </span>
                                        <span>
                                            <i class="fas fa-map-marker-alt"></i>
                                            <?= escape($mesa['localizacao'] ?? 'Não especificada') ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="table-actions">
                                    <?php if ($mesa['status'] === 'ocupada'): ?>
                                        <button class="btn btn-sm btn-success btn-free-table" data-table="<?= escape($mesa['id']) ?>">
                                            <i class="fas fa-door-open"></i>
                                        </button>
                                    <?php elseif ($mesa['status'] === 'reservada'): ?>
                                        <button class="btn btn-sm btn-success btn-confirm-reservation" data-table="<?= escape($mesa['id']) ?>">
                                            <i class="fas fa-user-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger btn-cancel-reservation" data-table="<?= escape($mesa['id']) ?>">
                                            <i class="fas fa-calendar-times"></i>
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-primary btn-occupy-table" data-table="<?= escape($mesa['id']) ?>">
                                            <i class="fas fa-user-plus"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning btn-reserve-table" data-table="<?= escape($mesa['id']) ?>">
                                            <i class="fas fa-calendar-plus"></i>
                                        </button>
                                    <?php endif; ?>
                                    
                                    <button class="btn btn-sm btn-info btn-edit-table" data-table="<?= escape($mesa['id']) ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <button class="btn btn-sm btn-secondary btn-table-details" data-table="<?= escape($mesa['id']) ?>">
                                        <i class="fas fa-info-circle"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card-footer">
                <a href="/patrao/mesas/gerenciamento" class="btn btn-link">
                    <i class="fas fa-cog"></i> Gerenciamento Completo
                </a>
                <button class="btn btn-link" id="exportTablesBtn">
                    <i class="fas fa-file-export"></i> Exportar Dados
                </button>
            </div>
        </section>
    </main>

    <!-- Modais -->
   

    <!-- JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="./../../js/mesas2.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        Mesas.init({
            apiUrl: '/api/mesas',
            csrfToken: '<?= escape($_SESSION['csrf_token']) ?>'
        });
    });
    </script>
</body>
</html>