<?php
session_start();
header('Content-Type: application/json');

// Verifica se o usuário está logado
if (!isset($_SESSION['cargo'])) {
    echo json_encode(["mensagem" => "Acesso negado."]);
    exit;
}

// Conexão com o banco
include __DIR__ . '/../php/conexao.php';

$cargo = trim($_POST['cargo'] ?? '');
$salario = floatval($_POST['salario'] ?? 0);
$bonus = floatval($_POST['bonus'] ?? 0);

// Validação dos dados
if ($cargo === '' || $salario <= 0) {
    echo json_encode(["mensagem" => "Dados inválidos."]);
    exit;
}

// Verifica se o salário já está cadastrado para o cargo
$sql_check = "SELECT id FROM salarios_base WHERE cargo = '$cargo'";
$result = mysqli_query($mysqli, $sql_check);

if (!$result) {
    echo json_encode(["mensagem" => "Erro ao verificar salário: " . mysqli_error($mysqli)]);
    exit;
}

if (mysqli_num_rows($result) > 0) {
    // Atualiza o salário
    $sql = "UPDATE salarios_base SET salario_base = '$salario', bonus = '$bonus' WHERE cargo = '$cargo'";
    if (mysqli_query($mysqli, $sql)) {
        echo json_encode(["mensagem" => "Salário atualizado com sucesso."]);
    } else {
        echo json_encode(["mensagem" => "Erro ao atualizar salário: " . mysqli_error($mysqli)]);
    }
} else {
    // Insere novo salário
    $sql = "INSERT INTO salarios_base (cargo, salario_base, bonus) VALUES ('$cargo', '$salario', '$bonus')";
    if (mysqli_query($mysqli, $sql)) {
        echo json_encode(["mensagem" => "Salário definido com sucesso."]);
    } else {
        echo json_encode(["mensagem" => "Erro ao inserir salário: " . mysqli_error($mysqli)]);
    }
}
?>
