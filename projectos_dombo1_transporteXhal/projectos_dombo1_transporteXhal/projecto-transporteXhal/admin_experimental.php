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
    <link rel="stylesheet" href="estilos1234.css">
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
                <li><a href="#overview">Visão Geral</a></li>
                <li><a href="#schedule">Agendar Viagens</a></li>
                <li><a href="#associate-vehicle">Associar Viatura</a></li>
                <li><a href="#route-adherence">Adesão à Rota</a></li>
                <li><a href="#route-api">API de Rotas</a></li>
                <li><a href="#associate-collector">Associação de Cobrador</a></li>
                <li><a href="#associate-driver">Associação de Motorista</a></li>
            </ul>
        </aside>
        <main class="content">
            <section id="overview">
                <h2>Visão Geral</h2>
                <p>Tarefas Pendentes: <?php echo $dadosTarefas['total']; ?></p>
                <p>Usuários: <?php echo $dadosUsuarios['total']; ?></p>
                <p>Feedbacks: <?php echo $dadosFeedbacks['total']; ?></p>
            </section>
            <section id="schedule">
                <h2>Agendar Viagens</h2>
                <p>Conteúdo para agendar viagens.</p>
            </section>
            <section id="associate-vehicle">
                <h2>Associar Viatura</h2>
                <p>Conteúdo para associar viatura.</p>
            </section>
            <section id="route-adherence">
                <h2>Adesão à Rota</h2>
                <p>Conteúdo para adesão à rota.</p>
            </section>
            <section id="route-api">
                <h2>API de Rotas</h2>
                <p>Conteúdo para API de rotas.</p>
            </section>
            <section id="associate-collector">
                <h2>Associação de Cobrador</h2>
                <p>Conteúdo para associação de cobrador.</p>
            </section>
            <section id="associate-driver">
                <h2>Associação de Motorista</h2>
                <p>Conteúdo para associação de motorista.</p>
            </section>
        </main>
    </div>
</body>
</html>
