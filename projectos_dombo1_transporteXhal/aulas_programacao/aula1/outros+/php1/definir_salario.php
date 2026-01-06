<?php
session_start();
header('Content-Type: application/json');

// Verifica se o usuário tem permissão
if (!isset($_SESSION['cargo'])) {
    echo json_encode(["mensagem" => "Acesso negado."]);
    exit;
}

include __DIR__ . '/../php/conexao.php'; // Caminho para o arquivo de conexão

// Captura e valida os dados recebidos
$cargo = trim($_POST['cargo'] ?? '');
$salario = floatval($_POST['salario'] ?? 0);
$bonus = floatval($_POST['bonus'] ?? 0);

if ($cargo === '' || $salario <= 0) {
    echo json_encode(["mensagem" => "Dados inválidos."]);
    exit;
}

// Verifica se já existe salário para esse cargo
$sql_check = "SELECT * FROM salarios_base WHERE cargo = '$cargo'";
$result = mysqli_query($mysqli, $sql_check);

if ($result && mysqli_num_rows($result) > 0) {
    // Atualizar salário existente
    $sql_update = "UPDATE salarios_base SET salario_base = '$salario', bonus = '$bonus' WHERE cargo = '$cargo'";
    if (mysqli_query($mysqli, $sql_update)) {
        echo json_encode(["mensagem" => "Salário atualizado com sucesso."]);
    } else {
        echo json_encode(["mensagem" => "Erro ao atualizar salário: " . mysqli_error($mysqli)]);
    }
} else {
    // Inserir novo salário
    $sql_insert = "INSERT INTO salarios_base (cargo, salario_base, bonus) VALUES ('$cargo', '$salario', '$bonus')";
    if (mysqli_query($mysqli, $sql_insert)) {
        echo json_encode(["mensagem" => "Salário definido com sucesso."]);
    } else {
        echo json_encode(["mensagem" => "Erro ao inserir salário: " . mysqli_error($mysqli)]);
    }
}
?>
