<?php
include 'php/conexao.php'; // Inclui o arquivo de conexão com o banco de dados  

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_mesa = $_POST['nome_mesa'];
    $conn->query("INSERT INTO mesas (nome_mesa) VALUES ('$nome_mesa')");
    echo "<script>alert('Mesa cadastrada com sucesso!');</script>";
}
?>

<h3>Cadastro de Mesas</h3>
<form method="post">
    <input type="text" name="nome_mesa" placeholder="Nome da Mesa" required>
    <button type="submit">Cadastrar Mesa</button>
</form>
