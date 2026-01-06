<?php
include('conexao.php');

$sql = "SELECT COUNT(*) as Total_Atendimentos, 
               SUM(CASE WHEN Tipo_de_Serviço = 'Atendimento' THEN 1 ELSE 0 END) as Total_Atendimento,
               SUM(CASE WHEN Tipo_de_Serviço = 'Depósito' THEN 1 ELSE 0 END) as Total_Deposito
        FROM Historico_Atendimentos";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "Total de Atendimentos: " . $row["Total_Atendimentos"]. "<br>";
    echo "Total de Atendimento: " . $row["Total_Atendimento"]. "<br>";
    echo "Total de Depósito: " . $row["Total_Deposito"]. "<br>";
} else {
    echo "0 resultados";
}
?>
