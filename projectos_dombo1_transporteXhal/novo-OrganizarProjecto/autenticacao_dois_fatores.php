<?php
include 'database.php';
session_start();

// Verificar se o usuário está no processo de autenticação de dois fatores
if (!isset($_SESSION['auth_temp'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['auth_temp'];
$error = '';

// Processar o código de verificação
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = filter_input(INPUT_POST, 'codigo', FILTER_SANITIZE_STRING);
    
    if (empty($codigo)) {
        $error = "Por favor, insira o código de verificação.";
    } else {
        // Verificar se o código está correto e não expirou
        $sql = "SELECT id, codigo_verificacao, data_expiracao_codigo 
                FROM usuarios 
                WHERE id = ? AND codigo_verificacao = ? AND data_expiracao_codigo > NOW()";
        
        $stmt = mysqli_prepare($conn, $sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "is", $user['id'], $codigo);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if ($result && mysqli_num_rows($result) > 0) {
                // Código válido - completar o processo de login
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['nome'] = $user['nome'];
                $_SESSION['tipo_usuario'] = $user['tipo_usuario'];
                $_SESSION['foto_perfil'] = $user['foto_perfil'] ?? 'imagens/default-profile.jpg';
                $_SESSION['login_time'] = time();
                
                // Limpar código de verificação após uso bem-sucedido
                $sql_clear = "UPDATE usuarios SET codigo_verificacao = NULL, data_expiracao_codigo = NULL WHERE id = ?";
                $stmt_clear = mysqli_prepare($conn, $sql_clear);
                if ($stmt_clear) {
                    mysqli_stmt_bind_param($stmt_clear, "i", $user['id']);
                    mysqli_stmt_execute($stmt_clear);
                }
                
                // Registrar login bem-sucedido
                registrar_login($conn, $user['id'], true, $_SERVER['REMOTE_ADDR']);
                
                // Limpar autenticação temporária
                unset($_SESSION['auth_temp']);
                
                // Redirecionar para dashboard apropriado
                header('Location: ' . determinar_redirecionamento($user['tipo_usuario']));
                exit();
            } else {
                $error = "Código inválido ou expirado.";
                
                // Registrar tentativa falha
                registrar_login($conn, $user['id'], false, $_SERVER['REMOTE_ADDR'], "2FA falhou");
            }
        } else {
            $error = "Erro no sistema. Tente novamente mais tarde.";
        }
    }
}

// Função para determinar redirecionamento com base no tipo de usuário
function determinar_redirecionamento($tipo_usuario) {
    switch ($tipo_usuario) {
        case 'admin':
            return 'admin_dashboard.php';
        case 'proprietario':
            return 'proprietario_dashboard.php';
        case 'motorista':
            return 'motorista_dashboard.php';
        case 'cobrador':
            return 'cobrador_dashboard.php';
        case 'passageiro':
            return 'passageiro_dashboard.php';
        default:
            return 'dashboard.php';
    }
}

// Função para registrar tentativas de login
function registrar_login($conn, $usuario_id, $sucesso, $ip, $detalhes = '') {
    $sql = "INSERT INTO registros_login (usuario_id, sucesso, endereco_ip, user_agent, detalhes) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) {
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $sucesso_int = $sucesso ? 1 : 0;
        
        mysqli_stmt_bind_param($stmt, "iisss", $usuario_id, $sucesso_int, $ip, $user_agent, $detalhes);
        mysqli_stmt_execute($stmt);
    }
}

// Se necessário, gerar e enviar um novo código
if (!isset($_SESSION['codigo_enviado'])) {
    // Gerar código de 6 dígitos
    $novo_codigo = sprintf("%06d", mt_rand(0, 999999));
    $expiracao = date('Y-m-d H:i:s', time() + (10 * 60)); // 10 minutos para expirar
    
    // Salvar no banco de dados
    $sql_update = "UPDATE usuarios SET codigo_verificacao = ?, data_expiracao_codigo = ? WHERE id = ?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    
    if ($stmt_update) {
        mysqli_stmt_bind_param($stmt_update, "ssi", $novo_codigo, $expiracao, $user['id']);
        mysqli_stmt_execute($stmt_update);
        
        // Aqui você implementaria o envio do código por email ou SMS
        // send_2fa_code($user['email'], $novo_codigo);
        // ou
        // send_sms($user['telefone'], $novo_codigo);
        
        $_SESSION['codigo_enviado'] = true;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação em Dois Fatores - Sistema de Transportes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a4b8c;
            --secondary-color: #2d68b2;
            --accent-color: #3a7bd5;
            --light-color: #e6f0ff;
            --dark-color: #0f2e56;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --gradient-primary: linear-gradient(135deg, var(--primary-color), var(--dark-color));
            --gradient-secondary: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        body {
            background: var(--gradient-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .auth-container {
            background: white;
            border-radius: 15px;
            box-shadow: var(--shadow);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
            transition: var(--transition);
        }

        .auth-header {
            background: var(--gradient-secondary);
            color: white;
            padding: 25px;
            text-align: center;
        }

        .auth-header h1 {
            margin: 0;
            font-weight: 700;
            font-size: 1.8rem;
        }

        .auth-header p {
            margin: 10px 0 0;
            opacity: 0.9;
        }

        .auth-body {
            padding: 25px;
        }

        .code-inputs {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .code-input {
            width: 50px;
            height: 60px;
            text-align: center;
            font-size: 1.5rem;
            border: 2px solid #e1e5eb;
            border-radius: 8px;
            transition: var(--transition);
        }

        .code-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(26, 75, 140, 0.25);
            outline: none;
        }

        .btn-verify {
            background: var(--gradient-primary);
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            transition: var(--transition);
            width: 100%;
        }

        .btn-verify:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(26, 75, 140, 0.3);
        }

        .auth-links {
            display: flex;
            justify-content: center;
            margin-top: 1.5rem;
        }

        .auth-links a {
            color: var(--primary-color);
            text-decoration: none;
            transition: var(--transition);
        }

        .auth-links a:hover {
            color: var(--dark-color);
            text-decoration: underline;
        }

        .security-info {
            background-color: var(--light-color);
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            font-size: 0.85rem;
            color: var(--dark-color);
        }

        .security-info i {
            color: var(--primary-color);
            margin-right: 8px;
        }

        .countdown {
            text-align: center;
            margin-top: 10px;
            font-size: 0.9rem;
            color: #6c757d;
        }

        @media (max-width: 576px) {
            .auth-container {
                margin: 0 10px;
            }
            
            .code-input {
                width: 40px;
                height: 50px;
                font-size: 1.2rem;
            }
        }

        /* Animações */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        .shake {
            animation: shake 0.5s;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <h1><i class="fas fa-shield-alt"></i> Verificação em Dois Fatores</h1>
            <p>Digite o código enviado para você</p>
        </div>

        <div class="auth-body">
            <?php if (isset($error) && !empty($error)): ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <div><?= htmlspecialchars($error); ?></div>
                </div>
            <?php endif; ?>

            <div class="alert alert-info d-flex align-items-center" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                <div>Enviamos um código de 6 dígitos para o seu email ou telefone.</div>
            </div>

            <form action="" method="POST" id="authForm">
                <div class="mb-3">
                    <label for="code" class="form-label">Código de Verificação</label>
                    <input type="text" class="form-control form-control-lg text-center" 
                           id="code" name="codigo" placeholder="000000" required 
                           maxlength="6" pattern="[0-9]{6}" title="Digite o código de 6 dígitos">
                    <div class="form-text">Insira o código de 6 dígitos que você recebeu.</div>
                </div>

                <button type="submit" class="btn btn-verify mb-3">
                    <i class="fas fa-check-circle me-2"></i> Verificar
                </button>
            </form>

            <div class="countdown" id="countdown">
                O código expira em: <span id="timer">10:00</span>
            </div>

            <div class="auth-links">
                <a href="#" id="resendCode">
                    <i class="fas fa-redo me-1"></i> Reenviar código
                </a>
            </div>

            <div class="security-info">
                <div><i class="fas fa-shield-alt"></i> Verificação adicional de segurança</div>
                <div><i class="fas fa-lock"></i> Protegendo sua conta contra acesso não autorizado</div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Focar no campo de código ao carregar a página
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('code').focus();
            
            // Iniciar contagem regressiva (10 minutos)
            startTimer(10 * 60, document.getElementById('timer'));
        });

        // Adicionar efeito de shake em caso de erro
        <?php if (isset($error) && !empty($error)): ?>
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.getElementById('authForm');
                form.classList.add('shake');
                
                setTimeout(() => {
                    form.classList.remove('shake');
                }, 500);
            });
        <?php endif; ?>

        // Prevenir múltiplos cliques no botão de submit
        document.getElementById('authForm').addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Verificando...';
        });

        // Função para contagem regressiva
        function startTimer(duration, display) {
            let timer = duration, minutes, seconds;
            const interval = setInterval(function () {
                minutes = parseInt(timer / 60, 10);
                seconds = parseInt(timer % 60, 10);

                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                display.textContent = minutes + ":" + seconds;

                if (--timer < 0) {
                    clearInterval(interval);
                    display.textContent = "Expirado";
                    display.classList.add('text-danger');
                    
                    // Desabilitar o botão de verificação
                    const verifyBtn = document.querySelector('.btn-verify');
                    verifyBtn.disabled = true;
                    verifyBtn.textContent = 'Código Expirado';
                }
            }, 1000);
        }

        // Reenviar código
        document.getElementById('resendCode').addEventListener('click', function(e) {
            e.preventDefault();
            
            // Mostrar indicador de carregamento
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Enviando...';
            
            // Simular requisição AJAX para reenviar o código
            fetch('reenviar_codigo.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'user_id=<?= $user['id'] ?>'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Código reenviado com sucesso!');
                    // Reiniciar o temporizador
                    startTimer(10 * 60, document.getElementById('timer'));
                    // Reativar o botão se estava desativado
                    const verifyBtn = document.querySelector('.btn-verify');
                    verifyBtn.disabled = false;
                    verifyBtn.innerHTML = '<i class="fas fa-check-circle me-2"></i> Verificar';
                } else {
                    alert('Erro ao reenviar o código. Tente novamente.');
                }
                
                // Restaurar o link de reenvio
                this.innerHTML = '<i class="fas fa-redo me-1"></i> Reenviar código';
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao reenviar o código. Tente novamente.');
                this.innerHTML = '<i class="fas fa-redo me-1"></i> Reenviar código';
            });
        });

        // Auto avançar entre campos de código (para a versão com inputs separados)
        function autoTab(current, nextFieldID) {
            if (current.value.length >= current.maxLength) {
                document.getElementById(nextFieldID).focus();
            }
        }
    </script>
</body>
</html>