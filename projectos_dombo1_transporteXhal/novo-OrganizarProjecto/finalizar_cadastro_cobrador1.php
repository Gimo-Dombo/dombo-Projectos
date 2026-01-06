<?php
session_start();
include 'database.php'; // Inclua a conexão com o banco de dados

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'cobrador') {
    header('Location: login22.php');
    exit();
}

// Buscar dados do usuário logado
$user_id = intval($_SESSION['usuario_id']);
$query = "SELECT nome, foto_perfil FROM usuarios WHERE id = $user_id";
$result = $conn->query($query);

if ($result && $user_data = $result->fetch_assoc()) {
    $_SESSION['nome'] = $user_data['nome'];
    $_SESSION['foto_perfil'] = $user_data['foto_perfil'] ?? 'imagens/al-elmes-Ri7fRm0PRCc-unsplash.jpg';
} else {
    echo "Erro ao buscar dados do usuário.";
    exit();
}

// Buscar motoristas cadastrados e suas viaturas
$query = "
    SELECT 
        u.nome AS nome_motorista, 
        v.tipo_veiculo, 
        v.matricula, 
        CONCAT(v.rota_partida, ' - ', v.rota_destino) AS rota
    FROM 
        usuarios u
    JOIN 
        viaturas v 
    ON 
        u.id = v.id
    WHERE 
        u.tipo_usuario = 'motorista'
";
$result = $conn->query($query);
$motoristas = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Código para upload de fotografia
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_perfil'])) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true); // Cria o diretório, se necessário
    }
    
    $file = $_FILES['foto_perfil'];
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($file_extension, $allowed_extensions)) {
        $target_file = $target_dir . uniqid("img_") . '.' . $file_extension;
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            $_SESSION['foto_perfil'] = $target_file;
            $target_file_escaped = $conn->real_escape_string($target_file);
            $query = "UPDATE usuarios SET foto_perfil = '$target_file_escaped' WHERE id = $user_id";
            if (!$conn->query($query)) {
                echo "Erro ao atualizar o banco de dados.";
            }
        } else {
            echo "Erro ao fazer upload da foto.";
        }
    } else {
        echo "Formato de arquivo inválido. Permitidos: JPG, JPEG, PNG, GIF.";
    }
}

// Código de logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login22.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Cadastro - Cobrador</title>
    <link rel="stylesheet" href="estilo12991.css">
</head>
<body>
    <header class="top-bar">
        <h1>Finalizar Cadastro - Cobrador</h1>
        <div class="user-info">
            <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" class="profile-img-small">
            <span>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?></span>
            <a href="?logout=true">Sair</a>
        </div>
    </header>
    <div class="main-container">
        <main class="content">
            <h2>Complete seu Cadastro</h2>
            <div class="profile-container">
                <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" width="100px" height="100px" class="profile-img-large">
                <form action="" method="post" enctype="multipart/form-data">
                    <label for="foto_perfil">Alterar Foto de Perfil:</label>
                    <input type="file" name="foto_perfil" id="foto_perfil" accept=".jpg, .jpeg, .png, .gif">
                    <button type="submit">Upload</button>
                </form>
                <form action="" method="post">
                    <label for="nome_motorista">Nome do Motorista:</label>
                    <select name="nome_motorista" id="nome_motorista" required>
                        <option value="">Selecione um motorista</option>
                        <?php foreach ($motoristas as $motorista): ?>
                            <option value="<?php echo htmlspecialchars($motorista['nome_motorista']); ?>" 
                                    data-viatura="<?php echo htmlspecialchars($motorista['tipo_veiculo']); ?>"
                                    data-matricula="<?php echo htmlspecialchars($motorista['matricula']); ?>"
                                    data-rota="<?php echo htmlspecialchars($motorista['rota']); ?>">
                                <?php echo htmlspecialchars($motorista['nome_motorista']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label for="tipo_viatura">Tipo de Viatura:</label>
                    <input type="text" name="tipo_viatura" id="tipo_viatura" readonly>
                    <label for="matricula">Matrícula:</label>
                    <input type="text" name="matricula" id="matricula" readonly>
                    <label for="rota">Rota:</label>
                    <input type="text" name="rota" id="rota" readonly>
                    <button type="submit">Salvar</button>
                </form>
                <button onclick="window.history.back()">Voltar</button>
            </div>
        </main>
    </div>
    <script>
        document.getElementById('nome_motorista').addEventListener('change', function() {
            var selectedOption = this.options[this.selectedIndex];
            document.getElementById('tipo_viatura').value = selectedOption.getAttribute('data-viatura');
            document.getElementById('matricula').value = selectedOption.getAttribute('data-matricula');
            document.getElementById('rota').value = selectedOption.getAttribute('data-rota');
        });
    </script>
</body>
</html>
