<?php
session_start();
include 'php/conexao.php';

// Recupera e sanitiza os dados do formulário
$login = isset($_POST['email']) 
    ? $mysqli->real_escape_string(trim($_POST['email'])) 
    : '';
$senha = $_POST['senha'] ?? '';

if ($login === '' || $senha === '') {
    die("Preencha e‑mail ou nome de usuário e a senha.");
}

// Busca o usuário pelo e‑mail OU nome de usuário
$sql    = "SELECT * FROM usuarios WHERE email = '$login' OR usuario = '$login' LIMIT 1";
$result = $mysqli->query($sql);

if (!$result) {
    die("Erro na consulta de usuário: " . $mysqli->error);
}

if ($user = $result->fetch_assoc()) {
    // Verifica a senha
    if (password_verify($senha, $user['senha'])) {

        // Marca presença automática do dia atual
        $uid  = (int) $user['id'];
        $hoje = date('Y-m-d');
        $sqlP = "
          INSERT INTO presencas (usuario_id, data, status)
          VALUES ($uid, '$hoje', 'presente')
          ON DUPLICATE KEY UPDATE status = 'presente'
        ";
        // Se desejar, trate o erro:
        if (! $mysqli->query($sqlP)) {
            // erro não crítico, apenas logue ou ignore
        }

        // Registra dados na sessão
        $_SESSION['usuario_id']   = $user['id'];
        $_SESSION['cargo']        = $user['cargo'];
        $_SESSION['modo_gerente'] = $user['modo_gerente'];

        // Redireciona conforme o cargo
        switch ($user['cargo']) {
            case 'administrador':
                header("Location: dashboard_admin.php");
                break;
            case 'patrao':
                header("Location: dashboard_patrao1a.php");
                break;
            case 'gerente':
            case 'funcionario-plus':
                header("Location: dashboard_gerente111atualizado.php");
                break;
            case 'funcionario-interacao':
                header("Location: dashboard_funcionario.php");
                break;
            case 'funcionario-balcao':
                header("Location: dashboard_funcionario_balcao.php");
                break;
            default:
                die("Cargo inválido.");
        }
        exit;
    } else {
        die("Senha incorreta.");
    }
} else {
    die("Usuário não encontrado.");
}

if ($result->num_rows > 0) {
    $dados = $result->fetch_assoc();

    $_SESSION['id_funcionario'] = $dados['id'];
    $_SESSION['nome_funcionario'] = $dados['nome'];
    $_SESSION['cargo'] = $dados['cargo'];

    // Inserir log de login
    $id = $dados['id'];
    $nome = $dados['nome'];
    $acao = "Login no sistema";
    $setor = "Autenticação";
    $data_hora = date("Y-m-d H:i:s");

    $mysqli->query("INSERT INTO logs_atividade (funcionario_id, nome_funcionario, acao, setor, data_hora)
                    VALUES ('$id', '$nome', '$acao', '$setor', '$data_hora')");

    header("Location: dashboard.php"); // redireciona para o painel
    exit();
}
else {
    die("Usuário não encontrado.");
}
// Fecha a conexão com o banco de dados
$mysqli->close();
// header("Location: login.php?erro=1"); // redireciona para a página de login com erro
// exit();
// } else {
//     // Se o login falhar, redireciona para a página de login com erro
//     header("Location: login.php?erro=1");
//     exit();
// }


?>
