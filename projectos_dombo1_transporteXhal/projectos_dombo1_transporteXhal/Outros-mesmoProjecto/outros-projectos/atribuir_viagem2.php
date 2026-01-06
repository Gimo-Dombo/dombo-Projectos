<?php
include 'db.php';
session_start();

/*
// Verificar se o usuário tem permissão
if ($_SESSION['tipo'] !== 'admin') {
    header('Location: index1.php');
    exit();
}
*/

// Lógica para atribuir viagem automaticamente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rota_id'])) {
    $rotaId = $_POST['rota_id'];

    // Verificar a disponibilidade de motoristas
    $sqlMotorista = "SELECT id FROM usuarios WHERE tipo_usuario = 'motorista'"; //AND disponivel = 1 LIMIT 1";
    $motoristaResult = mysqli_query($mysqli, $sqlMotorista);

    // Verificar a disponibilidade de viaturas
    $sqlViatura = "SELECT id FROM viaturas"; // WHERE disponivel = 1 LIMIT 1";
    $viaturaResult = mysqli_query($mysqli, $sqlViatura);

    if (mysqli_num_rows($motoristaResult) > 0 && mysqli_num_rows($viaturaResult) > 0) {
        $motorista = mysqli_fetch_assoc($motoristaResult);
        $viatura = mysqli_fetch_assoc($viaturaResult);

        // Atualizar a tabela de tarefas com o motorista, viatura e status
        $sqlAtribuirViagem = "
            INSERT INTO tarefas (rota_id, usuario_id, viatura_id, data_viagem, hora_inicio, hora_fim, status) 
            SELECT '$rotaId', '{$motorista['id']}', '{$viatura['id']}', CURDATE(), '08:00:00', '18:00:00', 'Atribuída'
        ";

        if (mysqli_query($mysqli, $sqlAtribuirViagem)) {
            // Atualizar o status de disponibilidade do motorista e viatura
            $sqlAtualizarMotorista = "UPDATE usuarios SET disponivel = 0 WHERE id = '{$motorista['id']}'";
            $sqlAtualizarViatura = "UPDATE viaturas SET disponivel = 0 WHERE id = '{$viatura['id']}'";
            mysqli_query($mysqli, $sqlAtualizarMotorista);
            mysqli_query($mysqli, $sqlAtualizarViatura);

            echo "Viagem atribuída com sucesso!";
        } else {
            echo "Erro ao atribuir viagem: " . mysqli_error($mysqli);
        }
    } else {
        echo "Não há motoristas ou viaturas disponíveis no momento.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atribuir Viagem</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Atribuir Viagem</h1>
        <form action="" method="POST">
            <div class="form-group">
                <label for="rota_id">Selecione a Rota</label>
                <select name="rota_id" class="form-control" required>
                    <?php
                    // Obter rotas disponíveis
                    $sqlRotas = "SELECT id, ponto_partida, ponto_destino FROM rota";
                    $rotasResult = mysqli_query($mysqli, $sqlRotas);

                    while ($row = mysqli_fetch_assoc($rotasResult)) {
                        echo "<option value='{$row['id']}'>Origem: {$row['ponto_partida']} | Destino: {$row['ponto_destino']}</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Atribuir Viagem</button>
        </form>
    </div>
</body>
</html>
