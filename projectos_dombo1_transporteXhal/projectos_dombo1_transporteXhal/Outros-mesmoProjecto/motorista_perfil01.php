<?php
session_start();
include('db.php');

// Verificar se o usuário é um motorista
if ($_SESSION['tipo'] != 'motorista') {
    header('Location: login.php');
    exit();
}

// Consulta as informações do motorista
$sql = "SELECT m.nome, m.data_nascimento, v.modelo, v.placa, v.tipo_veiculo, m.anos_experiencia 
        FROM motoristas m 
        JOIN veiculos v ON m.veiculo_id = v.id
        WHERE m.id = {$_SESSION['user_id']}";

$result = $mysqli->query($sql);
$motorista = $result->fetch_assoc();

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
    <title>Perfil do Motorista</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h2>Perfil do Motorista</h2>
        <div class="perfil">
            <p><strong>Nome:</strong> <?php echo $motorista['nome']; ?></p>
            <p><strong>Data de Nascimento:</strong> <?php echo $motorista['data_nascimento']; ?></p>
            <p><strong>Veículo Associado:</strong> <?php echo $motorista['modelo'] . " - " . $motorista['placa'] . " (" . $motorista['tipo_veiculo'] . ")"; ?></p>
            <p><strong>Anos de Experiência:</strong> <?php echo $motorista['anos_experiencia']; ?> anos</p>
        </div>
    </div>
<form action="" method="POST" enctype="multipart/form-data">
    <label for="foto">Foto de Perfil:</label>
    <input type="file" name="foto" id="foto" accept="image/*">
    <button type="submit" name="alterar_foto">Alterar Foto</button>
</form>
</body>
</html>