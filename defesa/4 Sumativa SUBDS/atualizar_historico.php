<?php
include('conexao.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fila_id = $_POST['fila_id'];
    // Obter o cliente da fila
    $sql = "SELECT * FROM filas_espera WHERE id = '$fila_id'";
    $result = mysqli_query($conn, $sql);
         if ($fila = mysqli_fetch_assoc($result)) {
        // Inserir no histórico de atendimentos
        $cliente_id   = $fila['cliente_id'];
        $tipo_servico = $fila['tipo_servico'];
        $sql_insert = "INSERT INTO historico_atendimentos (cliente_id, tipo_servico) 
                       VALUES ('$cliente_id', '$tipo_servico')";
        if (mysqli_query($conn, $sql_insert)) {
            // Remover da fila de espera
            $sql_delete = "DELETE FROM filas_espera WHERE id = '$fila_id'";
            if (mysqli_query($conn, $sql_delete)) {
                echo "Atendimento realizado com sucesso!";
            } else {
                echo "Erro ao remover da fila: " . mysqli_error($conn);
            }
        } else {
            echo "Erro ao inserir no histórico: " . mysqli_error($conn);
        }
    } else {
        echo "Fila não encontrada.";
    }
}
?>
