<?php
include __DIR__ . '/../php/conexao.php'; // Adjusted path to conexao.php
include 'funcoes_pagamentos.php';

$id = isset($_POST['id_funcionario']) ? intval($_POST['id_funcionario']) : 0;
if ($id === 0) {
    die(json_encode(['error' => 'ID do funcionário não fornecido ou inválido.']));
}

$sql = "SELECT nome, salario_base, horas_jornada, meses_trabalhados FROM usuarios WHERE id = $id";
$res = $mysqli->query($sql);
$funcionario = $res->fetch_assoc();

$hr = $mysqli->query("
    SELECT 
        SUM(horas_trabalhadas) as ht, 
        SUM(horas_extras) as he, 
        SUM(horas_noturnas) as hn, 
        COUNT(CASE WHEN status = 'falta' THEN 1 END) as faltas 
    FROM presencas 
    WHERE id_funcionario = $id
")->fetch_assoc();

$valor_hora = $funcionario['salario_base'] / $funcionario['horas_jornada'];

$salario = calcularPagamentoMensal($funcionario['salario_base'], $hr['ht'] + $hr['he'], $funcionario['horas_jornada']);
$adicional_noturno = calcularAdicionalNoturno($hr['hn'], $valor_hora);
$decimo = calcularDecimoTerceiro($funcionario['salario_base'], $funcionario['meses_trabalhados']);
$ferias = calcularFerias($funcionario['salario_base']);

echo json_encode([
    'nome_funcionario' => $funcionario['nome'],
    'salario_mensal' => number_format($salario, 2, '.', ''),
    'adicional_noturno' => number_format($adicional_noturno, 2, '.', ''),
    'decimo_terceiro' => number_format($decimo, 2, '.', ''),
    'ferias' => number_format($ferias, 2, '.', ''),
    'faltas' => $hr['faltas']
]);
?>
