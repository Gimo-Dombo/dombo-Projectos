<?php
include 'conexao.php';

$sql = "SELECT id, nome FROM cardapio_dia ORDER BY nome";
$result = $mysqli->query($sql);

$pratos = [];
while ($row = $result->fetch_assoc()) {
    $pratos[] = $row;
}

echo json_encode($pratos);
$mysqli->close();
?>
