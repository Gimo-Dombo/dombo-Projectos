<?php
// chat.php
header('Content-Type: application/json');

// Caminho para o arquivo JSON
$chatFile = 'chat.json';

// Inicializar o arquivo se ele não existir
if (!file_exists($chatFile)) {
    file_put_contents($chatFile, json_encode([]));
}

// Verificar o método da requisição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar e sanitizar os dados recebidos
    $message = isset($_POST['message']) ? trim(htmlspecialchars($_POST['message'])) : null;
    $user = isset($_POST['user']) ? trim(htmlspecialchars($_POST['user'])) : null;

    if (!$message || !$user) {
        echo json_encode(["status" => "error", "message" => "Campos 'message' e 'user' são obrigatórios."]);
        http_response_code(400); // Bad Request
        exit();
    }

    // Carregar os dados existentes
    $data = json_decode(file_get_contents($chatFile), true);

    // Adicionar a nova mensagem
    $data[] = [
        "user" => $user,
        "message" => $message,
        "timestamp" => date('Y-m-d H:i:s')
    ];

    // Salvar os dados no arquivo
    if (file_put_contents($chatFile, json_encode($data, JSON_PRETTY_PRINT))) {
        echo json_encode(["status" => "success", "message" => "Mensagem enviada com sucesso."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Falha ao salvar a mensagem."]);
        http_response_code(500); // Internal Server Error
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Carregar e exibir as mensagens
    $data = json_decode(file_get_contents($chatFile), true);
    echo json_encode($data);
} else {
    echo json_encode(["status" => "error", "message" => "Método HTTP não permitido."]);
    http_response_code(405); // Method Not Allowed
}
?>
