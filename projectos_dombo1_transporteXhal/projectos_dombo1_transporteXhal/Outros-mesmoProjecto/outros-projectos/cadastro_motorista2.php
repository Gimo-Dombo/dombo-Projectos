<?php
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $mysqli->real_escape_string($_POST['nome']);
    $nome_usuario = $mysqli->real_escape_string($_POST['nome_utilizador']);
    $data_nascimento = $_POST['data_nascimento'];
    $tipo_carta = $mysqli->real_escape_string($_POST['tipo_carta']);
    $data_aquisicao_carta = $_POST['data_aquisicao_carta'];
    $local_aquisicao_carta = $mysqli->real_escape_string($_POST['local_aquisicao_carta']);
    $ano_inicio_transporte = (int) $_POST['ano_inicio_transporte'];
    $bairro = $mysqli->real_escape_string($_POST['bairro']);
    $terminal_partida = $mysqli->real_escape_string($_POST['terminal_partida']);
    $terminal_destino = $mysqli->real_escape_string($_POST['terminal_destino']);
    $viatura_id = (int) $_POST['viatura_id'];

    // Upload da foto
    $foto_perfil = $_FILES['foto_perfil'];
    $foto_path = 'uploads/' . basename($foto_perfil['name']);
    if (!move_uploaded_file($foto_perfil['tmp_name'], $foto_path)) {
        die("Erro ao fazer upload da foto.");
    }

    // Inserir no banco de dados
    $query = "INSERT INTO motoristas (nome, nome_usuario, data_nascimento, tipo_carta, data_aquisicao_carta, local_aquisicao_carta, ano_inicio_transporte, bairro, foto_perfil, terminal_partida, terminal_destino, viatura_id)
              VALUES ('$nome', '$nome_usuario', '$data_nascimento', '$tipo_carta', '$data_aquisicao_carta', '$local_aquisicao_carta', $ano_inicio_transporte, '$bairro', '$foto_path', '$terminal_partida', '$terminal_destino', $viatura_id)";

    if ($mysqli->query($query) === TRUE) {
        echo "Cadastro finalizado com sucesso!";
    } else {
        echo "Erro ao cadastrar motorista: " . $mysqli->error;
    }

    $mysqli->close();
} else {
    echo "Método inválido.";
}
?>
