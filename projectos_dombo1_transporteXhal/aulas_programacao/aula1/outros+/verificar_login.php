<?php
//session_start();
include 'php/conexao.php';
include 'acesso.php';

// Verifica se o usuário tem acesso
verificar_acesso(['funcionario-interacao', 'funcionario-balcao']);

// Verifica se o ID do funcionário está definido e é numérico
if (!isset($_SESSION['id_funcionario']) || !is_numeric($_SESSION['id_funcionario'])) {
    session_destroy();
    header('Location: login.html');
    exit;
}

$id = (int)$_SESSION['id_funcionario'];

// Verifica se o funcionário ainda existe no banco de dados
$sql = "SELECT id FROM usuarios WHERE id = $id";
$result = $mysqli->query($sql);

if (!$result) {
    // Se a consulta falhar
    $erro = urlencode('Erro ao consultar o banco de dados.');
header("Location: erro_login.php?erro=$erro");
exit;

}

if ($result->num_rows == 0) {
    session_destroy();
    $erro = urlencode('Usuário não encontrado. Faça login novamente.');
    header("Location: erro_login.php?erro=$erro");
    exit;
} else {
    // O usuário existe, então podemos continuar
    $usuario = $result->fetch_assoc();
    $_SESSION['id_funcionario'] = $usuario['id'];
    // Aqui você pode adicionar mais lógica se necessário       
}
?>
