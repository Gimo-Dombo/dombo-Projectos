<?php
session_start();
include('database.php');

// Simulação para fins de teste (substitua pelos valores reais do banco de dados).
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'cobrador') {
    header('Location: login22.php');
    exit();
}

// Mock de dados do usuário (substituir pelos valores reais do banco de dados).
$_SESSION['nome'] = $_SESSION['nome'] ?? 'Proprietário Exemplo';
$_SESSION['idade'] = $_SESSION['idade'] ?? 30;
$_SESSION['anos_experiencia'] = $_SESSION['anos_experiencia'] ?? 5;
$_SESSION['nome_motorista'] = $_SESSION['nome_motorista'] ?? 'Motorista Exemplo';
$_SESSION['viatura'] = $_SESSION['viatura'] ?? 'Viatura Exemplo';
$_SESSION['rota'] = $_SESSION['rota'] ?? 'Rota Exemplo';
$_SESSION['foto_perfil'] = $_SESSION['foto_perfil'] ?? 'imagens/al-elmes-Ri7fRm0PRCc-unsplash.jpg'; // Caminho da foto padrão.

// Código para upload de fotografia
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_perfil'])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["foto_perfil"]["name"]);
    if (move_uploaded_file($_FILES["foto_perfil"]["tmp_name"], $target_file)) {
        $_SESSION['foto_perfil'] = $target_file;
    } else {
        echo "Erro ao fazer upload da foto.";
    }
}

// Código para alterar informações do usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'], $_POST['idade'], $_POST['anos_experiencia'], $_POST['nome_motorista'], $_POST['viatura'], $_POST['rota'])) {
    $_SESSION['nome'] = $_POST['nome'];
    $_SESSION['idade'] = $_POST['idade'];
    $_SESSION['anos_experiencia'] = $_POST['anos_experiencia'];
    $_SESSION['nome_motorista'] = $_POST['nome_motorista'];
    $_SESSION['viatura'] = $_POST['viatura'];
    $_SESSION['rota'] = $_POST['rota'];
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
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil do Cobrador</title>
    <link rel="stylesheet" href="estilo126.css">
    <style>
        .main-container {
            padding: 20px;
        }
        .profile-container, .user-info-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }
        .user-info-container label {
            display: block;
            margin-top: 10px;
        }
        .user-info-container input, .user-info-container select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        .user-info-container button {
            margin-top: 15px;
            padding: 10px 20px;
        }
    </style>
</head>
<body>
    <header class="top-bar">
        <h1>Perfil do Cobrador</h1>
        <div class="user-info">
            <!-- Foto de perfil -->
            <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" class="profile-img-small">
            <span>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?></span>
            <a href="dashboard_cobrador.php?logout=true">Sair</a>
        </div>
    </header>
    <div class="main-container">
        <main class="content">
            <h2>Informações do Cobrador</h2>
            <div class="profile-container">
                <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" width="100px" height="100px" class="profile-img-large">
                <form action="" method="post" enctype="multipart/form-data">
                    <label for="foto_perfil">Alterar Foto de Perfil:</label>
                    <input type="file" name="foto_perfil" id="foto_perfil">
                    <button type="submit">Upload</button>
                </form>
            </div>
            <div class="user-info-container">
                <form action="" method="post">
                    <label for="nome">Nome:</label>
                    <input type="text" name="nome" id="nome" value="<?php echo htmlspecialchars($_SESSION['nome']); ?>">
                    
                    <label for="idade">Idade:</label>
                    <input type="number" name="idade" id="idade" value="<?php echo htmlspecialchars($_SESSION['idade']); ?>">
                    
                    <label for="anos_experiencia">Anos de Experiência:</label>
                    <input type="number" name="anos_experiencia" id="anos_experiencia" value="<?php echo htmlspecialchars($_SESSION['anos_experiencia']); ?>">
                    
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
                    
                    <button type="submit">Salvar Alterações</button>
                </form>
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
