<?php
function listarFilaEsperar($tipo) {
    $conn = conectarDB();
    $sql = "SELECT clientes.nome, filas_espera.tipo_servico, filas_espera.data_entrada 
            FROM filas_espera
            JOIN clientes ON filas_espera.cliente_id = clientes.id
            WHERE clientes.tipo = '$tipo'";

    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "Nome: " . $row["nome"]. " - Tipo de Serviço: " . $row["tipo_servico"]. " - Data de Entrada: " 
            . $row["data_entrada"]. "<br>";
        }
    } else {
        echo "Nenhum cliente encontrado!";
    }
    $conn->close();
}
?>
