<?php

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'login') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    $usuario = mysqli_fetch_assoc($result);

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $token = bin2hex(random_bytes(16));

        $sql_sessao = "INSERT INTO sessoes (usuario_id, token) VALUES ('{$usuario['id']}', '$token')";
        mysqli_query($conn, $sql_sessao);

        registrar_log($usuario['id'], "Usuário logado", $conn);

        echo json_encode(["status" => "sucesso", "message" => "Login realizado com sucesso!", "token" => $token]);
    } else {
        echo json_encode(["status" => "erro", "message" => "Credenciais inválidas!"]);
    }
    exit;
}

?>