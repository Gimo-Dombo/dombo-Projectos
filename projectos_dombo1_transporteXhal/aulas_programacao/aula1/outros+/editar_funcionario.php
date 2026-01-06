<?php
include 'php/conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $cargo = $_POST['cargo'] ?? '';

    if ($id) {
        $sql = "UPDATE usuarios SET nome='$nome', email='$email', celular='$telefone', cargo='$cargo' WHERE id='$id'";
        if (mysqli_query($mysqli, $sql)) {
            echo "Funcionário atualizado!";
        } else {
            echo "Erro ao atualizar funcionário: " . mysqli_error($mysqli);
        }
    } else {
        echo "ID do funcionário não fornecido.";
    }
} else {
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id = intval($_GET['id']);
        $sql = "SELECT * FROM usuarios WHERE id='$id'";
        $resultado = mysqli_query($mysqli, $sql);
        $dados = mysqli_fetch_assoc($resultado);
        // Exibir formulário com os dados preenchidos
    } else {
        echo "ID inválido ou não fornecido.";
    }
}
?>
