<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome_utilizador = $_POST['nome_utilizador'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE nome_utilizador = '$nome_utilizador'";
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($senha, $user['senha'])) {
            echo json_encode(["success" => true, "redirect" => "dashboard_" . $user['tipo'] . ".php"]);
        } else {
            echo json_encode(["success" => false, "error" => "Senha incorreta."]);
        }
    } else {
        echo json_encode(["success" => false, "error" => "Usuário não encontrado."]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h1>Login</h1>
        <form id="loginForm">
            <label for="nome_utilizador">Nome de Utilizador:</label>
            <input type="text" id="nome_utilizador" name="nome_utilizador" required>
            
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>
            
            <button type="submit">Entrar</button>
        </form>
        <div id="response"></div>
    </div>

    <script>
        $("#loginForm").on("submit", function (e) {
            e.preventDefault();
            $.ajax({
                url: "login.php",
                type: "POST",
                data: $(this).serialize(),
                dataType: "json",
                success: function (response) {
                    if (response.success) {
                        window.location.href = response.redirect;
                    } else {
                        $("#response").html(`<p style="color: red;">Erro: ${response.error}</p>`);
                    }
                }
            });
        });
    </script>
</body>
</html>