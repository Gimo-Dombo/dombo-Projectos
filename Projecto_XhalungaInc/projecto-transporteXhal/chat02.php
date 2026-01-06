<?php
session_start();
include('db.php');

// Verificar se o usuário está logado
/*if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
*/

// Definir destinatário (no caso, motorista ou passageiro)
$destinatario_id = $_GET['destinatario_id'];  // ID do usuário com quem vai conversar
$usuario_id = $_SESSION['user_id'];  // ID do usuário logado

// Enviar mensagem
if (isset($_POST['enviar_mensagem'])) {
    $mensagem = $_POST['mensagem'];
    $sql = "INSERT INTO mensagens (remetente_id, destinatario_id, mensagem, data_envio) 
            VALUES ('$usuario_id', '$destinatario_id', '$mensagem', NOW())";
    $mysqli->query($sql);
}

// Consultar mensagens
$sql_mensagens = "SELECT * FROM mensagens 
                  WHERE (remetente_id = '$usuario_id' AND destinatario_id = '$destinatario_id') 
                  OR (remetente_id = '$destinatario_id' AND destinatario_id = '$usuario_id') 
                  ORDER BY data_envio ASC";

$result = $mysqli->query($sql_mensagens);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="chat-container">
        <div class="mensagens">
            <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="mensagem <?php echo ($row['remetente_id'] == $usuario_id) ? 'remetente' : 'destinatario'; ?>">
                    <p><?php echo $row['mensagem']; ?></p>
                    <span class="data"><?php echo $row['data_envio']; ?></span>
                </div>
            <?php } ?>
        </div>

        <form action="" method="POST">
            <textarea name="mensagem" placeholder="Digite sua mensagem..." required></textarea>
            <button type="submit" name="enviar_mensagem">Enviar</button>
        </form>
    </div>
</body>
</html>