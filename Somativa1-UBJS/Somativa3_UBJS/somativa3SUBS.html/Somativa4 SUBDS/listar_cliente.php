<?php
include('conexao.php');

$sql = "SELECT Nome, Tipo FROM Clientes WHERE Tipo = 'Prioritário' OR Tipo = 'Regular'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "Nome: " . $row["Nome"]. " - Tipo: " . $row["Tipo"]. "<br>";
    }
} else {
    echo "0 resultados";
}
?>
