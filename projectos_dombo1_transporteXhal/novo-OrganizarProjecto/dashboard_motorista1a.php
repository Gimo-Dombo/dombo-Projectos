<?php
session_start();
require_once 'database.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] !== 'motorista') {
    header('Location: login22.php');
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

$sqlMotorista = "SELECT u.id, u.nome, u.nome_utilizador, u.data_nascimento, u.tipo_carta, 
                 m.data_aquisicao_carta, m.local_aquisicao_carta, m.ano_inicio_transporte, 
                 m.bairro, m.terminal_partida, m.terminal_destino, m.foto_perfil, 
                 v.modelo AS modelo_viatura, v.matricula AS matricula_viatura
                 FROM usuarios u 
                 LEFT JOIN motoristas m ON u.id = m.usuario_id
                 LEFT JOIN viaturas v ON m.viatura_id = v.id
                 WHERE u.id = $usuario_id";
$resultMotorista = $conn->query($sqlMotorista);

if (!$resultMotorista || $resultMotorista->num_rows === 0) {
    die("Dados do motorista não encontrados.");
}

$motorista = $resultMotorista->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bairro = mysqli_real_escape_string($conn, $_POST['bairro']);
    $terminal_partida = mysqli_real_escape_string($conn, $_POST['terminal_partida']);
    $terminal_destino = mysqli_real_escape_string($conn, $_POST['terminal_destino']);

    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $foto_tmp = $_FILES['foto_perfil']['tmp_name'];
        $foto_nome = uniqid() . '-' . basename($_FILES['foto_perfil']['name']);
        $caminho_foto = 'uploads/' . $foto_nome;

        if (move_uploaded_file($foto_tmp, $caminho_foto)) {
            $motorista['foto_perfil'] = $caminho_foto;
            $updateFoto = "UPDATE motoristas SET foto_perfil = '$caminho_foto' WHERE usuario_id = $usuario_id";
            $conn->query($updateFoto);
        }
    }

    $updateMotorista = "UPDATE motoristas 
                        SET bairro = '$bairro', terminal_partida = '$terminal_partida', terminal_destino = '$terminal_destino' 
                        WHERE usuario_id = $usuario_id";
    if ($conn->query($updateMotorista)) {
        $motorista['bairro'] = $bairro;
        $motorista['terminal_partida'] = $terminal_partida;
        $motorista['terminal_destino'] = $terminal_destino;
        $mensagem = "Dados atualizados com sucesso!";
    } else {
        $mensagem = "Erro ao atualizar os dados: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Motorista</title>
    <link rel="stylesheet" href="estilo126.css">
    <style>
        .profile-content {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .details-table {
            display: flex;
            flex-wrap: wrap;
            width: 100%;
            max-width: 600px;
        }
        .details-table li {
            flex: 1 1 50%;
            box-sizing: border-box;
            padding: 10px;
        }
        .details-table span {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header class="top-bar">
        <h1>Dashboard do Motorista</h1>
        <div class="user-info">
            <span>Bem-vindo, <?php echo htmlspecialchars($motorista['nome']); ?></span>
            <a href="logout.php" style="color: white; text-decoration: none;">Sair</a>
        </div>
    </header>
    <div class="container">
        <div class="profile-header">
            <img src="<?php echo htmlspecialchars($motorista['foto_perfil']); ?>" alt="Foto de Perfil">
            <h2><?php echo htmlspecialchars($motorista['nome']); ?></h2>
        </div>
        <div class="profile-content">
            <h3>Detalhes do Motorista</h3>
            <ul class="details-table">
                <li><span>Nome de Usuário:</span> <?php echo htmlspecialchars($motorista['nome_utilizador']); ?></li>
                <li><span>Data de Nascimento:</span> <?php echo htmlspecialchars($motorista['data_nascimento']); ?></li>
                <li><span>Idade:</span> 
                    <?php 
                        $dataNascimento = new DateTime($motorista['data_nascimento']);
                        $hoje = new DateTime();
                        echo $hoje->diff($dataNascimento)->y . ' anos';
                    ?>
                </li>
                <li><span>Tipo de Carta:</span> <?php echo htmlspecialchars($motorista['tipo_carta']); ?></li>
                <li><span>Data de Aquisição da Carta:</span> <?php echo htmlspecialchars($motorista['data_aquisicao_carta'] ?? ''); ?></li>
                <li><span>Local de Aquisição:</span> <?php echo htmlspecialchars($motorista['local_aquisicao_carta'] ?? ''); ?></li>
                <li><span>Bairro:</span> <?php echo htmlspecialchars($motorista['bairro']); ?></li>
                <li><span>Terminal de Partida:</span> <?php echo htmlspecialchars($motorista['terminal_partida'] ?? ''); ?></li>
                <li><span>Terminal de Destino:</span> <?php echo htmlspecialchars($motorista['terminal_destino'] ?? ''); ?></li>
                <li><span>Viatura:</span> <?php echo htmlspecialchars($motorista['modelo_viatura'] . ' - ' . $motorista['matricula_viatura']); ?></li>
            </ul>
        </div>
        <div class="form-update">
            <h3>Atualizar Informações</h3>
            <?php if (isset($mensagem)): ?>
                <div class="message <?php echo isset($erro) ? 'error' : ''; ?>">
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <label for="bairro">Bairro:</label>
                <input type="text" id="bairro" name="bairro" value="<?php echo htmlspecialchars($motorista['bairro']); ?>">

                <label for="terminal_partida">Terminal de Partida:</label>
                <input type="text" id="terminal_partida" name="terminal_partida" value="<?php echo htmlspecialchars($motorista['terminal_partida']); ?>">

                <label for="terminal_destino">Terminal de Destino:</label>
                <input type="text" id="terminal_destino" name="terminal_destino" value="<?php echo htmlspecialchars($motorista['terminal_destino']); ?>">

                <label for="foto_perfil">Nova Foto de Perfil:</label>
                <input type="file" id="foto_perfil" name="foto_perfil">

                <button type="submit">Salvar Alterações</button>
            </form>
        </div>
        <div>
           <button class="voltar"> <a href="dashboard_motorista22.php"> Voltar </a></button> 
        </div>
    </div>
</body>
</html>
