<?php
function gerarRelatorio($inicio, $fim) {
    $conn = conectarDB();
    $sql = "SELECT COUNT(*) AS total_atendimentos, 
                   SUM(CASE WHEN tipo_servico = 'atendimento' THEN 1 ELSE 0 END) AS total_atendimentos_atendimento,
                   SUM(CASE WHEN tipo_servico = 'deposito' THEN 1 ELSE 0 END) AS total_atendimentos_deposito
            FROM historico_atendimentos
            WHERE data_atendimento BETWEEN '$inicio' AND '$fim'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo "Total de Atendimentos: " . $row["total_atendimentos"] . "<br>";
        echo "Atendimentos: " . $row["total_atendimentos_atendimento"] . "<br>";
        echo "Depósitos: " . $row["total_atendimentos_deposito"] . "<br>";
    } else {
        echo "Nenhum dado encontrado!";
    }
    mysqli_close($conn);
}
?>
