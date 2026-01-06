<?php
function consultarHistorico($cliente_id) {
    $conn = conectarDB();
    $sql = "SELECT tipo_servico, data_atendimento FROM historico_atendimentos WHERE cliente_id = '$cliente_id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            echo "Tipo de Serviço: " . $row["tipo_servico"] . " - Data de Atendimento: " . $row["data_atendimento"] . "<br>";
        }
    } else {
        echo "Nenhum histórico encontrado!";
    }
    mysqli_close($conn);
}
?>
