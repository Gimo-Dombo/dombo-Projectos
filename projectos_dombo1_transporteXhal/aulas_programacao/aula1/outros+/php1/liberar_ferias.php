<?php
include __DIR__ . '/../php/conexao.php'; // Caminho para a conexão

if (isset($_POST['funcionario_id'])) {
    $id = (int) $_POST['funcionario_id']; // Cast para int para evitar SQL Injection básico

    $sql = "UPDATE usuarios SET status_ferias = 'sim' WHERE id = $id";

    if ($mysqli->query($sql)) {
        echo json_encode(['mensagem' => 'Férias liberadas com sucesso.']);
    } else {
        echo json_encode(['mensagem' => 'Erro ao liberar férias.']);
    }
} else {
    echo json_encode(['mensagem' => 'ID do funcionário não recebido.']);
}
?>
