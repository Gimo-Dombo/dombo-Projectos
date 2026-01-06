<?php
session_start();
require_once 'database.php';

// Verificar se o usuário está autenticado
if (!isset($_SESSION['usuario_id'])) {
    die("Acesso negado.");
}

// Obter o ID do usuário autenticado
$usuario_id = $_SESSION['usuario_id'];

// Obter os dados do formulário e validar a entrada
$data_aquisicao_carta = mysqli_real_escape_string($conn, $_POST['data_aquisicao_carta'] ?? '');
$local_aquisicao_carta = mysqli_real_escape_string($conn, $_POST['local_aquisicao_carta'] ?? '');
$ano_inicio_transporte = isset($_POST['ano_inicio_transporte']) ? (int)$_POST['ano_inicio_transporte'] : null;
$bairro = mysqli_real_escape_string($conn, $_POST['bairro'] ?? '');
$terminal_partida = mysqli_real_escape_string($conn, $_POST['terminal_partida'] ?? '');
$terminal_destino = mysqli_real_escape_string($conn, $_POST['terminal_destino'] ?? '');
$viatura_id = isset($_POST['viatura_id']) ? (int)$_POST['viatura_id'] : null;

// Verificar se todos os campos obrigatórios estão preenchidos
if (empty($data_aquisicao_carta) || empty($local_aquisicao_carta) || is_null($ano_inicio_transporte) || empty($bairro) || empty($terminal_partida) || empty($terminal_destino) || is_null($viatura_id)) {
    echo "Por favor, preencha todos os campos obrigatórios. <a href='dashboard_motorista.php'>Voltar à Página Inicial</a>";
    exit();
}

// Verificar se a data está em um formato válido
if (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $data_aquisicao_carta)) {
    echo "Formato de data inválido. Utilize o formato YYYY-MM-DD. <a href='dashboard_motorista.php'>Voltar à Página Inicial</a>";
    exit();
}

// Salvar dados no banco de dados
$sql = "INSERT INTO motoristas (usuario_id, data_aquisicao_carta, local_aquisicao_carta, ano_inicio_transporte, bairro, terminal_partida, terminal_destino, viatura_id)
        VALUES ('$usuario_id', '$data_aquisicao_carta', '$local_aquisicao_carta', '$ano_inicio_transporte', '$bairro', '$terminal_partida', '$terminal_destino', '$viatura_id')";

if (mysqli_query($conn, $sql)) {
    echo "Cadastro finalizado com sucesso.";
    header("Location: dashboard_motorista.php");
    exit();
} else {
    echo "Erro ao salvar dados: " . mysqli_error($conn) . " <a href='dashboard_motorista.php'>Voltar à Página Inicial</a>";
}

mysqli_close($conn);
?>
