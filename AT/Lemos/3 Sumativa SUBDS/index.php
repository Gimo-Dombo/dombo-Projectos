<?php
session_start();

if (!isset($_SESSION['filas'])) {
    $_SESSION['filas'] = ['prioritaria' => [], 'regular' => []];
}
if (!isset($_SESSION['historico'])) {
    $_SESSION['historico'] = [];
}

$mensagem = $_GET['msg'] ?? ''; // Recebe mensagens de redirecionamento
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Filas Bancárias</title>
    <!-- Link para o Bootstrap 4 para melhorar a responsividade e a aparência -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
    <!-- Seu arquivo de estilos personalizados -->
    
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Gerenciamento de Filas Bancárias</h1>
        
        <?php if ($mensagem): ?>
            <div class="alert"><?= htmlspecialchars($mensagem) ?></div>
        <?php endif; ?>

        <div class="row">
            <!-- Coluna 1: Menu -->
            <div class="col-12 col-md-6">
                <h2>Escolha uma opção:</h2>
                <div class="list-group">
                    <a href="adicionar_cliente.php" class="list-group-item list-group-item-action list-group-item-primary">Adicionar cliente à fila</a>
                    <a href="atender_cliente.php" class="list-group-item list-group-item-action list-group-item-success">Atender próximo cliente</a>
                    <a href="exibir_filas.php" class="list-group-item list-group-item-action list-group-item-info">Exibir filas de espera</a>
                    <a href="visualizar_historico.php" class="list-group-item list-group-item-action list-group-item-warning">Visualizar histórico de atendimentos</a>
                    <a href="gerar_relatorio.php" class="list-group-item list-group-item-action list-group-item-danger">Gerar relatório de atendimentos</a>
                    <a href="limpar_dados.php" class="list-group-item list-group-item-action text-danger">Limpar dados</a>
                    <a href="login.php" class="list-group-item list-group-item-action text-danger">Sair</a>
                </div>
            </div>

            <!-- Coluna 2: Descrição -->
            <div class="col-12 col-md-6">
                <h2 class="h4 text-secondary">Bem-vindo ao sistema de gerenciamento de filas!</h2>
                <p class="lead">Escolha uma das opções acima para gerenciar as filas de atendimento e histórico. Tudo de forma rápida e eficiente!</p>
            </div>
        </div>

        <!-- Botão de voltar -->
        <a href="index.php" class="btn-voltar">Voltar</a>
    </div>

    <!-- Scripts do Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
