<?php
function calcularPagamentoMensal($salario_base, $horas_trabalhadas, $horas_jornada) {
    return ($salario_base / $horas_jornada) * $horas_trabalhadas;
}

function calcularAdicionalNoturno($total_horas_noturnas, $valor_hora) {
    return $total_horas_noturnas * $valor_hora * 0.2;
}

function calcularDecimoTerceiro($salario_base, $meses_trabalhados) {
    return ($salario_base * $meses_trabalhados) / 12;
}

function calcularFerias($salario_base) {
    return $salario_base + ($salario_base * 1/3);
}
?>
