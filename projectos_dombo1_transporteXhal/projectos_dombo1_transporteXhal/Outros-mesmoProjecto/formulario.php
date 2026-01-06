<?php

include('db.php');

// Verifica se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'adicionar_usuario') {
    // Recebe os dados do formulário
    $nome = $mysqli->real_escape_string($_POST['nome']);
    $apelido = $mysqli->real_escape_string($_POST['apelido']);
    $bairro = $mysqli->real_escape_string($_POST['bairro']);
    $cidade = $mysqli->real_escape_string($_POST['cidade']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $celular = $mysqli->real_escape_string($_POST['celular']);
    $nome_utilizador = $mysqli->real_escape_string($_POST['nome_utilizador']);
    $data_nascimento = $mysqli->real_escape_string($_POST['data_nascimento']);
    $genero = $mysqli->real_escape_string($_POST['genero']);
    $senha = $mysqli->real_escape_string($_POST['senha']);
    $confirmar_senha = $mysqli->real_escape_string($_POST['confirmar_senha']);
    $tipo = $mysqli->real_escape_string($_POST['tipo']);

    // Validação básica
    if ($senha !== $confirmar_senha) {
        echo json_encode(["status" => "erro", "message" => "As senhas não coincidem."]);
        exit;
    }

    // Criptografar a senha antes de armazená-la
    $senha_hash = password_hash($senha, PASSWORD_BCRYPT);

    // SQL para inserir os dados
    $sql = "INSERT INTO utilizadores (nome, apelido, bairro, cidade, email, celular, nome_utilizador, data_nascimento, genero, senha, tipo)
            VALUES ('$nome', '$apelido', '$bairro', '$cidade', '$email', '$celular', '$nome_utilizador', '$data_nascimento', '$genero', '$senha_hash', '$tipo')";

    // Executa a query
    if ($mysqli->query($sql)) {
        echo json_encode(["status" => "sucesso", "message" => "Usuário registrado com sucesso!"]);
    } else {
        echo json_encode(["status" => "erro", "message" => "Erro ao registrar usuário: " . $mysqli->error]);
    }
} else {
    echo json_encode(["status" => "erro", "message" => "Requisição inválida."]);
}

// Fecha a conexão com o banco de dados
$mysqli->close();
?>