<?php
// Função para calcular horas extras
function horasExtras($funcionario_id) {
    global $mysqli;
    $sql = "SELECT SUM(horas_extras) AS total FROM presencas WHERE id_funcionario = $funcionario_id AND horas_extras > 0";
    $result = $mysqli->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

// Função para calcular horas noturnas
function horasNoturnas($funcionario_id) {
    global $mysqli;
    $sql = "SELECT SUM(horas_noturnas) AS total FROM presencas WHERE id_funcionario = $funcionario_id AND horas_noturnas > 0";
    $result = $mysqli->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}
?>
