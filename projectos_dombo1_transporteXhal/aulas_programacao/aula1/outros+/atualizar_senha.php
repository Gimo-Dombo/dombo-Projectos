<?php
include 'php/conexao.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    echo "Usuário não autenticado!";
    exit;
}

if (isset($_POST['senha_atual'], $_POST['nova_senha'], $_POST['confirma'])) {
    $id = $_SESSION['usuario_id'];
    $senha_atual = $_POST['senha_atual'];
    $nova_senha = $_POST['nova_senha'];
    $confirma = $_POST['confirma'];

    $sql = "SELECT senha FROM usuarios WHERE id='$id'";
    $resultado = mysqli_query($mysqli, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $dado = mysqli_fetch_assoc($resultado);

        // Verifica se a senha atual está correta
        if (!password_verify($senha_atual, $dado['senha'])) {
            echo "Senha atual incorreta!";
        } elseif ($nova_senha != $confirma) {
            echo "As senhas novas não coincidem!";
        } else {
            // Criptografa a nova senha
            $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

            $sql = "UPDATE usuarios SET senha='$senha_hash' WHERE id='$id'";
            if (mysqli_query($mysqli, $sql)) {
                echo "Senha atualizada com sucesso!";
            } else {
                echo "Erro ao atualizar senha: " . mysqli_error($mysqli);
            }
        }
    } else {
        echo "Usuário não encontrado.";
    }
} else {
    echo "Preencha todos os campos.";
}
?>

