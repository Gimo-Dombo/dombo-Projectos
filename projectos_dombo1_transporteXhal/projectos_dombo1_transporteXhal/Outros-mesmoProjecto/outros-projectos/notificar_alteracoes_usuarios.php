<?php
include 'db.php';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'confirmar_alteracao') {
    $notificacao_id = $_POST['notificacao_id'];

    $sql = "UPDATE notificacoes SET status = 'confirmado' WHERE id = $notificacao_id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "sucesso", "mensagem" => "Alteração confirmada pelo usuário."]);
    } else {
        echo json_encode(["status" => "erro", "mensagem" => "Erro ao confirmar alteração: " . mysqli_error($conn)]);
    }
    exit;
}

?>