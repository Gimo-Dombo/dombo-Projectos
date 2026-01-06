<?php
include 'database.php';
session_start();
 if ($_SESSION['tipo_usuario'] !== 'admin') {
    header('Location: login22.php');
    exit();
}


$sql = "SELECT id, nome, email, tipo_usuario FROM usuarios";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Utilizadores </title>
    <link rel="stylesheet" href="estilo126.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Gerenciar Usuários</h1>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Categoria</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['nome']; ?></td>
                    <td><?= $row['email']; ?></td>
                    <td><?= ucfirst($row['tipo_usuario']); ?></td>
                    <td>
                        <a href="editar_usuarios.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="remover_usuarios.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza?')">Excluir</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>