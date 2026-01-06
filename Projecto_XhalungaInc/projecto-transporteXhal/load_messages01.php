<?php
include('db.php');

// Consultar as mensagens
$sql = "SELECT * FROM mensagens ORDER BY data_hora DESC LIMIT 10";
$result = $mysqli->query($sql);

// Exibir mensagens
while ($row = $result->fetch_assoc()) {
    echo "<div class='message'>";
    echo "<strong>Usuário " . $row['usuario_id'] . ":</strong> " . $row['mensagem'];
    echo "<span>" . $row['data_hora'] . "</span>";
    echo "</div>";
}
?>