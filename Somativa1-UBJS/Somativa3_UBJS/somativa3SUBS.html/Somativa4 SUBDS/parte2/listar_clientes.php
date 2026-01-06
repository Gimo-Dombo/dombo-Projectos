<?php
include('conexao.php');

$sql = "SELECT c.Nome, f.Tipo_de_Serviço, f.Data_de_Entrada 
        FROM Filas_de_Espera f 
        JOIN Clientes c ON f.Cliente_ID = c.ID 
        WHERE c.Tipo = 'Prioritário' OR c.Tipo = 'Regular'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "Nome: " . $row["Nome"]. " - Serviço: " . $row["Tipo_de_Serviço"]. " - Data: " . $row["Data_de_Entrada"]. "<br>";
    }
} else {
    echo "0 resultados";
}
?>
