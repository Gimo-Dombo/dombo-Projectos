<?php
include 'db.php';
session_start();

// Simulação de localização atual do passageiro
$localizacaoAtual = "Ponto A"; // Substitua por uma lógica real, como via API ou entrada manual

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $destino = $_POST['destino'];
    $passageiroId = $_SESSION['id']; // ID do passageiro, assumindo que ele está logado

    // Verificar viaturas disponíveis
    $sqlViatura = "SELECT id FROM viaturas WHERE disponivel = 1 LIMIT 1";
    $viaturaResult = mysqli_query($mysqli, $sqlViatura);

    if (mysqli_num_rows($viaturaResult) > 0) {
        $viatura = mysqli_fetch_assoc($viaturaResult);

        // Marcar a viagem
        $sqlMarcarViagem = "
            INSERT INTO tarefas (usuario_id, veiculo_id, rota, data_viagem, hora_inicio, status) 
            VALUES ('$passageiroId', '{$viatura['id']}', '$localizacaoAtual -> $destino', CURDATE(), NOW(), 'Solicitada')
        ";

        if (mysqli_query($mysqli, $sqlMarcarViagem)) {
            // Atualizar disponibilidade da viatura
            $sqlAtualizarViatura = "UPDATE viaturas SET disponivel = 0 WHERE id = '{$viatura['id']}'";
            mysqli_query($mysqli, $sqlAtualizarViatura);

            echo "Viagem marcada com sucesso!";
        } else {
            echo "Erro ao marcar a viagem: " . mysqli_error($mysqli);
        }
    } else {
        echo "Não há viaturas disponíveis no momento.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar Viagem</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Solicitar Viagem</h1>
        <form action="" method="POST">
            <div class="form-group">
                <label for="localizacao_atual">Localização Atual:</label>
                <input type="text" name="localizacao_atual" class="form-control" value="<?= $localizacaoAtual; ?>" readonly>
            </div>
            <div class="form-group">
                <label for="destino">Escolha o Destino</label>
                <select name="destino" class="form-control" required>
                    <?php
                    // Simular destinos disponíveis
                    $destinos = ["Ponto B", "Ponto C", "Ponto D"];
                    foreach ($destinos as $destino) {
                        echo "<option value='$destino'>$destino</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Solicitar Viagem</button>
        </form>
    </div>
</body>
</html>
