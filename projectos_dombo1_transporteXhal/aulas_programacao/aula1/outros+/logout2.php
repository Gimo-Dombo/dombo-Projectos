<?php
session_start();

// Destrói todas as variáveis da sessão
$_SESSION = array();

// Remove o cookie da sessão (caso exista)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destrói a sessão
session_destroy();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Saindo...</title>
    <meta http-equiv="refresh" content="3;url=login.html">
    <style>
        body {
            background: #f2f2f2;
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 100px;
        }
        .mensagem {
            background-color: #ffffff;
            display: inline-block;
            padding: 30px 50px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            font-size: 18px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="mensagem">
        <h2>Você saiu do sistema com sucesso!</h2>
        <p>Redirecionando para a página de login...</p>
    </div>
</body>
</html>
