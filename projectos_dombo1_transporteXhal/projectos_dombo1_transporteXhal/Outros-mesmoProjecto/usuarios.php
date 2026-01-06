<?php
include 'db.php';
session_start();

/* if ($_SESSION['tipo'] !== 'admin') {
    header('Location: index1.php');
    exit();
}
    */

// Obter todos os usuários
$sqlUsuarios = "SELECT * FROM utilizadores";
$usuariosResult = mysqli_query($mysqli, $sqlUsuarios);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários Cadastrados</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Usuários Cadastrados</h1>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th>Email</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($usuario = mysqli_fetch_assoc($usuariosResult)): ?>
                    <tr>
                        <td><?= $usuario['nome']; ?></td>
                        <td><?= $usuario['tipo']; ?></td>
                        <td><?= $usuario['email']; ?></td>
                        <td>
                            <a href="editar_usuario.php?id=<?= $usuario['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="excluir_usuario.php?id=<?= $usuario['id']; ?>" class="btn btn-danger btn-sm">Excluir</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>