<?php
session_start();
require_once 'database.php';

// Verificar se o usuário está autenticado
if (!isset($_SESSION['usuario_id'])) {
    die("Acesso negado.");
}

// Obter o ID do usuário autenticado
$usuario_id = $_SESSION['usuario_id'];

// Obter os dados do formulário
$data_aquisicao_carta = mysqli_real_escape_string($conn, $_POST['data_aquisicao_carta'] ?? '');
$local_aquisicao_carta = mysqli_real_escape_string($conn, $_POST['local_aquisicao_carta'] ?? '');
$ano_inicio_transporte = (int)$_POST['ano_inicio_transporte'];
$bairro = mysqli_real_escape_string($conn, $_POST['bairro'] ?? '');
$terminal_partida = mysqli_real_escape_string($conn, $_POST['terminal_partida'] ?? '');
$terminal_destino = mysqli_real_escape_string($conn, $_POST['terminal_destino'] ?? '');
$viatura_id = (int)$_POST['viatura_id'];

// Salvar dados no banco de dados
$sql = "INSERT INTO motoristas (usuario_id, data_aquisicao_carta, local_aquisicao_carta, ano_inicio_transporte, bairro, terminal_partida, terminal_destino, viatura_id)
        VALUES ('$usuario_id', '$data_aquisicao_carta', '$local_aquisicao_carta', '$ano_inicio_transporte', '$bairro', '$terminal_partida', '$terminal_destino', '$viatura_id')";

if (mysqli_query($conn, $sql)) {
    echo "Cadastro finalizado com sucesso.";
    header("Location: dashboard_motorista.php");
    exit();
} else {
    echo "Erro ao salvar dados: " . mysqli_error($conn) . "<a href='dashboard_motorista.php'> Voltar a Pagina Inicial <a/> ";
}
