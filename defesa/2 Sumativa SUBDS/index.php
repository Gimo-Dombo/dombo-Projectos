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
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h1>Gerenciamento de Filas Bancárias</h1>
        
        <?php if ($mensagem): ?>
            <p class="mensagem"><?= htmlspecialchars($mensagem) ?></p>
        <?php endif; ?>

        <div class="menu">
            <h2>Escolha uma opção:</h2>
            <div class="menu-grid">
                <a href="adicionar_cliente.php">Adicionar cliente à fila</a>
                <a href="atender_cliente.php">Atender próximo cliente</a>
                <a href="exibir_filas.php">Exibir filas de espera</a>
                <a href="visualizar_historico.php">Visualizar histórico de atendimentos</a>
                <a href="gerar_relatorio.php">Gerar relatório de atendimentos</a>
                <a href="limpar_dados.php">Limpar dados</a>
                <a href="login.php">Sair</a>
            </div>
        </div>
    </div>
</body>
</html>
