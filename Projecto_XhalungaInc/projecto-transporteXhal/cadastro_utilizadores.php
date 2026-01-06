<?php

include('db.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $cidade = $_POST['cidade'];
    $bairro = $_POST['bairro'];
    $nome_utilizador = $_POST['nome_utilizador'];
    $senha = password_hash($_POST['senha'], PASSWORD_BCRYPT);
    $tipo = $_POST['tipo'];
    $data_nascimento = $_POST['data_nascimento'];

    $sql = "INSERT INTO usuarios (nome, apelido, cidade, bairro, nome_utilizador, senha, tipo, data_nascimento) 
            VALUES ('$nome', '$apelido', '$cidade', '$bairro', '$nome_utilizador', '$senha', '$tipo', '$data_nascimento')";

    if ($mysqli->query($sql)) {
        echo json_encode(["success" => true, "redirect" => "dashboard_$tipo.php"]);
    } else {
        echo json_encode(["success" => false, "error" => $mysqli->error]);
    }
    exit;
}
?>