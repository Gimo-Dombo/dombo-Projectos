<?php
// Conexão com o banco de dados usando mysqli
include 'db.php';

// Adicionar usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'adicionar_usuario') {
    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $bairro = $_POST['bairro'];
    $cidade = $_POST['cidade'];
    $email = $_POST['email'];
    $celular = $_POST['celular'];
    $data_nascimento = $_POST['data_nascimento'];
    $genero = $_POST['genero'];
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];
    $tipo = $_POST['tipo'];

    // Validações
    if ($senha !== $confirmar_senha) {
        echo json_encode(["status" => "erro", "message" => "Senhas não coincidem!"]);
        exit;
    }

    $senha_criptografada = password_hash($senha, PASSWORD_BCRYPT);

    // Inserir no banco de dados
    $sql = "INSERT INTO utilizadores (nome, apelido, bairro, cidade, email, celular, data_nascimento, genero, senha, tipo)
            VALUES ('$nome', '$apelido', '$bairro', '$cidade', '$email', '$celular', '$data_nascimento', '$genero', '$senha_criptografada', '$tipo')";

    if (mysqli_query($mysqli, $sql)) {
        echo json_encode(["status" => "sucesso", "message" => "Usuário adicionado com sucesso!"]);
    } else {
        echo json_encode(["status" => "erro", "message" => "Erro ao adicionar usuário: " . mysqli_error($mysqli)]);
    }
    exit;
}

// Outras operações podem ser adicionadas aqui para gerenciamento de viaturas, login, etc.
?>