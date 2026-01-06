<?php
// Conexão com o banco de dados
include('conexao.php');

// Função para obter horas trabalhadas do mês atual
function horasTrabalhadasMes($funcionario_id) {
    global $mysqli;
    $sql = "SELECT SUM(horas_trabalhadas) AS total FROM presencas WHERE id_funcionario = $funcionario_id AND MONTH(data) = MONTH(CURRENT_DATE())";
    $result = $mysqli->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

// Função para obter faltas do mês
function faltasMes($funcionario_id) {
    global $mysqli;
    $sql = "SELECT COUNT(*) AS total FROM faltas WHERE funcionario_id = $funcionario_id AND MONTH(data) = MONTH(CURRENT_DATE())";
    $result = $mysqli->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}
?>
