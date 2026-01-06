<?php
session_start();

// Verificar se a sessão está ativa e se o usuário está logado
if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id'])) {
    // Destruir sessão inválida por segurança
    session_unset();
    session_destroy();
    
    // Redirecionar para login com parâmetro de sessão expirada
    header('Location: index01.php?error=session_expired');
    exit();
}

// Validar e sanitizar o tipo de usuário
$tipos_validos = ['admin', 'motorista', 'passageiro'];
$tipo_usuario = $_SESSION['tipo_usuario'] ?? '';

// Verificar se o tipo de usuário é válido
if (!in_array($tipo_usuario, $tipos_validos)) {
    // Registrar evento suspeito (em um sistema real, isso iria para logs)
    error_log("Tipo de usuário inválido detectado: " . $tipo_usuario . " para o usuário ID: " . $_SESSION['usuario_id']);
    
    // Redirecionar para página genérica com mensagem de erro
    header('Location: index01.php?error=invalid_user_type');
    exit();
}

// Mapeamento de redirecionamentos por tipo de usuário
$redirect_map = [
    'admin' => 'dashboard_admin.php',
    'motorista' => 'dashboard_motorista.php',
    'passageiro' => 'dashboard_passageiro4.php'
];

// Verificar se o arquivo de destino existe
$redirect_page = $redirect_map[$tipo_usuario];
if (!file_exists($redirect_page)) {
    // Em caso de página não encontrada, redirecionar para página de erro
    header('Location: error.php?code=404&message=Dashboard page not found');
    exit();
}

// Registrar o redirecionamento (para auditoria)
$_SESSION['last_redirect'] = time();

// Redirecionar para o dashboard apropriado
header('Location: ' . $redirect_page);
exit();
?>