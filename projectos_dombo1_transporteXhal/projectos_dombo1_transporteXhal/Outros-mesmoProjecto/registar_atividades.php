<?php
    
include 'db.php';
    
        function registrarAtividade($conn, $usuario_id, $atividade) {
    $sql = "INSERT INTO atividades (usuario_id, atividade) VALUES ('$usuario_id', '$atividade')";
    mysqli_query($conn, $sql);
}	

?>