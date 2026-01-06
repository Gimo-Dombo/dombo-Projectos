<?php
include 'db.php';
session_start();

// Verificar se o ID do usuário foi passado
if (!isset($_GET['id'])) {
    die("ID do usuário não fornecido.");
}

$userId = intval($_GET['id']);

// Verificar se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $mysqli->real_escape_string($_POST['nome']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $tipo_usuario = $mysqli->real_escape_string($_POST['tipo_usuario']);

    $sql = "UPDATE usuarios SET nome = '$nome', email = '$email', tipo_usuario = '$tipo_usuario' WHERE id = $userId";

    if ($mysqli->query($sql) === TRUE) {
        echo "Usuário atualizado com sucesso.";
    } else {
        echo "Erro ao atualizar usuário: " . $mysqli->error;
    }
    $mysqli->close();
    exit();
}

// Buscar informações do usuário para exibir no formulário
$sql = "SELECT * FROM usuarios WHERE id = $userId";
$result = $mysqli->query($sql);

if ($result->num_rows === 0) {
    die("Usuário não encontrado.");
}

$usuario = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>
</head>
<body>
    <h1>Editar Usuário</h1>
    <form method="POST">
        <label>Nome:</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']); ?>" required>
        <br>
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']); ?>" required>
        <br>
        <label>Tipo de Usuário:</label>
        <select name="tipo_usuario" required>
            <option value="admin" <?= $usuario['tipo_usuario'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
            <option value="passageiro" <?= $usuario['tipo_usuario'] === 'passageiro' ? 'selected' : ''; ?>> Passageiro </option>
            <option value="proprietario" <?= $usuario['tipo_usuario'] === 'proprietario' ? 'selected' : ''; ?>> Proprietario</option>
            <option value="motorista" <?= $usuario['tipo_usuario'] === 'motorista' ? 'selected' : ''; ?>> Motorista </option>
            <option value="cobrador" <?= $usuario['tipo_usuario'] === 'cobrador' ? 'selected' : ''; ?>> Cobrador </option>
        </select>
        <br>
        <button type="submit">Salvar Alterações</button>
    </form>
</body>
</html>
