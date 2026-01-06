<?php
header('Content-Type: application/json');
session_start();
if ($_SESSION['cargo'] !== 'patrao') {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Acesso não autorizado.']);
    exit;
}

include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php
include 'funcoes_financeiras.php';

function buscarHorasExtras($id) {
    // Implement the logic to fetch extra hours for the employee
    // Example: return a dummy value for now
    return 20; // Replace with actual logic
}

function buscarFaltas($id) {
    // Implement the logic to fetch absences for the employee
    // Example: return a dummy value for now
    return 2; // Replace with actual logic
}

function buscarHorasTrabalhadas($id) {
    // Implement the logic to fetch worked hours for the employee
    // Example: return a dummy value for now
    return 160; // Replace with actual logic
}

function buscarHorasNoturnas($id) {
    // Implement the logic to fetch night hours for the employee
    // Example: return a dummy value for now
    return 10; // Replace with actual logic
}

function buscarMesesTrabalhados($id) {
    // Implement the logic to fetch months worked for the employee
    // Example: return a dummy value for now
    return 12; // Replace with actual logic
}

$funcionarios = [];

$sql = "SELECT id, nome, cargo, salario_base FROM usuarios";
$query = mysqli_query($mysqli, $sql);

while ($f = mysqli_fetch_assoc($query)) {
    $id = $f['id'];
    $salario_base = $f['salario_base'];

    // Suponha que temos essas funções que buscam do sistema
    $horas_trabalhadas = buscarHorasTrabalhadas($id);
    $faltas = buscarFaltas($id);
    $horas_extras = buscarHorasExtras($id);
    $horas_noturnas = buscarHorasNoturnas($id);
    $meses_trabalhados = buscarMesesTrabalhados($id);

    $valor_hora = $salario_base / 160;

    $pagamento_mensal = calcularPagamentoMensal($salario_base, $horas_trabalhadas, 160);
    $adicional_noturno = calcularAdicionalNoturno($horas_noturnas, $valor_hora);
    $decimo_terceiro = calcularDecimoTerceiro($salario_base, $meses_trabalhados);
    $ferias = calcularFerias($salario_base);

    $total_pagamento = $pagamento_mensal + $adicional_noturno + $horas_extras * $valor_hora;

    $funcionarios[] = [
        'id' => $id,
        'nome' => $f['nome'],
        'cargo' => $f['cargo'],
        'salario_base' => $salario_base,
        'horas_trabalhadas' => $horas_trabalhadas,
        'faltas' => $faltas,
        'horas_extras' => $horas_extras,
        'adicional_noturno' => number_format($adicional_noturno, 2, ',', '.'),
        'decimo_terceiro' => number_format($decimo_terceiro, 2, ',', '.'),
        'ferias' => number_format($ferias, 2, ',', '.'),
        'total_pagamento' => number_format($total_pagamento, 2, ',', '.')
    ];
}

echo json_encode(['status' => 'sucesso', 'funcionarios' => $funcionarios]);
