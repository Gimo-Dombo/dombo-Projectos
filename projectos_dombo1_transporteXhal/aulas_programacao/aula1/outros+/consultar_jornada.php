<?php
include 'php/conexao.php';
session_start();

// Verificar se o ID do gerente/usuário está definido
$usuario_id = isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : 0;

if ($usuario_id == 0) {
    echo "Erro: Usuário não autenticado.";
    exit;
}

// Filtros (caso existam no GET)
$filtro_horario = isset($_GET['horario']) ? $mysqli->real_escape_string($_GET['horario']) : '';
$filtro_dia = isset($_GET['dia']) ? $mysqli->real_escape_string($_GET['dia']) : '';

// Consulta SQL
$sql = "SELECT * FROM jornadas_trabalho WHERE usuario_id = '$usuario_id'";

if (!empty($filtro_horario)) {
    $sql .= " AND horario = '$filtro_horario'";
}
if (!empty($filtro_dia)) {
    $sql .= " AND dias LIKE '%$filtro_dia%'";
}

$resultado = mysqli_query($mysqli, $sql);

if (!$resultado) {
    echo "Erro na consulta: " . mysqli_error($mysqli);
    exit;
}

// Exibir os dados
while ($linha = mysqli_fetch_assoc($resultado)) {
    echo "<p><b>Data:</b> {$linha['data']} – <b>Entrada:</b> {$linha['hora_entrada']} | <b>Saída:</b> {$linha['hora_saida']} | <b>Horário:</b> {$linha['horario']} | <b>Observações:</b> {$linha['observacoes']}</p>";
}
?>
