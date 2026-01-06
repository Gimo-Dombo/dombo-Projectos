<?php
include('conectar.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $tipo = $_POST['tipo'];

    $sql = "INSERT INTO Clientes (Nome, Tipo) VALUES ('$nome', '$tipo')";

    if ($conn->query($sql) === TRUE) {
        echo "Cliente inserido com sucesso.";
    } else {
        echo "Erro: " . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inserir Cliente</title>
</head>
<body>
    <h2>Inserir Cliente</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        Nome: <input type="text" name="nome" required><br>
        Tipo: <input type="text" name="tipo" required><br>
        <input type="submit" value="Inserir">
    </form>
</body>
</html>
