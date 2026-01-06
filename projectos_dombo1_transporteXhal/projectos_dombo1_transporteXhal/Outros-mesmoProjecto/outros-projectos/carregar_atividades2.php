<?php
include 'db.php'; // Conexão com o banco de dados

// Obter todas as atividades
$sql = "SELECT atividades.id, usuarios.nome AS usuario_nome, atividades.atividade, atividades.data_atividade 
        FROM atividades 
        JOIN usuarios ON atividades.usuario_id = usuarios.id
        ORDER BY atividades.data_atividade DESC";
$result = mysqli_query($mysqli, $sql);

$atividades = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $atividades[] = $row;
    }
}

echo json_encode($atividades);
?>
