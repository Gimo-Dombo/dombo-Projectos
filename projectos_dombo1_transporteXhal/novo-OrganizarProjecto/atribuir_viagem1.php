<?php
include 'database.php'; // Certifique-se de que este arquivo contém a conexão com $conn
session_start();

/*
// Verificar se o usuário tem permissão
if ($_SESSION['tipo_usuario'] !== 'admin') {
    header('Location: login22.php');
    exit();
}
*/

// Lógica para atribuir viagem automaticamente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rota_id'])) {
    // Sanitizar entrada do usuário
    $rotaId = mysqli_real_escape_string($conn, $_POST['rota_id']);

    // Verificar a disponibilidade de motoristas
    $sqlMotorista = "SELECT id FROM usuarios WHERE tipo_usuario = 'motorista' AND disponivel = 1 LIMIT 1";
    $motoristaResult = mysqli_query($conn, $sqlMotorista);

    if (!$motoristaResult) {
        die("Erro ao buscar motoristas disponíveis: " . mysqli_error($conn));
    }

    // Verificar a disponibilidade de viaturas
    $sqlViatura = "SELECT id FROM viaturas WHERE disponivel = 1 LIMIT 1";
    $viaturaResult = mysqli_query($conn, $sqlViatura);

    if (!$viaturaResult) {
        die("Erro ao buscar viaturas disponíveis: " . mysqli_error($conn));
    }

    // Validar se há motoristas e viaturas disponíveis
    if (mysqli_num_rows($motoristaResult) > 0 && mysqli_num_rows($viaturaResult) > 0) {
        $motorista = mysqli_fetch_assoc($motoristaResult);
        $viatura = mysqli_fetch_assoc($viaturaResult);

        // Atribuir viagem
        $sqlAtribuirViagem = "
            INSERT INTO tarefas (rota_id, usuario_id, viatura_id, data_viagem, hora_inicio, hora_fim, status) 
            VALUES ('$rotaId', '{$motorista['id']}', '{$viatura['id']}', CURDATE(), '08:00:00', '18:00:00', 'Atribuída')
        ";

        if (mysqli_query($conn, $sqlAtribuirViagem)) {
            // Atualizar a disponibilidade do motorista e da viatura
            $sqlAtualizarMotorista = "UPDATE usuarios SET disponivel = 0 WHERE id = '{$motorista['id']}'";
            $sqlAtualizarViatura = "UPDATE viaturas SET disponivel = 0 WHERE id = '{$viatura['id']}'";

            if (!mysqli_query($conn, $sqlAtualizarMotorista) || !mysqli_query($conn, $sqlAtualizarViatura)) {
                die("Erro ao atualizar disponibilidade: " . mysqli_error($conn));
            }

            echo "<p style='color: green;'>Viagem atribuída com sucesso!</p>";
        } else {
            die("Erro ao atribuir viagem: " . mysqli_error($conn));
        }
    } else {
        echo "<p style='color: red;'>Não há motoristas ou viaturas disponíveis no momento.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atribuir Viagem</title>
    <link rel="stylesheet" href="estilos.css"> <!-- Opcional, se houver um arquivo CSS -->
</head>
<body>
    <div class="container mt-5">
        <h1>Atribuir Viagem</h1>
        <form action="" method="POST">
            <div class="form-group">
                <label for="rota_id">Selecione a Rota</label>
                <select name="rota_id" class="form-control" required>
                    <option value="">Selecione...</option>
                    <?php
                    // Obter rotas disponíveis
                    $sqlRotas = "SELECT id, ponto_partida, ponto_destino FROM rota";
                    $rotasResult = mysqli_query($conn, $sqlRotas);

                    if ($rotasResult) {
                        while ($row = mysqli_fetch_assoc($rotasResult)) {
                            echo "<option value='" . htmlspecialchars($row['id']) . "'>
                                    Origem: " . htmlspecialchars($row['ponto_partida']) . 
                                  " | Destino: " . htmlspecialchars($row['ponto_destino']) . 
                                  "</option>";
                        }
                    } else {
                        echo "<option value=''>Erro ao carregar rotas: " . mysqli_error($conn) . "</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Atribuir Viagem</button>
        </form>
    </div>
</body>
</html>
