<?php

include("bancoDados.php");
session_start();

if(!isset($_SESSiON['utilizador_id'])) {
    header("Location: entrar.php");
    exit();
}

if(isset($_GET['id'])) {
    $tarefa_id = $_GET['id'];

    if($tare['utilizador_id'] === $_SESSION['utilizador_id'] || $_SESSION['categoria'] == 'administrador') {

    $sql = "SELECT utilizador_id FROM lista_tarefa WHERE id='$tarefa_id'";
    
    if($conexao ->query($sql) === TRUE) {
        echo json_encode(['success' => true]);
    }else {
        echo json_encode(['success' => false, 'error' => $conexao->error]);

    }
} else {
    echo json_encode(['success' => false, 'error' => 'Nao autorizado']);
}

} else {
    echo json_encode(['success' => false, 'error' => 'D da tarefa nao fornecido.']);
    
}

?>