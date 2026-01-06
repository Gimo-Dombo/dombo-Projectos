<?php
include('db.php');

// Recebe os dados do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['coordinates'])) {
    $coordinates = $mysqli->real_escape_string($_POST['coordinates']);
    $date = date('Y-m-d'); // Data atual

    // Insere os dados no banco
    $sql = "INSERT INTO rota_diaria (data, coordenadas) VALUES ('$date', '$coordinates')";
    if ($mysqli->query($sql) === TRUE) {
        echo "Dados salvos com sucesso!";
    } else {
        echo "Erro ao salvar os dados: " . $mysqli->error;
    }
}

$mysqli->close();
?>

<form id="saveDataForm" method="post" action="save_data.php">
    <input type="hidden" name="coordinates" id="coordinates">
    <button type="button" onclick="saveData()">Salvar Informações</button>
</form>