<?php
include('db.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $cidade = $_POST['cidade'];
    $bairro = $_POST['bairro'];
    $nome_utilizador = $_POST['nome_utilizador'];
    $email = $_POST['email'];
    $celular = $_POST['celular'];
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];
    $tipo = $_POST['tipo'];
    $data_nascimento = $_POST['data_nascimento'];

    if ($senha !== $confirmar_senha) {
        echo json_encode(["message" => "As senhas não correspondem."]);
        exit;
    }

    $senha_hash = password_hash($senha, PASSWORD_BCRYPT);

    $sql = "INSERT INTO usuarios (nome, apelido, cidade, bairro, email, nome_utilizador, senha, tipo, celular, data_nascimento) 
            VALUES ('$nome', '$apelido', '$cidade', '$bairro', '$nome_utilizador','$email', '$senha_hash', '$celular', '$data_nascimento')";

    if ($mysqli->query($sql)) {
        $redirect = "";
        switch ($tipo) {
            case "proprietario":
                $redirect = "proprietario_dashboard.php";
                break;
            case "motorista":
                $redirect = "motorista_dashboard.php";
                break;
            case "cobrador":
                $redirect = "cobrador_dashboard.php";
                break;
            case "passageiro":
                $redirect = "passageiro_dashboard.php";
                break;
            default:
                $redirect = "principal_dashboard.php";
        }

        echo json_encode(["message" => "Cadastro realizado com sucesso!", "redirect" => $redirect]);
    } else {
        echo json_encode(["message" => "Erro ao cadastrar: " . $mysqli->error]);
    }
}

// Verificar se o formulário foi enviado
if (isset($_POST['cadastrar'])) {
    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $cidade = $_POST['cidade'];
    $bairro = $_POST['bairro'];
    $nome_utilizador = $_POST['nome_utilizador'];
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];
    $tipo = $_POST['tipo'];
    $data_nascimento = $_POST['data_nascimento'];

    // Foto de perfil
    $foto = $_FILES['foto']['name'];
    $foto_tmp = $_FILES['foto']['tmp_name'];
    $foto_destino = 'uploads/' . $foto;

    if ($senha != $confirmar_senha) {
        echo "As senhas não coincidem!";
    } else {
        // Verificar se o arquivo é uma imagem
        $extensao = pathinfo($foto, PATHINFO_EXTENSION);
        if (in_array($extensao, ['jpg', 'jpeg', 'png', 'gif'])) {
            // Mover o arquivo para o diretório de uploads
            move_uploaded_file($foto_tmp, $foto_destino);

            // Inserir no banco de dados
            $sql = "INSERT INTO usuarios (nome, apelido, cidade, bairro, nome_utilizador, senha, tipo, data_nascimento, foto) 
                    VALUES ('$nome', '$apelido', '$cidade', '$bairro', '$nome_utilizador', '$senha', '$tipo', '$data_nascimento', '$foto')";

            if ($mysqli->query($sql)) {
                header('Location: login.php');
            } else {
                echo "Erro ao cadastrar usuário!";
            }
        } else {
            echo "Formato de imagem não permitido!";
        }
    }
}



?>