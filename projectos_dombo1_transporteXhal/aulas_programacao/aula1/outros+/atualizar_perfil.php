<?php
include 'php/conexao.php';
session_start();

// Verifica se o usuário está autenticado
if (!isset($_SESSION['usuario_id'])) {
    echo "Erro: Usuário não autenticado.";
    exit;
}

// Verifica se o formulário foi enviado corretamente
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validação de dados
    $id = $_SESSION['usuario_id'];
    $nome = isset($_POST['nome']) ? mysqli_real_escape_string($mysqli, $_POST['nome']) : '';
    $celular = isset($_POST['celular']) ? mysqli_real_escape_string($mysqli, $_POST['celular']) : '';
    $bairro = isset($_POST['bairro']) ? mysqli_real_escape_string($mysqli, $_POST['bairro']) : '';

    if (empty($nome) || empty($celular) || empty($bairro)) {
        echo "Todos os campos são obrigatórios.";
        exit;
    }

    // Atualização no banco de dados com segurança
    $sql = "UPDATE usuarios SET nome='$nome', celular='$celular', bairro='$bairro' WHERE id='$id'";
    
    if (mysqli_query($mysqli, $sql)) {
        echo "Perfil atualizado com sucesso!";
    } else {
        echo "Erro ao atualizar: " . mysqli_error($mysqli);
    }
} else {
    echo "Requisição inválida.";
}
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://unpkg.com/lucide@latest"></script> 