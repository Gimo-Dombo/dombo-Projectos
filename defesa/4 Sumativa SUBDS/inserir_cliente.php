<?php
function inserirCliente($nome, $tipo) {
    $conn = conectarDB();
    $sql = "INSERT INTO clientes (nome, tipo) VALUES ('$nome', '$tipo')";
    if (mysqli_query($conn, $sql)) {
        echo "Novo cliente cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar cliente: " . mysqli_error($conn);
    }
    mysqli_close($conn);
}
?>

