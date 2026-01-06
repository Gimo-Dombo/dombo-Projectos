<?php
require 'conexao.php';

header('Content-Type: application/json; charset=utf-8');

try {
    // Verifica se a conexão está ativa
    if (!$mysqli instanceof mysqli) {
        throw new Exception("Erro na conexão com o banco de dados.");
    }

    // Prepara a consulta SQL
    $sql = "SELECT id, nome, descricao, categoria, data_registro, 
                   IFNULL(imagem, '') AS imagem 
            FROM cardapio_dia 
            ORDER BY data_registro DESC";

    // Executa a consulta
    $result = $mysqli->query($sql);
    if (!$result) {
        throw new Exception("Erro ao executar consulta: " . $mysqli->error);
    }

    $pratos = [];

    // Processa os resultados
    while ($row = $result->fetch_assoc()) {
        // Converte a imagem binária para base64 apenas se existir
        if (!empty($row['imagem'])) {
            $row['imagem'] = base64_encode($row['imagem']);
        }

        // Sanitiza apenas campos de texto
        foreach (['nome', 'descricao', 'categoria'] as $campo) {
            $row[$campo] = htmlspecialchars($row[$campo]);
        }

        $pratos[] = $row;
    }

    // Libera a memória do resultado
    $result->free();

    // Retorna os dados em formato JSON
    echo json_encode([
        'success' => true,
        'data' => $pratos,
        'count' => count($pratos),
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    // Registra erro no log (importante em produção)
    error_log($e->getMessage());

    // Retorna mensagem de erro formatada
    echo json_encode([
        'success' => false,
        'error' => 'Ocorreu um erro ao processar sua solicitação.',
        'message' => $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ]);
} finally {
    // Fecha a conexão se existir
    if (isset($mysqli) && $mysqli instanceof mysqli) {
        $mysqli->close();
    }
}
?>