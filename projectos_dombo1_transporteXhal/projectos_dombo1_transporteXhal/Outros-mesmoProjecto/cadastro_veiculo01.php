<?php
session_start();
include('db.php');

// Verifique se o usuário é um proprietário
/* if ($_SESSION['tipo'] != 'proprietario') {
    header('Location: login.php');
    exit();
}
*/

// Lógica de cadastro de veículo
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $modelo = $_POST['modelo'];
    $placa = $_POST['placa'];
    $ano = $_POST['ano'];
    $tipo_veiculo = $_POST['tipo_veiculo'];

    // Inserir veículo no banco de dados
    $sql = "INSERT INTO veiculos (modelo, placa, ano, tipo_veiculo, id_proprietario) 
            VALUES ('$modelo', '$placa', '$ano', '$tipo_veiculo', '{$_SESSION['user_id']}')";
    if ($mysqli->query($sql)) {
        echo "Veículo cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar veículo: " . $mysqli->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Veículo</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h2>Cadastrar Veículo</h2>
        <form method="POST" action="cadastro_veiculo01.php">
            <label>Modelo:</label>
            <input type="text" name="modelo" required>

            <label>Placa:</label>
            <input type="text" name="placa" required>

            <label>Ano:</label>
            <input type="number" name="ano" required>

            <label>Tipo de Veículo:</label>
            <select name="tipo_veiculo" required>
                <option value="carro">Carro</option>
                <option value="onibus">Ônibus</option>
                <option value="moto">Moto</option>
            </select>

            <button type="submit">Cadastrar Veículo</button>
        </form>
    </div>
</body>
</html>