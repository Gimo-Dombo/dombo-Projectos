<?php
if (isset($_POST['atender'])) {
    $cliente_id = $_POST['cliente_id'];

    // Obter o tipo de serviço do cliente na fila
    $sql1 = "SELECT tipo_servico FROM filas_espera WHERE cliente_id = '$cliente_id' LIMIT 1";
    $result1 = mysqli_query($conn, $sql1);
    $tipo_servico = '';
    if ($row = mysqli_fetch_assoc($result1)) {
        $tipo_servico = $row['tipo_servico'];
    }
    
    // Registrar o atendimento no histórico
    $sql2 = "INSERT INTO historico_atendimentos (cliente_id, tipo_servico) 
             VALUES ('$cliente_id', '$tipo_servico')";
    mysqli_query($conn, $sql2);

    // Remover o cliente da fila
    $sql3 = "DELETE FROM filas_espera WHERE cliente_id = '$cliente_id'";
    mysqli_query($conn, $sql3);

    echo "Cliente atendido com sucesso!";
}
?>


