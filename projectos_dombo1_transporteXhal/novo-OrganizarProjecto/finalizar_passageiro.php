<?php
session_start();
include('database.php');

// Mock de dados do usuário
$_SESSION['nome'] = $_SESSION['nome'] ?? 'Passageiro Exemplo';
$_SESSION['foto_perfil'] = $_SESSION['foto_perfil'] ?? 'imagens/al-elmes-Ri7fRm0PRCc-unsplash.jpg';
$_SESSION['bairro'] = $_SESSION['bairro'] ?? 'Bairro Exemplo';
$_SESSION['idade'] = $_SESSION['idade'] ?? 25; // Idade de exemplo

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

// Buscar rotas e tipos de veículos do banco de dados
$rotas = [];
$tipos_veiculos = [];



$sql_rotas = "SELECT nome_rota, ponto_partida, ponto_destino FROM rota";
$result_rotas = $conn->query($sql_rotas);
if ($result_rotas->num_rows > 0) {
    while ($row = $result_rotas->fetch_assoc()) {
        $rotas[] = $row['ponto_partida'] . '  -  ' . $row['ponto_destino'];
    }
}

$sql_veiculos = "SELECT DISTINCT tipo_veiculo FROM viaturas";
$result_veiculos = $conn->query($sql_veiculos);
if ($result_veiculos->num_rows > 0) {
    while ($row = $result_veiculos->fetch_assoc()) {
        $tipos_veiculos[] = $row['tipo_veiculo'];
    }
}

$conn->close();

// Código para salvar dados do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['terminal'], $_POST['tipo_veiculo'])) {
    $_SESSION['terminal'] = $_POST['terminal'];
    $_SESSION['tipo_veiculo'] = $_POST['tipo_veiculo'];
    echo "Cadastro finalizado com sucesso!";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Cadastro Passageiro</title>
    <link rel="stylesheet" href="estilo1299.css">
</head>
<body>
    <header class="top-bar">
        <h1>Finalizar Cadastro Passageiro</h1>
        <div class="user-info">
            <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" class="profile-img-small">
            <span>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?></span>
        </div>
    </header>
    <div class="main-container">
        <main class="content">
            <h2>Complete seu Cadastro</h2>
            <div class="profile-container">
                <img src="<?php echo htmlspecialchars($_SESSION['foto_perfil']); ?>" alt="Foto do Usuário" width="100px" height="100px" class="profile-img-large">
                <p>Usuário: <strong><?php echo htmlspecialchars($_SESSION['nome']); ?></strong></p>
                <p>Idade: <strong><?php echo htmlspecialchars($_SESSION['idade']); ?></strong></p>
                <form action="" method="post" enctype="multipart/form-data">
                    <label for="foto_perfil">Alterar Foto de Perfil:</label>
                    <input type="file" name="foto_perfil" id="foto_perfil">
                    <label for="terminal">Terminal da Rota:</label>
                    <select name="terminal" id="terminal">
                        <?php foreach ($rotas as $rota): ?>
                            <option value="<?php echo htmlspecialchars($rota); ?>"><?php echo htmlspecialchars($rota); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label for="tipo_veiculo">Tipo de Veículo:</label>
                    <select name="tipo_veiculo" id="tipo_veiculo">
                        <?php foreach ($tipos_veiculos as $tipo): ?>
                            <option value="<?php echo htmlspecialchars($tipo); ?>"><?php echo htmlspecialchars($tipo); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Finalizar Cadastro</button>
                </form>
            </div>
        </main>
    </div>
    <style>
        .profile-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }
        .profile-img-large {
            border-radius: 50%;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
    </style>
</body>
</html>
