<?php

  include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = $mysqli->real_escape_string($_POST['emailOrPhone']);

    // Verificar se o usuário existe
    $query = "SELECT * FROM usuarios WHERE email = '$input' OR celular = '$input'";
    $result = $mysqli->query($query);

    if ($result->num_rows > 0) {
        // Simula o envio do código de recuperação
        $codigo = rand(100000, 999999);
        // Atualizar no banco (opcional, para validação futura)
        $user = $result->fetch_assoc();
        $mysqli->query("UPDATE usuarios SET codigo_recuperacao = '$codigo' WHERE id = {$user['id']}");

        // Simular envio (pode usar mail() ou uma API de SMS)
        echo "Código de recuperação enviado para $input.";
    } else {
        echo "Nenhum usuário encontrado com este e-mail ou número de celular.";
    }
}
?>