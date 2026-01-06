
<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $proprietario_id = $_POST['proprietario_id'];
    $matricula = $_POST['matricula'];
    $modelo = $_POST['modelo'];
    $capacidade = $_POST['capacidade'];

    $query = "INSERT INTO viaturas (proprietario_id, matricula, modelo, capacidade) VALUES ('$proprietario_id', '$matricula', '$modelo', '$capacidade')";

    if ($mysqli->query($query) === TRUE) {
        echo "Viatura cadastrada com sucesso!";
    } else {
        echo "Erro: " . $query . "<br>" . $mysqli->error;
    }
}

$mysqli->close();
?>
