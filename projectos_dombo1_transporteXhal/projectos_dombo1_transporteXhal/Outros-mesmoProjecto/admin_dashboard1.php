<?php
include 'db.php';
session_start();

/*  if ($_SESSION['categoria'] !== 'admin') {
   // header('Location: index.php');
 //   exit();
}*/

// Obter todos os usuários
$sqlUsuarios = "SELECT * FROM usuarios";
$usuariosResult = mysqli_query($mysqli, $sqlUsuarios);

// Obter todas as tarefas
$sqlTarefas = "SELECT tarefas.* /*, usuarios.nome, viatura.placa */ FROM tarefas 
               JOIN usuarios ON tarefas.usuario_id = usuarios.id 
               JOIN viaturas ON tarefas.viatura_id = viaturas.id";
$tarefasResult = mysqli_query($mysqli, $sqlTarefas);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Administrador</title>
    <link rel="stylesheet" href="styles11.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Dashboard do Administrador</h1>

        <!-- Seção de Usuários -->
        <h2>Usuários Cadastrados</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Categoria</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($usuariosResult)): ?>
                    <tr>
                        <td><?= $row['nome']; ?></td>
                        <td><?= $row['email']; ?></td>
                        <td><?= $row['tipo_usuario']; ?></td>
                        <td>
                            <a href="editar_usuarioo.php?id=<?= $row['id']; ?>">Editar</a> | 
                            <a href="remover_usuarioo.php?id=<?= $row['id']; ?>">Remover</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Seção de Tarefas -->
        <h2>Tarefas Agendadas</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Rota</th>
                    <th>Data</th>
                    <th>Início</th>
                    <th>Fim</th>
                    <th>Status</th>
                    <th>Veículo</th>
                    <th>Motorista</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($tarefasResult)): ?>
                    <tr>
                        <td><?= $row['rota']; ?></td>
                        <td><?= $row['data_viagem']; ?></td>
                        <td><?= $row['hora_inicio']; ?></td>
                        <td><?= $row['hora_fim']; ?></td>
                        <td><?= $row['status']; ?></td>
                        <td><?= $row['matricula']; ?></td>
                        <td><?= $row['nome']; ?></td>
                        <td>
                            <a href="editar_tarefaa.php?id=<?= $row['id']; ?>">Alterar Status</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>