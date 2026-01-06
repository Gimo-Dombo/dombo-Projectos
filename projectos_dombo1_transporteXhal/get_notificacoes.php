<?php
require_once 'database.php';

$proprietario_id = $_GET['proprietario_id'];

$query = "SELECT n.id, n.tipo_associacao, u.nome AS usuario_nome, v.matricula AS viatura_matricula
          FROM notificacoes n
          JOIN usuarios u ON n.usuario_id = u.id
          JOIN viaturas v ON n.viatura_id = v.id
          WHERE n.proprietario_id = '$proprietario_id'";

$result = $conn->query($query);

$notificacoes = array();
while ($row = $result->fetch_assoc()) {
    $notificacoes[] = $row;
}

echo json_encode($notificacoes);

$conn->close();
?>
