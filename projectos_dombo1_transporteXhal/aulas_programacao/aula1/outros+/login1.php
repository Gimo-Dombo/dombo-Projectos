<?php
session_start();
include 'php/conexao.php';

// Recupera e sanitiza os dados do formulário
$login = isset($_POST['email']) ? $mysqli->real_escape_string(trim($_POST['email'])) : '';
$senha = $_POST['senha'] ?? '';

if ($login === '' || $senha === '') {
    header("Location: login.php?erro=campos_vazios");
    exit();
}

// Busca o usuário pelo e‑mail OU nome de usuário
$sql = "SELECT * FROM usuarios WHERE email = '$login' OR usuario = '$login' LIMIT 1";
$result = $mysqli->query($sql);

if (!$result) {
    header("Location: login.php?erro=consulta_falhou");
    exit();
}

if ($user = $result->fetch_assoc()) {
    // Verifica a senha
    if (password_verify($senha, $user['senha'])) {
        // Registra presença automática do dia atual
        $uid = (int) $user['id'];
        $hoje = date('Y-m-d');
        $sqlP = "INSERT INTO presencas (usuario_id, data, status)
                 VALUES ($uid, '$hoje', 'presente')
                 ON DUPLICATE KEY UPDATE status = 'presente'";
        $mysqli->query($sqlP); // Erro não crítico, pode ser ignorado

        // Registra dados na sessão
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['cargo'] = $user['cargo'];
        $_SESSION['modo_gerente'] = $user['modo_gerente'];

        // Inserir log de login
        $id = $user['id'];
        $nome = $user['nome'];
        $acao = "Login no sistema";
        $setor = "Autenticação";
        $data_hora = date("Y-m-d H:i:s");

        $mysqli->query("INSERT INTO logs_atividade (funcionario_id, nome_funcionario, acao, setor, data_hora)
                        VALUES ('$id', '$nome', '$acao', '$setor', '$data_hora')");

        // Redireciona conforme o cargo
        $redirecionamentos = [
            'administrador' => 'organizar-Sistema-Restaurante/php/dashboards/dashboarde_admin.php',
            'patrao' => 'organizar-Sistema-Restaurante/php/dashboards/dashboard_patrao.php',
            'gerente' => 'organizar-Sistema-Restaurante/php/dashboards/dashboard_gerente.php',
            'funcionario-plus' => 'organizar-Sistema-Restaurante/php/dashboards/dashboard_funcionario_plus.php',
            'funcionario-interacao' => 'organizar-Sistema-Restaurante/php/dashboards/dashboard_funcionario_interacao.php',
            'funcionario-balcao' => 'organizar-Sistema-Restaurante/php/dashboards/dashboard_funcionario_balcao1.php',
            'outros' => 'dashboard_outros.php'
        ];

        if (isset($redirecionamentos[$user['cargo']])) {
            header("Location: " . $redirecionamentos[$user['cargo']]);
        } else {
            header("Location: login.php?erro=cargo_invalido");
        }
        exit();
    } else {
        header("Location: login.php?erro=senha_incorreta");
        exit();
    }
} else {
    header("Location: login.html?erro=usuario_nao_encontrado");
    exit();
}

// Fecha a conexão com o banco de dados
$mysqli->close();
?>