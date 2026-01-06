<?php
session_start();
include('db.php');

// Verificar se o usuário está logado como passageiro
if ($_SESSION['tipo'] != 'passageiro') {
    header('Location: login.php');
    exit();
}

// Consulta as viagens do passageiro
$sql = "SELECT v.modelo, v.placa, v.tipo_veiculo, r.origem, r.destino, vi.data_viagem 
        FROM viagens vi
        JOIN veiculos v ON vi.veiculo_id = v.id
        JOIN rotas r ON vi.rota_id = r.id
        WHERE vi.passageiro_id = {$_SESSION['user_id']}";

$result = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico de Viagens</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h2>Histórico de Viagens</h2>
        <table>
            <thead>
                <tr>
                    <th>Veículo</th>
                    <th>Rota</th>
                    <th>Data da Viagem</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['modelo'] . " - " . $row['placa'] . " (" . $row['tipo_veiculo'] . ")"; ?></td>
                        <td><?php echo $row['origem'] . " - " . $row['destino']; ?></td>
                        <td><?php echo $row['data_viagem']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>