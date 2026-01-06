<?php
session_start();
require_once 'database.php';

// Verificar se o usuário está autenticado e é do tipo motorista
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] !== 'motorista') {
    header('Location: login22.php');
    exit();
}

// Obter o ID do usuário autenticado
$usuario_id = $_SESSION['usuario_id'];

// Buscar informações do motorista
$sqlMotorista = "SELECT u.id, u.nome, u.nome_utilizador, u.data_nascimento, u.tipo_carta, 
                 m.data_aquisicao_carta, m.local_aquisicao_carta, m.ano_inicio_transporte, 
                 m.bairro, m.terminal_partida, m.terminal_destino, m.foto_perfil, 
                 v.modelo AS modelo_viatura, v.matricula AS matricula_viatura
                 FROM usuarios u 
                 LEFT JOIN motoristas m ON u.id = m.usuario_id
                 LEFT JOIN viaturas v ON m.viatura_id = v.id
                 WHERE u.id = $usuario_id";
$resultMotorista = mysqli_query($conn, $sqlMotorista);

if (!$resultMotorista || mysqli_num_rows($resultMotorista) === 0) {
    die("Dados do motorista não encontrados.");
}

$motorista = mysqli_fetch_assoc($resultMotorista);

// Atualizar informações do motorista
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bairro = mysqli_real_escape_string($conn, $_POST['bairro']);
    $terminal_partida = mysqli_real_escape_string($conn, $_POST['terminal_partida']);
    $terminal_destino = mysqli_real_escape_string($conn, $_POST['terminal_destino']);

    // Upload de nova foto de perfil
    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $foto_tmp = $_FILES['foto_perfil']['tmp_name'];
        $foto_nome = uniqid() . '-' . basename($_FILES['foto_perfil']['name']);
        $caminho_foto = 'uploads/' . $foto_nome;

        if (move_uploaded_file($foto_tmp, $caminho_foto)) {
            $motorista['foto_perfil'] = $caminho_foto;
            $updateFoto = "UPDATE motoristas SET foto_perfil = '$caminho_foto' WHERE usuario_id = $usuario_id";
            mysqli_query($conn, $updateFoto);
        }
    }

    $updateMotorista = "UPDATE motoristas 
                        SET bairro = '$bairro', terminal_partida = '$terminal_partida', terminal_destino = '$terminal_destino' 
                        WHERE usuario_id = $usuario_id";
    if (mysqli_query($conn, $updateMotorista)) {
        $motorista['bairro'] = $bairro;
        $motorista['terminal_partida'] = $terminal_partida;
        $motorista['terminal_destino'] = $terminal_destino;
        $mensagem = "Dados atualizados com sucesso!";
    } else {
        $mensagem = "Erro ao atualizar os dados: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Motorista</title>
    <link rel="stylesheet" href="estilos124.css">
</head>
<body>
    <header class="top-bar">
        <h1>Dashboard do Motorista</h1>
        <div class="user-info">
            <span>Bem-vindo, <?php echo htmlspecialchars($motorista['nome']); ?></span>
            <a href="logout.php">Sair</a>
        </div>
    </header>
    <div class="main-container">
        <aside class="sidebar">
            <ul>
                <li><a href="#profile">Perfil</a></li>
                <li><a href="#update">Atualizar Dados</a></li>
            </ul>
        </aside>
        <main class="content">
            <section id="profile">
                <h2>Perfil</h2>
                <img src="<?php echo htmlspecialchars($motorista['foto_perfil'] ?: 'default.png'); ?>" alt="Foto de Perfil" class="profile-img">
                <p><strong>Nome:</strong> <?php echo htmlspecialchars($motorista['nome']); ?></p>
                <p><strong>Nome de Usuário:</strong> <?php echo htmlspecialchars($motorista['nome_utilizador']); ?></p>
                <p><strong>Bairro:</strong> <?php echo htmlspecialchars($motorista['bairro']); ?></p>
                <p><strong>Terminal de Partida:</strong> <?php echo htmlspecialchars($motorista['terminal_partida']); ?></p>
                <p><strong>Terminal de Destino:</strong> <?php echo htmlspecialchars($motorista['terminal_destino']); ?></p>
            </section>
            <section id="update">
                <h2>Atualizar Informações</h2>
                <?php if (isset($mensagem)): ?>
                    <div class="message"><?php echo htmlspecialchars($mensagem); ?></div>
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
            </section>
        </main>
    </div>
</body>
</html>
