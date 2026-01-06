<?php
require_once 'database.php'; // Inclui a conexão com o banco de dados

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validação e segurança
    $nome = $mysqli->real_escape_string(trim($_POST['nome']));
    $nome_usuario = $mysqli->real_escape_string(trim($_POST['nome_utilizador']));
    $data_nascimento = $_POST['data_nascimento'];
    $tipo_carta = $mysqli->real_escape_string(trim($_POST['tipo_carta']));
    $data_aquisicao_carta = $_POST['data_aquisicao_carta'];
    $local_aquisicao_carta = $mysqli->real_escape_string(trim($_POST['local_aquisicao_carta']));
    $ano_inicio_transporte = (int)$_POST['ano_inicio_transporte'];
    $bairro = $mysqli->real_escape_string(trim($_POST['bairro']));
    $terminal_partida = $mysqli->real_escape_string(trim($_POST['terminal_partida']));
    $terminal_destino = $mysqli->real_escape_string(trim($_POST['terminal_destino']));
    $viatura_id = (int)$_POST['viatura_id'];

    // Verificar se a viatura existe
    $check_viatura_query = "SELECT id FROM viaturas WHERE id = $viatura_id";
    $result = $conn->query($check_viatura_query);
    if ($result->num_rows === 0) {
        die("Erro: A viatura selecionada não existe.");
    }

    // Upload da foto
    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $foto_perfil = $_FILES['foto_perfil'];
        $extensao = pathinfo($foto_perfil['name'], PATHINFO_EXTENSION);
        $extensao = strtolower($extensao);

        // Validar extensões permitidas
        $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($extensao, $extensoes_permitidas)) {
            die("Erro: Apenas arquivos JPG, JPEG, PNG e GIF são permitidos.");
        }

        // Caminho para salvar o arquivo
        $foto_path = 'uploads/' . uniqid('motorista_') . '.' . $extensao;
        if (!move_uploaded_file($foto_perfil['tmp_name'], $foto_path)) {
            die("Erro ao fazer upload da foto.");
        }
    } else {
        die("Erro: Nenhuma foto enviada ou erro no upload.");
    }

    // Inserir no banco de dados
    $query = "INSERT INTO motoristas (nome, nome_usuario, data_nascimento, tipo_carta, data_aquisicao_carta, local_aquisicao_carta, ano_inicio_transporte, bairro, foto_perfil, terminal_partida, terminal_destino, viatura_id)
              VALUES ('$nome', '$nome_usuario', '$data_nascimento', '$tipo_carta', '$data_aquisicao_carta', '$local_aquisicao_carta', $ano_inicio_transporte, '$bairro', '$foto_path', '$terminal_partida', '$terminal_destino', $viatura_id)";

    if ($conn->query($query) === TRUE) {
        echo "Cadastro finalizado com sucesso!";
    } else {
        echo "Erro ao cadastrar motorista: " . $conn->error;
    }

    // Fechar conexão
    $conn->close();
} else {
    echo "Método inválido.";
}
?>
