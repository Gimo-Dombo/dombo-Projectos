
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
$sqlTarefas = "SELECT * FROM tarefas. * , usuarios.nome, viaturas.matricula FROM tarefas 
               JOIN usuarios ON tarefas.usuario_id /*= usuarios.id */
               JOIN viaturas ON tarefas.veiculo_id"; // = veiculos.id";  

$tarefasResult = mysqli_query($mysqli, $sqlTarefas);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Administrador</title>
    <link rel="stylesheet" href="estilo222.css">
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
                            <a href="editar_usuario.php?id=<?= $row['id']; ?>">Editar</a> | 
                            <a href="remover_usuario.php?id=<?= $row['id']; ?>">Remover</a>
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
                    <th>Tarefa</th>
                    <th>Descrição</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($tarefasResult)): ?>
                    <tr>
                        <td><?= $row['rota']; ?></td>
                        <td><?= $row['status']; ?></td>
                        <td><?= $row['data_viagem']; ?></td>
                        <td>
                            <a href="editar_tarefa.php?id=<?= $row['id']; ?>">Editar</a> | 
                            <a href="remover_tarefa.php?id=<?= $row['id']; ?>">Remover</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <div>
        <p> <a href="admin_dashboard222.php"> Voltar </a></p>
    </div>
    <footer>
        Projecto Integrado - 2024, Jimo Dombo
    </footer>
</body>
</html>
