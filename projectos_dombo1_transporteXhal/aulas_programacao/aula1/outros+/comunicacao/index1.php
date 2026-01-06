<?php
session_start();
include __DIR__ . '/../php/conexao.php';
//include 'php/acesso.php'; // Inclui o arquivo de verificação de acesso      
//verificar_acesso(['funcionario', 'gerente', 'administrador']); // Verifica se o usuário tem acesso
// Verifica se a sessão já foi iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}   
// Verifica se a função já existe antes de defini-la    
if (!function_exists('verificar_acesso')) {
    function verificar_acesso($cargosPermitidos = []) {
        if (!isset($_SESSION['cargo']) || !in_array($_SESSION['cargo'], $cargosPermitidos)) {
            die("Acesso negado.");
        }
    }
}   
// Verifica se o usuário está autenticado
/* if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}   */


// Verifica se o usuário está autenticado
/* if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Usuário não autenticado']);
    exit;
}  

// Obtém o valor a ser buscado
$valor_busca = $_GET['valor'] ?? '';

if (!$valor_busca) {
    echo json_encode(['error' => 'Nenhum valor fornecido']);
    exit;
}   */

// Escapa o valor para evitar SQL injection
$valor_busca = $mysqli->real_escape_string($valor_busca) ?? '';

// Consulta ao banco de dados
$sql = "SELECT id, nome, email FROM usuarios WHERE nome LIKE '%$valor_busca%'";
$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    $dados = [];
    while ($row = $result->fetch_assoc()) {
        $dados[] = $row;
    }
    echo json_encode(['success' => true, 'data' => $dados]);
} else {
    echo json_encode(['error' => 'Nenhum resultado encontrado']);
}



include 'header.php';
?>

<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h5>Funcionários Online</h5>
            </div>
            <div class="card-body" id="online-users">
                <!-- Lista de usuários online será carregada via AJAX -->
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5>Lives Ativas</h5>
            </div>
            <div class="card-body" id="active-lives">
                <!-- Lista de lives ativas será carregada via AJAX -->
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h5>Bem-vindo, <?php echo $_SESSION['nome']; ?></h5>
            </div>
            <div class="card-body">
                <p>Selecione uma conversa ou inicie uma live para começar a comunicação.</p>
                <div class="d-grid gap-2">
                    <a href="conversas.php" class="btn btn-primary">Ver Conversas</a>
                    <a href="live.php" class="btn btn-success">Iniciar Live</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Carrega usuários online
    function loadOnlineUsers() {
        $.ajax({
            url: 'api/usuarios.php?action=online',
            method: 'GET',
            success: function(data) {
                $('#online-users').html(data);
            }
        });
    }
    
    // Carrega lives ativas
    function loadActiveLives() {
        $.ajax({
            url: 'api/lives.php?action=active',
            method: 'GET',
            success: function(data) {
                $('#active-lives').html(data);
            }
        });
    }
    
    // Carrega inicialmente
    loadOnlineUsers();
    loadActiveLives();
    
    // Atualiza a cada 30 segundos
    setInterval(loadOnlineUsers, 30000);
    setInterval(loadActiveLives, 30000);
});
</script>

<?php include 'footer.php'; ?>