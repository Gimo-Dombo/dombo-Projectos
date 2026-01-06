<?php
include "php/conexao.php";

if (isset($_POST['usuario_id'])) {
  //  $usuario_id = intval($_POST['usuario_id']); // Sanitize
    $id_funcionario = intval($_POST['usuario_id']); // Sanitize

    $sql = "SELECT entrada, saida, em_periodo_probatorio, data_inicio_probatorio, data_fim_probatorio 
            FROM configuracoes_jornada 
            WHERE usuario_id = $funcionario_id AND ativo = 1";

    $res = $mysqli->query($sql);

    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();

        $entrada = new DateTime($row['entrada']);
        $saida = new DateTime($row['saida']);
        $intervalo = $entrada->diff($saida);

        $horas_trabalho = $intervalo->format('%h horas e %i minutos');

        $resposta = [
            "entrada" => $row['entrada'],
            "saida" => $row['saida'],
            "horas_trabalho" => $horas_trabalho,
            "em_periodo_probatorio" => $row['em_periodo_probatorio'],
            "inicio_probatorio" => $row['data_inicio_probatorio'],
            "fim_probatorio" => $row['data_fim_probatorio']
        ];

        echo json_encode($resposta);
    } else {
        echo json_encode(["erro" => "Configuração não encontrada."]);
    }
} else {
    echo json_encode(["erro" => "ID do funcionário não recebido."]);
}
?>
