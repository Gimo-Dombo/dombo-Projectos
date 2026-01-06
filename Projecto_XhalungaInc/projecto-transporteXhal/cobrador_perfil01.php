<?php
session_start();
include('db.php');

// Verificar se o usuário é um cobrador
/* if ($_SESSION['tipo'] != 'cobrador') {
    header('Location: login.php');
    exit();
}
*/

// Consulta as informações do cobrador
$sql = "SELECT c.nome, c.data_nascimento, v.modelo, v.placa 
        FROM cobradores c 
        JOIN veiculos v ON c.veiculo_id = v.id
        WHERE c.id = {$_SESSION['user_id']}";

$result = $mysqli->query($sql);
$cobrador = $result->fetch_assoc();

// Alteração da foto de perfil
if (isset($_POST['alterar_foto'])) {
    $foto = $_FILES['foto']['name'];
    $foto_tmp = $_FILES['foto']['tmp_name'];
    $foto_destino = 'uploads/' . $foto;

    // Verificar se a imagem é válida
    $extensao = pathinfo($foto, PATHINFO_EXTENSION);
    if (in_array($extensao, ['jpg', 'jpeg', 'png', 'gif'])) {
        // Mover o arquivo
        move_uploaded_file($foto_tmp, $foto_destino);

        // Atualizar no banco de dados
        $sql_update = "UPDATE usuarios SET foto = '$foto' WHERE id = {$_SESSION['user_id']}";
        if ($mysqli->query($sql_update)) {
            echo "Foto de perfil atualizada!";
        } else {
            echo "Erro ao atualizar a foto!";
        }
    } else {
        echo "Formato de imagem não permitido!";
    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil do Cobrador</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h2>Perfil do Cobrador</h2>
        <div class="perfil">
            <p><strong>Nome:</strong> <?php echo $cobrador['nome']; ?></p>
            <p><strong>Data de Nascimento:</strong> <?php echo $cobrador['data_nascimento']; ?></p>
            <p><strong>Veículo Associado:</strong> <?php echo $cobrador['modelo'] . " - " . $cobrador['placa']; ?></p>
        </div>
    </div>
<form action="" method="POST" enctype="multipart/form-data">
    <label for="foto">Foto de Perfil:</label>
    <input type="file" name="foto" id="foto" accept="image/*">
    <button type="submit" name="alterar_foto">Alterar Foto</button>
</form>
</body>
</html>