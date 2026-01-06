<?php 
include('database.php');

// Sincronizar cobradores da tabela usuarios para cobradores
if (isset($_POST['sincronizar_cobradores'])) {
    $sql = "SELECT id AS usuario_id, nome, foto_perfil, rota_id FROM usuarios WHERE tipo_usuario = 'cobrador'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $usuario_id = $row['usuario_id'];
            $nome = $row['nome'];
            $foto = $row['foto_perfil'];
            $rota_id = $row['rota_id'] ?? NULL;

            // Verifica se o cobrador já existe na tabela cobradores
            $check = "SELECT id FROM cobradores WHERE usuario_id = '$usuario_id'";
            $checkResult = mysqli_query($conn, $check);

            if (mysqli_num_rows($checkResult) == 0) {
                $insert = "INSERT INTO cobradores (nome, foto_perfil, rota_id, usuario_id)
                           VALUES ('$nome', '$foto', '$rota_id', '$usuario_id')";

                if (mysqli_query($conn, $insert)) {
                    $mensagem .= "Cobrador '$nome' sincronizado com sucesso.<br>";
                } else {
                    $mensagem .= "Erro ao inserir cobrador '$nome': " . mysqli_error($conn) . "<br>";
                }
            } else {
                $mensagem .= "Cobrador '$nome' já está sincronizado.<br>";
            }
        }
    } else {
        $mensagem = "Nenhum cobrador encontrado na tabela de usuários.";
    }
}


// Consulta para buscar os usuários
$sqlUsuarios = "SELECT * FROM usuarios";
$usuariosResult = mysqli_query($conn, $sqlUsuarios);

// Consulta para buscar as tarefas com nome do motorista e matrícula da viatura
$sqlTarefas = "SELECT tarefas.*, usuarios.nome AS nome_motorista, viaturas.matricula 
               FROM tarefas 
               JOIN usuarios ON tarefas.usuario_id = usuarios.id 
               JOIN viaturas ON tarefas.viatura_id = viaturas.id";
$tarefasResult = mysqli_query($conn, $sqlTarefas);

// Função para enviar notificação de erro de login
function enviarNotificacaoErroLogin($email) {
    $adminEmail = "dombo1gimo@gmail.com";
    $subject = "Erro de Login";
    $message = "O usuário com o email $email tentou fazer login e falhou.";
    mail($adminEmail, $subject, $message);
}

// Função para enviar a senha ao usuário (NÃO recomendado em produção)
function enviarSenhaUsuario($email) {
    global $conn;

    // Verifica se o email existe
    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        // Gera uma nova senha aleatória
        $novaSenha = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8);
        $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);

        // Atualiza a senha no banco
        $updateSql = "UPDATE usuarios SET senha = '$senhaHash' WHERE email = '$email'";
        if (mysqli_query($conn, $updateSql)) {
            // Envia a nova senha para o email do usuário
            $subject = "Recuperação de Senha";
            $message = "Sua nova senha é: $novaSenha\n\nPor favor, troque após o login.";
            $headers = "From: sistema@seudominio.com"; // Altere para seu e-mail real
            mail($email, $subject, $message, $headers);

            echo "<script>alert('Nova senha enviada para o email informado.');</script>";
        } else {
            echo "<script>alert('Erro ao atualizar a senha.');</script>";
        }
    } else {
        echo "<script>alert('Email não encontrado.');</script>";
    }
}


// Verifica se o formulário de recuperação de senha foi enviado
if (isset($_POST['recuperar_senha'])) {
    $email = $_POST['email'];
    enviarSenhaUsuario($email);
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Administrador</title>
    <link rel="stylesheet" href="estilo1200.css">
    <style>
        .profile-img-small {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
    <script>
        function togglePasswordVisibility(idCampo) {
            var campo = document.getElementById(idCampo);
            campo.type = (campo.type === "password") ? "text" : "password";
        }
    </script>
</head>
<body>
    <div class="container mt-5">
        <h1>Dashboard do Administrador</h1>

        <!-- Formulário de Recuperação de Senha -->
        <h2>Recuperar Senha</h2>
        <form method="post">
            <label for="email">Email do Usuário:</label>
            <input type="email" id="email" name="email" required>
            <button type="submit" name="recuperar_senha">Recuperar Senha</button>
        </form>

        <!-- Seção de Usuários -->
        <h2>Usuários Cadastrados</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nº</th>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Categoria</th>
                    <th>Senha (Hash)</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $contador = 1;
                while ($row = mysqli_fetch_assoc($usuariosResult)): ?>
                    <tr>
                        <td><?= $contador++; ?></td>
                        <td><img src="<?= htmlspecialchars($row['foto_perfil']); ?>" alt="Foto do Usuário" class="profile-img-small"></td>
                        <td><?= htmlspecialchars($row['nome']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['tipo_usuario']); ?></td>
                        <td>
                            <input type="password" id="senha<?= $row['id']; ?>" value="<?= htmlspecialchars($row['senha']); ?>" readonly>
                            <button type="button" onclick="togglePasswordVisibility('senha<?= $row['id']; ?>')">👁️</button>
                        </td>
                        <td>
                            <a href="editar_usuario.php?id=<?= $row['id']; ?>">Editar</a> | 
                            <a href="remover_usuario.php?id=<?= $row['id']; ?>">Remover</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Seção de Tarefas -->
        <h2>Tarefas Agendadas</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Rota</th>
                    <th>Data</th>
                    <th>Início</th>
                    <th>Fim</th>
                    <th>Status</th>
                    <th>Veículo</th>
                    <th>Motorista</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($tarefasResult)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['rota'] ?? ''); ?></td>
                        <td><?= htmlspecialchars($row['data_viagem'] ?? ''); ?></td>
                        <td><?= htmlspecialchars($row['hora_inicio'] ?? ''); ?></td>
                        <td><?= htmlspecialchars($row['hora_fim'] ?? ''); ?></td>
                        <td><?= htmlspecialchars($row['status'] ?? ''); ?></td>
                        <td><?= htmlspecialchars($row['matricula'] ?? ''); ?></td>
                        <td><?= htmlspecialchars($row['nome_motorista'] ?? ''); ?></td>
                        <td>
                            <a href="alterar_status.php?id=<?= $row['id']; ?>">Alterar Status</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
