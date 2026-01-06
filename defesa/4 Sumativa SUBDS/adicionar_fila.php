<?php
// Inclua o arquivo de conexão com o banco de dados
include 'conexao.php'; // este arquivo deve definir e retornar a conexão em $conn

if (isset($_POST['adicionar_fila'])) {
    $cliente_id   = $_POST['cliente_id'];
    $tipo_servico = $_POST['tipo_servico'];
    $tipo_cliente = $_POST['tipo_cliente']; // 'prioritario' ou 'regular'

    // Verificar quantos clientes prioritários já estão na fila
    $sql_prioritario = "SELECT COUNT(*) AS total_prioritarios FROM filas_espera 
                        JOIN clientes ON filas_espera.cliente_id = clientes.id
                        WHERE clientes.tipo = 'prioritario'";
    $result_prioritario = mysqli_query($conn, $sql_prioritario);
    $row_prioritario = mysqli_fetch_assoc($result_prioritario);
    $total_prioritarios = $row_prioritario['total_prioritarios'];

    // Verificar quantos clientes regulares já estão na fila
    $sql_regular = "SELECT COUNT(*) AS total_regulares FROM filas_espera 
                    JOIN clientes ON filas_espera.cliente_id = clientes.id
                    WHERE clientes.tipo = 'regular'";
    $result_regular = mysqli_query($conn, $sql_regular);
    $row_regular = mysqli_fetch_assoc($result_regular);
    $total_regulares = $row_regular['total_regulares'];

    // Regra: 1 prioritário para 2 regulares
    if ($total_prioritarios <= $total_regulares) {
        if ($tipo_cliente == 'prioritario') {
            $sql = "INSERT INTO filas_espera (cliente_id, tipo_servico, data_entrada) 
                    VALUES ('$cliente_id', '$tipo_servico', NOW())";
            if (mysqli_query($conn, $sql)) {
                echo "Cliente prioritário adicionado à fila de espera!";
                // Mover o cliente para a fila atribuída
                $sql_move = "UPDATE clientes SET fila_atribuida = 'prioritario' WHERE id = '$cliente_id'";
                mysqli_query($conn, $sql_move);
            } else {
                echo "Erro: " . mysqli_error($conn);
            }
        }
    } else {
        if ($tipo_cliente == 'regular' && $total_regulares < 2) {
            $sql = "INSERT INTO filas_espera (cliente_id, tipo_servico, data_entrada) 
                    VALUES ('$cliente_id', '$tipo_servico', NOW())";
            if (mysqli_query($conn, $sql)) {
                echo "Cliente regular adicionado à fila de espera!";
                // Mover o cliente para a fila atribuída
                $sql_move = "UPDATE clientes SET fila_atribuida = 'regular' WHERE id = '$cliente_id'";
                mysqli_query($conn, $sql_move);
            } else {
                echo "Erro: " . mysqli_error($conn);
            }
        }
    }
}
?>
