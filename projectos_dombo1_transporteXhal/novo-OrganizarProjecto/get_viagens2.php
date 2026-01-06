<?php

include('database.php');

// Consulta SQL para buscar viagens com informações relacionadas
$sql = "
    SELECT 
        v.id AS id,
        vi.matricula AS viatura,
        m.nome AS motorista,
        c.nome AS cobrador,
        v.horario_partida AS horario_partida,
        v.horario_chegada AS horario_chegada,
        TIMESTAMPDIFF(MINUTE, v.horario_partida, v.horario_chegada) AS tempo_viagem
    FROM 
        viagens v
    INNER JOIN 
        viaturas vi ON v.viatura_id = vi.id
    INNER JOIN 
        usuarios m ON v.motorista_id = m.id
    INNER JOIN 
        usuarios c ON v.cobrador_id = c.id
    ORDER BY 
        v.horario_partida DESC
";

// Executar a consulta e verificar erros
$result = $conn->query($sql);
if (!$result) {
    // Retorna o erro do SQL para debug
    die(json_encode(["erro" => "Erro na consulta SQL: " . $conn->error]));
}

// Verificar se há resultados e construir a resposta
$viagens = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $viagens[] = $row;
    }
}

// Retornar os dados em formato JSON
header('Content-Type: application/json');
echo json_encode($viagens);

// Fechar a conexão
$conn->close();
?>
