<?php
include 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $tipo = $_POST['tipo'];
    $servico = $_POST['servico'];
    $data_entrada = date("Y-m-d H:i:s");

    // Inserir cliente na base de dados
    $sql_cliente = "INSERT INTO Clientes (Nome, Tipo) VALUES ('$nome', '$tipo')";
    if ($conn->query($sql_cliente) === TRUE) {
        $cliente_id = $conn->insert_id;
        echo "Novo cliente inserido com sucesso. ID: " . $cliente_id;

        // Adicionar cliente à fila de espera
        $sql_fila = "INSERT INTO Filas_de_Espera (Cliente_ID, Tipo_de_Serviço, Data_de_Entrada) VALUES ($cliente_id, '$servico', '$data_entrada')";
        if ($conn->query($sql_fila) === TRUE) {
            echo "Cliente adicionado à fila de espera com sucesso";
        } else {
            echo "Erro ao adicionar cliente à fila: " . $conn->error;
        }
    } else {
        echo "Erro ao inserir cliente: " . $conn->error;
    }
}
$conn->close();
?>
