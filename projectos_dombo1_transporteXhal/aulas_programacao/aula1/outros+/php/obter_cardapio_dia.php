<?php
require 'conexao.php';
// Definir o cabeçalho para JSON  

header("Content-Type: application/json");

// Validar e buscar o ID do usuário
// Verifica se o ID foi passado via GET e é um número válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(["erro" => "❌ ID inválido ou não informado."]);
    exit();
} 



$id = isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id']) : null;

if ($id === null) {
    echo json_encode(["erro" => "❌ ID inválido ou não informado."]);
    exit();
}


// Montar a query com o ID diretamente (atenção à segurança, pois isso pode causar SQL Injection se não for tratado)
$sql = "SELECT id, nome, apelido, usuario, email, cargo, estado, gerente_id, salario_base 
        FROM usuarios 
        WHERE id = $id 
        LIMIT 1";     


$resultado = $mysqli->query($sql);
// Verifica se a consulta foi bem-sucedida

if ($resultado) {
    if ($resultado->num_rows > 0) {
        echo json_encode($resultado->fetch_assoc());
    } else {
        echo json_encode(["erro" => "❌ Nenhum usuário encontrado com esse ID."]);
    }
} else {
    echo json_encode(["erro" => "❌ Falha na consulta: " . $mysqli->error]);
}

$mysqli->close();
?>
