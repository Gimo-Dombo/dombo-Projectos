<?php
include('conexao.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $tipo = $_POST['tipo'];

    $sql = "INSERT INTO clientes (nome, tipo) VALUES ('$nome', '$tipo')";
    if (mysqli_query($conn, $sql)) {
        echo "Cliente cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar cliente: " . mysqli_error($conn);
    }
}
?>
<form method="POST" action="">
    Nome: <input type="text" name="nome" required><br>
    Tipo: 
    <select name="tipo" required>
        <option value="prioritario">Prioritário</option>
        <option value="regular">Regular</option>
    </select><br>
    <input type="submit" value="Cadastrar">
</form>

