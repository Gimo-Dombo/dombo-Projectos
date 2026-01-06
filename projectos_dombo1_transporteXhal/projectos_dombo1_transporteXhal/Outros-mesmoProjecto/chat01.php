<?php
session_start();
include('db.php');

// Verificar se o usuário está logado
/* if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
*/

// Lógica para enviar e receber mensagens
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mensagem'])) {
    $mensagem = $_POST['mensagem'];
    $usuario_id = $_SESSION['user_id'];
    
    // Inserir mensagem no banco de dados
    $sql = "INSERT INTO mensagens (usuario_id, mensagem) VALUES ('$usuario_id', '$mensagem')";
    $mysqli->query($sql);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <h2>Chat</h2>

        <div id="chat-box">
            <!-- As mensagens serão carregadas aqui via AJAX -->
        </div>

        <form id="chat-form">
            <input type="text" name="mensagem" id="mensagem" required>
            <button type="submit">Enviar</button>
        </form>
    </div>

    <script>
        // Enviar mensagem via AJAX
        $('#chat-form').submit(function(e) {
            e.preventDefault();
            var mensagem = $('#mensagem').val();

            $.ajax({
                url: 'chat01.php',
                type: 'POST',
                data: { mensagem: mensagem },
                success: function(response) {
                    $('#mensagem').val(''); // Limpar campo de texto
                    loadMessages(); // Carregar mensagens novamente
                }
            });
        });

        // Função para carregar mensagens
        function loadMessages() {
            $.ajax({
                url: 'load_messages01.php', // Arquivo que busca mensagens
                type: 'GET',
                success: function(response) {
                    $('#chat-box').html(response);
                }
            });
        }

        // Carregar mensagens a cada 2 segundos
        setInterval(loadMessages, 2000);
    </script>
</body>
</html>