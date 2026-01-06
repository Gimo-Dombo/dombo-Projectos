<?php
session_start();

// Verificar se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index01.php');
    exit();
}

// Redirecionar com base no tipo de usuário
switch ($_SESSION['tipo_usuario']) {
    case 'admin':
        header('Location: dashboard_admin.php');
        break;
    case 'motorista':
        header('Location: dashboard_motorista.php');
        break;
    case 'passageiro':
        header('Location: dashboard_passageiro4.php');
        break;
    default:
        // Tipo de usuário não reconhecido, redirecionar para página genérica
        header('Location: index01.php');
}

exit();
?>