 <?php   /*
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Receber dados do formulário
    $proprietario_id = $_POST['proprietario_id'];
    $matricula = $_POST['matricula'];
    $modelo = $_POST['modelo'];
    $capacidade = $_POST['capacidade'];

    // Inserir dados na tabela 'viaturas'
    $query = "INSERT INTO viaturas (proprietario_id, matricula, modelo) 
              VALUES ('$proprietario_id', '$matricula', '$modelo')";

    if ($mysqli->query($query) === TRUE) {
        echo "Viatura cadastrada com sucesso!";
    } else {
        echo "Erro ao cadastrar viatura: " . $mysqli->error;
    }
}

$mysqli->close();

?> 

<?php
*/
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Receber dados do formulário
    $proprietario_id = intval($_POST['proprietario_id']);
    $matricula = $mysqli->real_escape_string($_POST['matricula']);
    $modelo = $mysqli->real_escape_string($_POST['modelo']);
    $capacidade = intval($_POST['capacidade']);

    // Inserir dados na tabela 'viaturas'
    $query = "INSERT INTO viaturas (proprietario_id, matricula, modelo, capacidade) 
              VALUES ('$proprietario_id', '$matricula', '$modelo', '$capacidade')";

    if ($mysqli->query($query) === TRUE) {
        echo "Viatura cadastrada com sucesso!";
    } else {
        echo "Erro ao cadastrar viatura: " . $mysqli->error;
    }
}

$mysqli->close();
?>

