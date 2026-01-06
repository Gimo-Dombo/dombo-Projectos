<?php
require 'database.php';

// Registrar nova rota
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_rota'])) {
    $nome_rota = $conn->real_escape_string($_POST['nome_rota']);
    $descricao = $conn->real_escape_string($_POST['descricao']);
    $ponto_partida = $conn->real_escape_string($_POST['ponto_partida']);
    $ponto_destino = $conn->real_escape_string($_POST['ponto_destino']);

    $sql = "INSERT INTO rota (nome_rota, ponto_partida, ponto_destino, descricao) VALUES ('$nome_rota', '$descricao', '$ponto_partida', '$ponto_destino')";
    if ($conn->query($sql)) {
        header("Location: dashboard_admin.php");
        exit;
    } else {
        echo "Erro ao registrar rota: " . $conn->error;
    }
}

// Registrar nova paragem
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_paragem'])) {
    $rota_id = $conn->real_escape_string($_POST['rota_id']);
    $nome_paragem = $conn->real_escape_string($_POST['nome_paragem']);
    $horario = $conn->real_escape_string($_POST['horario']);

    // Verificar se o rota_id existe na tabela rotas
    $sql = "SELECT id FROM rota WHERE id = '$rota_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // O rota_id existe, pode inserir a paragem
        $sql = "INSERT INTO paragem (rota_id, nome_paragem, horario) VALUES ('$rota_id', '$nome_paragem', '$horario')";
        if ($conn->query($sql)) {
            header("Location: dashboard_admin.php");
            exit;
        } else {
            echo "Erro ao registrar paragem: " . $conn->error;
        }
    } else {
        echo "Erro: Rota não encontrada. Verifique o ID da rota.";
    }
}

// Buscar todas as rotas
$sql = "SELECT * FROM rota";
$result_rotas = $conn->query($sql);
if (!$result_rotas) {
    die("Erro ao buscar rotas: " . $conn->error);
}
$rotas = $result_rotas->fetch_all(MYSQLI_ASSOC);

// Buscar todas as paragens
$sql = "SELECT p.*, r.nome_rota, r.ponto_partida, r.ponto_destino, r.descricao FROM paragem p LEFT JOIN rota r ON p.rota_id = r.id";
$result_paragens = $conn->query($sql);
if (!$result_paragens) {
    die("Erro ao buscar paragens: " . $conn->error);
}
$paragens = $result_paragens->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo12991.css">
    <title>Administração de Rotas</title>
    <style>
        /* Container principal para rotas e paragens */
h2 {
    text-align: center;
    color: #2980b9;
    margin-top: 40px;
    font-size: 28px;
    font-weight: bold;
}

/* Estilo para cada rota */
.rota {
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

/* Efeito de hover nas rotas */
.rota:hover {
    transform: scale(1.05);
    box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
}

/* Títulos das rotas */
.rota h3 {
    font-size: 22px;
    color: #2980b9;
    margin-bottom: 10px;
}

.rota h5 {
    font-size: 18px;
    color: #555;
    margin-bottom: 10px;
}

/* Descrição da rota */
.rota p {
    font-size: 16px;
    color: #333;
    margin-bottom: 20px;
}

/* Estilo para as paragens dentro de cada rota */
.paragem {
    background-color: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 10px;
    font-size: 14px;
}

/* Estilo para a paragem com destaque */
.paragem strong {
    font-weight: bold;
    color: #2980b9;
}

/* Responsividade para dispositivos móveis */
@media (max-width: 768px) {
    .rota {
        padding: 15px;
    }

    .rota h3 {
        font-size: 20px;
    }

    .rota h5 {
        font-size: 16px;
    }

    .paragem {
        font-size: 12px;
    }
}

    </style>  
</head>
<body>
    <h1>Administração de Rotas</h1>

    <!-- Formulário para registrar nova rota -->
    <h2>Registrar Nova Rota</h2>
    <form method="POST">
        <div class="form-group">
            <label for="nome_rota">Nome da Rota:</label>
            <input type="text" id="nome_rota" name="nome_rota" required>
            <div class="form-group">
            <label for="ponto_partida"> Partida:</label>
            <input type="text" id="ponto_partida" name="ponto_partida" required>
        </div>
        <div class="form-group">
            <label for="ponto_destino">Terminal:</label>
            <input type="text" id="ponto_destino" name="ponto_destino" required>
        </div>
        </div>
        <div class="form-group">
            <label for="descricao">Descrição:</label>
            <input type="text" id="descricao" name="descricao" required>
        </div>
        <button type="submit" name="registrar_rota">Registrar Rota</button>
    </form>

    <!-- Formulário para registrar nova paragem -->
    <h2>Registrar Nova Paragem</h2>
    <form method="POST">
        <div class="form-group">
            <label for="rota_id">Rota:</label>
            <select id="rota_id" name="rota_id" required>
                <?php foreach ($rotas as $rota): ?>
                    <option value="<?= $rota['id'] ?>"><?= htmlspecialchars($rota['nome_rota'] ?? '') ?></option>
                    <option value="<?= $rota['id'] ?>"><?= htmlspecialchars($rota['ponto_partida'] ?? '') ?> - <?= htmlspecialchars($rota['ponto_destino'] ?? '') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="nome_paragem">Nome da Paragem:</label>
            <input type="text" id="nome_paragem" name="nome_paragem" required>
        </div>
        
        <div class="form-group">
            <label for="horario">Horário:</label>
            <input type="time" id="horario" name="horario" required>
        </div>
        <button type="submit" name="registrar_paragem">Registrar Paragem</button>
    </form>

    <!-- Listar todas as rotas e paragens -->
    <h2>Rotas e Paragens Cadastradas</h2>
    <?php foreach ($rotas as $rota): ?>
        <div class="rota">
        <h3><?= htmlspecialchars($rota['nome_rota'] ?? '') ?></h3>
            <h5><?= htmlspecialchars($rota['ponto_partida']) ?> - <?= htmlspecialchars($rota['ponto_destino']) ?></h5>
            <p><?= htmlspecialchars($rota['descricao'] ?? '') ?></p>
            <?php foreach ($paragens as $paragem): ?>
                <?php if ($paragem['rota_id'] == $rota['id']): ?>
                    <div class="paragem">
                        <strong><?= htmlspecialchars($paragem['nome_paragem']) ?></strong> - 
                        <?= htmlspecialchars($paragem['horario']) ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</body>
</html>