
    <?php
    
include 'db.php';
    
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'editar_usuario') {
    $id = $_POST['id_usuario'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $categoria = $_POST['categoria'];

    $sql = "UPDATE usuarios SET nome = '$nome', email = '$email', categoria = '$categoria' WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "sucesso", "mensagem" => "Usuário atualizado com sucesso."]);
    } else {
        echo json_encode(["status" => "erro", "mensagem" => "Erro ao atualizar usuário: " . mysqli_error($conn)]);
    }
    exit;
}
?>