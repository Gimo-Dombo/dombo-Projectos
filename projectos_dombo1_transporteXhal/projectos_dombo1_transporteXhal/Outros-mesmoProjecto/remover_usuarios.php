   <?php
   
include 'db.php';
   
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'remover_usuario') {
    $id = $_POST['id_usuario'];

    $sql = "DELETE FROM utilizadores WHERE id = $id";
    if (mysqli_query($mysqli, $sql)) {
        echo json_encode(["status" => "sucesso", "mensagem" => "Usuário removido com sucesso."]);
    } else {
        echo json_encode(["status" => "erro", "mensagem" => "Erro ao remover usuário: " . mysqli_error($conn)]);
    }
    exit;
}
?>	
