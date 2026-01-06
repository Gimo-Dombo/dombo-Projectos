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
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="estilo123.css">
</head>
<body>
    <header class="top-bar">
        <h1>Admin Dashboard</h1>
        <div class="user-info">
            <span>Bem-vindo, <?php echo $_SESSION['nome']; ?></span>
            <a href="logout.php">Sair</a>
        </div>
    </header>
    <div class="main-container">
        <aside class="sidebar">
            <button class="toggle-btn">☰</button>
            <ul>
                <li><a href="admin_dashboard2222.php">Visão Geral</a></li>
                <li><a href="agendar_viagens22.php">Agendar Viagens</a></li>
                <li><a href="associar_viatura.php">Associar Viatura</a></li>
                <li><a href="adesao_rota.php">Adesão à Rota</a></li>
                <li><a href="api_rota.php">API de Rotas</a></li>
                <li><a href="associacao_cobrador.php">Associação de Cobrador</a></li>
                <li><a href="associacao_motorista.php">Associação de Motorista</a></li>
            </ul>
        </aside>
        <main class="content">
            <h2>Bem-vindo ao Admin Dashboard</h2>
            <p>Selecione uma funcionalidade no menu à esquerda.</p>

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
        </main>
    </div>
    <footer>
        Projecto Integrado - 2024, Jimo Dombo
    </footer>
    <script src="estilos22.js"></script>
</body>
</html>
