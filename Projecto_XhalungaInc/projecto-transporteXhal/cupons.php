<?php

<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $sql = "UPDATE tarefas_agendadas SET status = 'concluida' WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["mensagem" => "Tarefa marcada como concluída!"]);
    } else {
        echo json_encode(["mensagem" => "Erro ao concluir tarefa: " . mysqli_error($conn)]);
    }
}
?>	


?>