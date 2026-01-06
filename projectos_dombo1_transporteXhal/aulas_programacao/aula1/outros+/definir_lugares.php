<?php
include 'php/conexao.php';
session_start();
include 'acesso.php';
verificar_acesso(['gerente']);

if (!isset($_GET['id'])) {
    echo "ID da mesa não especificado.";
    exit;
}

$id = (int) $_GET['id'];

// Atualizar número de lugares
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lugares = (int) $_POST['lugares'];

    $sql = "UPDATE mesas SET lugares='$lugares' WHERE id=$id";

    if ($mysqli->query($sql)) {
        header('Location: dashboard_gerente1.php');
        exit;
    } else {
        echo "Erro ao definir lugares: " . $mysqli->error;
    }
}

// Buscar dados atuais
$sql = "SELECT * FROM mesas WHERE id = $id";
$resultado = $mysqli->query($sql);
$mesa = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Definir Lugares</title>
    <link rel="stylesheet" href="estilo7b.css">
</head>
<body>
<h2>Definir Número de Lugares para a Mesa: <?= htmlspecialchars($mesa['nome_mesa']) ?></h2>
<form method="POST">
    <label>Número de Lugares:</label><br>
    <input type="number" name="lugares" value="<?= htmlspecialchars($mesa['lugares']) ?>" required><br><br>
    
    <button type="submit">Salvar</button>
</form>
</body>
</html>
