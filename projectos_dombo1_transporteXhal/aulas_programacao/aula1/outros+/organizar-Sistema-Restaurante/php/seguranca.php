<?php
// seguranca.php - Sistema de Segurança Avançado para Restaurante & Bar

/**
 * Verifica se a sessão está ativa e segura
 */
function iniciar_sessao_segura() {
    if (session_status() == PHP_SESSION_NONE) {
        // Configurações seguras para sessões
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 1);
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_samesite', 'Strict');
        
        session_start();
        
        // Regenera o ID da sessão para prevenir fixation
        if (empty($_SESSION['gerado'])) {
            session_regenerate_id(true);
            $_SESSION['gerado'] = true;
        }
    }
}

/**
 * Verifica se o usuário está logado
 */
function usuario_logado() {
    iniciar_sessao_segura();
    return isset($_SESSION['usuario_id'], $_SESSION['usuario_hash']);
}

/**
 * Verifica as credenciais do usuário
 */
function verificar_credenciais($mysqli, $email, $senha) {
    $email = $mysqli->real_escape_string(strtolower(trim($email)));
    
    // Busca usuário com prevenção contra timing attacks
    $stmt = $mysqli->prepare("SELECT id, nome, email, senha, cargo, foto_perfil, status FROM usuarios WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();
        
        // Verifica a senha com password_verify (protegido contra timing attacks)
        if (password_verify($senha, $usuario['senha'])) {
            if ($usuario['status'] === 'ativo') {
                return $usuario;
            }
            throw new Exception("Sua conta está desativada. Entre em contato com o administrador.");
        }
    }
    
    // Delay para prevenir timing attacks (mesmo quando usuário não existe)
    usleep(random_int(200000, 500000));
    return false;
}

/**
 * Verifica se o usuário tem permissão para acessar a página
 */
function verificar_acesso($cargos_permitidos = []) {
    iniciar_sessao_segura();
    
    if (!usuario_logado()) {
        $_SESSION['url_redirecionamento'] = $_SERVER['REQUEST_URI'];
        header("Location: login.php");
        exit;
    }
    
    // Verifica se o cargo do usuário está nos permitidos
    if (!empty($cargos_permitidos)) {
        if (!in_array($_SESSION['usuario_cargo'], $cargos_permitidos)) {
            registrar_tentativa_acesso_negado($_SESSION['usuario_id'], $_SERVER['REQUEST_URI']);
            header("Location: acesso-negado.php");
            exit;
        }
    }
    
    // Verifica se o hash ainda é válido (prevenção contra roubo de sessão)
    if (!validar_hash_sessao()) {
        encerrar_sessao();
        header("Location: login.php?erro=sessao");
        exit;
    }
}

/**
 * Valida o hash da sessão do usuário
 */
function validar_hash_sessao() {
    if (!isset($_SESSION['usuario_id'], $_SESSION['usuario_hash'], $_SERVER['HTTP_USER_AGENT'])) {
        return false;
    }
    
    $hash_esperado = hash('sha256', 
        $_SESSION['usuario_id'] . 
        $_SERVER['HTTP_USER_AGENT'] . 
        (isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR']) . 
        'chave_secreta_do_sistema'
    );
    
    return hash_equals($_SESSION['usuario_hash'], $hash_esperado);
}

/**
 * Registra tentativa de acesso negado
 */
function registrar_tentativa_acesso_negado($usuario_id, $url) {
    global $mysqli;
    
    $stmt = $mysqli->prepare("
        INSERT INTO logs_seguranca 
        (usuario_id, acao, ip, user_agent, url, detalhes) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $acao = "Tentativa de acesso negado";
    $ip = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $detalhes = "Tentou acessar área restrita";
    
    $stmt->bind_param("isssss", $usuario_id, $acao, $ip, $user_agent, $url, $detalhes);
    $stmt->execute();
}

/**
 * Registra atividade do usuário
 */
function registrar_alteracao($tabela, $id_registro, $valor_antigo, $valor_novo) {
    global $mysqli;
    
    $stmt = $mysqli->prepare("
        INSERT INTO logs_alteracoes 
        (usuario_id, tabela, id_registro, valor_antigo, valor_novo, ip) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $usuario_id = $_SESSION['usuario_id'];
    $ip = $_SERVER['REMOTE_ADDR'];
    
    $stmt->bind_param(
        "isisss", 
        $usuario_id, 
        $tabela, 
        $id_registro, 
        $valor_antigo, 
        $valor_novo, 
        $ip
    );
    $stmt->execute();
}

/**
 * Registra acesso do usuário
 */
function registrar_acesso() {
    global $mysqli;
    
    if (!usuario_logado()) return;
    
    $stmt = $mysqli->prepare("
        UPDATE usuarios SET 
        ultimo_login = NOW(), 
        ip_ultimo_login = ? 
        WHERE id = ?
    ");
    
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'];
    $stmt->bind_param("si", $ip, $_SESSION['usuario_id']);
    $stmt->execute();
    
    // Registra no log
    $stmt = $mysqli->prepare("
        INSERT INTO logs_acessos 
        (usuario_id, ip, user_agent) 
        VALUES (?, ?, ?)
    ");
    
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $stmt->bind_param("iss", $_SESSION['usuario_id'], $ip, $user_agent);
    $stmt->execute();
}

/**
 * Encerra a sessão do usuário
 */
function encerrar_sessao() {
    iniciar_sessao_segura();
    
    // Limpa todos os dados da sessão
    $_SESSION = [];
    
    // Se deseja matar a sessão, apague também o cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(), 
            '', 
            time() - 42000,
            $params["path"], 
            $params["domain"],
            $params["secure"], 
            $params["httponly"]
        );
    }
    
    // Destrói a sessão
    session_destroy();
}

/**
 * Gera um token CSRF
 */
function gerar_token_csrf() {
    iniciar_sessao_segura();
    
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    
    return $_SESSION['csrf_token'];
}

/**
 * Valida um token CSRF
 */
function validar_token_csrf($token) {
    iniciar_sessao_segura();
    
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        registrar_tentativa_csrf();
        return false;
    }
    
    return true;
}

/**
 * Registra tentativa de ataque CSRF
 */
function registrar_tentativa_csrf() {
    global $mysqli;
    
    $stmt = $mysqli->prepare("
        INSERT INTO logs_seguranca 
        (acao, ip, user_agent, url, detalhes) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $acao = "Tentativa de CSRF";
    $ip = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $url = $_SERVER['REQUEST_URI'] ?? '';
    $detalhes = "Token CSRF inválido ou ausente";
    
    $stmt->bind_param("sssss", $acao, $ip, $user_agent, $url, $detalhes);
    $stmt->execute();
}

/**
 * Sanitiza dados de entrada
 */
function sanitizar($dados, $tipo = 'string') {
    if (is_array($dados)) {
        return array_map('sanitizar', $dados);
    }
    
    $dados = trim($dados);
    $dados = stripslashes($dados);
    
    switch ($tipo) {
        case 'email':
            return filter_var($dados, FILTER_SANITIZE_EMAIL);
        case 'int':
            return filter_var($dados, FILTER_SANITIZE_NUMBER_INT);
        case 'float':
            return filter_var($dados, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        case 'url':
            return filter_var($dados, FILTER_SANITIZE_URL);
        case 'html':
            return htmlspecialchars($dados, ENT_QUOTES, 'UTF-8');
        default:
            return filter_var($dados, FILTER_SANITIZE_STRING, FILTER_FLAG_NO_ENCODE_QUOTES);
    }
}

/**
 * Previne XSS em saída de dados
 */
function prevenir_xss($dados) {
    if (is_array($dados)) {
        return array_map('prevenir_xss', $dados);
    }
    return htmlspecialchars($dados, ENT_QUOTES, 'UTF-8');
}

/**
 * Valida formato de email
 */
function validar_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Valida força da senha
 */
function validar_forca_senha($senha) {
    if (strlen($senha) < 8) {
        return "A senha deve ter pelo menos 8 caracteres";
    }
    
    if (!preg_match('/[A-Z]/', $senha)) {
        return "A senha deve conter pelo menos uma letra maiúscula";
    }
    
    if (!preg_match('/[a-z]/', $senha)) {
        return "A senha deve conter pelo menos uma letra minúscula";
    }
    
    if (!preg_match('/[0-9]/', $senha)) {
        return "A senha deve conter pelo menos um número";
    }
    
    if (!preg_match('/[\W]/', $senha)) {
        return "A senha deve conter pelo menos um caractere especial";
    }
    
    return true;
}

/**
 * Gera uma senha aleatória segura
 */
function gerar_senha_segura($tamanho = 12) {
    $caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()_-=+;:,.?';
    $senha = '';
    
    for ($i = 0; $i < $tamanho; $i++) {
        $senha .= $caracteres[random_int(0, strlen($caracteres) - 1)];
    }
    
    return $senha;
}

/**
 * Verifica se a requisição é AJAX
 */
function eh_ajax() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}

/**
 * Redirecionamento seguro
 */
function redirecionar($url) {
    if (!headers_sent()) {
        header("Location: " . $url);
        exit;
    } else {
        echo '<script>window.location.href="' . $url . '";</script>';
        exit;
    }
}

/**
 * Força o download de um arquivo com segurança
 */
function forcar_download($caminho_arquivo, $nome_arquivo = null) {
    if (!file_exists($caminho_arquivo)) {
        die("Arquivo não encontrado");
    }
    
    $nome_arquivo = $nome_arquivo ?: basename($caminho_arquivo);
    $tamanho = filesize($caminho_arquivo);
    $tipo = mime_content_type($caminho_arquivo);
    
    header("Content-Type: " . $tipo);
    header("Content-Disposition: attachment; filename=\"" . $nome_arquivo . "\"");
    header("Content-Length: " . $tamanho);
    header("Cache-Control: no-cache, must-revalidate");
    header("Pragma: no-cache");
    header("Expires: 0");
    
    readfile($caminho_arquivo);
    exit;
}

// Inicializa a sessão segura ao incluir o arquivo
iniciar_sessao_segura();