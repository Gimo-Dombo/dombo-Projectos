<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['usuario_id'];
    $novaSenha = password_hash("senha123", PASSWORD_DEFAULT);

    $sql = "UPDATE utilizadores SET senha = '$novaSenha' WHERE id = $id";
    if (mysqli_query($mysqli, $sql)) {
        echo json_encode(["mensagem" => "Senha redefinida para 'senha123'."]);
    } else {
        echo json_encode(["mensagem" => "Erro ao redefinir senha: " . mysqli_error($conn)]);
    }
}
?>