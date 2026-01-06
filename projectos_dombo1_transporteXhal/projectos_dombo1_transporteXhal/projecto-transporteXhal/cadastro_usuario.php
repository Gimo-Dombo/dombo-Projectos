<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Coleta e sanitização dos dados
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $apelido = filter_input(INPUT_POST, 'apelido', FILTER_SANITIZE_STRING);
    $cidade = filter_input(INPUT_POST, 'cidade', FILTER_SANITIZE_STRING);
    $bairro = filter_input(INPUT_POST, 'bairro', FILTER_SANITIZE_STRING);
    $data_nascimento = filter_input(INPUT_POST, 'data_nascimento', FILTER_SANITIZE_STRING);
    $genero = filter_input(INPUT_POST, 'genero', FILTER_SANITIZE_STRING);
    $celular = filter_input(INPUT_POST, 'celular', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $nome_utilizador = filter_input(INPUT_POST, 'nome_utilizador', FILTER_SANITIZE_STRING);
    $senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_STRING);
    $confirmar_senha = filter_input(INPUT_POST, 'confirmar_senha', FILTER_SANITIZE_STRING);
    $tipo = filter_input(INPUT_POST, 'tipo', FILTER_SANITIZE_STRING);

    // Validação básica
    if ($nome && $apelido && $cidade && $bairro && $data_nascimento && $genero && $celular && $email && $nome_utilizador && $senha && $confirmar_senha && $tipo) {
        // Prevenir SQL Injection
        $nome = $mysqli->real_escape_string($nome);
        $apelido = $mysqli->real_escape_string($apelido);
        $cidade = $mysqli->real_escape_string($cidade);
        $bairro = $mysqli->real_escape_string($bairro);
        $data_nascimento = $mysqli->real_escape_string($data_nascimento);
        $genero = $mysqli->real_escape_string($genero);
        $celular = $mysqli->real_escape_string($celular);
        $email = $mysqli->real_escape_string($email);
        $nome_utilizador = $mysqli->real_escape_string($nome_utilizador);
        $tipo = $mysqli->real_escape_string($tipo);

        // Verificar se o email já está registrado
        $sql = "SELECT id FROM usuarios WHERE email = '$email'";
        $result = $mysqli->query($sql);

        if ($result && $result->num_rows > 0) {
            $error = "O e-mail já está em uso.";
        } else {
            // Criptografar a senha
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            // Inserir usuário no banco
            $sql = "INSERT INTO utilizadores (nome, apelido, cidade, bairro, data_nascimento, genero, celular, email, nome_utilizador, senha, tipo) VALUES ('$nome', '$apelido', '$cidade', '$bairro', '$data_nascimento', '$genero', '$celular', '$email', '$nome_utilizador', '$senhaHash', '$tipo')";
            if ($mysqli->query($sql)) {
                $success = "Usuário cadastrado com sucesso! Você já pode fazer login.";
            } else {
                $error = "Erro ao cadastrar usuário: " . $mysqli->error;
            }
        }
    } else {
        $error = "Por favor, preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Cadastro</h1>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" name="nome" id="nome" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="apelido" class="form-label">Apelido</label>
                <input type="text" name="apelido" id="apelido" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="cidade" class="form-label">Cidade</label>
                <input type="text" name="cidade" id="cidade" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="bairro" class="form-label">Bairro</label>
                <input type="text" name="bairro" id="bairro" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="data_nascimento" class="form-label">Data de Nascimento</label>
                <input type="date" name="data_nascimento" id="data_nascimento" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="genero" class="form-label">Gênero</label>
                <select name="genero" id="genero" class="form-select" required>
                    <option value="masculino">Masculino</option>
                    <option value="feminino">Feminino</option>
                    <option value="outro">Outro</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="celular" class="form-label">Número de Telefone</label>
                <input type="text" name="celular" id="celular" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="nome_utilizador" class="form-label">Nome do Utilizador</label>
                <input type="text" name="nome_utilizador" id="nome_utilizador" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" name="senha" id="senha" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="confirmar_senha" class="form-label">Confirmar Senha</label>
                <input type="password" name="confirmar_senha" id="confirmar_senha" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo de Usuário</label>
                <select name="tipo" id="tipo" class="form-select" required>
                    <option value="motorista">Motorista</option>
                    <option value="proprietario">Proprietário</option>
                    <option value="passageiro">Passageiro</option>
                    <option value="admin">Administrador</option>
                    <option value="cobrador"> Cobrador </option>
                    <option value="outros">Outros</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
        </form>

        <div class="text-center mt-3">
            <a href="login22.php">Já tem uma conta? Faça login</a>
        </div>
    </div>

    <script> $(document).ready(function() {
         $('#senha, #confirmar_senha').on('keyup', function() { 
            if ($('#senha').val() === $('#confirmar_senha').val()) {
                 $('#senhaMessage').html('Senhas coincidem').css('color', 'green');
                  } else {
                     $('#senhaMessage').html('Senhas não coincidem').css('color', 'red'); 
                     }
                      });
                       });
                        </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
