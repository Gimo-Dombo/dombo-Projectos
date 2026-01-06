<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $notificacao_id = $_POST['notificacao_id'];
    $acao = $_POST['acao'];

    $query = "SELECT * FROM notificacoes WHERE id = '$notificacao_id'";
    $result = $mysqli->query($query);
    $notificacao = $result->fetch_assoc();

    if ($acao == 'aceitar') {
        if ($notificacao['tipo_associacao'] == 'motorista') {
            $query = "UPDATE motoristas SET viatura_id = '{$notificacao['viatura_id']}' WHERE usuario_id = '{$notificacao['usuario_id']}'";
        } else if ($notificacao['tipo_associacao'] == 'cobrador') {
            $query = "UPDATE cobradores SET viatura_id = '{$notificacao['viatura_id']}' WHERE usuario_id = '{$notificacao['usuario_id']}'";
        }
        $mysqli->query($query);
    }

    $query = "DELETE FROM notificacoes WHERE id = '$notificacao_id'";
    $mysqli->query($query);

    echo "Ação realizada com sucesso!";
}

$mysqli->close();
?>
