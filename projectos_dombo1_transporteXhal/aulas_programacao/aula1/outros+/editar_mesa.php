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

// Atualizar
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome_mesa = $mysqli->real_escape_string($_POST['nome_mesa']);
    $numero_mesa = $mysqli->real_escape_string($_POST['numero_mesa']);

    $sql = "UPDATE mesas SET nome_mesa='$nome_mesa', numero_mesa='$numero_mesa' WHERE id=$id";

    if ($mysqli->query($sql)) {
        header('Location: listar_mesas.php');
        exit;
    } else {
        echo "Erro ao atualizar: " . $mysqli->error;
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
    <title>Editar Mesa</title>
</head>
<body>
<h2>Editar Mesa</h2>
<form method="POST">
    <label>Nome da Mesa:</label><br>
    <input type="text" name="nome_mesa" value="<?= htmlspecialchars($mesa['nome_mesa']) ?>" required><br><br>
    
    <label>Número da Mesa:</label><br>
    <input type="number" name="numero_mesa" value="<?= htmlspecialchars($mesa['numero_mesa']) ?>" required><br><br>
    
    <button type="submit">Salvar Alterações</button>
</form>
</body>
</html>
