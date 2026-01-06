<?php
include 'db.php';
session_start();

/* if ($_SESSION['tipo'] !== 'admin') {
    header('Location: login22.php');
    exit();
}
    */

// Obter contagem de tarefas pendentes e usuários
$sqlTarefasPendentes = "SELECT COUNT(*) as total FROM tarefas WHERE status = 'Pendente'";
$sqlUsuarios = "SELECT COUNT(*) as total FROM usuarios";
$sqlFeedbacks = "SELECT COUNT(*) as total FROM feedback";

$resultTarefas = mysqli_query($mysqli, $sqlTarefasPendentes);
$resultUsuarios = mysqli_query($mysqli, $sqlUsuarios);
$resultFeedbacks = mysqli_query($mysqli, $sqlFeedbacks);

$dadosTarefas = mysqli_fetch_assoc($resultTarefas);
$dadosUsuarios = mysqli_fetch_assoc($resultUsuarios);
$dadosFeedbacks = mysqli_fetch_assoc($resultFeedbacks);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrador</title>
    <link rel="stylesheet" href="estilo123.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Bem-vindo ao Painel de Administração</h1>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Tarefas Pendentes</h5>
                        <p class="card-text"><?= $dadosTarefas['total']; ?> tarefas pendentes</p>
                        <a href="tarefas.php" class="btn btn-primary">Ver Tarefas</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Usuários Cadastrados</h5>
                        <p class="card-text"><?= $dadosUsuarios['total']; ?> usuários registrados</p>
                        <a href="usuarios.php" class="btn btn-primary">Ver Usuários</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Feedbacks Recebidos</h5>
                        <p class="card-text"><?= $dadosFeedbacks['total']; ?> feedbacks</p>
                        <a href="feedbacks.php" class="btn btn-primary">Ver Feedbacks</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5">
            <h2>Últimos Feedbacks</h2>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Usuário</th>
                        <th>Tarefa</th>
                        <th>Avaliação</th>
                        <th>Comentário</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sqlFeedbacks = "SELECT f.*, u.nome, t.rota FROM feedback f 
                                     JOIN usuarios u ON f.usuario_id = u.id 
                                     JOIN tarefas t ON f.tarefa_id = t.id
                                     ORDER BY f.data_feedback DESC LIMIT 5";
                    $feedbacksResult = mysqli_query($mysqli, $sqlFeedbacks);

                    while ($feedback = mysqli_fetch_assoc($feedbacksResult)) {
                        echo "<tr>
                                <td>{$feedback['nome']}</td>
                                <td>{$feedback['rota']}</td>
                                <td>{$feedback['avaliacao']} Estrelas</td>
                                <td>{$feedback['comentario']}</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>