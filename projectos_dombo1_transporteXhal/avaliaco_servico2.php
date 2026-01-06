
<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $viagem_id = $_POST['viagem_id'];
    $avaliacao_motorista = $_POST['avaliacao_motorista'];
    $avaliacao_cobrador = $_POST['avaliacao_cobrador'];
    $avaliacao_viatura = $_POST['avaliacao_viatura'];
    $avaliacao_via = $_POST['avaliacao_via'];
    $avaliacao_policia = $_POST['avaliacao_policia'];

    $query = "INSERT INTO avaliacoes (viagem_id, avaliacao_motorista, avaliacao_cobrador, avaliacao_viatura, avaliacao_via, avaliacao_policia) VALUES ('$viagem_id', '$avaliacao_motorista', '$avaliacao_cobrador', '$avaliacao_viatura', '$avaliacao_via', '$avaliacao_policia')";

    if ($conn->query($query) === TRUE) {
        echo "Avaliação realizada com sucesso!";
       
    } else {
        echo "Erro: " . $query . "<br>" . $conn->error;
    }
}

$conn->close();
?>
