<?php
function listarFilaEsperar($tipo) {
    $conn = conectarDB();
    $sql = "SELECT clientes.nome, filas_espera.tipo_servico, filas_espera.data_entrada 
            FROM filas_espera
            JOIN clientes ON filas_espera.cliente_id = clientes.id
            WHERE clientes.tipo = '$tipo'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            echo "Nome: " . $row["nome"] . " - Tipo de Serviço: " . $row["tipo_servico"] . " - Data de Entrada: " . $row["data_entrada"] . "<br>";
        }
    } else {
        echo "Nenhum cliente encontrado!";
    }
    mysqli_close($conn);
}
?>
