<?php
include('conexao.php');

$cliente_id = 1; // Exemplo de ID do cliente
$sql = "SELECT c.Nome, h.Tipo_de_Serviço, h.Data_do_Atendimento 
        FROM Historico_Atendimentos h 
        JOIN Clientes c ON h.Cliente_ID = c.ID 
        WHERE h.Cliente_ID = $cliente_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "Nome: " . $row["Nome"]. " - Serviço: " . $row["Tipo_de_Serviço"]. " - Data: " . $row["Data_do_Atendimento"]. "<br>";
    }
} else {
    echo "0 resultados";
}
?>
